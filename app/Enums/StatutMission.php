<?php

namespace App\Enums;

/**
 * Étapes du pipeline d'une mission, de la prise de contact à la clôture.
 */
enum StatutMission: string
{
    case Prospection = 'prospection';
    case Diagnostic = 'diagnostic';
    case DevisEnvoye = 'devis_envoye';
    case EnCours = 'en_cours';
    case Livree = 'livree';
    case Terminee = 'terminee';
    case EnPause = 'en_pause';
    case Perdue = 'perdue';

    public function libelle(): string
    {
        return match ($this) {
            self::Prospection => 'Prospection',
            self::Diagnostic => 'Diagnostic',
            self::DevisEnvoye => 'Devis envoyé',
            self::EnCours => 'En cours',
            self::Livree => 'Livrée',
            self::Terminee => 'Terminée & payée',
            self::EnPause => 'En pause',
            self::Perdue => 'Perdue',
        };
    }

    /**
     * Une mission ouverte demande encore une action de ma part.
     */
    public function estOuverte(): bool
    {
        return ! in_array($this, [self::Terminee, self::Perdue], true);
    }
}
