<?php

namespace App\Http\Requests;

use App\Models\Transaction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->exists('guest_name')) {
            $name = trim((string) $this->input('guest_name'));
            $this->merge(['guest_name' => $name === '' ? null : $name]);
        }

        if ($this->exists('guest_gstin')) {
            $gstin = strtoupper(trim((string) $this->input('guest_gstin')));
            $this->merge(['guest_gstin' => $gstin === '' ? null : $gstin]);
        }

        if ($this->exists('guest_address')) {
            $address = trim((string) $this->input('guest_address'));
            $this->merge(['guest_address' => $address === '' ? null : $address]);
        }

        if ($this->exists('guest_desk_count') && $this->input('guest_desk_count') === '') {
            $this->merge(['guest_desk_count' => null]);
        }

        if ($this->exists('user_id') && $this->input('user_id') === '') {
            $this->merge(['user_id' => null]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $periodEnd = ['nullable', 'date'];
        if ($this->filled('period_start') && $this->filled('period_end')) {
            $periodEnd[] = 'after_or_equal:period_start';
        }

        return [
            'user_id' => [
                'required_without:guest_name',
                'prohibits:guest_name',
                'nullable',
                'integer',
                Rule::exists('users', 'id')->whereNull('deleted_at'),
            ],
            'guest_name' => [
                'required_without:user_id',
                'prohibits:user_id',
                'nullable',
                'string',
                'max:255',
            ],
            'guest_gstin' => [
                Rule::requiredIf(fn () => $this->boolean('gst_enabled')
                    && in_array($this->input('type'), [Transaction::TYPE_RENT, Transaction::TYPE_DEPOSIT], true)
                    && filled($this->input('guest_name'))),
                'nullable',
                'string',
                'max:15',
                'regex:/^[0-9A-Z]{15}$/i',
            ],
            'guest_address' => ['nullable', 'string', 'max:2000'],
            'guest_desk_count' => ['nullable', 'integer', 'min:1', 'max:20'],
            'type' => ['required', Rule::in([Transaction::TYPE_DEPOSIT, Transaction::TYPE_RENT])],
            'gst_enabled' => ['sometimes', 'boolean'],
            'amount' => ['required', 'numeric', 'min:0'],
            'status' => ['nullable', Rule::in([
                Transaction::STATUS_PENDING,
                Transaction::STATUS_PAID,
                Transaction::STATUS_REFUNDED,
            ])],
            'method' => ['nullable', 'string', 'max:50'],
            'paid_at' => ['nullable', 'date', 'required_if:status,paid'],
            'period_start' => ['nullable', 'date'],
            'period_end' => $periodEnd,
            'notes' => ['nullable', 'string', 'max:5000'],
            'documents' => ['nullable', 'array', 'prohibits:user_id'],
            'documents.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'remove_document_ids' => ['nullable', 'prohibits:user_id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'guest_gstin.required' => 'GSTIN is required when Apply GST is enabled.',
            'guest_gstin.regex' => 'GSTIN must be 15 characters.',
        ];
    }
}
