<?php

declare(strict_types=1);

namespace App\Repository;

use flight\database\SimplePdo;

/**
 * Read-only indicators for the dashboard.
 *
 * All queries are prepared and reuse the same SQL rules as the lists
 * (soft-deleted rows excluded, totals from the SQL view).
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
     * @return array{clients: int, commandes: int, stock_bas: int, ca: int}
     */
    public function indicateurs(): array
    {
        return [
            'clients' => $this->valeur('SELECT COUNT(*) FROM clients WHERE supprime_le IS NULL'),
            'commandes' => $this->valeur('SELECT COUNT(*) FROM commandes WHERE supprime_le IS NULL'),
            'stock_bas' => $this->valeur(
                'SELECT COUNT(*) FROM produits WHERE supprime_le IS NULL AND stock <= seuil_alerte'
            ),
            'ca' => $this->valeur(
                "SELECT COALESCE(SUM(total), 0) FROM vue_totaux_commandes
                 WHERE supprime_le IS NULL AND statut IN ('payee', 'livree')"
            ),
        ];
    }

    /**
     * First column of the first row, as an integer.
     */
    private function valeur(string $sql): int
    {
        $valeurs = $this->db->fetchColumn($sql);

        return (int) ($valeurs[0] ?? 0);
    }
}
