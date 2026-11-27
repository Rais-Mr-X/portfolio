<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnregistrerReseauSocialRequest;
use App\Models\ReseauSocial;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ReseauSocialController extends Controller
{
    public function index(): View
    {
        return view('administration.reseaux.index', ['reseaux' => ReseauSocial::query()->orderBy('ordre')->get()]);
    }

    public function create(): View
    {
        return view('administration.reseaux.formulaire', ['reseau' => new ReseauSocial(['actif' => true])]);
    }

    public function store(EnregistrerReseauSocialRequest $requete): RedirectResponse
    {
        ReseauSocial::query()->create([...$requete->validated(), 'ordre' => (int) $requete->input('ordre', 0)]);

        return to_route('administration.reseaux.index')->with('succes', 'Réseau ajouté.');
    }

    public function edit(ReseauSocial $reseau): View
    {
        return view('administration.reseaux.formulaire', compact('reseau'));
    }

    public function update(EnregistrerReseauSocialRequest $requete, ReseauSocial $reseau): RedirectResponse
    {
        $reseau->update([...$requete->validated(), 'ordre' => (int) $requete->input('ordre', 0)]);

        return to_route('administration.reseaux.index')->with('succes', 'Réseau mis à jour.');
    }

    public function destroy(ReseauSocial $reseau): RedirectResponse
    {
        $reseau->delete();

        return back()->with('succes', 'Réseau supprimé.');
    }
}
