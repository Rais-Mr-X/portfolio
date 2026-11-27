<?php

namespace App\Enums;

/**
 * État d'avancement réel d'un projet.
 */
enum StatutProjet: string
{
    case Concept = 'concept';
    case EnConception = 'en_conception';
    case EnDeveloppement = 'en_developpement';
    case Prototype = 'prototype';
    case Termine = 'termine';
    case EnProduction = 'en_production';

    public function libelle(): string
    {
        return match ($this) {
            self::Concept => 'Concept',
            self::EnConception => 'En conception',
            self::EnDeveloppement => 'En développement',
            self::Prototype => 'Prototype / MVP',
            self::Termine => 'Terminé',
            self::EnProduction => 'En production',
        };
    }
}
