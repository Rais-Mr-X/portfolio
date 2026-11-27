<?php

namespace App\Models;

use App\Enums\TypeEtapeParcours;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Étape de la frise du parcours : formation, expérience, stage, mission de terrain…
 */
class Experience extends Model
{
    use HasFactory;

    protected $fillable = ['type', 'poste', 'organisation', 'lieu', 'description', 'lecon', 'date_debut', 'date_fin', 'en_cours', 'publie', 'ordre'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => TypeEtapeParcours::class,
            'date_debut' => 'date',
            'date_fin' => 'date',
            'en_cours' => 'boolean',
            'publie' => 'boolean',
        ];
    }

    #[Scope]
    protected function publiees(Builder $requete): void
    {
        $requete->where('publie', true);
    }

    #[Scope]
    protected function chronologiques(Builder $requete): void
    {
        $requete->orderByDesc('en_cours')->orderByDesc('date_debut')->orderBy('ordre');
    }

    /**
     * Période lisible, par exemple « 2024 — 2025 » ou « 2026 — aujourd’hui ».
     */
    public function periode(): string
    {
        $debut = $this->date_debut->format('Y');

        if ($this->en_cours) {
            return $debut.' — aujourd’hui';
        }

        $fin = $this->date_fin?->format('Y');

        return $fin && $fin !== $debut ? $debut.' — '.$fin : $debut;
    }
}
