<?php

declare(strict_types=1);

namespace App\Utils;

/**
 * Centralized user-facing texts (French).
 *
 * Never put a password value, a hash or a technical detail in these messages:
 * they are rendered to the user and may end up in logs.
 */
final class Messages
{
    // Inscription
    public const NOM_REQUIS = 'Le nom est obligatoire.';
    public const NOM_TROP_LONG = 'Le nom ne peut pas dépasser 100 caractères.';
    public const EMAIL_REQUIS = "L'e-mail est obligatoire.";
    public const EMAIL_INVALIDE = "Le format de l'e-mail est invalide.";
    public const EMAIL_DEJA_UTILISE = 'Cet e-mail est déjà utilisé.';
    public const MOT_DE_PASSE_REQUIS = 'Le mot de passe est obligatoire.';
    public const MOT_DE_PASSE_TROP_COURT = 'Le mot de passe doit contenir au moins 8 caractères.';
    public const MOT_DE_PASSE_TROP_LONG = 'Le mot de passe ne peut pas dépasser 72 caractères.';
    public const CONFIRMATION_REQUISE = 'La confirmation du mot de passe est obligatoire.';
    public const CONFIRMATION_DIFFERENTE = 'La confirmation ne correspond pas au mot de passe.';
    public const INSCRIPTION_SUCCES = 'Compte créé, vous pouvez vous connecter.';

    // Connexion / déconnexion
    public const CONNEXION_ECHEC = 'E-mail ou mot de passe incorrect.';
    public const CONNEXION_BLOQUEE = 'Trop de tentatives échouées. Réessayez dans quelques minutes.';
    public const DECONNEXION_SUCCES = 'Vous êtes déconnecté.';

    // Sécurité transversale
    public const CSRF_INVALIDE = 'Le formulaire a expiré ou est invalide. Merci de réessayer.';
}
