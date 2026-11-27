<?php

namespace App\Models;

use App\Enums\NatureProjet;
use App\Enums\StatutProjet;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * Projet présenté comme une étude de cas : problème, solution, rôle, enseignements.
 */
class Projet extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre', 'slug', 'nature', 'statut', 'annee', 'extrait', 'contexte', 'probleme', 'solution',
        'fonctionnalites', 'role', 'enseignements', 'impact', 'image', 'lien_projet', 'lien_depot',
        'technologies', 'mis_en_avant', 'publie', 'ordre',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nature' => NatureProjet::class,
            'statut' => StatutProjet::class,
            'fonctionnalites' => 'array',
            'technologies' => 'array',
            'mis_en_avant' => 'boolean',
            'publie' => 'boolean',
        ];
    }

    #[Scope]
    protected function publies(Builder $requete): void
    {
        $requete->where('publie', true);
    }

    #[Scope]
    protected function ordonnes(Builder $requete): void
    {
        $requete->orderByDesc('mis_en_avant')->orderBy('ordre')->orderByDesc('annee');
    }

    /**
     * Photos supplémentaires de l'étude de cas (captures, démonstrations…).
     *
     * @return HasMany<ImageProjet, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(ImageProjet::class)->orderBy('ordre');
    }

    /**
     * URL publique de l'image : fichier téléversé (stockage public) ou image fournie avec le site.
     */
    protected function urlImage(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (! $this->image) {
                return null;
            }

            return Str::startsWith($this->image, 'images/') ? asset($this->image) : asset('storage/'.$this->image);
        });
    }
}
