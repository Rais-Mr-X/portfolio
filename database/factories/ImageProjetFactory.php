<?php

namespace Database\Factories;

use App\Models\ImageProjet;
use App\Models\Projet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ImageProjet>
 */
class ImageProjetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'projet_id' => Projet::factory(),
            'chemin' => 'images/portfolio/demonstration-inscription.webp',
            'legende' => fake()->sentence(4),
            'ordre' => 0,
        ];
    }
}
