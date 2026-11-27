<?php

namespace App\Http\Controllers;

use App\Enums\EvenementConnexion;
use App\Http\Requests\ConnexionAdministrateurRequest;
use App\Models\User;
use App\Services\AlerteurSecurite;
use App\Services\DoubleAuthentification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Connexion à l'administration en deux étapes : mot de passe, puis code envoyé par e-mail.
 * Chaque tentative est consignée et signalée au propriétaire.
 */
class AuthentificationController extends Controller
{
    /**
     * Empreinte factice vérifiée quand l'e-mail est inconnu : le temps de réponse
     * ne révèle donc pas quelles adresses possèdent un compte.
     */
    private const EMPREINTE_FACTICE = '$2y$12$/U6Ito/5Ii5MRW3/bs6.guficiz1T.YQIyu062wi4dBzZefqMT0XO';

    public function __construct(
        private AlerteurSecurite $alerteur,
        private DoubleAuthentification $doubleAuthentification,
    ) {}

    public function creer(): View
    {
        return view('auth.connexion');
    }

    public function stocker(ConnexionAdministrateurRequest $requete): RedirectResponse
    {
        $email = (string) $requete->validated('email');
        $utilisateur = User::query()->firstWhere('email', $email);

        $motDePasseValide = Hash::check((string) $requete->validated('password'), $utilisateur?->password ?? self::EMPREINTE_FACTICE);

        if (! $utilisateur || ! $motDePasseValide) {
            $this->alerteur->signaler(EvenementConnexion::EchecIdentifiants, $requete, $email);

            return back()->withErrors(['email' => 'Ces identifiants ne correspondent à aucun compte administrateur.'])->onlyInput('email');
        }

        if (! $utilisateur->est_administrateur) {
            $this->alerteur->signaler(EvenementConnexion::AccesRefuse, $requete, $email);

            return back()->withErrors(['email' => 'Ces identifiants ne correspondent à aucun compte administrateur.'])->onlyInput('email');
        }

        $requete->session()->regenerate();
        $this->doubleAuthentification->envoyerCode($utilisateur, $requete);
        $this->alerteur->signaler(EvenementConnexion::CodeEnvoye, $requete, $email);

        return to_route('verification');
    }

    public function afficherVerification(Request $requete): View|RedirectResponse
    {
        if (! $this->doubleAuthentification->estEnAttente($requete)) {
            return to_route('connexion');
        }

        return view('auth.verification', [
            'essaisRestants' => $this->doubleAuthentification->essaisRestants($requete),
            'codeLocal' => $this->doubleAuthentification->codeLocal($requete),
        ]);
    }

    public function verifier(Request $requete): RedirectResponse
    {
        $requete->validate(['code' => ['required', 'digits:6']]);

        $utilisateur = $this->doubleAuthentification->verifier((string) $requete->input('code'), $requete);

        if ($utilisateur) {
            Auth::login($utilisateur);
            $requete->session()->regenerate();
            $this->alerteur->signaler(EvenementConnexion::ConnexionReussie, $requete, $utilisateur->email);

            return redirect()->intended(route('administration.tableau-de-bord'));
        }

        if (! $this->doubleAuthentification->estEnAttente($requete)) {
            $this->alerteur->signaler(EvenementConnexion::CodeExpire, $requete);

            return to_route('connexion')->withErrors(['email' => 'Le code a expiré ou trop d’essais ont échoué. Reconnectez-vous.']);
        }

        $this->alerteur->signaler(EvenementConnexion::CodeInvalide, $requete);

        return back()->withErrors(['code' => 'Code incorrect.']);
    }

    public function detruire(Request $requete): RedirectResponse
    {
        $this->alerteur->signaler(EvenementConnexion::Deconnexion, $requete, $requete->user()?->email);

        Auth::logout();
        $requete->session()->invalidate();
        $requete->session()->regenerateToken();

        return to_route('accueil');
    }
}
