<?php
declare(strict_types=1);

namespace Tests\Unit;

use App\Repository\ClientRepository;
use App\Repository\CommandeRepository;
use App\Repository\JournalRepository;
use App\Repository\ProduitRepository;
use App\Service\CorbeilleService;
use App\Service\JournalService;
use App\Utils\Messages;
use flight\database\SimplePdo;
use PHPUnit\Framework\TestCase;

final class CorbeilleTest extends TestCase
{
    /** @var SimplePdo */
    private $db;

    /** @var CorbeilleService */
    private $service;

    protected function setUp(): void
    {
        $this->db = new SimplePdo('sqlite::memory:');
        $this->db->exec('PRAGMA foreign_keys = ON');
        foreach (self::schema() as $sql) {
            $this->db->exec($sql);
        }
        $this->graines();

        $this->service = new CorbeilleService(
            new ClientRepository($this->db),
            new ProduitRepository($this->db),
            new CommandeRepository($this->db),
            new JournalService(new JournalRepository($this->db))
        );
    }

    public function testListeNeContientQueLesElementsSupprimes(): void
    {
        $clientActif = $this->creerClient('Actif', null);
        $clientSupprime = $this->creerClient('Supprime', '2026-12-01 10:00:00');
        $produitSupprime = $this->creerProduit('ECR-900', '2026-12-01 10:00:00');
        $commandeSupprimee = $this->creerCommande($clientActif, '2026-12-01 10:00:00');

        $corbeille = $this->service->listerCorbeille();

        self::assertCount(1, $corbeille['clients']);
        self::assertSame($clientSupprime, $corbeille['clients'][0]['id']);
        self::assertCount(1, $corbeille['produits']);
        self::assertSame($produitSupprime, $corbeille['produits'][0]['id']);
        self::assertCount(1, $corbeille['commandes']);
        self::assertSame($commandeSupprimee, $corbeille['commandes'][0]['id']);
    }

    public function testRestaurerClientSupprimeLeRemetEnListeEtJournalise(): void
    {
        $id = $this->creerClient('Rakoto', '2026-12-01 10:00:00');

        $resultat = $this->service->restaurer('clients', $id, 2);

        self::assertTrue($resultat['ok']);
        self::assertNull($this->supprimeLe('clients', $id));
        $journal = $this->dernierJournal('restauration');
        self::assertNotNull($journal);
        self::assertSame('clients', $journal['entite']);
        self::assertSame($id, (int) $journal['entite_id']);
        self::assertSame(2, (int) $journal['utilisateur_id']);
    }

    public function testRestaurerProduitEtCommande(): void
    {
        $produitId = $this->creerProduit('ECR-901', '2026-12-01 10:00:00');
        $clientId = $this->creerClient('Rasoa', null);
        $commandeId = $this->creerCommande($clientId, '2026-12-01 10:00:00');

        self::assertTrue($this->service->restaurer('produits', $produitId, 3)['ok']);
        self::assertTrue($this->service->restaurer('commandes', $commandeId, 3)['ok']);
        self::assertNull($this->supprimeLe('produits', $produitId));
        self::assertNull($this->supprimeLe('commandes', $commandeId));
    }

    public function testRestaurerRefuseEntiteInconnueEtElementActif(): void
    {
        $idActif = $this->creerClient('Actif', null);

        $entiteInconnue = $this->service->restaurer('utilisateurs', $idActif, 2);
        self::assertFalse($entiteInconnue['ok']);
        self::assertSame(Messages::CORBEILLE_ENTITE_INVALIDE, $entiteInconnue['erreurs']['general']);

        $actif = $this->service->restaurer('clients', $idActif, 2);
        self::assertFalse($actif['ok']);
        self::assertSame(Messages::CORBEILLE_INTROUVABLE, $actif['erreurs']['general']);
        self::assertNull($this->supprimeLe('clients', $idActif));
    }

    public function testSupprimerDefinitivementClientSansCommande(): void
    {
        $id = $this->creerClient('SansCommande', '2026-12-01 10:00:00');

        $resultat = $this->service->supprimerDefinitivement('clients', $id, 1);

        self::assertTrue($resultat['ok']);
        self::assertSame(0, $this->compter('clients', $id));
        $journal = $this->dernierJournal('suppression');
        self::assertNotNull($journal);
        self::assertSame('clients', $journal['entite']);
        $details = json_decode((string) $journal['details'], true);
        self::assertSame(['mode' => 'definitive'], $details);
    }

    public function testSupprimerDefinitivementClientAvecCommandesEstRefuse(): void
    {
        $id = $this->creerClient('AvecCommandes', '2026-12-01 10:00:00');
        $this->creerCommande($id, null);

        $resultat = $this->service->supprimerDefinitivement('clients', $id, 1);

        self::assertFalse($resultat['ok']);
        self::assertSame(Messages::CORBEILLE_CLIENT_AVEC_COMMANDES, $resultat['erreurs']['general']);
        self::assertSame(1, $this->compter('clients', $id));
        self::assertNotNull($this->supprimeLe('clients', $id));
    }

