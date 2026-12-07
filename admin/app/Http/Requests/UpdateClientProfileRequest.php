<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClientProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $userId = $this->user()?->id;
        $isBusiness = ($this->user()?->account_type ?? 'individual') === 'business';

        $rules = [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->whereNull('deleted_at')->ignore($userId),
            ],
            'phone' => ['nullable', 'string', 'max:50'],
        ];

        if ($isBusiness) {
            $rules['gstin'] = ['nullable', 'string', 'max:15', 'regex:/^$|^[0-9A-Z]{15}$/i'];
            $rules['billing_address'] = ['nullable', 'string', 'max:2000'];
        }

        return $rules;
    }
}
