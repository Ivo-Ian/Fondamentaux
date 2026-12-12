-- Historique des mouvements de stock (MySQL).
-- produits.stock reste la quantite courante (cache) : elle doit etre mise a jour
-- dans la meme transaction que l'insertion du mouvement (cote application).
-- quantite est signee : positive pour une entree, negative pour une sortie/vente.

CREATE TABLE IF NOT EXISTS `types_mouvement_stock` (
    `id`      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `libelle` VARCHAR(50)  NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_types_mouvement_stock_libelle` (`libelle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mouvements_stock` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `produit_id`     INT UNSIGNED NOT NULL,
    `type_id`        INT UNSIGNED NOT NULL,
    `quantite`       INT          NOT NULL,
    `stock_apres`    INT          NOT NULL,
    `commande_id`    INT UNSIGNED NULL,
    `utilisateur_id` INT UNSIGNED NULL,
    `motif`          VARCHAR(255) NULL,
    `cree_le`        DATETIME     NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_mouvements_stock_produit` (`produit_id`, `cree_le`),
    KEY `idx_mouvements_stock_commande` (`commande_id`),
    CONSTRAINT `fk_mouvements_stock_produit`
        FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`),
    CONSTRAINT `fk_mouvements_stock_type`
        FOREIGN KEY (`type_id`) REFERENCES `types_mouvement_stock` (`id`),
    CONSTRAINT `fk_mouvements_stock_commande`
        FOREIGN KEY (`commande_id`) REFERENCES `commandes` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_mouvements_stock_utilisateur`
        FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `types_mouvement_stock` (`libelle`) VALUES
    ('entree'), ('sortie'), ('ajustement'), ('vente'), ('annulation');
