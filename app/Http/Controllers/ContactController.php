<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnvoyerMessageContactRequest;
use App\Models\MessageContact;
use App\Models\Service;
use App\Notifications\NouveauMessageContact;
use App\Support\PresencePublique;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Notification;

class ContactController extends Controller
{
    public function creer(): View
    {
        return view('public.contact', ['services' => Service::actifs()->pluck('titre')]);
    }

    public function envoyer(EnvoyerMessageContactRequest $requete): RedirectResponse
    {
        // Champ piège invisible : un robot le remplit, un humain non. On fait comme si tout allait bien.
        if ($requete->filled('site_web')) {
            return to_route('contact')->with('message_envoye', true);
        }

        $message = MessageContact::query()->create($requete->safe()->except('site_web'));

        // Le message est déjà enregistré : un souci d'envoi d'e-mail ne doit jamais faire échouer le visiteur.
        rescue(fn () => Notification::route('mail', PresencePublique::donnees()['profil']->email)->notify(new NouveauMessageContact($message)));

        return to_route('contact')->with('message_envoye', true);
    }
}
