<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnregistrerProjetRequest;
use App\Models\Projet;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ProjetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $recherche = request('recherche');

        return view('administration.projets.index', ['projets' => Projet::when($recherche, fn ($q) => $q->where('titre', 'like', "%{$recherche}%"))->latest()->paginate(10)->withQueryString()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('administration.projets.formulaire', ['projet' => new Projet]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EnregistrerProjetRequest $requete): RedirectResponse
    {
        Projet::create($this->donnees($requete));

        return redirect()->route('administration.projets.index')->with('succes', 'Projet créé.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Projet $projet)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Projet $projet): View
    {
        return view('administration.projets.formulaire', compact('projet'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EnregistrerProjetRequest $requete, Projet $projet): RedirectResponse
    {
        $projet->update($this->donnees($requete, $projet));

        return redirect()->route('administration.projets.index')->with('succes', 'Projet mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Projet $projet): RedirectResponse
    {
        if ($projet->image) {
            Storage::disk('public')->delete($projet->image);
        } $projet->delete();

        return back()->with('succes', 'Projet supprimé.');
    }

    private function donnees(EnregistrerProjetRequest $requete, ?Projet $projet = null): array
    {
        $donnees = $requete->safe()->except('image', 'technologies');
        $donnees['technologies'] = collect(explode(',', (string) $requete->input('technologies')))->map(fn ($tech) => trim($tech))->filter()->values()->all();
        $donnees['mis_en_avant'] = $requete->boolean('mis_en_avant');
        $donnees['publie'] = $requete->boolean('publie');
        if ($requete->hasFile('image')) {
            if ($projet?->image) {
                Storage::disk('public')->delete($projet->image);
            } $donnees['image'] = $requete->file('image')->store('projets', 'public');
        }

return $donnees;
    }
}
