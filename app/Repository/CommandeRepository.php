<?php
declare(strict_types=1);

namespace App\Repository;

use flight\database\SimplePdo;

/**
 * Order data access needed by the corbeille.
 *
 * There is no order-management module yet (no order list/detail screens):
 * this repository only covers soft-deleted orders — listing, restoring and
 * permanently deleting them — until that module exists.
 */
final class CommandeRepository
{
    /** @var SimplePdo */
    private $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    /**
     * Soft-deleted orders (corbeille), most recently deleted first.
     *
     * @return list<array{id: int, client_id: int, client_nom: string, statut: string, date_commande: string, supprime_le: string, nb_lignes: int}>
     */
    public function listerCommandesSupprimees(): array
    {
        $rows = $this->db->fetchAll(
            "SELECT c.id, c.client_id, cl.nom AS client_nom, s.libelle AS statut,
                    c.date_commande, c.supprime_le,
                    (SELECT COUNT(*) FROM lignes_commande l WHERE l.commande_id = c.id) AS nb_lignes
             FROM commandes c
             INNER JOIN clients cl ON cl.id = c.client_id
             INNER JOIN statuts_commande s ON s.id = c.statut_id
             WHERE c.supprime_le IS NOT NULL
             ORDER BY c.supprime_le DESC, c.id DESC"
        );

        $out = [];
        foreach ($rows as $row) {
            $out[] = [
                'id' => (int) $row['id'],
                'client_id' => (int) $row['client_id'],
                'client_nom' => (string) $row['client_nom'],
                'statut' => (string) $row['statut'],
                'date_commande' => (string) $row['date_commande'],
                'supprime_le' => (string) $row['supprime_le'],
                'nb_lignes' => (int) $row['nb_lignes'],
            ];
        }

        return $out;
    }

    /**
     * A soft-deleted order by id (corbeille only), null when absent or active.
     *
     * @return array{id: int, client_id: int, client_nom: string, statut: string, date_commande: string, supprime_le: string}|null
     */
    public function trouverCommandeSupprimee(int $id): ?array
    {
        $row = $this->db->fetchRow(
            'SELECT c.id, c.client_id, cl.nom AS client_nom, s.libelle AS statut,
                    c.date_commande, c.supprime_le
             FROM commandes c
             INNER JOIN clients cl ON cl.id = c.client_id
             INNER JOIN statuts_commande s ON s.id = c.statut_id
             WHERE c.id = ? AND c.supprime_le IS NOT NULL',
            [$id]
        );

        if ($row === null) {
            return null;
        }

        return [
            'id' => (int) $row['id'],
            'client_id' => (int) $row['client_id'],
            'client_nom' => (string) $row['client_nom'],
            'statut' => (string) $row['statut'],
            'date_commande' => (string) $row['date_commande'],
            'supprime_le' => (string) $row['supprime_le'],
        ];
    }

    public function compterLignesCommande(int $commandeId): int
    {
        $valeurs = $this->db->fetchColumn(
            'SELECT COUNT(*) FROM lignes_commande WHERE commande_id = ?',
            [$commandeId]
        );

        return (int) ($valeurs[0] ?? 0);
    }

    public function restaurerCommande(int $id): bool
    {
        $stmt = $this->db->runQuery(
            'UPDATE commandes SET supprime_le = NULL WHERE id = ? AND supprime_le IS NOT NULL',
            [$id]
        );

        return $stmt->rowCount() > 0;
    }

    /**
     * Permanent deletion (corbeille only). lignes_commande rows are removed
     * by the ON DELETE CASCADE foreign key: an order line has no existence
     * outside its order. Requires PRAGMA foreign_keys = ON (DatabaseFactory).
     */
    public function supprimerDefinitivementCommande(int $id): bool
    {
        $stmt = $this->db->runQuery(
            'DELETE FROM commandes WHERE id = ? AND supprime_le IS NOT NULL',
            [$id]
        );

        return $stmt->rowCount() > 0;
    }
}
