<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAgreementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Trim optional string fields and convert empty strings to null
        foreach (['pan_card', 'aadhar_card', 'gstin', 'address', 'company_name', 'guest_name'] as $field) {
            if ($this->exists($field)) {
                $val = trim((string) $this->input($field));
                $this->merge([$field => $val === '' ? null : $val]);
            }
        }

        // Numeric optional fields: empty string → null
        foreach (['security_deposit', 'complimentary_hours', 'penalty_amount', 'monthly_fee'] as $field) {
            if ($this->exists($field) && $this->input($field) === '') {
                $this->merge([$field => null]);
            }
        }

        // Uppercase PAN and GSTIN
        if ($this->filled('pan_card')) {
            $this->merge(['pan_card' => strtoupper($this->input('pan_card'))]);
        }
        if ($this->filled('gstin')) {
            $this->merge(['gstin' => strtoupper($this->input('gstin'))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'user_id' => [
                'required_without:guest_name',
                'nullable',
                'integer',
                \Illuminate\Validation\Rule::exists('users', 'id')
                    ->whereNull('deleted_at')
                    ->where('role', 'member'),
            ],
            'guest_name'          => ['required_without:user_id', 'nullable', 'string', 'max:255'],
            'company_name'        => ['nullable', 'string', 'max:255'],
            'plan_type'           => ['required', Rule::in(['hot_desk', 'dedicated_desk', 'private_cabin'])],
            'agreement_date'      => ['required', 'date'],
            'start_date'          => ['required', 'date'],
            'monthly_fee'         => ['required', 'numeric', 'min:0'],
            'address'             => ['required', 'string', 'max:1000'],
            'pan_card'            => ['nullable', 'string', 'max:20'],
            'aadhar_card'         => ['nullable', 'string', 'max:20'],
            'documents'           => ['nullable', 'array'],
            'documents.*'         => ['string', 'max:255'],
            'gstin'               => ['nullable', 'string', 'max:15', 'regex:/^$|^[0-9A-Z]{15}$/i'],
            'security_deposit'    => ['nullable', 'numeric', 'min:0'],
            'complimentary_hours' => ['nullable', 'numeric', 'min:0'],
            'penalty_amount'      => ['nullable', 'numeric', 'min:0'],
            'rules_accepted'      => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'user_id.required_without'  => 'Please select a member or enter a guest name.',
            'user_id.exists'            => 'Selected member does not exist or is not a valid member account.',
            'guest_name.required_without' => 'Guest name is required when no member is selected.',
            'plan_type.required'        => 'Please select a plan type.',
            'plan_type.in'              => 'Invalid plan type selected.',
            'agreement_date.required'   => 'Agreement date is required.',
            'start_date.required'       => 'Start date is required.',
            'monthly_fee.required'      => 'Monthly fee is required.',
            'monthly_fee.min'           => 'Monthly fee cannot be negative.',
            'address.required'          => 'Address is required.',
        ];
    }
}
