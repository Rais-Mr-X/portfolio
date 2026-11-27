<?php

namespace App\Http\Controllers;

use App\Enums\GroupeElementPage;
use App\Models\Competence;
use App\Models\ElementPage;
use Illuminate\Contracts\View\View;

class AProposController extends Controller
{
    public function __invoke(): View
    {
        return view('public.a-propos', [
            'engagements' => ElementPage::duGroupe(GroupeElementPage::Engagement),
            'domaines' => ElementPage::duGroupe(GroupeElementPage::Domaine),
            'reflexions' => ElementPage::duGroupe(GroupeElementPage::Reflexion),
            'galerie' => ElementPage::duGroupe(GroupeElementPage::Galerie),
            'competences' => Competence::actives()->orderBy('ordre')->get()->groupBy('categorie'),
        ]);
    }
}
