<?php
declare(strict_types=1);

namespace App\Repository;

use flight\database\SimplePdo;
use Throwable;

/**
 * Data access and transactional operations for client orders (commandes & lignes_commande).
 */
final class CommandeRepository
{
    /** @var array<string, string> */
    private const TRIS_AUTORISES = [
        'date_desc' => 'c.date_commande DESC, c.id DESC',
        'date_asc' => 'c.date_commande ASC, c.id ASC',
        'total_desc' => 'total DESC, c.id DESC',
        'total_asc' => 'total ASC, c.id ASC',
    ];
    /** @var SimplePdo */
    private $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    /**
     * @param array{
     *     rechercheClient?: string|null,
     *     statutId?: int|null,
     *     dateDebut?: string|null,
     *     dateFin?: string|null,
     *     inclureSupprimes?: bool,
     *     tri?: string|null,
     *     limite?: int|null,
     *     decalage?: int|null
     * } $filtres
     * @return list<array{
     *     id:int,
     *     client_id:int,
     *     client_nom:string,
     *     client_prenom:?string,
     *     utilisateur_id:?int,
     *     utilisateur_nom:?string,
     *     statut_id:int,
     *     statut:string,
     *     date_commande:string,
     *     note:?string,
     *     supprime_le:?string,
     *     nb_articles:int,
     *     total:float
     * }>
     */
    public function listerCommandes(array $filtres = []): array
    {
        [$where, $params] = $this->construireWhere($filtres);

        $triCle = isset($filtres['tri']) && is_string($filtres['tri']) ? $filtres['tri'] : 'date_desc';
        $ordre = self::TRIS_AUTORISES[$triCle] ?? self::TRIS_AUTORISES['date_desc'];

        $sql = "SELECT c.id, c.client_id, cl.nom AS client_nom, cl.prenom AS client_prenom,
                       c.utilisateur_id, u.nom AS utilisateur_nom,
                       c.statut_id, s.libelle AS statut,
                       c.date_commande, c.note, c.supprime_le,
                       COALESCE((SELECT SUM(l.quantite) FROM lignes_commande l WHERE l.commande_id = c.id), 0) AS nb_articles,
                       COALESCE(v.total, 0) AS total
                FROM commandes c
                JOIN clients cl ON cl.id = c.client_id
                JOIN statuts_commande s ON s.id = c.statut_id
                LEFT JOIN utilisateurs u ON u.id = c.utilisateur_id
                LEFT JOIN vue_totaux_commandes v ON v.commande_id = c.id
                WHERE {$where}
                ORDER BY {$ordre}";

        if (isset($filtres['limite']) && is_int($filtres['limite']) && $filtres['limite'] > 0) {
            $decalage = isset($filtres['decalage']) && is_int($filtres['decalage']) && $filtres['decalage'] >= 0
                ? $filtres['decalage']
                : 0;
            $sql .= ' LIMIT ? OFFSET ?';
            $params[] = $filtres['limite'];
            $params[] = $decalage;
        }

        $rows = $this->db->fetchAll($sql, $params);
        $out = [];
        foreach ($rows as $row) {
            $out[] = [
                'id' => (int) $row['id'],
                'client_id' => (int) $row['client_id'],
                'client_nom' => (string) $row['client_nom'],
                'client_prenom' => $row['client_prenom'] !== null ? (string) $row['client_prenom'] : null,
                'utilisateur_id' => $row['utilisateur_id'] !== null ? (int) $row['utilisateur_id'] : null,
                'utilisateur_nom' => $row['utilisateur_nom'] !== null ? (string) $row['utilisateur_nom'] : null,
                'statut_id' => (int) $row['statut_id'],
                'statut' => (string) $row['statut'],
                'date_commande' => (string) $row['date_commande'],
                'note' => $row['note'] !== null ? (string) $row['note'] : null,
                'supprime_le' => $row['supprime_le'] !== null ? (string) $row['supprime_le'] : null,
                'nb_articles' => (int) $row['nb_articles'],
                'total' => (float) $row['total'],
            ];
        }

        return $out;
    }

    /**
     * @param array{
     *     rechercheClient?: string|null,
     *     statutId?: int|null,
     *     dateDebut?: string|null,
     *     dateFin?: string|null,
     *     inclureSupprimes?: bool
     * } $filtres
     */
    public function compterCommandes(array $filtres = []): int
    {
        [$where, $params] = $this->construireWhere($filtres);

        $valeurs = $this->db->fetchColumn(
            "SELECT COUNT(*)
             FROM commandes c
             JOIN clients cl ON cl.id = c.client_id
             JOIN statuts_commande s ON s.id = c.statut_id
             WHERE {$where}",
            $params
        );

        return (int) ($valeurs[0] ?? 0);
    }

