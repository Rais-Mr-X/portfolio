<?php

namespace App\Enums;

/**
 * Nature d'une certification, formation courte, participation ou distinction.
 */
enum TypeDistinction: string
{
    case Certification = 'certification';
    case Formation = 'formation';
    case Hackathon = 'hackathon';
    case Evenement = 'evenement';
    case Distinction = 'distinction';

    public function libelle(): string
    {
        return match ($this) {
            self::Certification => 'Certification',
            self::Formation => 'Formation',
            self::Hackathon => 'Hackathon',
            self::Evenement => 'Événement',
            self::Distinction => 'Distinction',
        };
    }
}
