<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\User;
class GenerateAgreementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        foreach (['name','prefix', 'address', 'signatory_name'] as $field) {
            if ($this->exists($field)) {
                $val = trim((string) $this->input($field));
                $this->merge([$field => $val === '' ? null : $val]);
            }
        }
        foreach (['desk_count', 'total_rent', 'single_rent'] as $field) {
            if ($this->exists($field) && $this->input($field) === '') {
                $this->merge([$field => null]);
            }
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'template_id'    => ['required', 'integer', Rule::exists('agreement_templates', 'id')],
            'user_id'        => ['nullable', 'integer', Rule::exists('users', 'id')->whereNull('deleted_at')],
            'name'           => ['required', 'string', 'max:255'],
            'prefix' => ['nullable', 'string', Rule::in(User::PREFIXES)],   // after the 'name' rule
            'agreement_date' => ['required', 'date'],
            'address'        => ['required', 'string', 'max:2000'],
            'total_rent'     => ['required', 'numeric', 'min:0'],
            'start_date'     => ['required', 'date'],
            'desk_count'     => ['nullable', 'integer', 'min:1'],
            'single_rent'    => ['nullable', 'numeric', 'min:0'],
            'show_signature' => ['nullable', 'boolean'],
            'signatory_name' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'template_id.required'    => 'Please select an agreement type.',
            'template_id.exists'      => 'Invalid agreement type.',
            'name.required'           => 'Name is required.',
            'agreement_date.required' => 'Agreement date is required.',
            'address.required'        => 'Address is required.',
            'total_rent.required'     => 'Total rent is required.',
            'total_rent.min'          => 'Total rent cannot be negative.',
            'start_date.required'     => 'Start date is required.',
        ];
    }
}
