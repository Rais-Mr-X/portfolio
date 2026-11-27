<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titre = fake()->unique()->sentence(5);

        return [
            'titre' => $titre,
            'slug' => Str::slug($titre),
            'categorie' => 'Digitalisation',
            'extrait' => fake()->sentence(15),
            'contenu' => '## Le problème

'.fake()->paragraph().'

## La solution

'.fake()->paragraph(),
            'publie' => true,
            'publie_le' => now()->subDay(),
        ];
    }
}
