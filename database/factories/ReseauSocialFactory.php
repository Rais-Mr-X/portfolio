<?php

namespace Database\Factories;

use App\Models\ReseauSocial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReseauSocial>
 */
class ReseauSocialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => 'GitHub',
            'url' => 'https://github.com/'.fake()->userName(),
            'icone' => 'github',
            'principal' => false,
            'actif' => true,
            'ordre' => 0,
        ];
    }
}
