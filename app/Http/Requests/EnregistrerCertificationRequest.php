<?php

namespace App\Http\Requests;

use App\Enums\TypeDistinction;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnregistrerCertificationRequest extends FormRequest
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
            'type' => ['required', Rule::enum(TypeDistinction::class)],
            'titre' => ['required', 'string', 'max:150'],
            'organisme' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'date_obtention' => ['nullable', 'date'],
            'en_cours' => ['boolean'],
            'lien_preuve' => ['nullable', 'url', 'max:255'],
            'publie' => ['boolean'],
            'ordre' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
