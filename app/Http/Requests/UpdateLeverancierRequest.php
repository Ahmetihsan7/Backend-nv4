<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLeverancierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'Naam' => ['required', 'string', 'max:100'],
            'ContactPersoon' => ['required', 'string', 'max:100'],
            'LeverancierNummer' => ['required', 'string', 'max:20'],
            'Mobiel' => ['required', 'string', 'max:20'],
            'Straatnaam' => ['nullable', 'string', 'max:100'],
            'Huisnummer' => ['nullable', 'string', 'max:20'],
            'Postcode' => ['nullable', 'string', 'max:10'],
            'Stad' => ['nullable', 'string', 'max:100'],
        ];
    }
}
