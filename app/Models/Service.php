<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Prestation proposée. Le « domaine » est libre pour accueillir de nouvelles activités
 * (photographie, communication digitale…) sans modifier le code.
 */
class Service extends Model
{
    use HasFactory;

    protected $fillable = ['domaine', 'titre', 'slug', 'resume', 'exemples', 'formules', 'tarif_indicatif', 'actif', 'ordre'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['exemples' => 'array', 'formules' => 'array', 'actif' => 'boolean'];
    }

    #[Scope]
    protected function actifs(Builder $requete): void
    {
        $requete->where('actif', true)->orderBy('ordre');
    }
}
