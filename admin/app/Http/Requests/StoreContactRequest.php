<?php

namespace App\Http\Requests;

use App\Services\RecaptchaService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Public endpoint
    }

    /**
     * Normalize empty optional date fields before validation.
     */
    protected function prepareForValidation(): void
    {
        $nullableDates = ['follow_up_date', 'shift_time'];

        foreach ($nullableDates as $field) {
            if ($this->has($field) && $this->input($field) === '') {
                $this->merge([$field => null]);
            }
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'team_size' => ['required', 'in:solo,2-5,6-10,11-20,20+'],
            'email' => ['nullable', 'email', 'max:255'],
            'source' => ['nullable', 'in:google,social-media,referral,signage,other'],
            'industry' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string'],
            'shift_time' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'max:50'],
            'follow_up_date' => ['nullable', 'date'],
            // Required only on public website contact when captcha is required.
            'g-recaptcha-response' => [
                Rule::requiredIf(function () {
                    if (! $this->is('api/v1/contact')) {
                        return false;
                    }

                    return app(RecaptchaService::class)->isCaptchaRequired();
                }),
                'nullable',
                'string',
            ],
        ];
    }
}

