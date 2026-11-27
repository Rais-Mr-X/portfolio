<?php

namespace Database\Factories;

use App\Enums\TypeEtapeParcours;
use App\Models\Experience;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Experience>
 */
class ExperienceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => TypeEtapeParcours::Experience,
            'poste' => fake()->jobTitle(),
            'organisation' => fake()->company(),
            'description' => fake()->sentence(15),
            'date_debut' => '2024-01-01',
            'date_fin' => '2025-01-01',
            'en_cours' => false,
            'publie' => true,
            'ordre' => 0,
        ];
    }

    /**
     * Étape masquée sur le site public (information à confirmer).
     */
    public function masquee(): static
    {
        return $this->state(fn (array $attributs): array => ['publie' => false]);
    }
}
