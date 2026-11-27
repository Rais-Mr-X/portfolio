<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Code à usage unique, second facteur de la connexion à l'administration.
 */
class CodeConnexion extends Notification
{
    public function __construct(
        public string $code,
        public string $ip,
        public int $minutesDeValidite,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Code de connexion : '.$this->code)
            ->greeting('Connexion à votre administration')
            ->line('Le bon mot de passe vient d’être saisi depuis l’adresse IP '.$this->ip.'. Voici votre code de vérification :')
            ->line('# '.$this->code)
            ->line('Il expire dans '.$this->minutesDeValidite.' minutes et ne fonctionne qu’une fois.')
            ->line('**Ce n’est pas vous ?** Votre mot de passe est connu de quelqu’un d’autre : changez-le immédiatement.');
    }
}
