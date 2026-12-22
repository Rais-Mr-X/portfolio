<?php

namespace App\Http\Controllers;

use App\Enums\GroupeElementPage;
use App\Models\ConfigurationPortfolio;
use App\Models\ElementPage;
use App\Models\Projet;
use App\Models\Service;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AccueilController extends Controller
{
    public function index(): View
    {
        return view('public.accueil', [
            'projets' => Projet::publies()->ordonnes()->take(3)->get(),
            'services' => Service::actifs()->take(4)->get(),
            'symptomes' => ElementPage::duGroupe(GroupeElementPage::Symptome),
            'methode' => ElementPage::duGroupe(GroupeElementPage::Methode),
            'domaines' => ElementPage::duGroupe(GroupeElementPage::Domaine),
            'reflexions' => ElementPage::duGroupe(GroupeElementPage::Reflexion),
            'galerie' => ElementPage::duGroupe(GroupeElementPage::Galerie),
        ]);
    }

    public function telechargerCv(): BinaryFileResponse
    {
        $profil = ConfigurationPortfolio::query()->firstOrFail();
        abort_unless($profil->cv && file_exists(storage_path('app/public/'.$profil->cv)), 404);

        return response()->download(storage_path('app/public/'.$profil->cv), 'CV-Israel-Mukadi.pdf');
    }
}
