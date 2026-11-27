<?php

namespace App\Models;

use App\Enums\TypeDistinction;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Certification, formation courte, hackathon, événement ou distinction.
 */
class Certification extends Model
{
    use HasFactory;

    protected $fillable = ['type', 'titre', 'organisme', 'description', 'date_obtention', 'en_cours', 'lien_preuve', 'publie', 'ordre'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => TypeDistinction::class,
            'date_obtention' => 'date',
            'en_cours' => 'boolean',
            'publie' => 'boolean',
        ];
    }

    #[Scope]
    protected function publiees(Builder $requete): void
    {
        $requete->where('publie', true);
    }
}
