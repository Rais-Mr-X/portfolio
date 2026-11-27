<?php

namespace Database\Factories;

use App\Enums\GroupeElementPage;
use App\Models\ElementPage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ElementPage>
 */
class ElementPageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'groupe' => GroupeElementPage::Symptome,
            'titre' => fake()->sentence(6),
            'texte' => fake()->sentence(12),
            'actif' => true,
            'ordre' => 0,
        ];
    }
}
