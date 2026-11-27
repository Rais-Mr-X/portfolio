<?php

namespace App\Http\Requests;

use App\Enums\TypeNoteCrm;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnregistrerNoteCrmRequest extends FormRequest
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
            'type' => ['required', Rule::enum(TypeNoteCrm::class)],
            'contenu' => ['required', 'string', 'max:5000'],
            'date_echange' => ['nullable', 'date'],
        ];
    }
}
