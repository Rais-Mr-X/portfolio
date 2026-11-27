<?php

namespace App\Notifications;

use App\Models\MessageContact;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Prévient le propriétaire du portfolio qu'un visiteur vient d'écrire via la page Contact.
 */
class NouveauMessageContact extends Notification
{
    public function __construct(public MessageContact $message) {}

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
            ->subject('Nouveau message : '.$this->message->sujet)
            ->replyTo($this->message->email, $this->message->nom)
            ->greeting('Nouveau message depuis le portfolio')
            ->line('**'.$this->message->nom.'**'.($this->message->organisation ? ' ('.$this->message->organisation.')' : '').' vous a écrit.')
            ->line('Sujet : '.$this->message->sujet)
            ->line($this->message->message)
            ->action('Lire dans l’administration', route('administration.messages.afficher', $this->message))
            ->line('Répondez directement à cet e-mail pour lui écrire.');
    }
}
