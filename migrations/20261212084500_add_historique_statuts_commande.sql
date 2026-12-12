-- Historique des changements de statut de commande (SQLite).
-- Trace qui a modifié le statut d'une commande, de quel statut vers lequel, et quand.

CREATE TABLE IF NOT EXISTS historique_statuts_commande (
    id                INTEGER PRIMARY KEY AUTOINCREMENT,
    commande_id       INTEGER NOT NULL,
    ancien_statut_id  INTEGER,                -- NULL à la création
    nouveau_statut_id INTEGER NOT NULL,
    utilisateur_id    INTEGER,
    cree_le           TEXT    NOT NULL,
    FOREIGN KEY (commande_id)       REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (ancien_statut_id)  REFERENCES statuts_commande(id),
    FOREIGN KEY (nouveau_statut_id) REFERENCES statuts_commande(id),
    FOREIGN KEY (utilisateur_id)    REFERENCES utilisateurs(id) ON DELETE SET NULL
);

CREATE INDEX IF NOT EXISTS idx_historique_statuts_commande
    ON historique_statuts_commande(commande_id, cree_le);
