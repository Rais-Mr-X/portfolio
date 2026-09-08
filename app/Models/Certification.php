<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    use HasFactory;

    protected $fillable = ['titre', 'organisme', 'date_obtention', 'lien_preuve', 'ordre'];

    protected function casts(): array
    {
        return ['date_obtention' => 'date'];
    }
}
