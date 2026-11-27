<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EnregistrerProfilRequest extends FormRequest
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
            'nom_complet' => ['required', 'string', 'max:120'],
            'titre_professionnel' => ['required', 'string', 'max:150'],
            'signature' => ['nullable', 'string', 'max:150'],
            'accroche' => ['nullable', 'string', 'max:200'],
            'sous_accroche' => ['nullable', 'string', 'max:600'],
            'biographie_courte' => ['required', 'string', 'max:400'],
            'biographie_complete' => ['required', 'string', 'max:8000'],
            'email' => ['required', 'email', 'max:160'],
            'email_securite' => ['nullable', 'email', 'max:160'],
            'whatsapp' => ['nullable', 'regex:/^[0-9]{8,15}$/'],
            'ville' => ['nullable', 'string', 'max:100'],
            'disponibilite' => ['nullable', 'string', 'max:150'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }
}
