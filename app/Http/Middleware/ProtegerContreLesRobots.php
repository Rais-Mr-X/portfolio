<?php

namespace App\Http\Middleware;

use App\Models\IpBloquee;
use App\Services\GardienRobots;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Refuse l'accès aux adresses IP bannies et aux aspirateurs de sites connus.
 *
 * La connexion et l'administration restent accessibles (elles ont leurs propres protections),
 * pour que le propriétaire ne soit jamais enfermé dehors à cause d'une adresse IP partagée.
 */
class ProtegerContreLesRobots
{
    public function __construct(private GardienRobots $gardien) {}

    public function handle(Request $requete, Closure $suivant): Response
    {
        if ($requete->is('administration', 'administration/*')) {
            return $suivant($requete);
        }

        if (IpBloquee::estBloquee((string) $requete->ip())) {
            return response()->view('errors.acces-bloque', [], 403);
        }

        if ($this->gardien->agentEstInterdit($requete)) {
            $this->gardien->bannir($requete, 'Aspirateur ou robot interdit');

            return response()->view('errors.acces-bloque', [], 403);
        }

        return $suivant($requete);
    }
}
