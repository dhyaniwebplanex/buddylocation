<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClientPasswordRequest extends FormRequest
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
        $hasPassword = filled($this->user()?->getAuthPassword());

        return [
            'current_password' => [
                Rule::requiredIf($hasPassword),
                'nullable',
                'string',
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }
}
