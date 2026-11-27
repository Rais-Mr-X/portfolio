<?php

namespace App\Enums;

/**
 * Blocs éditoriaux administrables, regroupés par usage sur le site.
 */
enum GroupeElementPage: string
{
    case Symptome = 'symptome';
    case Methode = 'methode';
    case Engagement = 'engagement';
    case Reflexion = 'reflexion';
    case Domaine = 'domaine';
    case Galerie = 'galerie';

    public function libelle(): string
    {
        return match ($this) {
            self::Symptome => 'Symptômes (diagnostic de l’accueil)',
            self::Methode => 'Étapes de la méthode',
            self::Engagement => 'Engagements (pourquoi travailler avec moi)',
            self::Reflexion => 'Réflexions (publications)',
            self::Domaine => 'Domaines d’intervention',
            self::Galerie => 'Galerie photos (page À propos)',
        };
    }
}
