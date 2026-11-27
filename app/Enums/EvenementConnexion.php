<?php

namespace App\Enums;

/**
 * Événements de sécurité consignés dans le journal et signalés par e-mail.
 */
enum EvenementConnexion: string
{
    case EchecIdentifiants = 'echec_identifiants';
    case AccesRefuse = 'acces_refuse';
    case CodeEnvoye = 'code_envoye';
    case CodeInvalide = 'code_invalide';
    case CodeExpire = 'code_expire';
    case ConnexionReussie = 'connexion_reussie';
    case Deconnexion = 'deconnexion';
    case RobotBloque = 'robot_bloque';

    public function libelle(): string
    {
        return match ($this) {
            self::EchecIdentifiants => 'Identifiants incorrects',
            self::AccesRefuse => 'Compte sans droit d’administration',
            self::CodeEnvoye => 'Mot de passe correct, code envoyé',
            self::CodeInvalide => 'Code de vérification erroné',
            self::CodeExpire => 'Code expiré ou trop d’essais',
            self::ConnexionReussie => 'Connexion réussie',
            self::Deconnexion => 'Déconnexion',
            self::RobotBloque => 'Robot bloqué (piège)',
        };
    }

    /**
     * Les événements suspects s'affichent en rouge dans l'administration.
     */
    public function estSuspect(): bool
    {
        return in_array($this, [self::EchecIdentifiants, self::AccesRefuse, self::CodeInvalide, self::CodeExpire, self::RobotBloque], true);
    }
}
