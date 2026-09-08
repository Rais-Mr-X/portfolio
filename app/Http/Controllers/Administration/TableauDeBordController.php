<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\Competence;
use App\Models\Experience;
use App\Models\Projet;
use Illuminate\Contracts\View\View;

class TableauDeBordController extends Controller
{
    public function __invoke(): View
    {
        return view('administration.tableau-de-bord', ['statistiques' => ['Projets' => Projet::count(), 'Compétences' => Competence::count(), 'Expériences' => Experience::count(), 'Certifications' => Certification::count()]]);
    }
}
