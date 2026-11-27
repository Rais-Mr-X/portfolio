<?php

namespace App\Enums;

enum TypeNoteCrm: string
{
    case Note = 'note';
    case Appel = 'appel';
    case Reunion = 'reunion';
    case Email = 'email';
    case Whatsapp = 'whatsapp';
    case Paiement = 'paiement';
    case Livraison = 'livraison';

    public function libelle(): string
    {
        return match ($this) {
            self::Note => 'Note',
            self::Appel => 'Appel',
            self::Reunion => 'Réunion',
            self::Email => 'E-mail',
            self::Whatsapp => 'WhatsApp',
            self::Paiement => 'Paiement reçu',
            self::Livraison => 'Livraison',
        };
    }
}