    /**
     * @return array{
     *     id:int,
     *     client_id:int,
     *     client_nom:string,
     *     client_prenom:?string,
     *     client_email:?string,
     *     client_telephone:?string,
     *     utilisateur_id:?int,
     *     utilisateur_nom:?string,
     *     statut_id:int,
     *     statut:string,
     *     date_commande:string,
     *     note:?string,
     *     supprime_le:?string,
     *     total:float
     * }|null
     */
    public function trouverCommande(int $id): ?array
    {
        $row = $this->db->fetchRow(
            'SELECT c.id, c.client_id, cl.nom AS client_nom, cl.prenom AS client_prenom,
                    cl.email AS client_email, cl.telephone AS client_telephone,
                    c.utilisateur_id, u.nom AS utilisateur_nom,
                    c.statut_id, s.libelle AS statut,
                    c.date_commande, c.note, c.supprime_le,
                    COALESCE(v.total, 0) AS total
             FROM commandes c
             JOIN clients cl ON cl.id = c.client_id
             JOIN statuts_commande s ON s.id = c.statut_id
             LEFT JOIN utilisateurs u ON u.id = c.utilisateur_id
             LEFT JOIN vue_totaux_commandes v ON v.commande_id = c.id
             WHERE c.id = ?',
            [$id]
        );

        if ($row === null) {
            return null;
        }

        return [
            'id' => (int) $row['id'],
            'client_id' => (int) $row['client_id'],
            'client_nom' => (string) $row['client_nom'],
            'client_prenom' => $row['client_prenom'] !== null ? (string) $row['client_prenom'] : null,
            'client_email' => $row['client_email'] !== null ? (string) $row['client_email'] : null,
            'client_telephone' => $row['client_telephone'] !== null ? (string) $row['client_telephone'] : null,
            'utilisateur_id' => $row['utilisateur_id'] !== null ? (int) $row['utilisateur_id'] : null,
            'utilisateur_nom' => $row['utilisateur_nom'] !== null ? (string) $row['utilisateur_nom'] : null,
            'statut_id' => (int) $row['statut_id'],
            'statut' => (string) $row['statut'],
            'date_commande' => (string) $row['date_commande'],
            'note' => $row['note'] !== null ? (string) $row['note'] : null,
            'supprime_le' => $row['supprime_le'] !== null ? (string) $row['supprime_le'] : null,
            'total' => (float) $row['total'],
        ];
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
     * by the ON DELETE CASCADE foreign key.
     */
    public function supprimerDefinitivementCommande(int $id): bool
    {
        $stmt = $this->db->runQuery(
            'DELETE FROM commandes WHERE id = ? AND supprime_le IS NOT NULL',
            [$id]
        );

        return $stmt->rowCount() > 0;
    }

    /**
     * @param array{
     *     rechercheClient?: string|null,
     *     statutId?: int|null,
     *     dateDebut?: string|null,
     *     dateFin?: string|null,
     *     inclureSupprimes?: bool
     * } $filtres
     * @return array{0: string, 1: list<int|string>}
     */
    private function construireWhere(array $filtres): array
    {
        $conditions = [];
        $params = [];

        if (empty($filtres['inclureSupprimes'])) {
            $conditions[] = 'c.supprime_le IS NULL';
        }

        if (isset($filtres['rechercheClient']) && is_string($filtres['rechercheClient']) && $filtres['rechercheClient'] !== '') {
            $motif = '%' . mb_strtolower($filtres['rechercheClient'], 'UTF-8') . '%';
            $conditions[] = "(LOWER(cl.nom) LIKE ? OR LOWER(COALESCE(cl.prenom, '')) LIKE ? OR CAST(c.id AS TEXT) LIKE ?)";
            $params[] = $motif;
            $params[] = $motif;
            $params[] = $motif;
        }

        if (isset($filtres['statutId']) && is_int($filtres['statutId']) && $filtres['statutId'] > 0) {
            $conditions[] = 'c.statut_id = ?';
            $params[] = $filtres['statutId'];
        }

        if (isset($filtres['dateDebut']) && is_string($filtres['dateDebut']) && $filtres['dateDebut'] !== '') {
            $conditions[] = 'substr(c.date_commande, 1, 10) >= ?';
            $params[] = $filtres['dateDebut'];
        }

        if (isset($filtres['dateFin']) && is_string($filtres['dateFin']) && $filtres['dateFin'] !== '') {
            $conditions[] = 'substr(c.date_commande, 1, 10) <= ?';
            $params[] = $filtres['dateFin'];
        }

        if (!empty($filtres['enRetardSeulement'])) {
            $conditions[] = "s.libelle IN ('en_attente', 'payee') AND c.date_commande < datetime('now', '-3 days')";
        }

        $where = $conditions !== [] ? implode(' AND ', $conditions) : '1=1';

        return [$where, $params];
    }
}
