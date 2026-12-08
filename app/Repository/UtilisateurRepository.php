<?php

declare(strict_types=1);

namespace App\Repository;

use flight\database\SimplePdo;
use RuntimeException;

/**
 * Data access for utilisateurs, roles and langues.
 *
 * This is the only class that writes SQL for those tables. Every query uses
 * bound parameters: no user input is ever concatenated into SQL.
 */
final class UtilisateurRepository
{
    /** @var SimplePdo */
    private $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    /**
     * Whether an e-mail is already registered.
     */
    public function emailExiste(string $email): bool
    {
        $row = $this->db->fetchRow('SELECT id FROM utilisateurs WHERE email = ?', [$email]);

        return $row !== null;
    }

    /**
     * Id of a role from its label (e.g. 'utilisateur').
     *
     * @throws RuntimeException When the reference row is missing
     */
    public function trouverIdRole(string $libelle): int
    {
        $row = $this->db->fetchRow('SELECT id FROM roles WHERE libelle = ?', [$libelle]);

        if ($row === null) {
            throw new RuntimeException(sprintf('Rôle introuvable : %s', $libelle));
        }

        return (int) $row['id'];
    }

    /**
     * Id of a language from its code (e.g. 'fr').
     *
     * @throws RuntimeException When the reference row is missing
     */
    public function trouverIdLangue(string $code): int
    {
        $row = $this->db->fetchRow('SELECT id FROM langues WHERE code = ?', [$code]);

        if ($row === null) {
            throw new RuntimeException(sprintf('Langue introuvable : %s', $code));
        }

        return (int) $row['id'];
    }

    /**
     * Insert a new account and return its id.
     *
     * The caller supplies the role and language ids: they must never come
     * from the request. Columns without a database default are all provided.
     */
    public function creerUtilisateur(
        string $nom,
        string $email,
        string $motDePasseHash,
        int $roleId,
        int $langueId
    ): int {
        $this->db->runQuery(
            'INSERT INTO utilisateurs
                (nom, email, mot_de_passe_hash, role_id, langue_id,
                 notifications, est_actif, email_verifie_le,
                 tentatives_echec, bloque_jusqua, cree_le)
             VALUES (?, ?, ?, ?, ?, 1, 1, NULL, 0, NULL, ?)',
            [$nom, $email, $motDePasseHash, $roleId, $langueId, gmdate('Y-m-d H:i:s')]
        );

        $id = $this->db->lastInsertId();

        if ($id === false) {
            throw new RuntimeException('La création du compte a échoué.');
        }

        return (int) $id;
    }

    /**
     * Account data needed for a login attempt.
     *
     * @return array{
     *     id: int,
     *     nom: string,
     *     email: string,
     *     mot_de_passe_hash: string,
     *     role_id: int,
     *     role: string,
     *     est_actif: int,
     *     tentatives_echec: int,
     *     bloque_jusqua: string|null
     * }|null
     */
    public function trouverParEmail(string $email): ?array
    {
        $row = $this->db->fetchRow(
            'SELECT u.id, u.nom, u.email, u.mot_de_passe_hash, u.role_id,
                    r.libelle AS role, u.est_actif, u.tentatives_echec, u.bloque_jusqua
             FROM utilisateurs u
             INNER JOIN roles r ON r.id = u.role_id
             WHERE u.email = ?',
            [$email]
        );

        if ($row === null) {
            return null;
        }

        $bloqueJusqua = $row['bloque_jusqua'];

        return [
            'id' => (int) $row['id'],
            'nom' => (string) $row['nom'],
            'email' => (string) $row['email'],
            'mot_de_passe_hash' => (string) $row['mot_de_passe_hash'],
            'role_id' => (int) $row['role_id'],
            'role' => (string) $row['role'],
            'est_actif' => (int) $row['est_actif'],
            'tentatives_echec' => (int) $row['tentatives_echec'],
            'bloque_jusqua' => is_string($bloqueJusqua) && $bloqueJusqua !== '' ? $bloqueJusqua : null,
        ];
    }

    /**
     * Store a failed attempt and, when needed, the temporary lock date.
     */
    public function enregistrerEchecConnexion(int $utilisateurId, int $tentatives, ?string $bloqueJusqua): void
    {
        $this->db->runQuery(
            'UPDATE utilisateurs SET tentatives_echec = ?, bloque_jusqua = ? WHERE id = ?',
            [$tentatives, $bloqueJusqua, $utilisateurId]
        );
    }

    /**
     * Clear failed attempts after a successful login.
     */
    public function reinitialiserTentatives(int $utilisateurId): void
    {
        $this->db->runQuery(
            'UPDATE utilisateurs SET tentatives_echec = 0, bloque_jusqua = NULL WHERE id = ?',
            [$utilisateurId]
        );
    }
}
