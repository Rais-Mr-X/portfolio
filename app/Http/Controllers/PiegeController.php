<?php

namespace App\Http\Controllers;

use App\Services\GardienRobots;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Pièges : liens invisibles pour les humains et adresses visées par les scanners de failles
 * (wp-login.php, .env…). Tout visiteur qui les atteint est un robot : il est banni puis renvoyé.
 */
class PiegeController extends Controller
{
    public function __invoke(Request $requete, GardienRobots $gardien): Response
    {
        if (! $requete->user()?->est_administrateur) {
            $gardien->bannir($requete, $requete->is('acces-reserve*') ? 'Lien piège invisible' : 'Scanner de failles');
        }

        return response()->view('errors.acces-bloque', [], 403);
    }
}
