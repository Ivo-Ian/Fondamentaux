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

    /**
     * @return list<array{id:int,libelle:string}>
     */
    public function listerStatuts(): array
    {
        $rows = $this->db->fetchAll('SELECT id, libelle FROM statuts_commande ORDER BY id');

        $out = [];
        foreach ($rows as $row) {
            $out[] = [
                'id' => (int) $row['id'],
                'libelle' => (string) $row['libelle'],
            ];
        }

        return $out;
    }

    /**
     * @return int|null
     */
    public function trouverStatutId(string $libelle): ?int
    {
        $row = $this->db->fetchRow('SELECT id FROM statuts_commande WHERE libelle = ?', [$libelle]);

        return $row !== null ? (int) $row['id'] : null;
    }

    /**
     * @return list<array{id:int,commande_id:int,produit_id:int,reference:string,produit_nom:string,quantite:int,prix_unitaire:float,sous_total:float}>
     */
    public function listerLignes(int $commandeId): array
    {
        $rows = $this->db->fetchAll(
            'SELECT l.id, l.commande_id, l.produit_id, p.reference, p.nom AS produit_nom,
                    l.quantite, l.prix_unitaire,
                    (l.quantite * l.prix_unitaire) AS sous_total
             FROM lignes_commande l
             JOIN produits p ON p.id = l.produit_id
             WHERE l.commande_id = ?
             ORDER BY l.id',
            [$commandeId]
        );

        $out = [];
        foreach ($rows as $row) {
            $out[] = [
                'id' => (int) $row['id'],
                'commande_id' => (int) $row['commande_id'],
                'produit_id' => (int) $row['produit_id'],
                'reference' => (string) $row['reference'],
                'produit_nom' => (string) $row['produit_nom'],
                'quantite' => (int) $row['quantite'],
                'prix_unitaire' => (float) $row['prix_unitaire'],
                'sous_total' => (float) $row['sous_total'],
            ];
        }

        return $out;
    }

    /**
     * @return list<array{id:int,nom:string}>
     */
    public function listerClientsActifs(): array
    {
        $rows = $this->db->fetchAll(
            'SELECT id, nom FROM clients WHERE supprime_le IS NULL ORDER BY nom, id'
        );

        $out = [];
        foreach ($rows as $row) {
            $out[] = [
                'id' => (int) $row['id'],
                'nom' => (string) $row['nom'],
            ];
        }

        return $out;
    }

    /**
     * @return list<array{id:int,reference:string,nom:string,stock:int}>
     */
    public function listerProduitsActifs(): array
    {
        $rows = $this->db->fetchAll(
            'SELECT id, reference, nom, stock FROM produits WHERE supprime_le IS NULL ORDER BY reference, id'
        );

        $out = [];
        foreach ($rows as $row) {
            $out[] = [
                'id' => (int) $row['id'],
                'reference' => (string) $row['reference'],
                'nom' => (string) $row['nom'],
                'stock' => (int) $row['stock'],
            ];
        }

        return $out;
    }

    /**
     * @return float
     */
    public function totalCommande(int $commandeId): float
    {
        $valeur = $this->db->fetchColumn(
            'SELECT COALESCE(SUM(l.quantite * l.prix_unitaire), 0) FROM lignes_commande l WHERE l.commande_id = ?',
            [$commandeId]
        );

        return (float) ($valeur[0] ?? 0);
    }

    /**
     * Crée une commande, ses lignes, décrémente le stock et ajoute la ligne
     * d'historique initiale (NULL -> en_attente) dans une même transaction.
     *
     * @param array<int,int> $lignesFusionnees [produit_id => quantite]
     * @return array{ok: bool, commandeId: int|null, erreur: string|null, champ: string|null}
     */
    public function creerCommandeEnTransaction(
        int $clientId,
        ?int $utilisateurId,
        ?string $note,
        array $lignesFusionnees
    ): array {
        $client = $this->db->fetchRow(
            'SELECT id FROM clients WHERE id = ? AND supprime_le IS NULL',
            [$clientId]
        );

        if ($client === null) {
            return ['ok' => false, 'commandeId' => null, 'erreur' => 'client_invalide', 'champ' => 'client_id'];
        }

        $enAttenteId = $this->trouverStatutId('en_attente');
        if ($enAttenteId === null) {
            return ['ok' => false, 'commandeId' => null, 'erreur' => 'statut_invalide', 'champ' => 'general'];
        }

        $date = gmdate('Y-m-d H:i:s');

        foreach ($lignesFusionnees as $produitId => $quantite) {
            $produit = $this->db->fetchRow(
                'SELECT id, stock FROM produits WHERE id = ? AND supprime_le IS NULL',
                [$produitId]
            );

            if ($produit === null) {
                return ['ok' => false, 'commandeId' => null, 'erreur' => 'produit_invalide', 'champ' => 'lignes'];
            }

            if ((int) $produit['stock'] < (int) $quantite) {
                return ['ok' => false, 'commandeId' => null, 'erreur' => 'stock_insuffisant', 'champ' => 'lignes'];
            }
        }

        $this->db->beginTransaction();

        try {
            $this->db->runQuery(
                'INSERT INTO commandes (client_id, utilisateur_id, statut_id, date_commande, note, supprime_le)
                 VALUES (?, ?, ?, ?, ?, NULL)',
                [$clientId, $utilisateurId, $enAttenteId, $date, $note]
            );
            $commandeId = (int) $this->db->lastInsertId('commandes');

            foreach ($lignesFusionnees as $produitId => $quantite) {
                $prix = $this->db->fetchColumn('SELECT prix_unitaire FROM produits WHERE id = ?', [$produitId]);

                $this->db->runQuery(
                    'INSERT INTO lignes_commande (commande_id, produit_id, quantite, prix_unitaire) VALUES (?, ?, ?, ?)',
                    [$commandeId, $produitId, $quantite, $prix[0] ?? 0]
                );

                $this->db->runQuery(
                    'UPDATE produits SET stock = stock - ? WHERE id = ? AND supprime_le IS NULL',
                    [$quantite, $produitId]
                );
            }

            $this->ajouterHistoriqueStatutDansTransaction($commandeId, null, $enAttenteId, $utilisateurId);

            $this->db->commit();

            return ['ok' => true, 'commandeId' => $commandeId, 'erreur' => null, 'champ' => null];
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            return ['ok' => false, 'commandeId' => null, 'erreur' => 'stock_insuffisant', 'champ' => 'lignes'];
        }
    }

    /**
     * Change le statut d'une commande, gère la restauration du stock en cas
     * d'annulation et ajoute la ligne d'historique, le tout en une transaction.
     *
     * @param callable(string $cible, string $actuel): ?string $valideTransition
     * @return array{ok: bool, erreur: string|null}
     */
    public function changerStatutEnTransaction(
        int $commandeId,
        string $nouveauStatutLibelle,
        callable $valideTransition,
        ?int $utilisateurId = null
    ): array {
        $commande = $this->db->fetchRow(
            'SELECT c.id, c.statut_id, s.libelle AS statut_actuel
             FROM commandes c
             JOIN statuts_commande s ON s.id = c.statut_id
             WHERE c.id = ?',
            [$commandeId]
        );

        if ($commande === null) {
            return ['ok' => false, 'erreur' => 'introuvable'];
        }

        $ancienStatutId = (int) $commande['statut_id'];
        $statutActuel = (string) $commande['statut_actuel'];

        $erreurTransition = $valideTransition($nouveauStatutLibelle, $statutActuel);
        if ($erreurTransition !== null) {
            return ['ok' => false, 'erreur' => 'statut_invalide'];
        }

        $nouveauStatutId = $this->trouverStatutId($nouveauStatutLibelle);
        if ($nouveauStatutId === null) {
            return ['ok' => false, 'erreur' => 'statut_invalide'];
        }

        $estAnnulation = $nouveauStatutLibelle === 'annulee';

        $this->db->beginTransaction();

        try {
            $this->db->runQuery(
                'UPDATE commandes SET statut_id = ? WHERE id = ?',
                [$nouveauStatutId, $commandeId]
            );

            if ($estAnnulation) {
                $this->restaurerStockCommandeDansTransaction($commandeId);
            }

            $this->ajouterHistoriqueStatutDansTransaction($commandeId, $ancienStatutId, $nouveauStatutId, $utilisateurId);

            $this->db->commit();

            return ['ok' => true, 'erreur' => null];
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            return ['ok' => false, 'erreur' => 'echec_transaction'];
        }
    }

    /**
     * Ajoute une ligne d'historique de changement de statut (appelée dans une transaction ouverte).
     *
     * @param int|null $ancienStatutId NULL à la création
     */
    private function ajouterHistoriqueStatutDansTransaction(
        int $commandeId,
        ?int $ancienStatutId,
        int $nouveauStatutId,
        ?int $utilisateurId
    ): void {
        $this->db->runQuery(
            'INSERT INTO historique_statuts_commande
             (commande_id, ancien_statut_id, nouveau_statut_id, utilisateur_id, cree_le)
             VALUES (?, ?, ?, ?, ?)',
            [$commandeId, $ancienStatutId, $nouveauStatutId, $utilisateurId, gmdate('Y-m-d H:i:s')]
        );
    }

    /**
     * Restaure le stock des produits d'une commande annulée (appelé dans une transaction ouverte).
     */
    private function restaurerStockCommandeDansTransaction(int $commandeId): void
    {
        $lignes = $this->db->fetchAll(
            'SELECT produit_id, quantite FROM lignes_commande WHERE commande_id = ?',
            [$commandeId]
        );

        foreach ($lignes as $ligne) {
            $this->db->runQuery(
                'UPDATE produits SET stock = stock + ? WHERE id = ? AND supprime_le IS NULL',
                [(int) $ligne['quantite'], (int) $ligne['produit_id']]
            );
        }
    }

    /**
     * Ajoute une ligne d'historique de changement de statut.
     *
     * @param int|null $ancienId NULL à la création
     */
    public function ajouterHistoriqueStatut(int $commandeId, ?int $ancienId, int $nouveauId, ?int $utilisateurId): void
    {
        $this->db->runQuery(
            'INSERT INTO historique_statuts_commande
             (commande_id, ancien_statut_id, nouveau_statut_id, utilisateur_id, cree_le)
             VALUES (?, ?, ?, ?, ?)',
            [$commandeId, $ancienId, $nouveauId, $utilisateurId, gmdate('Y-m-d H:i:s')]
        );
    }

    /**
     * @return list<array{
     *     id:int,
     *     commande_id:int,
     *     ancien_statut_id:?int,
     *     ancien_statut_libelle:?string,
     *     nouveau_statut_id:int,
     *     nouveau_statut_libelle:string,
     *     utilisateur_id:?int,
     *     utilisateur_nom:?string,
     *     cree_le:string
     * }>
     */
    public function listerHistoriqueStatuts(int $commandeId): array
    {
        $rows = $this->db->fetchAll(
            'SELECT h.id, h.commande_id, h.ancien_statut_id, sa.libelle AS ancien_statut_libelle,
                    h.nouveau_statut_id, sn.libelle AS nouveau_statut_libelle,
                    h.utilisateur_id, u.nom AS utilisateur_nom, h.cree_le
             FROM historique_statuts_commande h
             LEFT JOIN statuts_commande sa ON sa.id = h.ancien_statut_id
             JOIN statuts_commande sn ON sn.id = h.nouveau_statut_id
             LEFT JOIN utilisateurs u ON u.id = h.utilisateur_id
             WHERE h.commande_id = ?
             ORDER BY h.cree_le ASC, h.id ASC',
            [$commandeId]
        );

        $out = [];
        foreach ($rows as $row) {
            $out[] = [
                'id' => (int) $row['id'],
                'commande_id' => (int) $row['commande_id'],
                'ancien_statut_id' => $row['ancien_statut_id'] !== null ? (int) $row['ancien_statut_id'] : null,
                'ancien_statut_libelle' => $row['ancien_statut_libelle'] !== null ? (string) $row['ancien_statut_libelle'] : null,
                'nouveau_statut_id' => (int) $row['nouveau_statut_id'],
                'nouveau_statut_libelle' => (string) $row['nouveau_statut_libelle'],
                'utilisateur_id' => $row['utilisateur_id'] !== null ? (int) $row['utilisateur_id'] : null,
                'utilisateur_nom' => $row['utilisateur_nom'] !== null ? (string) $row['utilisateur_nom'] : null,
                'cree_le' => (string) $row['cree_le'],
            ];
        }

        return $out;
    }
}
