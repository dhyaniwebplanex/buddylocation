<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateComplimentarySettingsRequest extends FormRequest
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
        return [
            'minutes' => ['sometimes', 'integer', 'min:15', 'max:480'],
            'hours' => ['sometimes', 'numeric', 'min:0.25', 'max:8'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if (! $this->filled('minutes') && ! $this->filled('hours')) {
                $validator->errors()->add('minutes', 'Provide minutes or hours.');
            }

            if ($this->filled('hours')) {
                $hours = (float) $this->input('hours');
                // Must align to 0.25h steps (15 minutes).
                $quarters = round($hours * 4);
                if (abs($hours * 4 - $quarters) > 0.0001) {
                    $validator->errors()->add('hours', 'Hours must be in 0.25 increments.');
                }
            }

            if ($this->filled('minutes')) {
                $minutes = (int) $this->input('minutes');
                if ($minutes % 15 !== 0) {
                    $validator->errors()->add('minutes', 'Minutes must be in 15-minute increments.');
                }
            }
        });
    }

    /**
     * Resolve minutes from minutes or hours input.
     */
    public function resolvedMinutes(): int
    {
        if ($this->filled('minutes')) {
            return (int) $this->input('minutes');
        }

        return (int) round(((float) $this->input('hours')) * 60);
    }
}
