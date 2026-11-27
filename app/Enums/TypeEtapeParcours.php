<?php

namespace App\Enums;

/**
 * Nature d'une étape de la frise du parcours.
 */
enum TypeEtapeParcours: string
{
    case Formation = 'formation';
    case Experience = 'experience';
    case Stage = 'stage';
    case Terrain = 'terrain';
    case Entrepreneuriat = 'entrepreneuriat';

    public function libelle(): string
    {
        return match ($this) {
            self::Formation => 'Formation académique',
            self::Experience => 'Expérience',
            self::Stage => 'Stage',
            self::Terrain => 'Mission de terrain',
            self::Entrepreneuriat => 'Aventure entrepreneuriale',
        };
    }
}
