<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnregistrerOutilRequest;
use App\Models\Outil;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class OutilController extends Controller
{
    public function index(): View
    {
        return view('administration.outils.index', ['outils' => Outil::query()->orderBy('categorie')->orderBy('ordre')->get()->groupBy('categorie')]);
    }

    public function create(): View
    {
        return view('administration.outils.formulaire', ['outil' => new Outil(['actif' => true])]);
    }

    public function store(EnregistrerOutilRequest $requete): RedirectResponse
    {
        Outil::query()->create([...$requete->validated(), 'ordre' => (int) $requete->input('ordre', 0)]);

        return to_route('administration.outils.index')->with('succes', 'Outil ajouté.');
    }

    public function edit(Outil $outil): View
    {
        return view('administration.outils.formulaire', compact('outil'));
    }

    public function update(EnregistrerOutilRequest $requete, Outil $outil): RedirectResponse
    {
        $outil->update([...$requete->validated(), 'ordre' => (int) $requete->input('ordre', 0)]);

        return to_route('administration.outils.index')->with('succes', 'Outil mis à jour.');
    }

    public function destroy(Outil $outil): RedirectResponse
    {
        $outil->delete();

        return back()->with('succes', 'Outil supprimé.');
    }
}
