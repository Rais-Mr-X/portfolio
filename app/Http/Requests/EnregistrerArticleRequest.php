<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnregistrerArticleRequest extends FormRequest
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
            'titre' => ['required', 'string', 'max:180'],
            'slug' => ['required', 'alpha_dash', 'max:190', Rule::unique('articles', 'slug')->ignore($this->route('article'))],
            'categorie' => ['required', 'string', 'max:80'],
            'extrait' => ['required', 'string', 'max:400'],
            'contenu' => ['required', 'string', 'max:100000'],
            'couverture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'publie' => ['boolean'],
            'publie_le' => ['nullable', 'date'],
        ];
    }
}
