<?php

namespace App\Enums;

enum TypeContactCrm: string
{
    case Prospect = 'prospect';
    case Client = 'client';
    case Partenaire = 'partenaire';
    case Collaborateur = 'collaborateur';

    public function libelle(): string
    {
        return match ($this) {
            self::Prospect => 'Prospect',
            self::Client => 'Client',
            self::Partenaire => 'Partenaire',
            self::Collaborateur => 'Collaborateur',
        };
    }
}
