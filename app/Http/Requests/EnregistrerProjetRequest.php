<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EnregistrerProjetRequest extends FormRequest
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
        return ['titre' => ['required', 'string', 'max:150'], 'slug' => ['required', 'string', 'max:160', 'unique:projets,slug,'.($this->route('projet')?->id ?? '')], 'extrait' => ['required', 'string', 'max:500'], 'description' => ['required', 'string'], 'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], 'lien_projet' => ['nullable', 'url'], 'lien_depot' => ['nullable', 'url'], 'technologies' => ['nullable', 'string'], 'mis_en_avant' => ['nullable', 'boolean'], 'publie' => ['nullable', 'boolean'], 'ordre' => ['nullable', 'integer', 'min:0']];
    }
}
