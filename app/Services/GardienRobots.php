<?php

namespace App\Services;

use App\Enums\EvenementConnexion;
use App\Models\IpBloquee;
use App\Models\JournalConnexion;
use App\Notifications\AlerteSecurite;
use App\Support\PresencePublique;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

/**
 * Détecte et bannit temporairement les robots malveillants.
 */
class GardienRobots
{
    public function agentEstInterdit(Request $requete): bool
    {
        $agent = Str::lower((string) $requete->userAgent());

        return $agent !== '' && Str::contains($agent, config('portfolio.securite.agents_interdits', []));
    }

    public function bannir(Request $requete, string $motif): void
    {
        $ip = (string) $requete->ip();

        IpBloquee::query()->updateOrCreate(['ip' => $ip], [
            'motif' => $motif,
            'chemin' => Str::limit('/'.ltrim($requete->path(), '/'), 490, ''),
            'agent' => Str::limit((string) $requete->userAgent(), 490, ''),
            'bloquee_jusqua' => now()->addHours(config('portfolio.securite.duree_blocage_heures', 24)),
        ]);

        $entree = JournalConnexion::consigner(EvenementConnexion::RobotBloque, $requete);

        // Une alerte au plus par heure pour les robots : un scanner peut changer d'adresse très souvent.
        if (Cache::add('securite.alerte-robot', true, now()->addHour())) {
            rescue(fn () => Notification::route('mail', PresencePublique::donnees()['profil']->adresseSecurite())->notify(new AlerteSecurite($entree)));
        }
    }
}
