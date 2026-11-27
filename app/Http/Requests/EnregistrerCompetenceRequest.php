<?php

namespace App\Http\Requests;

use App\Enums\NiveauCompetence;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnregistrerCompetenceRequest extends FormRequest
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
            'nom' => ['required', 'string', 'max:100'],
            'categorie' => ['required', 'string', 'max:100'],
            'niveau' => ['required', Rule::enum(NiveauCompetence::class)],
            'contexte' => ['nullable', 'string', 'max:150'],
            'ordre' => ['nullable', 'integer', 'min:0'],
            'active' => ['boolean'],
        ];
    }
}
