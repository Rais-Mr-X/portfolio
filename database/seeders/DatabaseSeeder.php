<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Crée le compte administrateur puis le contenu de départ du portfolio.
     *
     * Le mot de passe vient de PORTFOLIO_ADMIN_MOT_DE_PASSE ; à défaut, un mot de passe
     * aléatoire est généré et affiché une seule fois dans la console.
     */
    public function run(): void
    {
        $email = config('portfolio.administrateur.email') ?: config('portfolio.email');
        $administrateur = User::query()->firstWhere('email', $email);

        if (! $administrateur) {
            $motDePasseConfigure = config('portfolio.administrateur.mot_de_passe');
            $motDePasse = $motDePasseConfigure ?: Str::password(16, symbols: false);

            User::query()->create([
                'name' => 'Israël Mukadi',
                'email' => $email,
                'password' => $motDePasse,
                'est_administrateur' => true,
            ]);

            if (! $motDePasseConfigure) {
                $this->command?->warn("Compte administrateur créé : {$email} / {$motDePasse} (à changer dès la première connexion).");
            }
        }

        $this->call(PortfolioSeeder::class);
    }
}
