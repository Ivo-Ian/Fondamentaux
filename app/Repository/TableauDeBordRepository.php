<?php

declare(strict_types=1);

namespace App\Repository;

use flight\database\SimplePdo;

/**
 * Read-only indicators and evolution series for the dashboard.
 *
 * All queries are prepared and reuse the same SQL rules as the lists
 * (soft-deleted rows excluded, totals from vue_totaux_commandes).
 */
final class TableauDeBordRepository
{
    /** @var SimplePdo */
    private $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    /**
     * @return array{
     *     clients: int,
     *     commandes: int,
     *     commandes_en_attente: int,
     *     stock_bas: int,
     *     ca: float
     * }
     */
    public function indicateurs(?string $dateDebut = null, ?string $dateFin = null): array
    {
        [$wherePeriode, $params] = $this->construireFiltrePeriode('date_commande', $dateDebut, $dateFin);

        $ca = $this->valeurFloat(
            "SELECT COALESCE(SUM(total), 0)
             FROM vue_totaux_commandes
             WHERE supprime_le IS NULL AND statut IN ('payee', 'livree'){$wherePeriode}",
            $params
        );

        [$whereCmd, $paramsCmd] = $this->construireFiltrePeriode('c.date_commande', $dateDebut, $dateFin);

        $commandes = $this->valeurInt(
            "SELECT COUNT(*) FROM commandes c WHERE c.supprime_le IS NULL{$whereCmd}",
            $paramsCmd
        );

        $enAttente = $this->valeurInt(
            "SELECT COUNT(*)
             FROM commandes c
             JOIN statuts_commande s ON s.id = c.statut_id
             WHERE c.supprime_le IS NULL AND s.libelle = 'en_attente'{$whereCmd}",
            $paramsCmd
        );

        return [
            'clients' => $this->valeurInt('SELECT COUNT(*) FROM clients WHERE supprime_le IS NULL'),
            'commandes' => $commandes,
            'commandes_en_attente' => $enAttente,
            'stock_bas' => $this->valeurInt(
                'SELECT COUNT(*) FROM produits WHERE supprime_le IS NULL AND stock <= seuil_alerte'
            ),
            'ca' => $ca,
        ];
    }

    /**
     * Returns chronological evolution points (day or month) for the chart.
     *
     * @return list<array{periode: string, ca: float, nb_commandes: int}>
     */
    public function evolutionCommandes(?string $dateDebut = null, ?string $dateFin = null, string $granularite = 'jour'): array
    {
        $longueur = $granularite === 'mois' ? 7 : 10;
        [$wherePeriode, $params] = $this->construireFiltrePeriode('date_commande', $dateDebut, $dateFin);

        $rows = $this->db->fetchAll(
            "SELECT substr(date_commande, 1, {$longueur}) AS periode,
                    COALESCE(SUM(CASE WHEN statut IN ('payee', 'livree') THEN total ELSE 0 END), 0) AS ca,
                    COUNT(*) AS nb_commandes
             FROM vue_totaux_commandes
             WHERE supprime_le IS NULL{$wherePeriode}
             GROUP BY substr(date_commande, 1, {$longueur})
             ORDER BY periode ASC",
            $params
        );

        $out = [];
        foreach ($rows as $row) {
            $out[] = [
                'periode' => (string) $row['periode'],
                'ca' => (float) $row['ca'],
                'nb_commandes' => (int) $row['nb_commandes'],
            ];
        }

        return $out;
    }

    /**
     * @return list<array{id:int,client_nom:string,client_prenom:?string,statut:string,date_commande:string,total:float}>
     */
    public function commandesRecentes(?string $dateDebut = null, ?string $dateFin = null, int $limite = 5): array
    {
        [$wherePeriode, $params] = $this->construireFiltrePeriode('c.date_commande', $dateDebut, $dateFin);
        $params[] = $limite;

        $rows = $this->db->fetchAll(
            "SELECT c.id, cl.nom AS client_nom, cl.prenom AS client_prenom,
                    s.libelle AS statut, c.date_commande, COALESCE(v.total, 0) AS total
             FROM commandes c
             JOIN clients cl ON cl.id = c.client_id
             JOIN statuts_commande s ON s.id = c.statut_id
             LEFT JOIN vue_totaux_commandes v ON v.commande_id = c.id
             WHERE c.supprime_le IS NULL{$wherePeriode}
             ORDER BY c.date_commande DESC, c.id DESC
             LIMIT ?",
            $params
        );

        $out = [];
        foreach ($rows as $row) {
            $out[] = [
                'id' => (int) $row['id'],
                'client_nom' => (string) $row['client_nom'],
                'client_prenom' => $row['client_prenom'] !== null ? (string) $row['client_prenom'] : null,
                'statut' => (string) $row['statut'],
                'date_commande' => (string) $row['date_commande'],
                'total' => (float) $row['total'],
            ];
        }

        return $out;
    }

    /**
     * @return array{0: string, 1: list<string>}
     */
    private function construireFiltrePeriode(string $colonne, ?string $dateDebut, ?string $dateFin): array
    {
        $sql = '';
        $params = [];

        if ($dateDebut !== null && $dateDebut !== '') {
            $sql .= " AND substr({$colonne}, 1, 10) >= ?";
            $params[] = $dateDebut;
        }

        if ($dateFin !== null && $dateFin !== '') {
            $sql .= " AND substr({$colonne}, 1, 10) <= ?";
            $params[] = $dateFin;
        }

        return [$sql, $params];
    }

    /**
     * @param list<int|string> $params
     */
    private function valeurInt(string $sql, array $params = []): int
    {
        $valeurs = $this->db->fetchColumn($sql, $params);

        return (int) ($valeurs[0] ?? 0);
    }

    /**
     * @param list<int|string> $params
     */
    private function valeurFloat(string $sql, array $params = []): float
    {
        $valeurs = $this->db->fetchColumn($sql, $params);

        return (float) ($valeurs[0] ?? 0.0);
    }
}
