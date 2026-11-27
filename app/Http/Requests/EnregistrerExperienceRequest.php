<?php

namespace App\Http\Requests;

use App\Enums\TypeEtapeParcours;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnregistrerExperienceRequest extends FormRequest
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
            'type' => ['required', Rule::enum(TypeEtapeParcours::class)],
            'poste' => ['required', 'string', 'max:150'],
            'organisation' => ['required', 'string', 'max:150'],
            'lieu' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:3000'],
            'lecon' => ['nullable', 'string', 'max:2000'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
            'en_cours' => ['boolean'],
            'publie' => ['boolean'],
            'ordre' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
