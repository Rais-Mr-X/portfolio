<?php

namespace Database\Factories;

use App\Enums\NiveauCompetence;
use App\Models\Competence;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Competence>
 */
class CompetenceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => fake()->unique()->word(),
            'categorie' => 'Back-end',
            'niveau' => NiveauCompetence::Pratique,
            'ordre' => 0,
            'active' => true,
        ];
    }
}
