<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Outil de la « boîte à outils » : logiciel ou service réellement utilisé.
 */
class Outil extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'categorie', 'usage', 'lien', 'actif', 'ordre'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['actif' => 'boolean'];
    }

    #[Scope]
    protected function actifs(Builder $requete): void
    {
        $requete->where('actif', true)->orderBy('categorie')->orderBy('ordre');
    }
}
