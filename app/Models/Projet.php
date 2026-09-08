<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Projet extends Model
{
    use HasFactory;

    protected $fillable = ['titre', 'slug', 'extrait', 'description', 'image', 'lien_projet', 'lien_depot', 'technologies', 'mis_en_avant', 'publie', 'ordre'];

    protected function casts(): array
    {
        return ['technologies' => 'array', 'mis_en_avant' => 'boolean', 'publie' => 'boolean'];
    }

    public function scopePublies(Builder $requete): Builder
    {
        return $requete->where('publie', true);
    }

    public function competences(): BelongsToMany
    {
        return $this->belongsToMany(Competence::class);
    }
}
