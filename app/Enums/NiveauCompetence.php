<?php

namespace App\Enums;

/**
 * Niveau qualitatif d'une compétence, à la place des pourcentages artificiels.
 */
enum NiveauCompetence: string
{
    case Maitrise = 'maitrise';
    case Pratique = 'pratique';
    case EnDeveloppement = 'en_developpement';
    case EnApprentissage = 'en_apprentissage';
    case AExplorer = 'a_explorer';

    public function libelle(): string
    {
        return match ($this) {
            self::Maitrise => 'Utilisation régulière',
            self::Pratique => 'Pratiqué sur projets',
            self::EnDeveloppement => 'En développement',
            self::EnApprentissage => 'En apprentissage',
            self::AExplorer => 'À explorer',
        };
    }

    /**
     * Nombre de pastilles allumées (sur 4) dans l'indicateur visuel.
     */
    public function intensite(): int
    {
        return match ($this) {
            self::Maitrise => 4,
            self::Pratique => 3,
            self::EnDeveloppement => 2,
            self::EnApprentissage => 1,
            self::AExplorer => 0,
        };
    }
}
