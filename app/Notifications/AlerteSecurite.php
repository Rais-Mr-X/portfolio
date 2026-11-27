<?php

namespace App\Notifications;

use App\Models\JournalConnexion;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Signale au propriétaire chaque événement de sécurité (tentative de connexion, robot bloqué…).
 */
class AlerteSecurite extends Notification
{
    public function __construct(public JournalConnexion $entree) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject(($this->entree->evenement->estSuspect() ? '⚠ ' : '').'Sécurité du portfolio : '.$this->entree->evenement->libelle())
            ->greeting($this->entree->evenement->libelle())
            ->line('Date : '.$this->entree->created_at->timezone('Africa/Kinshasa')->translatedFormat('d F Y à H:i:s').' (heure de Kinshasa)')
            ->line('Adresse IP : '.$this->entree->ip)
            ->line('Navigateur : '.($this->entree->agent ?: 'inconnu'));

        if ($this->entree->email) {
            $message->line('Identifiant saisi : '.$this->entree->email);
        }

        return $message
            ->action('Voir le journal de sécurité', route('administration.securite.index'))
            ->line($this->entree->evenement->estSuspect() ? 'Si ce n’est pas vous, aucune action n’est nécessaire tant que votre mot de passe reste secret.' : 'Si ce n’est pas vous, changez votre mot de passe sans attendre.');
    }
}
