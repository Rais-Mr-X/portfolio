<?php

namespace App\Services;

use App\Enums\EvenementConnexion;
use App\Models\JournalConnexion;
use App\Notifications\AlerteSecurite;
use App\Support\PresencePublique;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

/**
 * Consigne un événement de sécurité et le signale par e-mail à l'adresse de sécurité.
 */
class AlerteurSecurite
{
    public function signaler(EvenementConnexion $evenement, Request $requete, ?string $email = null): JournalConnexion
    {
        $entree = JournalConnexion::consigner($evenement, $requete, $email);

        // Un problème d'envoi ne doit jamais bloquer la connexion ni révéler quoi que ce soit au visiteur.
        rescue(fn () => Notification::route('mail', PresencePublique::donnees()['profil']->adresseSecurite())->notify(new AlerteSecurite($entree)));

        return $entree;
    }
}
