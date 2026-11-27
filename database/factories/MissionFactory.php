<?php

namespace Database\Factories;

use App\Enums\StatutMission;
use App\Models\ContactCrm;
use App\Models\Mission;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Mission>
 */
class MissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'contact_crm_id' => ContactCrm::factory(),
            'titre' => fake()->sentence(4),
            'domaine' => 'Développement & digitalisation',
            'statut' => StatutMission::EnCours,
            'montant' => 600,
            'devise' => 'USD',
            'montant_encaisse' => 300,
            'echeance' => now()->addMonth(),
        ];
    }
}
