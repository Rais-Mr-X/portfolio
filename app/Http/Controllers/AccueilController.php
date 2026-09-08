<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\Competence;
use App\Models\ConfigurationPortfolio;
use App\Models\Experience;
use App\Models\Projet;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AccueilController extends Controller
{
    public function index(): View
    {
        return view('public.accueil', [
            'profil' => ConfigurationPortfolio::first(),
            'projets' => Projet::publies()->orderBy('ordre')->latest()->take(6)->get(),
            'competences' => Competence::actives()->orderBy('ordre')->get()->groupBy('categorie'),
            'experiences' => Experience::orderByDesc('en_cours')->orderByDesc('date_debut')->get(),
            'certifications' => Certification::orderByDesc('date_obtention')->get(),
        ]);
    }

    public function projet(Projet $projet): View
    {
        abort_unless($projet->publie, 404);

        return view('public.projet', compact('projet'));
    }

    public function telechargerCv(): BinaryFileResponse
    {
        $profil = ConfigurationPortfolio::firstOrFail();
        abort_unless($profil->cv && file_exists(storage_path('app/public/'.$profil->cv)), 404);

        return response()->download(storage_path('app/public/'.$profil->cv));
    }
}
