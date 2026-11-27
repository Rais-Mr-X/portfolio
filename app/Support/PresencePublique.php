<?php

namespace App\Support;

use App\Models\ConfigurationPortfolio;
use App\Models\ReseauSocial;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Informations publiques partagées par toutes les pages (profil, réseaux sociaux).
 *
 * Lues en base et mises en cache ; le cache est vidé dès qu'un profil ou un réseau change.
 * Sans profil en base, on retombe sur config/portfolio.php pour que le site reste affichable.
 */
class PresencePublique
{
    private const CLE_CACHE = 'portfolio.presence-publique';

    /**
     * @return array{profil: ConfigurationPortfolio, reseaux: Collection<int, ReseauSocial>}
     */
    public static function donnees(): array
    {
        // Seuls des tableaux sont mis en cache : le cache ne désérialise jamais d'objets.
        $brut = Cache::rememberForever(self::CLE_CACHE, fn (): array => [
            'profil' => ConfigurationPortfolio::query()->first()?->getAttributes(),
            'reseaux' => ReseauSocial::query()->where('actif', true)->orderBy('ordre')->get()->map->getAttributes()->all(),
        ]);

        return [
            'profil' => $brut['profil'] ? (new ConfigurationPortfolio)->newFromBuilder($brut['profil']) : self::profilParDefaut(),
            'reseaux' => ReseauSocial::hydrate($brut['reseaux']),
        ];
    }

    public static function oublier(): void
    {
        Cache::forget(self::CLE_CACHE);
    }

    private static function profilParDefaut(): ConfigurationPortfolio
    {
        return new ConfigurationPortfolio([
            'nom_complet' => config('portfolio.nom'),
            'titre_professionnel' => config('portfolio.titre'),
            'signature' => config('portfolio.signature'),
            'biographie_courte' => '',
            'biographie_complete' => '',
            'email' => config('portfolio.email'),
            'whatsapp' => config('portfolio.whatsapp'),
            'ville' => config('portfolio.ville'),
        ]);
    }
}
