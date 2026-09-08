<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConfigurationPortfolio extends Model
{
    use HasFactory;

    protected $table = 'configuration_portfolios';

    protected $fillable = ['nom_complet', 'titre_professionnel', 'biographie_courte', 'biographie_complete', 'email', 'telephone', 'ville', 'linkedin', 'github', 'cv', 'statistiques'];

    protected function casts(): array
    {
        return ['statistiques' => 'array'];
    }
}
