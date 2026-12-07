<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Services\RecaptchaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Symfony\Component\HttpFoundation\Response;

class RecaptchaSettingsController extends Controller
{
    public function __construct(
        private readonly RecaptchaService $recaptcha
    ) {}

    /**
     * Get admin reCAPTCHA settings (never returns raw secret).
     */
    public function show(): JsonResponse
    {
        return response()->json([
            'data' => $this->payload(),
        ], Response::HTTP_OK);
    }

    /**
     * Update admin reCAPTCHA settings.
     * Secret is updated only when a non-empty secret_key is sent.
     */
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'enabled' => ['required', 'boolean'],
            'site_key' => ['nullable', 'string', 'max:255'],
            'secret_key' => ['nullable', 'string', 'max:255'],
            'min_score' => ['nullable', 'numeric', 'min:0', 'max:1'],
        ]);

        AppSetting::setValue(
            AppSetting::KEY_RECAPTCHA_ENABLED,
            $validated['enabled'] ? '1' : '0'
        );

        if (array_key_exists('site_key', $validated)) {
            AppSetting::setValue(
                AppSetting::KEY_RECAPTCHA_SITE_KEY,
                (string) ($validated['site_key'] ?? '')
            );
        }

        $newSecret = isset($validated['secret_key']) ? trim((string) $validated['secret_key']) : '';
        if ($newSecret !== '') {
            AppSetting::setValue(
                AppSetting::KEY_RECAPTCHA_SECRET_KEY,
                Crypt::encryptString($newSecret)
            );
        }

        if (array_key_exists('min_score', $validated) && $validated['min_score'] !== null) {
            AppSetting::setValue(
                AppSetting::KEY_RECAPTCHA_MIN_SCORE,
                (string) $validated['min_score']
            );
        }

        return response()->json([
            'message' => 'reCAPTCHA settings updated.',
            'data' => $this->payload(),
        ], Response::HTTP_OK);
    }

    /**
     * @return array{enabled: bool, site_key: string, secret_masked: string, secret_configured: bool, min_score: float}
     */
    private function payload(): array
    {
        $secret = $this->recaptcha->secretKey();
        $secretConfigured = $secret !== '';

        return [
            'enabled' => AppSetting::getValue(AppSetting::KEY_RECAPTCHA_ENABLED, '1') !== '0',
            'site_key' => $this->recaptcha->siteKey(),
            'secret_masked' => $secretConfigured ? $this->maskSecret($secret) : '',
            'secret_configured' => $secretConfigured,
            'min_score' => $this->recaptcha->minScore(),
        ];
    }

    /**
     * Mask a key for admin display: few chars start + **** + few chars end.
     * Example: 6Ldp****Cew0
     */
    private function maskSecret(string $secret): string
    {
        $len = strlen($secret);
        if ($len === 0) {
            return '';
        }
        if ($len <= 8) {
            return str_repeat('*', max(8, $len));
        }

        return substr($secret, 0, 4).'****'.substr($secret, -4);
    }
}
