<?php

namespace Database\Factories;

use App\Models\ConfigurationPortfolio;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ConfigurationPortfolio>
 */
class ConfigurationPortfolioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom_complet' => 'Israël Mukadi',
            'titre_professionnel' => 'Développeur de solutions numériques',
            'signature' => 'Diagnostiquer. Concevoir. Développer.',
            'biographie_courte' => fake()->sentence(15),
            'biographie_complete' => fake()->paragraphs(2, true),
            'email' => fake()->safeEmail(),
            'whatsapp' => '243900000000',
            'ville' => 'Kinshasa, RDC',
        ];
    }
}
