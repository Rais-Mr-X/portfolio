<?php

namespace App\Http\Requests;

use App\Models\ReseauSocial;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnregistrerReseauSocialRequest extends FormRequest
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
            'nom' => ['required', 'string', 'max:60'],
            'url' => ['required', 'url', 'max:255'],
            'icone' => ['required', Rule::in(array_keys(ReseauSocial::ICONES))],
            'principal' => ['boolean'],
            'actif' => ['boolean'],
            'ordre' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