    public function testSupprimerDefinitivementProduitReferenceEstRefuse(): void
    {
        $produitId = $this->creerProduit('ECR-902', '2026-12-01 10:00:00');
        $clientId = $this->creerClient('Cliente', null);
        $commandeId = $this->creerCommande($clientId, null);
        $this->db->runQuery(
            'INSERT INTO lignes_commande (commande_id, produit_id, quantite, prix_unitaire) VALUES (?, ?, 1, 500)',
            [$commandeId, $produitId]
        );

        $resultat = $this->service->supprimerDefinitivement('produits', $produitId, 1);

        self::assertFalse($resultat['ok']);
        self::assertSame(Messages::CORBEILLE_PRODUIT_AVEC_LIGNES, $resultat['erreurs']['general']);
        self::assertSame(1, $this->compter('produits', $produitId));
    }

    public function testSupprimerDefinitivementProduitSansLignes(): void
    {
        $id = $this->creerProduit('ECR-903', '2026-12-01 10:00:00');

        $resultat = $this->service->supprimerDefinitivement('produits', $id, 1);

        self::assertTrue($resultat['ok']);
        self::assertSame(0, $this->compter('produits', $id));
    }

    public function testSupprimerDefinitivementCommandeEmporteSesLignes(): void
    {
        $clientId = $this->creerClient('Cliente', null);
        $produitId = $this->creerProduit('ECR-904', null);
        $commandeId = $this->creerCommande($clientId, '2026-12-01 10:00:00');
        $this->db->runQuery(
            'INSERT INTO lignes_commande (commande_id, produit_id, quantite, prix_unitaire) VALUES (?, ?, 2, 500)',
            [$commandeId, $produitId]
        );

        $resultat = $this->service->supprimerDefinitivement('commandes', $commandeId, 1);

        self::assertTrue($resultat['ok']);
        self::assertSame(0, $this->compter('commandes', $commandeId));
        self::assertSame(0, $this->compterLignes($commandeId));
        // Le produit référencé reste en base.
        self::assertSame(1, $this->compter('produits', $produitId));
    }

    public function testSupprimerDefinitivementRefuseUnElementActif(): void
    {
        $id = $this->creerClient('Actif', null);

        $resultat = $this->service->supprimerDefinitivement('clients', $id, 1);

        self::assertFalse($resultat['ok']);
        self::assertSame(Messages::CORBEILLE_INTROUVABLE, $resultat['erreurs']['general']);
        self::assertSame(1, $this->compter('clients', $id));
    }

    private function creerClient(string $nom, ?string $supprimeLe): int
    {
        $this->db->runQuery(
            'INSERT INTO clients (nom, cree_le, supprime_le) VALUES (?, ?, ?)',
            [$nom, '2026-11-01 09:00:00', $supprimeLe]
        );

        return (int) $this->db->lastInsertId();
    }

    private function creerProduit(string $reference, ?string $supprimeLe): int
    {
        $this->db->runQuery(
            'INSERT INTO produits (categorie_id, reference, nom, prix_unitaire, stock, seuil_alerte, supprime_le)
             VALUES (1, ?, ?, 500, 10, 2, ?)',
            [$reference, 'Produit ' . $reference, $supprimeLe]
        );

        return (int) $this->db->lastInsertId();
    }

    private function creerCommande(int $clientId, ?string $supprimeLe): int
    {
        $this->db->runQuery(
            'INSERT INTO commandes (client_id, utilisateur_id, statut_id, date_commande, supprime_le)
             VALUES (?, 3, 1, ?, ?)',
            [$clientId, '2026-11-03 09:15:00', $supprimeLe]
        );

        return (int) $this->db->lastInsertId();
    }

    private function supprimeLe(string $table, int $id): ?string
    {
        $row = $this->db->fetchRow("SELECT supprime_le FROM {$table} WHERE id = ?", [$id]);
        if ($row === null || $row['supprime_le'] === null) {
            return null;
        }

        return (string) $row['supprime_le'];
    }

    private function compter(string $table, int $id): int
    {
        $valeurs = $this->db->fetchColumn("SELECT COUNT(*) FROM {$table} WHERE id = ?", [$id]);

        return (int) ($valeurs[0] ?? 0);
    }

    private function compterLignes(int $commandeId): int
    {
        $valeurs = $this->db->fetchColumn(
            'SELECT COUNT(*) FROM lignes_commande WHERE commande_id = ?',
            [$commandeId]
        );

        return (int) ($valeurs[0] ?? 0);
    }

    /**
     * @return array<string, mixed>|null
     */
    private function dernierJournal(string $type): ?array
    {
        $row = $this->db->fetchRow(
            'SELECT j.entite, j.entite_id, j.utilisateur_id, j.details
             FROM journal_actions j
             INNER JOIN types_action t ON t.id = j.type_action_id
             WHERE t.libelle = ?
             ORDER BY j.id DESC',
            [$type]
        );

        if ($row === null) {
            return null;
        }
        $out = [];
        foreach ($row as $cle => $valeur) {
            $out[$cle] = $valeur;
        }

        return $out;
    }

