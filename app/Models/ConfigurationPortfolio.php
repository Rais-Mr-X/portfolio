<?php

namespace App\Models;

use App\Support\PresencePublique;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Profil public unique du propriétaire du portfolio.
 */
class ConfigurationPortfolio extends Model
{
    use HasFactory;

    protected $table = 'configuration_portfolios';

    protected $fillable = [
        'nom_complet', 'titre_professionnel', 'signature', 'accroche', 'sous_accroche', 'photo', 'biographie_courte', 'biographie_complete',
        'email', 'email_securite', 'whatsapp', 'ville', 'disponibilite', 'cv',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => PresencePublique::oublier());
        static::deleted(fn () => PresencePublique::oublier());
    }

    /**
     * Adresse qui reçoit les alertes de sécurité et les codes de connexion.
     */
    public function adresseSecurite(): string
    {
        return $this->email_securite ?: $this->email;
    }

    /**
     * URL de la photo de profil : fichier téléversé ou portrait fourni avec le site.
     */
    public function urlPhoto(): string
    {
        return match (true) {
            ! $this->photo => asset('images/portfolio/portrait-studio.webp'),
            str_starts_with($this->photo, 'images/') => asset($this->photo),
            default => asset('storage/'.$this->photo),
        };
    }

    /**
     * Lien WhatsApp « click to chat » avec un message prérempli.
     */
    public function lienWhatsapp(string $message = 'Bonjour Israël, je souhaite échanger à propos d’un projet.'): ?string
    {
        return $this->whatsapp ? 'https://wa.me/'.$this->whatsapp.'?text='.rawurlencode($message) : null;
    }
}
