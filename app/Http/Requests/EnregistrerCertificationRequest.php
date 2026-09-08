<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EnregistrerCertificationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->est_administrateur ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return ['titre' => ['required', 'string', 'max:150'], 'organisme' => ['required', 'string', 'max:150'], 'date_obtention' => ['nullable', 'date'], 'lien_preuve' => ['nullable', 'url'], 'ordre' => ['nullable', 'integer', 'min:0']];
    }
}
