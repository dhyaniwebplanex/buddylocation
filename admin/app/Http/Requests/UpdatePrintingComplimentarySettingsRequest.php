<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePrintingComplimentarySettingsRequest extends FormRequest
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
            'pages' => ['required', 'integer', 'min:0', 'max:500'],
        ];
    }

    public function resolvedPages(): int
    {
        return (int) $this->input('pages');
    }
}
