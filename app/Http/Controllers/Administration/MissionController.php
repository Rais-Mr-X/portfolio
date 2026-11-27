<?php

namespace App\Http\Controllers\Administration;

use App\Enums\StatutMission;
use App\Http\Controllers\Controller;
use App\Http\Requests\EnregistrerMissionRequest;
use App\Models\ContactCrm;
use App\Models\Mission;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MissionController extends Controller
{
    /**
     * Pipeline : les missions rangées par étape, du prospect à la clôture.
     */
    public function index(): View
    {
        $missions = Mission::query()->with('contact')->orderBy('echeance')->get();

        return view('administration.crm.missions.index', [
            'colonnes' => collect(StatutMission::cases())->mapWithKeys(fn (StatutMission $statut): array => [$statut->value => $missions->where('statut', $statut)]),
            'indicateurs' => [
                'Missions ouvertes' => $missions->filter(fn (Mission $mission): bool => $mission->statut->estOuverte())->count(),
                'En retard' => $missions->filter(fn (Mission $mission): bool => $mission->estEnRetard())->count(),
            ],
            'montantsParDevise' => $missions->filter(fn (Mission $mission): bool => $mission->statut !== StatutMission::Perdue)->groupBy('devise')->map(fn ($groupe) => [
                'prevu' => $groupe->sum(fn (Mission $mission): float => (float) $mission->montant),
                'encaisse' => $groupe->sum(fn (Mission $mission): float => (float) $mission->montant_encaisse),
            ]),
        ]);
    }

    public function create(Request $requete): View
    {
        return view('administration.crm.missions.formulaire', [
            'mission' => new Mission(['statut' => StatutMission::Prospection, 'devise' => 'USD', 'contact_crm_id' => $requete->integer('contact') ?: null]),
            'contacts' => ContactCrm::query()->orderBy('nom')->get(),
        ]);
    }

    public function store(EnregistrerMissionRequest $requete): RedirectResponse
    {
        $mission = Mission::query()->create($this->donnees($requete));

        return to_route('administration.missions.show', $mission)->with('succes', 'Mission créée.');
    }

    public function show(Mission $mission): View
    {
        return view('administration.crm.missions.afficher', ['mission' => $mission->load(['contact', 'notes'])]);
    }

    public function edit(Mission $mission): View
    {
        return view('administration.crm.missions.formulaire', ['mission' => $mission, 'contacts' => ContactCrm::query()->orderBy('nom')->get()]);
    }

    public function update(EnregistrerMissionRequest $requete, Mission $mission): RedirectResponse
    {
        $mission->update($this->donnees($requete));

        return to_route('administration.missions.show', $mission)->with('succes', 'Mission mise à jour.');
    }

    public function destroy(Mission $mission): RedirectResponse
    {
        $mission->delete();

        return to_route('administration.missions.index')->with('succes', 'Mission supprimée.');
    }

    /**
     * @return array<string, mixed>
     */
    private function donnees(EnregistrerMissionRequest $requete): array
    {
        return [...$requete->validated(), 'montant_encaisse' => (float) $requete->input('montant_encaisse', 0)];
    }
}
