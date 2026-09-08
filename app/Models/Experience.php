<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use HasFactory;

    protected $fillable = ['poste', 'organisation', 'lieu', 'description', 'date_debut', 'date_fin', 'en_cours', 'ordre'];

    protected function casts(): array
    {
        return ['date_debut' => 'date', 'date_fin' => 'date', 'en_cours' => 'boolean'];
    }
}
