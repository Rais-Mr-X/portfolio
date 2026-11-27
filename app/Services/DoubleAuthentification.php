<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\CodeConnexion;
use App\Support\PresencePublique;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

/**
 * Second facteur par e-mail : un code à 6 chiffres, haché en session, valable quelques minutes
 * et limité à quelques essais. La session n'est ouverte qu'après la vérification du code.
 */
class DoubleAuthentification
{
    private const CLE_SESSION = 'double_authentification';

    public const MINUTES_DE_VALIDITE = 10;

    public const ESSAIS_MAXIMUM = 5;

    public function envoyerCode(User $utilisateur, Request $requete): void
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $requete->session()->put(self::CLE_SESSION, [
            'utilisateur' => $utilisateur->getKey(),
            'code' => Hash::make($code),
            'expire_le' => now()->addMinutes(self::MINUTES_DE_VALIDITE)->getTimestamp(),
            'essais' => 0,
            // En local uniquement : le code est aussi affiché à l'écran (jamais en production).
            'code_local' => app()->isLocal() ? $code : null,
        ]);

        Notification::route('mail', PresencePublique::donnees()['profil']->adresseSecurite())
            ->notify(new CodeConnexion($code, (string) $requete->ip(), self::MINUTES_DE_VALIDITE));
    }

    public function estEnAttente(Request $requete): bool
    {
        return $requete->session()->has(self::CLE_SESSION);
    }

    /**
     * Vérifie le code : renvoie l'utilisateur en cas de succès, null sinon.
     * Le défi est détruit après succès, expiration ou trop d'essais.
     */
    public function verifier(string $code, Request $requete): ?User
    {
        $defi = $requete->session()->get(self::CLE_SESSION);

        if (! $defi || $defi['expire_le'] < now()->getTimestamp() || $defi['essais'] >= self::ESSAIS_MAXIMUM) {
            $this->abandonner($requete);

            return null;
        }

        if (! Hash::check($code, $defi['code'])) {
            $requete->session()->put(self::CLE_SESSION.'.essais', $defi['essais'] + 1);

            return null;
        }

        $this->abandonner($requete);

        return User::query()->where('est_administrateur', true)->find($defi['utilisateur']);
    }

    public function essaisRestants(Request $requete): int
    {
        return max(0, self::ESSAIS_MAXIMUM - (int) $requete->session()->get(self::CLE_SESSION.'.essais', 0));
    }

    /**
     * Code en clair, disponible seulement en environnement local pour faciliter le développement.
     */
    public function codeLocal(Request $requete): ?string
    {
        return app()->isLocal() ? $requete->session()->get(self::CLE_SESSION.'.code_local') : null;
    }

    public function abandonner(Request $requete): void
    {
        $requete->session()->forget(self::CLE_SESSION);
    }
}
