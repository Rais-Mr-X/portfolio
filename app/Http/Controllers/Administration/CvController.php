<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnregistrerCvRequest;
use App\Models\ConfigurationPortfolio;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class CvController extends Controller
{
    public function editer(): View
    {
        return view('administration.cv.editer', ['profil' => ConfigurationPortfolio::firstOrFail()]);
    }

    public function mettreAJour(EnregistrerCvRequest $requete): RedirectResponse
    {
        $profil = ConfigurationPortfolio::firstOrFail();
        if ($profil->cv) {
            Storage::disk('public')->delete($profil->cv);
        } $profil->update(['cv' => $requete->file('cv')->store('cv', 'public')]);

        return back()->with('succes', 'CV mis à jour.');
    }
}
