<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\UtilisateurRepository;
use App\Utils\Messages;
use App\Utils\PasswordHasher;
use App\Utils\ProfilValidator;
use PDOException;

/**
 * Profile business logic: edit identity, change password.
 *
 * The role is never part of a profile request. It is neither read here nor
 * written by the repository: even a forged "role" field has no effect.
 */
final class ProfilService
{
    /** @var UtilisateurRepository */
    private $depot;

    /** @var ProfilValidator */
    private $validateur;

    /** @var PasswordHasher */
    private $securite;

    public function __construct(
        UtilisateurRepository $depot,
        ProfilValidator $validateur,
        PasswordHasher $securite
    ) {
        $this->depot = $depot;
        $this->validateur = $validateur;
        $this->securite = $securite;
    }

    /**
     * Full account row for the profile page (contains the password hash).
     *
     * @return array{
     *     id: int, nom: string, email: string, mot_de_passe_hash: string,
     *     role_id: int, role: string
     * }|null
     */
    public function obtenirProfil(int $utilisateurId): ?array
    {
        return $this->depot->trouverParId($utilisateurId);
    }

    /**
     * Update the name and e-mail of one account.
     *
     * Only nom and email are read from $donnees. A "role" or "role_id" key
     * sent by the client is silently ignored.
     *
     * @param array<string, mixed> $donnees Raw request data (never trusted)
     * @return array{
     *     ok: bool,
     *     erreurs: array<string, string>,
     *     profil: array{
     *         id: int, nom: string, email: string, mot_de_passe_hash: string,
     *         role_id: int, role: string
     *     }|null
     * }
     */
    public function modifierProfil(int $utilisateurId, array $donnees): array
    {
        $nom = trim($this->texte($donnees, 'nom'));
        $email = strtolower(trim($this->texte($donnees, 'email')));

        $erreurs = $this->validateur->validerProfil(['nom' => $nom, 'email' => $email]);

        if ($erreurs === [] && $this->depot->emailExistePourAutre($email, $utilisateurId)) {
            $erreurs['email'] = Messages::EMAIL_DEJA_UTILISE;
        }

        if ($erreurs !== []) {
            return ['ok' => false, 'erreurs' => $erreurs, 'profil' => null];
        }

        if ($this->depot->trouverParId($utilisateurId) === null) {
            return [
                'ok' => false,
                'erreurs' => ['general' => Messages::UTILISATEUR_INTROUVABLE],
                'profil' => null,
            ];
        }

        try {
            $this->depot->modifierProfil($utilisateurId, $nom, $email);
        } catch (PDOException $e) {
            // The UNIQUE constraint is the last line of defence against two
            // concurrent requests using the same e-mail.
            if ((string) $e->getCode() === '23000') {
                return [
                    'ok' => false,
                    'erreurs' => ['email' => Messages::EMAIL_DEJA_UTILISE],
                    'profil' => null,
                ];
            }

            throw $e;
        }

        return ['ok' => true, 'erreurs' => [], 'profil' => $this->depot->trouverParId($utilisateurId)];
    }

    /**
     * Change the password after checking the old one.
     *
     * @param array<string, mixed> $donnees Raw request data (never trusted)
     * @return array{ok: bool, erreurs: array<string, string>}
     */
    public function changerMotDePasse(int $utilisateurId, array $donnees): array
    {
        $utilisateur = $this->depot->trouverParId($utilisateurId);

        if ($utilisateur === null) {
            return ['ok' => false, 'erreurs' => ['general' => Messages::UTILISATEUR_INTROUVABLE]];
        }

        $erreurs = $this->validateur->validerChangementMotDePasse($donnees);

        if ($erreurs !== []) {
            return ['ok' => false, 'erreurs' => $erreurs];
        }

        $ancien = $this->texte($donnees, 'ancien_mot_de_passe');

        // The old password is verified against the stored hash before any
        // write: knowing the session is not enough to change the password.
        if (!$this->securite->verifierMotDePasse($ancien, $utilisateur['mot_de_passe_hash'])) {
            return [
                'ok' => false,
                'erreurs' => ['ancien_mot_de_passe' => Messages::ANCIEN_MOT_DE_PASSE_INCORRECT],
            ];
        }

        $nouveau = $this->texte($donnees, 'nouveau_mot_de_passe');
        $this->depot->modifierMotDePasse($utilisateurId, $this->securite->hacherMotDePasse($nouveau));

        return ['ok' => true, 'erreurs' => []];
    }

    /**
     * @param array<string, mixed> $donnees
     */
    private function texte(array $donnees, string $champ): string
    {
        $valeur = $donnees[$champ] ?? '';

        return is_string($valeur) ? $valeur : '';
    }
}
