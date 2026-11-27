<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnregistrerServiceRequest extends FormRequest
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
            'domaine' => ['required', 'string', 'max:100'],
            'titre' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'alpha_dash', 'max:160', Rule::unique('services', 'slug')->ignore($this->route('service'))],
            'resume' => ['required', 'string', 'max:1000'],
            'exemples' => ['nullable', 'string', 'max:2000'],
            'tarif_indicatif' => ['nullable', 'string', 'max:60'],
            'formules' => ['nullable', 'string', 'max:3000'],
            'actif' => ['boolean'],
            'ordre' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
