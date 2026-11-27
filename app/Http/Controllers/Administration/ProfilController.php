<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnregistrerProfilRequest;
use App\Models\ConfigurationPortfolio;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function editer(): View
    {
        return view('administration.profil.editer', ['profil' => ConfigurationPortfolio::query()->firstOrNew()]);
    }

    public function mettreAJour(EnregistrerProfilRequest $requete): RedirectResponse
    {
        $profil = ConfigurationPortfolio::query()->firstOrNew();
        $donnees = $requete->safe()->except('photo');

        if ($requete->hasFile('photo')) {
            if ($profil->photo && ! str_starts_with($profil->photo, 'images/')) {
                Storage::disk('public')->delete($profil->photo);
            }

            $donnees['photo'] = $requete->file('photo')->store('profil', 'public');
        }

        $profil->fill($donnees)->save();

        return back()->with('succes', 'Profil mis à jour.');
    }
}
