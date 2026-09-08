<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Administrateur
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $requete, Closure $suivant): Response
    {
        abort_unless($requete->user()?->est_administrateur, 403);

        return $suivant($requete);
    }
}
