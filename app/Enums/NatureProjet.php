<?php

namespace App\Enums;

/**
 * Cadre dans lequel un projet a été réalisé. Affiché tel quel : un projet
 * académique n'est jamais présenté comme un produit commercial.
 */
enum NatureProjet: string
{
    case Academique = 'academique';
    case Personnel = 'personnel';
    case Client = 'client';
    case Equipe = 'equipe';
    case Recherche = 'recherche';
    case Hackathon = 'hackathon';
    case Photographie = 'photographie';
    case CommunicationDigitale = 'communication_digitale';

    public function libelle(): string
    {
        return match ($this) {
            self::Academique => 'Projet académique',
            self::Personnel => 'Projet personnel',
            self::Client => 'Projet client',
            self::Equipe => 'Projet d’équipe',
            self::Recherche => 'Recherche & conception',
            self::Hackathon => 'Hackathon',
            self::Photographie => 'Photographie',
            self::CommunicationDigitale => 'Communication digitale',
        };
    }
}
