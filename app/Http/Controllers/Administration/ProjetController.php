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

        return view('administration.projets.index', ['projets' => Projet::query()->when($recherche, fn ($requete) => $requete->where('titre', 'like', "%{$recherche}%"))->orderBy('ordre')->paginate(10)->withQueryString()]);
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
        $projet = Projet::create($this->donnees($requete));
        $this->enregistrerGalerie($requete, $projet);

        return redirect()->route('administration.projets.index')->with('succes', 'Projet créé.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Projet $projet): View
    {
        return view('administration.projets.formulaire', ['projet' => $projet->load('images')]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EnregistrerProjetRequest $requete, Projet $projet): RedirectResponse
    {
        $projet->update($this->donnees($requete, $projet));
        $this->enregistrerGalerie($requete, $projet);

        return redirect()->route('administration.projets.index')->with('succes', 'Projet mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Projet $projet): RedirectResponse
    {
        if ($projet->image && ! str_starts_with($projet->image, 'images/')) {
            Storage::disk('public')->delete($projet->image);
        }

        $projet->delete();

        return back()->with('succes', 'Projet supprimé.');
    }

    /**
     * Prépare les données validées : listes saisies ligne par ligne ou séparées par des virgules, image téléversée.
     *
     * @return array<string, mixed>
     */
    private function donnees(EnregistrerProjetRequest $requete, ?Projet $projet = null): array
    {
        $donnees = $requete->safe()->except(['image', 'technologies', 'fonctionnalites', 'galerie', 'legendes']);
        $donnees['technologies'] = $this->liste((string) $requete->input('technologies'), ',');
        $donnees['fonctionnalites'] = $this->liste((string) $requete->input('fonctionnalites'), "\n");
        $donnees['ordre'] = (int) $requete->input('ordre', 0);

        if ($requete->hasFile('image')) {
            if ($projet?->image && ! str_starts_with($projet->image, 'images/')) {
                Storage::disk('public')->delete($projet->image);
            }

            $donnees['image'] = $requete->file('image')->store('projets', 'public');
        }

        return $donnees;
    }

    /**
     * Ajoute les nouvelles photos du projet et met à jour les légendes existantes.
     */
    private function enregistrerGalerie(EnregistrerProjetRequest $requete, Projet $projet): void
    {
        foreach ((array) $requete->input('legendes', []) as $identifiant => $legende) {
            $projet->images()->whereKey($identifiant)->update(['legende' => $legende]);
        }

        $ordre = (int) $projet->images()->max('ordre');

        foreach ($requete->file('galerie', []) as $fichier) {
            $projet->images()->create(['chemin' => $fichier->store('projets/galerie', 'public'), 'ordre' => ++$ordre]);
        }
    }

    /**
     * @return array<int, string>
     */
    private function liste(string $texte, string $separateur): array
    {
        return collect(explode($separateur, $texte))->map(fn (string $element): string => trim($element))->filter()->values()->all();
    }
}
