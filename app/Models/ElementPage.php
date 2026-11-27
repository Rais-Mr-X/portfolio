<?php

namespace App\Models;

use App\Enums\GroupeElementPage;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Bloc éditorial d'une page (symptôme, étape de méthode, réflexion…), géré depuis l'administration.
 */
class ElementPage extends Model
{
    use HasFactory;

    protected $table = 'elements_page';

    protected $fillable = ['groupe', 'titre', 'texte', 'image', 'actif', 'ordre'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['groupe' => GroupeElementPage::class, 'actif' => 'boolean'];
    }

    #[Scope]
    protected function actifs(Builder $requete): void
    {
        $requete->where('actif', true)->orderBy('ordre');
    }

    /**
     * Éléments actifs d'un groupe, dans l'ordre d'affichage.
     *
     * @return Collection<int, self>
     */
    public static function duGroupe(GroupeElementPage $groupe): Collection
    {
        return static::query()->actifs()->where('groupe', $groupe)->get();
    }

    protected function urlImage(): Attribute
    {
        return Attribute::get(fn (): ?string => match (true) {
            ! $this->image => null,
            Str::startsWith($this->image, 'images/') => asset($this->image),
            default => asset('storage/'.$this->image),
        });
    }
}
