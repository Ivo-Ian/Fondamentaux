<?php
declare(strict_types=1);

namespace App\Repository;

use flight\database\SimplePdo;

final class JournalRepository
{
    /** @var SimplePdo */
    private $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    /**
     * @return list<array{id:int,utilisateur_id:?int,type_action_id:int,entite:?string,entite_id:?int,details:?string,cree_le:string}>
     */
    public function lister(array $filtres = [], int $limite = 20, int $decalage = 0): array
    {
        $conditions = [];
        $params = [];
        if (isset($filtres['type_action_id']) && is_int($filtres['type_action_id'])) {
            $conditions[] = 'j.type_action_id = ?';
            $params[] = $filtres['type_action_id'];
        }
        if (isset($filtres['entite']) && is_string($filtres['entite']) && $filtres['entite'] !== '') {
            $conditions[] = 'j.entite = ?';
            $params[] = $filtres['entite'];
        }
        if (isset($filtres['utilisateur_id']) && is_int($filtres['utilisateur_id'])) {
            $conditions[] = 'j.utilisateur_id = ?';
            $params[] = $filtres['utilisateur_id'];
        }
        if (isset($filtres['date_debut']) && is_string($filtres['date_debut']) && $filtres['date_debut'] !== '') {
            $conditions[] = 'j.cree_le >= ?';
            $params[] = $filtres['date_debut'];
        }
        if (isset($filtres['date_fin']) && is_string($filtres['date_fin']) && $filtres['date_fin'] !== '') {
            $conditions[] = 'j.cree_le <= ?';
            $params[] = $filtres['date_fin'];
        }
        $where = $conditions ? implode(' AND ', $conditions) : '1=1';
        $rows = $this->db->fetchAll(
            "SELECT j.id, j.utilisateur_id, j.type_action_id, j.entite, j.entite_id, j.details, j.cree_le
             FROM journal_actions j
             WHERE {$where}
             ORDER BY j.cree_le DESC, j.id DESC
             LIMIT ? OFFSET ?",
            array_merge($params, [$limite, $decalage])
        );
        $out = [];
        foreach ($rows as $row) {
            $out[] = [
                'id' => (int) $row['id'],
                'utilisateur_id' => $row['utilisateur_id'] !== null ? (int) $row['utilisateur_id'] : null,
                'type_action_id' => (int) $row['type_action_id'],
                'entite' => $row['entite'] !== null ? (string) $row['entite'] : null,
                'entite_id' => $row['entite_id'] !== null ? (int) $row['entite_id'] : null,
                'details' => $row['details'] !== null ? (string) $row['details'] : null,
                'cree_le' => (string) $row['cree_le'],
            ];
        }
        return $out;
    }

    public function compter(array $filtres = []): int
    {
        $conditions = [];
        $params = [];
        if (isset($filtres['type_action_id']) && is_int($filtres['type_action_id'])) {
            $conditions[] = 'type_action_id = ?';
            $params[] = $filtres['type_action_id'];
        }
        if (isset($filtres['entite']) && is_string($filtres['entite']) && $filtres['entite'] !== '') {
            $conditions[] = 'entite = ?';
            $params[] = $filtres['entite'];
        }
        if (isset($filtres['utilisateur_id']) && is_int($filtres['utilisateur_id'])) {
            $conditions[] = 'utilisateur_id = ?';
            $params[] = $filtres['utilisateur_id'];
        }
        if (isset($filtres['date_debut']) && is_string($filtres['date_debut']) && $filtres['date_debut'] !== '') {
            $conditions[] = 'cree_le >= ?';
            $params[] = $filtres['date_debut'];
        }
        if (isset($filtres['date_fin']) && is_string($filtres['date_fin']) && $filtres['date_fin'] !== '') {
            $conditions[] = 'cree_le <= ?';
            $params[] = $filtres['date_fin'];
        }
        $where = $conditions ? implode(' AND ', $conditions) : '1=1';
        $v = $this->db->fetchColumn("SELECT COUNT(*) FROM journal_actions WHERE {$where}", $params);
        return (int) ($v[0] ?? 0);
    }

    public function enregistrer(?int $utilisateurId, int $typeActionId, ?string $entite, ?int $entiteId, ?string $details): int
    {
        $this->db->runQuery(
            'INSERT INTO journal_actions (utilisateur_id, type_action_id, entite, entite_id, details, cree_le) VALUES (?, ?, ?, ?, ?, ?)',
            [$utilisateurId, $typeActionId, $entite, $entiteId, $details, gmdate('Y-m-d H:i:s')]
        );
        return (int) $this->db->lastInsertId();
    }

    /**
     * @return list<array{id:int,libelle:string}>
     */
    public function listerTypesAction(): array
    {
        $rows = $this->db->fetchAll('SELECT id, libelle FROM types_action ORDER BY libelle');
        $out = [];
        foreach ($rows as $row) {
            $out[] = ['id' => (int) $row['id'], 'libelle' => (string) $row['libelle']];
        }
        return $out;
    }
}
