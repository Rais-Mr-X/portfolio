<?php

namespace App\Http\Requests;

use App\Enums\StatutMission;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnregistrerMissionRequest extends FormRequest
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
            'contact_crm_id' => ['nullable', 'exists:contacts_crm,id'],
            'titre' => ['required', 'string', 'max:160'],
            'domaine' => ['nullable', 'string', 'max:80'],
            'statut' => ['required', Rule::enum(StatutMission::class)],
            'description' => ['nullable', 'string', 'max:5000'],
            'montant' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'devise' => ['required', Rule::in(['USD', 'CDF', 'EUR'])],
            'montant_encaisse' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'date_debut' => ['nullable', 'date'],
            'echeance' => ['nullable', 'date'],
        ];
    }
}
