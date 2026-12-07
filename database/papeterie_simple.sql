-- =====================================================================
-- PAPETERIE : version simple (SQLite)
-- Pas de CHECK ni de DEFAULT : les valeurs sont fournies par l'application.
-- Les champs à liste de valeurs (rôle, statut, langue, type d'action)
-- sont dans des tables de référence.
-- Mots de passe des comptes de démonstration : Passw0rd!
-- Rappel : exécuter PRAGMA foreign_keys = ON; à chaque connexion.
-- Dates au format 'AAAA-MM-JJ HH:MM:SS' (texte).
-- =====================================================================

PRAGMA foreign_keys = ON;

DROP VIEW  IF EXISTS vue_top_produits;
DROP VIEW  IF EXISTS vue_totaux_commandes;
DROP TABLE IF EXISTS journal_actions;
DROP TABLE IF EXISTS lignes_commande;
DROP TABLE IF EXISTS commandes;
DROP TABLE IF EXISTS produits;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS clients;
DROP TABLE IF EXISTS reinitialisations_mdp;
DROP TABLE IF EXISTS utilisateurs;
DROP TABLE IF EXISTS types_action;
DROP TABLE IF EXISTS statuts_commande;
DROP TABLE IF EXISTS langues;
DROP TABLE IF EXISTS roles;

-- ---------------------------------------------------------------------
-- 1. TABLES DE RÉFÉRENCE
-- ---------------------------------------------------------------------
CREATE TABLE roles (
    id      INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE statuts_commande (
    id      INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE types_action (
    id      INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

-- ---------------------------------------------------------------------
-- 2. UTILISATEURS (le rôle « Visiteur » n'est pas stocké)
-- ---------------------------------------------------------------------
CREATE TABLE utilisateurs (
    id                INTEGER PRIMARY KEY AUTOINCREMENT,
    nom               TEXT    NOT NULL,
    email             TEXT    NOT NULL UNIQUE,
    mot_de_passe_hash TEXT    NOT NULL,
    role_id           INTEGER NOT NULL,
    notifications     INTEGER NOT NULL,          -- 1 = oui, 0 = non
    est_actif         INTEGER NOT NULL,          -- 1 = oui, 0 = non
    email_verifie_le  TEXT,
    tentatives_echec  INTEGER NOT NULL,
    bloque_jusqua     TEXT,
    cree_le           TEXT    NOT NULL,
    FOREIGN KEY (role_id)   REFERENCES roles(id),
    FOREIGN KEY (langue_id) REFERENCES langues(id)
);

-- Niveau 3 : mot de passe oublié par e-mail
CREATE TABLE reinitialisations_mdp (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER NOT NULL,
    jeton_hash     TEXT    NOT NULL UNIQUE,
    expire_le      TEXT    NOT NULL,
    utilise_le     TEXT,
    cree_le        TEXT    NOT NULL,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

-- ---------------------------------------------------------------------
-- 3. CLIENTS (supprime_le : suppression logique / corbeille)
-- ---------------------------------------------------------------------
CREATE TABLE clients (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    nom         TEXT    NOT NULL,
    prenom      TEXT,
    email       TEXT    UNIQUE,
    telephone   TEXT,
    adresse     TEXT,
    cree_par    INTEGER,
    cree_le     TEXT    NOT NULL,
    supprime_le TEXT,
    FOREIGN KEY (cree_par) REFERENCES utilisateurs(id) ON DELETE SET NULL
);

-- ---------------------------------------------------------------------
-- 4. CATEGORIES et PRODUITS
-- ---------------------------------------------------------------------
CREATE TABLE categories (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    nom         TEXT NOT NULL UNIQUE,
    description TEXT
);

CREATE TABLE produits (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    categorie_id  INTEGER NOT NULL,
    reference     TEXT    NOT NULL UNIQUE,
    nom           TEXT    NOT NULL,
    description   TEXT,
    prix_unitaire REAL    NOT NULL,              -- en Ariary
    stock         INTEGER NOT NULL,
    seuil_alerte  INTEGER NOT NULL,
    supprime_le   TEXT,
    FOREIGN KEY (categorie_id) REFERENCES categories(id)
);

-- ---------------------------------------------------------------------
-- 5. COMMANDES et LIGNES_COMMANDE
-- ---------------------------------------------------------------------
CREATE TABLE commandes (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    client_id      INTEGER NOT NULL,
    utilisateur_id INTEGER,                      -- employé qui a saisi la commande
    statut_id      INTEGER NOT NULL,
    date_commande  TEXT    NOT NULL,
    note           TEXT,
    supprime_le    TEXT,
    FOREIGN KEY (client_id)      REFERENCES clients(id),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE SET NULL,
    FOREIGN KEY (statut_id)      REFERENCES statuts_commande(id)
);

CREATE TABLE lignes_commande (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    commande_id   INTEGER NOT NULL,
    produit_id    INTEGER NOT NULL,
    quantite      INTEGER NOT NULL,
    prix_unitaire REAL    NOT NULL,              -- prix figé au moment de la vente
    UNIQUE (commande_id, produit_id),
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (produit_id)  REFERENCES produits(id)
);

-- ---------------------------------------------------------------------
-- 6. JOURNAL_ACTIONS (niveau 3)
-- ---------------------------------------------------------------------
CREATE TABLE journal_actions (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id  INTEGER,
    type_action_id  INTEGER NOT NULL,
    entite          TEXT    NOT NULL,            -- ex. 'clients', 'commandes'
    entite_id       INTEGER,
    details         TEXT,
    cree_le         TEXT    NOT NULL,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE SET NULL,
    FOREIGN KEY (type_action_id) REFERENCES types_action(id)
);

-- ---------------------------------------------------------------------
-- 7. VUES (totaux calculés à un seul endroit)
-- ---------------------------------------------------------------------
CREATE VIEW vue_totaux_commandes AS
SELECT c.id AS commande_id,
       c.client_id,
       s.libelle AS statut,
       c.date_commande,
       c.supprime_le,
       COALESCE(SUM(l.quantite * l.prix_unitaire), 0) AS total
FROM commandes c
JOIN statuts_commande s ON s.id = c.statut_id
LEFT JOIN lignes_commande l ON l.commande_id = c.id
GROUP BY c.id, c.client_id, s.libelle, c.date_commande, c.supprime_le;

CREATE VIEW vue_top_produits AS
SELECT p.id, p.nom,
       SUM(l.quantite)                   AS quantite_vendue,
       SUM(l.quantite * l.prix_unitaire) AS chiffre_affaires
FROM lignes_commande l
JOIN commandes c         ON c.id = l.commande_id AND c.supprime_le IS NULL
JOIN statuts_commande s  ON s.id = c.statut_id AND s.libelle IN ('payee','livree')
JOIN produits p          ON p.id = l.produit_id
GROUP BY p.id, p.nom;

-- =====================================================================
-- DONNÉES DE RÉFÉRENCE
-- =====================================================================
INSERT INTO roles (libelle) VALUES
('utilisateur'), ('gestionnaire'), ('administrateur');

INSERT INTO statuts_commande (libelle) VALUES
('en_attente'), ('payee'), ('livree'), ('annulee');

INSERT INTO types_action (libelle) VALUES
('creation'), ('modification'), ('suppression'),
('restauration'), ('connexion'), ('refus_acces');

-- =====================================================================
-- JEU DE DONNÉES DE DÉMONSTRATION
-- =====================================================================
INSERT INTO utilisateurs
(nom, email, mot_de_passe_hash, role_id, langue_id, notifications, est_actif, email_verifie_le, tentatives_echec, bloque_jusqua, cree_le) VALUES
('Admin Papeterie', 'admin@papeterie.test',   '$2y$10$LLsaO5WsxkWzm4qEqgm7zODOoMCtx1Z5xiCL6kslOEQnCrGEjFGP2', 3, 1, 1, 1, '2026-12-01 08:00:00', 0, NULL, '2026-12-01 08:00:00'),
('Hery Gestion',    'gestion@papeterie.test', '$2y$10$LLsaO5WsxkWzm4qEqgm7zODOoMCtx1Z5xiCL6kslOEQnCrGEjFGP2', 2, 1, 1, 1, '2026-12-01 08:00:00', 0, NULL, '2026-12-01 08:00:00'),
('Lala Caisse',     'lala@papeterie.test',    '$2y$10$LLsaO5WsxkWzm4qEqgm7zODOoMCtx1Z5xiCL6kslOEQnCrGEjFGP2', 1, 1, 1, 1, '2026-12-01 08:00:00', 0, NULL, '2026-12-01 08:00:00'),
('Toky Caisse',     'toky@papeterie.test',    '$2y$10$LLsaO5WsxkWzm4qEqgm7zODOoMCtx1Z5xiCL6kslOEQnCrGEjFGP2', 1, 1, 1, 1, '2026-12-01 08:00:00', 0, NULL, '2026-12-01 08:00:00');

INSERT INTO categories (nom, description) VALUES
('Écriture',    'Stylos, crayons, marqueurs'),
('Papier',      'Cahiers, ramettes, blocs-notes'),
('Fournitures', 'Règles, gommes, trousses, agrafeuses'),
('Scolaire',    'Cartables, classeurs, chemises');

INSERT INTO produits (categorie_id, reference, nom, description, prix_unitaire, stock, seuil_alerte, supprime_le) VALUES
(1, 'ECR-001', 'Stylo bille bleu',         'Pièce unitaire',         500, 120, 20, NULL),
(1, 'ECR-002', 'Stylo bille rouge',        'Pièce unitaire',         500,  90, 20, NULL),
(1, 'ECR-003', 'Crayon HB',                'Crayon à papier',        300, 150, 30, NULL),
(1, 'ECR-004', 'Marqueur permanent noir',  'Pointe ronde',          1500,  25, 10, NULL),
(2, 'PAP-001', 'Cahier 96 pages',          'Petits carreaux',       1800,  80, 15, NULL),
(2, 'PAP-002', 'Cahier 192 pages',         'Grands carreaux',       3200,  40, 10, NULL),
(2, 'PAP-003', 'Ramette A4 80 g (500 f.)', 'Papier blanc',         18000,  12,  5, NULL),
(2, 'PAP-004', 'Bloc-notes A5',            '100 feuilles',          2500,   4,  5, NULL),
(3, 'FOU-001', 'Règle 30 cm',              'Plastique transparent',  800,  60, 10, NULL),
(3, 'FOU-002', 'Gomme blanche',            NULL,                     400,  70, 15, NULL),
(3, 'FOU-003', 'Agrafeuse + agrafes',      'Modèle bureau',         9500,   8,  3, NULL),
(4, 'SCO-001', 'Classeur A4 4 anneaux',    NULL,                    6000,  30,  8, NULL),
(4, 'SCO-002', 'Chemise cartonnée',        'Lot de 10',             3500,  45, 10, NULL),
(4, 'SCO-003', 'Cartable primaire',        'Modèle standard',      45000,   6,  3, NULL);

INSERT INTO clients (nom, prenom, email, telephone, adresse, cree_par, cree_le, supprime_le) VALUES
('Rakoto',   'Andry',  'andry.rakoto@example.com', '034 00 000 01', 'Antananarivo',   3, '2026-11-01 09:00:00', NULL),
('Rasoa',    'Miora',  'miora.rasoa@example.com',  '033 00 000 02', 'Ambohimanarina', 3, '2026-11-01 09:10:00', NULL),
('Randria',  'Faly',   'faly.randria@example.com', '032 00 000 03', 'Analakely',      4, '2026-11-02 10:00:00', NULL),
('Rabe',     'Njaka',  NULL,                       '034 00 000 04', 'Ivandry',        4, '2026-11-02 10:30:00', NULL),
('Ratsimba', 'Volana', 'volana.r@example.com',     '033 00 000 05', 'Itaosy',         3, '2026-11-03 11:00:00', NULL),
('École Les Lémuriens', NULL, 'contact@lemuriens.example', '020 00 000 06', 'Ankorondrano', 2, '2026-11-04 08:30:00', NULL),
('Cabinet Soa', NULL,  'achats@cabinetsoa.example','020 00 000 07', 'Behoririka',     2, '2026-11-04 09:00:00', NULL),
('Razafy',   'Tiana',  'tiana.razafy@example.com', '034 00 000 08', 'Ambanidia',      3, '2026-11-05 15:00:00', NULL);

-- statut_id : 1 en_attente, 2 payee, 3 livree, 4 annulee
INSERT INTO commandes (client_id, utilisateur_id, statut_id, date_commande, note, supprime_le) VALUES
(1, 3, 3, '2026-11-03 09:15:00', NULL, NULL),
(2, 3, 2, '2026-11-05 14:30:00', NULL, NULL),
(6, 2, 3, '2026-11-08 10:00:00', 'Fournitures de rentrée', NULL),
(3, 4, 4, '2026-11-12 16:45:00', 'Client a annulé', NULL),
(7, 2, 3, '2026-11-15 11:20:00', NULL, NULL),
(1, 3, 2, '2026-11-20 08:50:00', NULL, NULL),
(5, 4, 1, '2026-11-25 15:10:00', 'À retirer vendredi', NULL),
(8, 3, 3, '2026-12-01 09:40:00', NULL, NULL),
(6, 2, 2, '2026-12-03 13:05:00', NULL, NULL),
(4, 4, 1, '2026-12-05 17:30:00', NULL, NULL);

INSERT INTO lignes_commande (commande_id, produit_id, quantite, prix_unitaire) VALUES
(1,  1,  5,   500), (1,  5,  3,  1800),
(2,  6,  2,  3200), (2,  3, 10,   300),
(3,  5, 40,  1800), (3,  1, 60,   500), (3, 12, 20, 6000), (3, 14, 6, 45000),
(4,  4,  2,  1500),
(5,  7,  4, 18000), (5, 11,  2,  9500), (5,  8,  3,  2500),
(6,  2,  5,   500), (6, 10,  2,   400),
(7, 13,  3,  3500), (7,  9,  4,   800),
(8,  5,  2,  1800), (8,  3,  6,   300),
(9, 13, 15,  3500), (9,  6, 10,  3200),
(10, 4,  1,  1500);

-- type_action_id : 1 creation, 2 modification, 3 suppression,
--                  4 restauration, 5 connexion, 6 refus_acces
INSERT INTO journal_actions (utilisateur_id, type_action_id, entite, entite_id, details, cree_le) VALUES
(1, 5, 'utilisateurs', 1,    'Connexion administrateur',                    '2026-12-01 08:05:00'),
(3, 1, 'clients',      1,    'Création du client Rakoto Andry',             '2026-11-01 09:00:00'),
(3, 1, 'commandes',    1,    'Nouvelle commande',                           '2026-11-03 09:15:00'),
(4, 6, 'utilisateurs', NULL, 'Tentative d''accès à la gestion des comptes', '2026-12-02 10:00:00');

-- =====================================================================
-- REQUÊTES UTILES
-- =====================================================================
-- Liste des clients (pagination, tri, recherche côté serveur) :
--   SELECT id, nom, prenom, email FROM clients
--   WHERE supprime_le IS NULL AND (nom LIKE ? OR prenom LIKE ? OR email LIKE ?)
--   ORDER BY nom LIMIT 10 OFFSET 0;
--
-- Utilisateurs avec leur rôle :
--   SELECT u.nom, r.libelle AS role FROM utilisateurs u JOIN roles r ON r.id = u.role_id;
--
-- Chiffre d'affaires du mois :
--   SELECT SUM(total) FROM vue_totaux_commandes
--   WHERE supprime_le IS NULL AND statut IN ('payee','livree')
--     AND date_commande >= '2026-12-01' AND date_commande < '2027-01-01';
--
-- Produits en stock bas :
--   SELECT nom, stock, seuil_alerte FROM produits
--   WHERE supprime_le IS NULL AND stock <= seuil_alerte;
