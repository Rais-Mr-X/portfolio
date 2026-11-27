<?php

namespace App\Models;

use App\Support\PresencePublique;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReseauSocial extends Model
{
    use HasFactory;

    /**
     * Icônes disponibles (clé du composant x-icone => libellé affiché dans l'administration).
     *
     * @var array<string, string>
     */
    public const ICONES = [
        'linkedin' => 'LinkedIn',
        'github' => 'GitHub',
        'whatsapp' => 'WhatsApp',
        'facebook' => 'Facebook',
        'instagram' => 'Instagram',
        'tiktok' => 'TikTok',
        'x' => 'X (Twitter)',
        'threads' => 'Threads',
        'mail' => 'E-mail',
        'code' => 'Plateforme de code / freelance',
        'externe' => 'Autre lien',
    ];

    protected $table = 'reseaux_sociaux';

    protected $fillable = ['nom', 'url', 'icone', 'principal', 'actif', 'ordre'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['principal' => 'boolean', 'actif' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::saved(fn () => PresencePublique::oublier());
        static::deleted(fn () => PresencePublique::oublier());
    }
}
