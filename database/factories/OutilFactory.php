<?php

namespace Database\Factories;

use App\Models\Outil;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Outil>
 */
class OutilFactory extends Factory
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
            'categorie' => 'Développement',
            'usage' => fake()->sentence(6),
            'actif' => true,
            'ordre' => 0,
        ];
    }
}
