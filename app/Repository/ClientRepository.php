<?php
declare(strict_types=1);

namespace App\Repository;

use flight\database\SimplePdo;

final class ClientRepository
{
    /** @var SimplePdo */
    private $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    /**
     * @param array{recherche?: string|null, tri?: string|null, inclureSupprimes?: bool} $filtres
     * @return list<array{id:int,nom:string,prenom:?string,email:?string,telephone:?string,adresse:?string,cree_le:string,supprime_le:?string,nb_commandes:int}>
     */
    public function listerClients(array $filtres = []): array
    {
        $conditions = [];
        $params = [];
        $inclure = !empty($filtres['inclureSupprimes']);
        if (!$inclure) {
            $conditions[] = 'c.supprime_le IS NULL';
        }
        if (isset($filtres['recherche']) && is_string($filtres['recherche'])) {
            $r = trim($filtres['recherche']);
            if ($r !== '') {
                $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $r) . '%';
                $conditions[] = '(c.nom LIKE ? ESCAPE \'\\\' OR c.prenom LIKE ? ESCAPE \'\\\' OR c.email LIKE ? ESCAPE \'\\\' OR c.telephone LIKE ? ESCAPE \'\\\')';
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
            }
        }
        $where = $conditions ? implode(' AND ', $conditions) : '1=1';

        $triCle = isset($filtres['tri']) && is_string($filtres['tri']) ? $filtres['tri'] : 'nom_asc';
        $ordre = match ($triCle) {
            'nom_desc' => 'LOWER(c.nom) DESC',
            'date_desc' => 'c.cree_le DESC',
            default => 'LOWER(c.nom) ASC',
        };

        $rows = $this->db->fetchAll(
            "SELECT c.id, c.nom, c.prenom, c.email, c.telephone, c.adresse, c.cree_le, c.supprime_le,
                    (SELECT COUNT(*) FROM commandes co WHERE co.client_id = c.id) AS nb_commandes
             FROM clients c
             WHERE {$where}
             ORDER BY {$ordre}",
            $params
        );

