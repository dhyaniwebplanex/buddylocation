<?php

namespace App\Http\Requests;

use App\Models\Transaction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateTransactionRequest extends FormRequest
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
                'sometimes',
                'nullable',
                'integer',
                'prohibits:guest_name',
                Rule::exists('users', 'id')->whereNull('deleted_at'),
            ],
            'guest_name' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
                'prohibits:user_id',
            ],
            'guest_gstin' => ['sometimes', 'nullable', 'string', 'max:15', 'regex:/^[0-9A-Z]{15}$/i'],
            'guest_address' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'guest_desk_count' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:20'],
            'type' => ['sometimes', 'required', Rule::in([Transaction::TYPE_DEPOSIT, Transaction::TYPE_RENT])],
            'gst_enabled' => ['sometimes', 'boolean'],
            'amount' => ['sometimes', 'required', 'numeric', 'min:0'],
            'status' => ['sometimes', 'required', Rule::in([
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
            'guest_gstin.regex' => 'GSTIN must be 15 characters.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $hasUserKey = $this->exists('user_id');
            $hasGuestKey = $this->exists('guest_name');

            if ($hasUserKey || $hasGuestKey) {
                $userId = $this->input('user_id');
                $guestName = $this->input('guest_name');

                if ($hasUserKey && $hasGuestKey) {
                    if ($userId !== null && $guestName !== null) {
                        $validator->errors()->add('user_id', 'Provide either a member or a guest name, not both.');
                        $validator->errors()->add('guest_name', 'Provide either a member or a guest name, not both.');
                    }
                    if ($userId === null && $guestName === null) {
                        $validator->errors()->add('user_id', 'A member or guest name is required.');
                        $validator->errors()->add('guest_name', 'A member or guest name is required.');
                    }
                }
            }

            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            /** @var Transaction|null $transaction */
            $transaction = $this->route('transaction');
            if (! $transaction instanceof Transaction) {
                return;
            }

            $type = $this->input('type', $transaction->type);
            $gstEnabled = $this->exists('gst_enabled')
                ? $this->boolean('gst_enabled')
                : (bool) $transaction->gst_enabled;

            $effectiveUserId = $hasUserKey
                ? $this->input('user_id')
                : $transaction->user_id;

            if ($hasGuestKey && $this->input('guest_name') !== null) {
                $effectiveUserId = null;
            }

            $invoiceable = in_array($type, [Transaction::TYPE_RENT, Transaction::TYPE_DEPOSIT], true);
            if (! $gstEnabled || ! $invoiceable || $effectiveUserId !== null) {
                return;
            }

            $guestGstin = $this->exists('guest_gstin')
                ? $this->input('guest_gstin')
                : $transaction->guest_gstin;

            if ($guestGstin === null || $guestGstin === '') {
                $validator->errors()->add('guest_gstin', 'GSTIN is required when Apply GST is enabled.');
            }
        });
    }
}
