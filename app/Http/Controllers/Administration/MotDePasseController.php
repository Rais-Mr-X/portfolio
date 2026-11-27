<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangerMotDePasseRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class MotDePasseController extends Controller
{
    public function editer(): View
    {
        return view('administration.mot-de-passe');
    }

    public function mettreAJour(ChangerMotDePasseRequest $requete): RedirectResponse
    {
        $requete->user()->update(['password' => $requete->validated('password')]);
        $requete->session()->regenerate();

        return back()->with('succes', 'Mot de passe modifié.');
    }
}