    private function graines(): void
    {
        $this->db->exec("INSERT INTO roles (id, libelle) VALUES (1, 'utilisateur'), (2, 'gestionnaire'), (3, 'administrateur')");
        $this->db->exec("INSERT INTO statuts_commande (id, libelle) VALUES (1, 'en_attente')");
        $this->db->exec(
            "INSERT INTO types_action (libelle) VALUES
             ('creation'), ('modification'), ('suppression'), ('restauration'),
             ('connexion'), ('refus_acces'), ('changement_role')"
        );
        $this->db->exec("INSERT INTO categories (id, nom, description) VALUES (1, 'Écriture', NULL)");
        $this->db->exec(
            "INSERT INTO utilisateurs (id, nom, email, mot_de_passe_hash, role_id, langue_id, notifications, est_actif, tentatives_echec, cree_le)
             VALUES (1, 'Admin', 'admin@papeterie.test', 'hash-admin', 3, 1, 1, 1, 0, '2026-11-01 09:00:00'),
                    (2, 'Gestion', 'gestion@papeterie.test', 'hash-gestion', 2, 1, 1, 1, 0, '2026-11-01 09:00:00'),
                    (3, 'Lala', 'lala@papeterie.test', 'hash-lala', 1, 1, 1, 1, 0, '2026-11-01 09:00:00')"
        );
    }

    /**
     * @return list<string>
     */
    private static function schema(): array
    {
        return [
            'CREATE TABLE roles (id INTEGER PRIMARY KEY, libelle TEXT NOT NULL UNIQUE)',
            'CREATE TABLE utilisateurs (
                id INTEGER PRIMARY KEY, nom TEXT NOT NULL, email TEXT NOT NULL UNIQUE,
                mot_de_passe_hash TEXT NOT NULL, role_id INTEGER NOT NULL, langue_id INTEGER NOT NULL,
                notifications INTEGER NOT NULL, est_actif INTEGER NOT NULL, email_verifie_le TEXT,
                tentatives_echec INTEGER NOT NULL, bloque_jusqua TEXT, cree_le TEXT NOT NULL,
                FOREIGN KEY (role_id) REFERENCES roles(id)
            )',
            'CREATE TABLE types_action (id INTEGER PRIMARY KEY, libelle TEXT NOT NULL UNIQUE)',
            'CREATE TABLE journal_actions (
                id INTEGER PRIMARY KEY AUTOINCREMENT, utilisateur_id INTEGER, type_action_id INTEGER NOT NULL,
                entite TEXT, entite_id INTEGER, details TEXT, cree_le TEXT NOT NULL,
                FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE SET NULL,
                FOREIGN KEY (type_action_id) REFERENCES types_action(id)
            )',
            'CREATE TABLE categories (id INTEGER PRIMARY KEY, nom TEXT NOT NULL UNIQUE, description TEXT)',
            'CREATE TABLE clients (
                id INTEGER PRIMARY KEY AUTOINCREMENT, nom TEXT NOT NULL, prenom TEXT, email TEXT UNIQUE,
                telephone TEXT, adresse TEXT, cree_par INTEGER, cree_le TEXT NOT NULL, supprime_le TEXT,
                FOREIGN KEY (cree_par) REFERENCES utilisateurs(id) ON DELETE SET NULL
            )',
            'CREATE TABLE produits (
                id INTEGER PRIMARY KEY AUTOINCREMENT, categorie_id INTEGER NOT NULL,
                reference TEXT NOT NULL UNIQUE, nom TEXT NOT NULL, description TEXT,
                prix_unitaire REAL NOT NULL, stock INTEGER NOT NULL, seuil_alerte INTEGER NOT NULL,
                supprime_le TEXT, FOREIGN KEY (categorie_id) REFERENCES categories(id)
            )',
            'CREATE TABLE statuts_commande (id INTEGER PRIMARY KEY, libelle TEXT NOT NULL UNIQUE)',
            'CREATE TABLE commandes (
                id INTEGER PRIMARY KEY AUTOINCREMENT, client_id INTEGER NOT NULL, utilisateur_id INTEGER,
                statut_id INTEGER NOT NULL, date_commande TEXT NOT NULL, note TEXT, supprime_le TEXT,
                FOREIGN KEY (client_id) REFERENCES clients(id),
                FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE SET NULL,
                FOREIGN KEY (statut_id) REFERENCES statuts_commande(id)
            )',
            'CREATE TABLE lignes_commande (
                id INTEGER PRIMARY KEY AUTOINCREMENT, commande_id INTEGER NOT NULL, produit_id INTEGER NOT NULL,
                quantite INTEGER NOT NULL, prix_unitaire REAL NOT NULL,
                UNIQUE (commande_id, produit_id),
                FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
                FOREIGN KEY (produit_id) REFERENCES produits(id)
            )',
        ];
    }
}
