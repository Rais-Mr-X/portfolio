<?php

namespace Database\Factories;

use App\Enums\NatureProjet;
use App\Enums\StatutProjet;
use App\Models\Projet;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Projet>
 */
class ProjetFactory extends Factory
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
            'titre' => $titre,
            'slug' => Str::slug($titre),
            'nature' => NatureProjet::Personnel,
            'statut' => StatutProjet::EnDeveloppement,
            'annee' => 2026,
            'extrait' => fake()->sentence(12),
            'probleme' => fake()->paragraph(),
            'solution' => fake()->paragraph(),
            'fonctionnalites' => ['Gestion des utilisateurs', 'Tableau de bord'],
            'technologies' => ['PHP', 'MySQL'],
            'mis_en_avant' => false,
            'publie' => true,
            'ordre' => 0,
        ];
    }

    /**
     * Projet enregistré mais non visible sur le site public.
     */
    public function brouillon(): static
    {
        return $this->state(fn (array $attributs): array => ['publie' => false]);
    }
}
