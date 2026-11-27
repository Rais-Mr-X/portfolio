<?php

namespace App\Models;

use App\Enums\EvenementConnexion;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Trace d'un événement de sécurité (connexion, code, robot bloqué…).
 */
class JournalConnexion extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'journal_connexions';

    protected $fillable = ['evenement', 'email', 'ip', 'agent'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['evenement' => EvenementConnexion::class];
    }

    public static function consigner(EvenementConnexion $evenement, Request $requete, ?string $email = null): self
    {
        return static::query()->create([
            'evenement' => $evenement,
            'email' => $email ? Str::limit($email, 250, '') : null,
            'ip' => (string) $requete->ip(),
            'agent' => Str::limit((string) $requete->userAgent(), 490, ''),
        ]);
    }
}
