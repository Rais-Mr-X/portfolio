<?php

namespace App\Enums;

/**
 * Nature d'un document téléchargeable depuis le site.
 */
enum TypeDocument: string
{
    case Portfolio = 'portfolio';
    case RapportActivite = 'rapport_activite';
    case Presentation = 'presentation';
    case Catalogue = 'catalogue';
    case Attestation = 'attestation';
    case Autre = 'autre';

    public function libelle(): string
    {
        return match ($this) {
            self::Portfolio => 'Portfolio PDF',
            self::RapportActivite => 'Rapport d’activité',
            self::Presentation => 'Présentation',
            self::Catalogue => 'Catalogue de services',
            self::Attestation => 'Attestation / certificat',
            self::Autre => 'Autre document',
        };
    }
}
