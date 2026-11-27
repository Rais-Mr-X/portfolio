<?php

namespace Database\Factories;

use App\Enums\TypeNoteCrm;
use App\Models\Mission;
use App\Models\NoteCrm;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<NoteCrm>
 */
class NoteCrmFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'mission_id' => Mission::factory(),
            'type' => TypeNoteCrm::Appel,
            'contenu' => fake()->sentence(10),
            'date_echange' => now(),
        ];
    }
}
