<?php

namespace App\Console\Commands;

use App\Models\ConfigurationPortfolio;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

/**
 * Reprise de contrôle de l'administration depuis le serveur (accès SSH requis) :
 * nouveau mot de passe et, au besoin, nouvelle adresse de sécurité pour les codes.
 */
class AccesSecours extends Command
{
    protected $signature = 'portfolio:acces-secours';

    protected $description = 'Redéfinit le mot de passe administrateur et l’e-mail de sécurité (codes de connexion)';

    public function handle(): int
    {
        $administrateurs = User::query()->where('est_administrateur', true)->pluck('email')->all();

        if ($administrateurs === []) {
            $this->error('Aucun compte administrateur. Lancez d’abord : php artisan db:seed --force');

            return self::FAILURE;
        }

        $email = $this->choice('Compte administrateur', $administrateurs, 0);
        $motDePasse = $this->secret('Nouveau mot de passe (12 caractères minimum, lettres et chiffres)');

        $validation = Validator::make(['password' => $motDePasse], ['password' => ['required', Password::min(12)->letters()->numbers()]]);

        if ($validation->fails()) {
            $this->error($validation->errors()->first('password'));

            return self::FAILURE;
        }

        User::query()->where('email', $email)->sole()->update(['password' => $motDePasse]);
        $this->info('Mot de passe modifié.');

        $profil = ConfigurationPortfolio::query()->first();
        $adresseActuelle = $profil?->adresseSecurite() ?? '(aucune)';
        $nouvelleAdresse = $this->ask('E-mail de sécurité qui recevra les codes (Entrée pour garder « '.$adresseActuelle.' »)');

        if ($profil && $nouvelleAdresse) {
            if (! filter_var($nouvelleAdresse, FILTER_VALIDATE_EMAIL)) {
                $this->error('Adresse invalide : e-mail de sécurité inchangé.');

                return self::FAILURE;
            }

            $profil->update(['email_securite' => $nouvelleAdresse]);
            $this->info('E-mail de sécurité : '.$nouvelleAdresse);
        }

        return self::SUCCESS;
    }
}
