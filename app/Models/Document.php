<?php

namespace App\Models;

use App\Enums\TypeDocument;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Number;

/**
 * Document téléchargeable : portfolio PDF, rapport d'activité annuel, présentation…
 */
class Document extends Model
{
    use HasFactory;

    protected $fillable = ['type', 'titre', 'slug', 'description', 'annee', 'fichier', 'couverture', 'taille_octets', 'publie', 'ordre'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['type' => TypeDocument::class, 'publie' => 'boolean'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    #[Scope]
    protected function publies(Builder $requete): void
    {
        $requete->where('publie', true)->orderByDesc('annee')->orderBy('ordre');
    }

    protected function urlCouverture(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->couverture ? asset('storage/'.$this->couverture) : null);
    }

    protected function tailleLisible(): Attribute
    {
        return Attribute::get(fn (): string => Number::fileSize($this->taille_octets, precision: 1));
    }

    public function extension(): string
    {
        return mb_strtoupper(pathinfo($this->fichier, PATHINFO_EXTENSION));
    }
}
