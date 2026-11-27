<?php

namespace App\Http\Requests;

use App\Enums\TypeDocument;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnregistrerDocumentRequest extends FormRequest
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
        $document = $this->route('document');

        return [
            'type' => ['required', Rule::enum(TypeDocument::class)],
            'titre' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'alpha_dash', 'max:170', Rule::unique('documents', 'slug')->ignore($document)],
            'description' => ['nullable', 'string', 'max:2000'],
            'annee' => ['nullable', 'integer', 'between:2000,2100'],
            'fichier' => [$document ? 'nullable' : 'required', 'file', 'mimes:pdf,docx,pptx,xlsx', 'max:25600'],
            'couverture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'publie' => ['boolean'],
            'ordre' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
