<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnregistrerCompetenceRequest;
use App\Models\Competence;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CompetenceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $recherche = request('recherche');

        return view('administration.competences.index', ['competences' => Competence::when($recherche, fn ($q) => $q->where('nom', 'like', "%{$recherche}%"))->orderBy('ordre')->paginate(12)->withQueryString()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('administration.competences.formulaire', ['competence' => new Competence]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EnregistrerCompetenceRequest $requete): RedirectResponse
    {
        Competence::create($this->donnees($requete));

        return redirect()->route('administration.competences.index')->with('succes', 'Compétence créée.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Competence $competence)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Competence $competence): View
    {
        return view('administration.competences.formulaire', compact('competence'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EnregistrerCompetenceRequest $requete, Competence $competence): RedirectResponse
    {
        $competence->update($this->donnees($requete));

        return redirect()->route('administration.competences.index')->with('succes', 'Compétence mise à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Competence $competence): RedirectResponse
    {
        $competence->delete();

        return back()->with('succes', 'Compétence supprimée.');
    }

    private function donnees(EnregistrerCompetenceRequest $requete): array
    {
        return [...$requete->validated(), 'active' => $requete->boolean('active')];
    }
}
