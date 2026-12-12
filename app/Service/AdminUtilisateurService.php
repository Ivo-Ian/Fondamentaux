<?php
declare(strict_types=1);

namespace App\Service;

use App\Repository\UtilisateurRepository;
use App\Utils\Messages;

/**
 * Administrator-only account role management.
 *
 * Rules (checked here, never trusted from the form):
 *  - the target account and the new role must exist;
 *  - assigning the role the account already has is a no-op refusal;
 *  - nobody can strip their own administrateur role;
 *  - the last remaining administrateur cannot be demoted.
 * A successful change is journalled with the old and new role labels
 * (never any password, hash or e-mail in the journal details).
 */
final class AdminUtilisateurService
{
    /** @var UtilisateurRepository */
    private $utilisateurs;

    /** @var JournalService */
    private $journal;

    public function __construct(UtilisateurRepository $utilisateurs, JournalService $journal)
    {
        $this->utilisateurs = $utilisateurs;
        $this->journal = $journal;
    }

    /**
     * @return array{
     *     utilisateurs: list<array{id: int, nom: string, email: string, role_id: int, role: string, est_actif: int, cree_le: string}>,
     *     roles: list<array{id: int, libelle: string}>
     * }
     */
    public function listerUtilisateursAvecRoles(): array
    {
        return [
            'utilisateurs' => $this->utilisateurs->listerUtilisateurs(),
            'roles' => $this->utilisateurs->listerRoles(),
        ];
    }

    /**
     * @return array{ok: bool, erreurs: array<string, string>}
     */
    public function changerRole(int $utilisateurId, int $nouveauRoleId, int $acteurId): array
    {
        $cible = $this->utilisateurs->trouverUtilisateur($utilisateurId);
        if ($cible === null) {
            return ['ok' => false, 'erreurs' => ['general' => Messages::UTILISATEUR_INTROUVABLE]];
        }

        $nouveauLibelle = null;
        foreach ($this->utilisateurs->listerRoles() as $role) {
            if ($role['id'] === $nouveauRoleId) {
                $nouveauLibelle = $role['libelle'];
                break;
            }
        }
        if ($nouveauLibelle === null) {
            return ['ok' => false, 'erreurs' => ['role' => Messages::ROLE_INVALIDE]];
        }

        if ($cible['role_id'] === $nouveauRoleId) {
            return ['ok' => false, 'erreurs' => ['role' => Messages::ROLE_INCHANGE]];
        }

        $ancienLibelle = $cible['role'];
        $retireAdmin = $ancienLibelle === 'administrateur' && $nouveauLibelle !== 'administrateur';

        if ($retireAdmin && $this->utilisateurs->compterAdministrateurs() <= 1) {
            return ['ok' => false, 'erreurs' => ['role' => Messages::ROLE_DERNIER_ADMIN]];
        }

        if ($retireAdmin && $utilisateurId === $acteurId) {
            return ['ok' => false, 'erreurs' => ['role' => Messages::ROLE_PROPRE_RETRAIT]];
        }

        if (!$this->utilisateurs->modifierRole($utilisateurId, $nouveauRoleId)) {
            return ['ok' => false, 'erreurs' => ['general' => Messages::UTILISATEUR_INTROUVABLE]];
        }

        $this->journal->enregistrer('changement_role', 'utilisateurs', $utilisateurId, $acteurId, [
            'champ' => 'role',
            'ancien' => $ancienLibelle,
            'nouveau' => $nouveauLibelle,
        ]);

        return ['ok' => true, 'erreurs' => []];
    }
}
