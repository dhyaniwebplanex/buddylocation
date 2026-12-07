<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\RecaptchaService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class PublicConfigController extends Controller
{
    public function __construct(
        private readonly RecaptchaService $recaptcha
    ) {}

    /**
     * Public frontend config (non-secret values only).
     */
    public function show(): JsonResponse
    {
        $enabled = $this->recaptcha->isCaptchaRequired();

        return response()->json([
            'recaptcha_enabled' => $enabled,
            'recaptcha_site_key' => $enabled ? $this->recaptcha->siteKey() : '',
        ], Response::HTTP_OK);
    }
}
