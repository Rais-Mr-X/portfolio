<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConnexionAdministrateurRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthentificationController extends Controller
{
    public function creer(): View
    {
        return view('auth.connexion');
    }

    public function stocker(ConnexionAdministrateurRequest $requete): RedirectResponse
    {
        if (! Auth::attempt($requete->validated(), $requete->boolean('se_souvenir'))) {
            return back()->withErrors(['email' => 'Ces identifiants ne correspondent pas à un compte administrateur.'])->onlyInput('email');
        }

        if (! $requete->user()?->est_administrateur) {
            Auth::logout();

            return back()->withErrors(['email' => 'Cet espace est réservé à l’administration.'])->onlyInput('email');
        }

        $requete->session()->regenerate();

        return redirect()->intended(route('administration.tableau-de-bord'));
    }

    public function detruire(Request $requete): RedirectResponse
    {
        Auth::logout();
        $requete->session()->invalidate();
        $requete->session()->regenerateToken();

        return redirect()->route('accueil');
    }
}
