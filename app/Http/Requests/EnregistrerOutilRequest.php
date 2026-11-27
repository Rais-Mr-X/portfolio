<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EnregistrerOutilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->est_administrateur ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:80'],
            'categorie' => ['required', 'string', 'max:80'],
            'usage' => ['nullable', 'string', 'max:255'],
            'lien' => ['nullable', 'url', 'max:255'],
            'actif' => ['boolean'],
            'ordre' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
