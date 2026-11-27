<?php

namespace App\Http\Controllers;

use App\Enums\NatureProjet;
use App\Models\Projet;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProjetPublicController extends Controller
{
    public function index(Request $requete): View
    {
        $nature = NatureProjet::tryFrom((string) $requete->query('nature'));

        return view('public.projets', [
            'projets' => Projet::publies()->ordonnes()->when($nature, fn ($requeteProjets) => $requeteProjets->where('nature', $nature))->get(),
            'naturesDisponibles' => Projet::publies()->distinct()->pluck('nature'),
            'natureActive' => $nature,
        ]);
    }

    public function afficher(Projet $projet): View
    {
        abort_unless($projet->publie, 404);

        return view('public.projet', [
            'projet' => $projet->load('images'),
            'autresProjets' => Projet::publies()->ordonnes()->whereKeyNot($projet->getKey())->take(2)->get(),
        ]);
    }
}
