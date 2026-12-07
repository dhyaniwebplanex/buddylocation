<?php

namespace App\Services;

use App\Models\AppSetting;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RecaptchaService
{
    /**
     * Whether public forms must present and verify a reCAPTCHA token.
     *
     * Effective: !(local && RECAPTCHA_BYPASS) && AppSetting !== '0'
     * Missing AppSetting defaults to ON ('1').
     */
    public function isCaptchaRequired(): bool
    {
        if ($this->isBypassEnabled()) {
            return false;
        }

        return AppSetting::getValue(AppSetting::KEY_RECAPTCHA_ENABLED, '1') !== '0';
    }

    /**
     * Site key from AppSetting if non-empty, else env/config fallback.
     */
    public function siteKey(): string
    {
        $fromDb = AppSetting::getValue(AppSetting::KEY_RECAPTCHA_SITE_KEY);

        if ($fromDb !== null && $fromDb !== '') {
            return $fromDb;
        }

        return (string) config('services.recaptcha.site_key', '');
    }

    /**
     * Secret key from AppSetting (encrypted) if non-empty, else env/config.
     * Decrypt failure is treated as missing secret.
     */
    public function secretKey(): string
    {
        $fromDb = AppSetting::getValue(AppSetting::KEY_RECAPTCHA_SECRET_KEY);

        if ($fromDb !== null && $fromDb !== '') {
            try {
                return Crypt::decryptString($fromDb);
            } catch (\Throwable) {
                return '';
            }
        }

        return (string) config('services.recaptcha.secret_key', '');
    }

    /**
     * Minimum score from AppSetting if non-empty, else env/config (default 0.5).
     */
    public function minScore(): float
    {
        $fromDb = AppSetting::getValue(AppSetting::KEY_RECAPTCHA_MIN_SCORE);

        if ($fromDb !== null && $fromDb !== '') {
            return (float) $fromDb;
        }

        return (float) config('services.recaptcha.min_score', 0.5);
    }

    /**
     * Verify a reCAPTCHA v3 token against Google's siteverify API.
     *
     * Short-circuits with reason 'disabled' when captcha is not required
     * (admin toggle off or local RECAPTCHA_BYPASS).
     *
     * Fails closed on missing secret, HTTP errors, unsuccessful response,
     * wrong action, or score below the configured minimum.
     *
     * @return array{ok: bool, score: float|null, action: string|null, reason: string, error_codes: array<int, string>}
     */
    public function verify(?string $token, string $expectedAction = 'contact'): array
    {
        if (! $this->isCaptchaRequired()) {
            return [
                'ok' => true,
                'score' => 1.0,
                'action' => $expectedAction,
                'reason' => 'disabled',
                'error_codes' => [],
            ];
        }

        $secret = $this->secretKey();
        $minScore = $this->minScore();
        $verifyUrl = (string) config(
            'services.recaptcha.verify_url',
            'https://www.google.com/recaptcha/api/siteverify'
        );

        if ($secret === '') {
            Log::warning('reCAPTCHA verification failed', [
                'score' => null,
                'action' => null,
                'reason' => 'missing_secret',
                'ip' => request()->ip(),
            ]);

            return [
                'ok' => false,
                'score' => null,
                'action' => null,
                'reason' => 'missing_secret',
                'error_codes' => [],
            ];
        }

        if ($token === null || $token === '') {
            return [
                'ok' => false,
                'score' => null,
                'action' => null,
                'reason' => 'missing_token',
                'error_codes' => [],
            ];
        }

        try {
            $response = Http::asForm()
                ->timeout(10)
                ->post($verifyUrl, [
                    'secret' => $secret,
                    'response' => $token,
                    'remoteip' => request()->ip(),
                ]);
        } catch (\Throwable $e) {
            Log::warning('reCAPTCHA verification failed', [
                'score' => null,
                'action' => null,
                'reason' => 'http_failure',
                'ip' => request()->ip(),
            ]);

            return [
                'ok' => false,
                'score' => null,
                'action' => null,
                'reason' => 'http_failure',
                'error_codes' => [],
            ];
        }

        if (! $response->successful()) {
            Log::warning('reCAPTCHA verification failed', [
                'score' => null,
                'action' => null,
                'reason' => 'http_failure',
                'ip' => request()->ip(),
            ]);

            return [
                'ok' => false,
                'score' => null,
                'action' => null,
                'reason' => 'http_failure',
                'error_codes' => [],
            ];
        }

        $payload = $response->json();
        $success = (bool) ($payload['success'] ?? false);
        $score = isset($payload['score']) ? (float) $payload['score'] : null;
        $action = isset($payload['action']) ? (string) $payload['action'] : null;
        $errorCodes = isset($payload['error-codes']) && is_array($payload['error-codes'])
            ? array_values($payload['error-codes'])
            : [];

        if (! $success) {
            return [
                'ok' => false,
                'score' => $score,
                'action' => $action,
                'reason' => 'not_successful',
                'error_codes' => $errorCodes,
            ];
        }

        if ($action !== $expectedAction) {
            return [
                'ok' => false,
                'score' => $score,
                'action' => $action,
                'reason' => 'wrong_action',
                'error_codes' => $errorCodes,
            ];
        }

        if ($score === null || $score < $minScore) {
            return [
                'ok' => false,
                'score' => $score,
                'action' => $action,
                'reason' => 'low_score',
                'error_codes' => $errorCodes,
            ];
        }

        return [
            'ok' => true,
            'score' => $score,
            'action' => $action,
            'reason' => 'ok',
            'error_codes' => [],
        ];
    }

    /**
     * Local development only — never honor bypass outside APP_ENV=local.
     */
    public function isBypassEnabled(): bool
    {
        return app()->environment('local')
            && (bool) config('services.recaptcha.bypass', false);
    }
}
