<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Mail\NewEnquiryMail;
use App\Models\ContactForm;
use App\Services\RecaptchaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __construct(
        private readonly RecaptchaService $recaptcha
    ) {}

    /**
     * Handle public contact form submission.
     */
    public function store(StoreContactRequest $request): JsonResponse
    {
        $result = $this->recaptcha->verify(
            $request->input('g-recaptcha-response'),
            'contact'
        );

        if (! $result['ok']) {
            Log::warning('reCAPTCHA verification failed', [
                'score' => $result['score'],
                'action' => $result['action'],
                'reason' => $result['reason'],
                'error_codes' => $result['error_codes'] ?? [],
                'ip' => $request->ip(),
            ]);

            $payload = [
                'message' => 'reCAPTCHA verification failed. Please try again.',
                'errors' => [
                    'g-recaptcha-response' => ['reCAPTCHA verification failed. Please try again.'],
                ],
            ];

            if (config('app.debug')) {
                $payload['recaptcha_reason'] = $result['reason'];
                $payload['recaptcha_error_codes'] = $result['error_codes'] ?? [];
            }

            return response()->json($payload, Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $contactForm = ContactForm::create(
            $request->safe()->except(['g-recaptcha-response'])
        );

        try {
            Mail::to(env('MAIL_USERNAME'))->send(new NewEnquiryMail($contactForm));
        } catch (\Throwable $e) {
            Log::error('Failed to send lead notification email: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Thank you for reaching out! Your enquiry has been received.',
            'id' => $contactForm->id,
        ], Response::HTTP_CREATED);
    }
        public function storeFromWebsite(Request $request): JsonResponse
    {
        $expected = (string) config('services.website_form.key');
        $provided = (string) $request->header('X-Website-Key', '');

        if ($expected === '' || ! hash_equals($expected, $provided)) {
            return response()->json(['message' => 'Unauthorized.'], Response::HTTP_UNAUTHORIZED);
        }

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'team_size' => ['required', 'in:solo,2-5,6-10,11-20,20+'],
            'email' => ['nullable', 'email', 'max:255'],
            'source' => ['nullable', 'in:google,social-media,referral,signage,other'],
            'industry' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $contactForm = ContactForm::create($data);

        return response()->json([
            'success' => true,
            'id' => $contactForm->id,
        ], Response::HTTP_CREATED);
    }
}
