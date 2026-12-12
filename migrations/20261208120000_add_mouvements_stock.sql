-- Historique des mouvements de stock (SQLite).
-- produits.stock reste la quantite courante (cache) : elle doit etre mise a jour
-- dans la meme transaction que l'insertion du mouvement (cote application).
-- quantite est signee : positive pour une entree, negative pour une sortie/vente.

CREATE TABLE IF NOT EXISTS types_mouvement_stock (
    id      INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS mouvements_stock (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    produit_id     INTEGER NOT NULL,
    type_id        INTEGER NOT NULL,
    quantite       INTEGER NOT NULL,              -- signe : + entree, - sortie
    stock_apres    INTEGER NOT NULL,              -- stock du produit apres le mouvement
    commande_id    INTEGER,                      -- renseigne pour une vente
    utilisateur_id INTEGER,                      -- auteur du mouvement
    motif          TEXT,
    cree_le        TEXT    NOT NULL,
    FOREIGN KEY (produit_id)     REFERENCES produits(id),
    FOREIGN KEY (type_id)        REFERENCES types_mouvement_stock(id),
    FOREIGN KEY (commande_id)    REFERENCES commandes(id) ON DELETE SET NULL,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE SET NULL
);

CREATE INDEX IF NOT EXISTS idx_mouvements_stock_produit
    ON mouvements_stock(produit_id, cree_le);

CREATE INDEX IF NOT EXISTS idx_mouvements_stock_commande
    ON mouvements_stock(commande_id);

INSERT INTO types_mouvement_stock (libelle) VALUES
    ('entree'), ('sortie'), ('ajustement'), ('vente'), ('annulation');
