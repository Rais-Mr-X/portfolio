<?php

namespace App\Models;

use App\Enums\NiveauCompetence;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competence extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'categorie', 'niveau', 'contexte', 'ordre', 'active'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['niveau' => NiveauCompetence::class, 'active' => 'boolean'];
    }

    #[Scope]
    protected function actives(Builder $requete): void
    {
        $requete->where('active', true);
    }
}