        $out = [];
        foreach ($rows as $row) {
            $out[] = [
                'id' => (int) $row['id'],
                'nom' => (string) $row['nom'],
                'prenom' => $row['prenom'] !== null ? (string) $row['prenom'] : null,
                'email' => $row['email'] !== null ? (string) $row['email'] : null,
                'telephone' => $row['telephone'] !== null ? (string) $row['telephone'] : null,
                'adresse' => $row['adresse'] !== null ? (string) $row['adresse'] : null,
                'cree_le' => (string) $row['cree_le'],
                'supprime_le' => $row['supprime_le'] !== null ? (string) $row['supprime_le'] : null,
                'nb_commandes' => (int) $row['nb_commandes'],
            ];
        }
        return $out;
    }

    /**
     * @return array{id:int,nom:string,prenom:?string,email:?string,telephone:?string,adresse:?string,cree_par:int|null,cree_le:string,supprime_le:?string}|null
     */
    public function trouverClient(int $id): ?array
    {
        $row = $this->db->fetchRow(
            'SELECT id, nom, prenom, email, telephone, adresse, cree_par, cree_le, supprime_le FROM clients WHERE id = ?',
            [$id]
        );
        if ($row === null) {
            return null;
        }
        return [
            'id' => (int) $row['id'],
            'nom' => (string) $row['nom'],
            'prenom' => $row['prenom'] !== null ? (string) $row['prenom'] : null,
            'email' => $row['email'] !== null ? (string) $row['email'] : null,
            'telephone' => $row['telephone'] !== null ? (string) $row['telephone'] : null,
            'adresse' => $row['adresse'] !== null ? (string) $row['adresse'] : null,
            'cree_par' => $row['cree_par'] !== null ? (int) $row['cree_par'] : null,
            'cree_le' => (string) $row['cree_le'],
            'supprime_le' => $row['supprime_le'] !== null ? (string) $row['supprime_le'] : null,
        ];
    }

    public function emailClientExiste(string $email, ?int $idIgnore = null): bool
    {
        $sql = 'SELECT id FROM clients WHERE LOWER(email) = LOWER(?)';
        $params = [$email];
        if ($idIgnore !== null) {
            $sql .= ' AND id != ?';
            $params[] = $idIgnore;
        }
        $row = $this->db->fetchRow($sql, $params);
        return $row !== null;
    }

    public function compterCommandes(int $clientId): int
    {
        $v = $this->db->fetchColumn('SELECT COUNT(*) FROM commandes WHERE client_id = ?', [$clientId]);
        return (int) ($v[0] ?? 0);
    }

    public function creerClient(string $nom, ?string $prenom, ?string $email, ?string $telephone, ?string $adresse, ?int $creePar): int
    {
        $this->db->runQuery(
            'INSERT INTO clients (nom, prenom, email, telephone, adresse, cree_par, cree_le, supprime_le) VALUES (?, ?, ?, ?, ?, ?, ?, NULL)',
            [$nom, $prenom, $email, $telephone, $adresse, $creePar, gmdate('Y-m-d H:i:s')]
        );
        return (int) $this->db->lastInsertId();
    }

    public function modifierClient(int $id, string $nom, ?string $prenom, ?string $email, ?string $telephone, ?string $adresse): bool
    {
        $stmt = $this->db->runQuery(
            'UPDATE clients SET nom = ?, prenom = ?, email = ?, telephone = ?, adresse = ? WHERE id = ? AND supprime_le IS NULL',
            [$nom, $prenom, $email, $telephone, $adresse, $id]
        );
        return $stmt->rowCount() > 0;
    }

    public function supprimerClient(int $id): bool
    {
        $stmt = $this->db->runQuery(
            'UPDATE clients SET supprime_le = ? WHERE id = ? AND supprime_le IS NULL',
            [gmdate('Y-m-d H:i:s'), $id]
        );
        return $stmt->rowCount() > 0;
    }

    public function restaurerClient(int $id): bool
    {
        $stmt = $this->db->runQuery('UPDATE clients SET supprime_le = NULL WHERE id = ? AND supprime_le IS NOT NULL', [$id]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Soft-deleted clients (corbeille), most recently deleted first.
     *
     * @return list<array{id:int,nom:string,prenom:?string,email:?string,telephone:?string,cree_le:string,supprime_le:string,nb_commandes:int}>
     */
    public function listerClientsSupprimes(): array
    {
        $rows = $this->db->fetchAll(
            "SELECT c.id, c.nom, c.prenom, c.email, c.telephone, c.cree_le, c.supprime_le,
                    (SELECT COUNT(*) FROM commandes co WHERE co.client_id = c.id) AS nb_commandes
             FROM clients c
             WHERE c.supprime_le IS NOT NULL
             ORDER BY c.supprime_le DESC, c.id DESC"
        );

        $out = [];
        foreach ($rows as $row) {
            $out[] = [
                'id' => (int) $row['id'],
                'nom' => (string) $row['nom'],
                'prenom' => $row['prenom'] !== null ? (string) $row['prenom'] : null,
                'email' => $row['email'] !== null ? (string) $row['email'] : null,
                'telephone' => $row['telephone'] !== null ? (string) $row['telephone'] : null,
                'cree_le' => (string) $row['cree_le'],
                'supprime_le' => (string) $row['supprime_le'],
                'nb_commandes' => (int) $row['nb_commandes'],
            ];
        }
        return $out;
    }

    /**
     * A soft-deleted client by id (corbeille only), null when absent or active.
     *
     * @return array{id:int,nom:string,prenom:?string,email:?string,telephone:?string,adresse:?string,cree_par:int|null,cree_le:string,supprime_le:string}|null
     */
    public function trouverClientSupprime(int $id): ?array
    {
        $row = $this->db->fetchRow(
            'SELECT id, nom, prenom, email, telephone, adresse, cree_par, cree_le, supprime_le
             FROM clients WHERE id = ? AND supprime_le IS NOT NULL',
            [$id]
        );
        if ($row === null) {
            return null;
        }
        return [
            'id' => (int) $row['id'],
            'nom' => (string) $row['nom'],
            'prenom' => $row['prenom'] !== null ? (string) $row['prenom'] : null,
            'email' => $row['email'] !== null ? (string) $row['email'] : null,
            'telephone' => $row['telephone'] !== null ? (string) $row['telephone'] : null,
            'adresse' => $row['adresse'] !== null ? (string) $row['adresse'] : null,
            'cree_par' => $row['cree_par'] !== null ? (int) $row['cree_par'] : null,
            'cree_le' => (string) $row['cree_le'],
            'supprime_le' => (string) $row['supprime_le'],
        ];
    }

    /**
     * Permanent deletion (corbeille only). Callers must check dependencies
     * first: commandes.client_id references this row without cascade.
     */
    public function supprimerDefinitivementClient(int $id): bool
    {
        $stmt = $this->db->runQuery(
            'DELETE FROM clients WHERE id = ? AND supprime_le IS NOT NULL',
            [$id]
        );
        return $stmt->rowCount() > 0;
    }
}
