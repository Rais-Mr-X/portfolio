<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titre = fake()->unique()->sentence(3);

        return [
            'domaine' => 'Développement & digitalisation',
            'titre' => $titre,
            'slug' => Str::slug($titre),
            'resume' => fake()->sentence(14),
            'exemples' => ['Gestion des inscriptions'],
            'actif' => true,
            'ordre' => 0,
        ];
    }
}
