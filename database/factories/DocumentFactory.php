<?php

namespace Database\Factories;

use App\Enums\TypeDocument;
use App\Models\Document;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Document>
 */
class DocumentFactory extends Factory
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
            'type' => TypeDocument::RapportActivite,
            'titre' => $titre,
            'slug' => Str::slug($titre),
            'annee' => 2026,
            'fichier' => 'documents/exemple.pdf',
            'taille_octets' => 120000,
            'publie' => true,
            'ordre' => 0,
        ];
    }
}
