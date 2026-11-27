<?php

namespace App\Http\Requests;

use App\Enums\NatureProjet;
use App\Enums\StatutProjet;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnregistrerProjetRequest extends FormRequest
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
            'titre' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'alpha_dash', 'max:160', Rule::unique('projets', 'slug')->ignore($this->route('projet'))],
            'nature' => ['required', Rule::enum(NatureProjet::class)],
            'statut' => ['required', Rule::enum(StatutProjet::class)],
            'annee' => ['nullable', 'integer', 'between:2000,2100'],
            'extrait' => ['required', 'string', 'max:500'],
            'contexte' => ['nullable', 'string', 'max:5000'],
            'probleme' => ['nullable', 'string', 'max:5000'],
            'solution' => ['nullable', 'string', 'max:5000'],
            'fonctionnalites' => ['nullable', 'string', 'max:5000'],
            'role' => ['nullable', 'string', 'max:2000'],
            'enseignements' => ['nullable', 'string', 'max:5000'],
            'impact' => ['nullable', 'string', 'max:5000'],
            'technologies' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'galerie' => ['nullable', 'array', 'max:12'],
            'galerie.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'legendes' => ['nullable', 'array'],
            'legendes.*' => ['nullable', 'string', 'max:160'],
            'lien_projet' => ['nullable', 'url', 'max:255'],
            'lien_depot' => ['nullable', 'url', 'max:255'],
            'mis_en_avant' => ['boolean'],
            'publie' => ['boolean'],
            'ordre' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
