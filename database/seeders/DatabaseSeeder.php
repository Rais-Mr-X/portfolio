<?php

namespace Database\Seeders;

use App\Models\Certification;
use App\Models\Competence;
use App\Models\ConfigurationPortfolio;
use App\Models\Experience;
use App\Models\Projet;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(['email' => 'admin@israelmukadi.dev'], ['name' => 'Israël Mukadi', 'password' => Hash::make('ChangezCeMotDePasse!2026'), 'est_administrateur' => true]);
        ConfigurationPortfolio::query()->firstOrCreate(['email' => 'contact@israelmukadi.dev'], ['nom_complet' => 'Israël Mukadi', 'titre_professionnel' => 'Développeur web & créateur de solutions numériques', 'biographie_courte' => 'Je conçois des expériences digitales fiables et centrées sur les personnes.', 'biographie_complete' => 'Mon parcours relie technologie, créativité et impact. J’accompagne les organisations qui souhaitent transformer leurs idées en produits numériques durables.', 'ville' => 'Kinshasa, RDC', 'statistiques' => [['valeur' => '3+', 'libelle' => 'ans de pratique'], ['valeur' => '12', 'libelle' => 'projets livrés'], ['valeur' => '8', 'libelle' => 'technologies'], ['valeur' => '100%', 'libelle' => 'engagement']]]);
        Competence::query()->firstOrCreate(['nom' => 'Laravel'], ['categorie' => 'Back-end', 'niveau' => 85, 'ordre' => 1]);
        Competence::query()->firstOrCreate(['nom' => 'Tailwind CSS'], ['categorie' => 'Front-end', 'niveau' => 88, 'ordre' => 2]);
        Projet::query()->firstOrCreate(['slug' => 'plateforme-immobiliere'], ['titre' => 'Plateforme immobilière', 'extrait' => 'Une expérience de recherche immobilière fluide.', 'description' => 'Conception et développement d’une plateforme de gestion et de découverte de biens immobiliers.', 'technologies' => ['Laravel', 'MySQL', 'Tailwind CSS'], 'mis_en_avant' => true, 'publie' => true, 'ordre' => 1]);
        Experience::query()->firstOrCreate(['poste' => 'Développeur web'], ['organisation' => 'Freelance', 'description' => 'Conception de solutions web modernes pour des projets variés.', 'date_debut' => '2023-01-01', 'en_cours' => true]);
        Certification::query()->firstOrCreate(['titre' => 'Développement web moderne'], ['organisme' => 'Formation professionnelle', 'date_obtention' => '2024-06-01']);
    }
}
