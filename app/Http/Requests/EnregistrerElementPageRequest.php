<?php

namespace App\Http\Requests;

use App\Enums\GroupeElementPage;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnregistrerElementPageRequest extends FormRequest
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
            'groupe' => ['required', Rule::enum(GroupeElementPage::class)],
            'titre' => ['required', 'string', 'max:255'],
            'texte' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'actif' => ['boolean'],
            'ordre' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
