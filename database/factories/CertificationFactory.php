<?php

namespace Database\Factories;

use App\Enums\TypeDistinction;
use App\Models\Certification;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Certification>
 */
class CertificationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => TypeDistinction::Formation,
            'titre' => fake()->sentence(4),
            'organisme' => fake()->company(),
            'date_obtention' => '2026-01-01',
            'en_cours' => false,
            'publie' => true,
            'ordre' => 0,
        ];
    }

    /**
     * Élément masqué sur le site public.
     */
    public function masquee(): static
    {
        return $this->state(fn (array $attributs): array => ['publie' => false]);
    }
}
