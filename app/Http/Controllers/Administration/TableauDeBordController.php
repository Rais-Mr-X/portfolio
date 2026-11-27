<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\Competence;
use App\Models\Experience;
use App\Models\MessageContact;
use App\Models\Mission;
use App\Models\Projet;
use App\Models\Service;
use Illuminate\Contracts\View\View;

class TableauDeBordController extends Controller
{
    public function __invoke(): View
    {
        return view('administration.tableau-de-bord', [
            'statistiques' => [
                ['libelle' => 'Projets publiés', 'valeur' => Projet::publies()->count(), 'route' => 'administration.projets.index'],
                ['libelle' => 'Services actifs', 'valeur' => Service::query()->where('actif', true)->count(), 'route' => 'administration.services.index'],
                ['libelle' => 'Étapes du parcours', 'valeur' => Experience::count(), 'route' => 'administration.experiences.index'],
                ['libelle' => 'Formations & distinctions', 'valeur' => Certification::count(), 'route' => 'administration.certifications.index'],
                ['libelle' => 'Compétences', 'valeur' => Competence::count(), 'route' => 'administration.competences.index'],
            ],
            'messagesNonLus' => MessageContact::query()->whereNull('lu_le')->latest()->take(5)->get(),
            'missionsAVenir' => Mission::query()->with('contact')->whereNotIn('statut', ['terminee', 'perdue'])->orderByRaw('echeance is null')->orderBy('echeance')->take(5)->get(),
            'projetsACompleter' => Projet::query()->where('publie', false)->orderBy('ordre')->get(['id', 'titre', 'role']),
        ]);
    }
}
