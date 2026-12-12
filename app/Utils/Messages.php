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
    public const ACCES_REFUSE = "Vous n'avez pas les droits nécessaires pour effectuer cette action.";

    // Catégories
    public const CATEGORIE_NOM_REQUIS = 'Le nom de la catégorie est obligatoire.';
    public const CATEGORIE_NOM_TROP_COURT = 'Le nom de la catégorie doit contenir au moins 2 caractères.';
    public const CATEGORIE_NOM_TROP_LONG = 'Le nom de la catégorie ne peut pas dépasser 100 caractères.';
    public const CATEGORIE_NOM_EXISTE = 'Une catégorie porte déjà ce nom.';
    public const CATEGORIE_DESCRIPTION_TROP_LONGUE = 'La description ne peut pas dépasser 255 caractères.';
    public const CATEGORIE_INTROUVABLE = 'Catégorie introuvable.';
    public const CATEGORIE_CONTIENT_PRODUITS = 'Impossible de supprimer cette catégorie : des produits y sont encore rattachés. Déplacez ou supprimez ces produits d’abord.';
    public const CATEGORIE_CREEE = 'Catégorie créée.';
    public const CATEGORIE_MODIFIEE = 'Catégorie modifiée.';
    public const CATEGORIE_SUPPRIMEE = 'Catégorie supprimée.';

    // Produits
    public const PRODUIT_REFERENCE_REQUISE = 'La référence du produit est obligatoire.';
    public const PRODUIT_REFERENCE_TROP_COURTE = 'La référence doit contenir au moins 2 caractères.';
    public const PRODUIT_REFERENCE_TROP_LONGUE = 'La référence ne peut pas dépasser 50 caractères.';
    public const PRODUIT_REFERENCE_FORMAT = 'La référence ne peut contenir que des lettres, des chiffres et des tirets.';
    public const PRODUIT_REFERENCE_EXISTE = 'Cette référence produit existe déjà.';
    public const PRODUIT_NOM_REQUIS = 'Le nom du produit est obligatoire.';
    public const PRODUIT_NOM_TROP_COURT = 'Le nom du produit doit contenir au moins 2 caractères.';
    public const PRODUIT_NOM_TROP_LONG = 'Le nom du produit ne peut pas dépasser 150 caractères.';
    public const PRODUIT_DESCRIPTION_TROP_LONGUE = 'La description ne peut pas dépasser 500 caractères.';
    public const PRODUIT_CATEGORIE_REQUISE = 'La catégorie est obligatoire.';
    public const PRODUIT_CATEGORIE_INVALIDE = "La catégorie sélectionnée n'existe pas.";
    public const PRODUIT_PRIX_REQUIS = 'Le prix unitaire est obligatoire.';
    public const PRODUIT_PRIX_INVALIDE = 'Le prix unitaire doit être un nombre positif (2 décimales maximum).';
    public const PRODUIT_PRIX_TROP_ELEVE = 'Le prix unitaire dépasse le plafond autorisé.';
    public const PRODUIT_STOCK_REQUIS = 'Le stock est obligatoire.';
    public const PRODUIT_STOCK_INVALIDE = 'Le stock doit être un entier positif ou nul.';
    public const PRODUIT_SEUIL_REQUIS = "Le seuil d'alerte est obligatoire.";
    public const PRODUIT_SEUIL_INVALIDE = "Le seuil d'alerte doit être un entier positif ou nul.";
    public const PRODUIT_AVERTISSEMENT_SEUIL = "Attention : le seuil d'alerte est supérieur au stock actuel.";
    public const PRODUIT_INTROUVABLE = 'Produit introuvable.';
    public const PRODUIT_CREE = 'Produit créé.';
    public const PRODUIT_MODIFIE = 'Produit modifié.';
    public const PRODUIT_SUPPRIME = 'Produit supprimé.';

    // Clients
    public const CLIENT_NOM_REQUIS = 'Le nom du client est obligatoire.';
    public const CLIENT_INTROUVABLE = 'Client introuvable.';
    public const CLIENT_EMAIL_EXISTE = 'Cet e-mail est déjà utilisé par un autre client.';
    public const CLIENT_CREE = 'Client créé.';
    public const CLIENT_MODIFIE = 'Client modifié.';
    public const CLIENT_SUPPRIME = 'Client supprimé.';
    public const CLIENT_RESTORE = 'Client restauré.';
    public const PRODUIT_RESTAURE = 'Produit restauré.';

    // Corbeille
    public const CORBEILLE_INTROUVABLE = 'Cet élément est introuvable dans la corbeille.';
    public const CORBEILLE_ENTITE_INVALIDE = 'Type d’élément invalide.';
    public const COMMANDE_INTROUVABLE = 'Commande introuvable.';
    public const COMMANDE_RESTAUREE = 'Commande restaurée.';
    public const CLIENT_SUPPRIME_DEFINITIVEMENT = 'Client supprimé définitivement.';
    public const PRODUIT_SUPPRIME_DEFINITIVEMENT = 'Produit supprimé définitivement.';
    public const COMMANDE_SUPPRIMEE_DEFINITIVEMENT = 'Commande supprimée définitivement.';
    public const CORBEILLE_CLIENT_AVEC_COMMANDES = 'Suppression définitive impossible : ce client a des commandes. Supprimez d’abord définitivement ses commandes depuis la corbeille, ou restaurez le client.';
    public const CORBEILLE_PRODUIT_AVEC_LIGNES = 'Suppression définitive impossible : ce produit figure dans des lignes de commande.';

    // Utilisateurs / rôles (administration)
    public const UTILISATEUR_INTROUVABLE = 'Utilisateur introuvable.';
    public const ROLE_INVALIDE = 'Le rôle sélectionné n’existe pas.';
    public const ROLE_INCHANGE = 'Cet utilisateur a déjà ce rôle.';
    public const ROLE_DERNIER_ADMIN = 'Impossible de retirer le rôle administrateur au dernier administrateur.';
    public const ROLE_PROPRE_RETRAIT = 'Vous ne pouvez pas retirer votre propre rôle administrateur. Demandez à un autre administrateur de le faire.';
    public const ROLE_MODIFIE = 'Rôle modifié.';
}
