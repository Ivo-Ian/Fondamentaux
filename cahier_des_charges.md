# Cahier des charges

## Application de gestion de papeterie

**Version 1.0** · 7 décembre 2026 · Équipe **ETU004168** & **ETU004360**

> Document de référence du projet décrit dans le [README](../README.md). Il précise le besoin, les règles, les écrans, les critères d'acceptation et les points à trancher avant une mise en production.

---

## Sommaire

1. Contexte et objectifs
2. Périmètre
3. Acteurs et rôles
4. Besoins fonctionnels
5. Règles métier
6. Modèle de données
7. Parcours utilisateurs
8. Écrans et maquettes
9. Exigences non fonctionnelles
10. Contraintes techniques et qualité
11. Organisation du travail
12. Recette et critères d'acceptation
13. Risques et points à trancher
14. Livrables
15. Annexes

---

## 1. Contexte et objectifs

### 1.1. Contexte

Une petite papeterie gère aujourd'hui ses clients, son catalogue et ses commandes de façon artisanale (cahier, tableur, messages). Elle emploie quelques personnes et vend au comptoir comme sur commande à des particuliers et à des collectivités (écoles, cabinets).

L'application web doit remplacer cette gestion dispersée par un outil unique, simple et accessible depuis un navigateur, en s'appuyant sur une base **SQLite** et le framework **FlightPHP**.

### 1.2. Problématique

- Les informations clients et commandes sont dispersées et parfois dupliquées.
- Le stock et les prix sont mis à jour à la main, ce qui provoque des erreurs.
- Tout le monde n'a pas les mêmes droits, mais rien ne les contrôle.
- Le responsable n'a pas de vision rapide de l'activité (chiffre d'affaires, commandes en attente, stock bas).
- Les suppressions sont définitives, sans possibilité de restauration ni de trace.

### 1.3. Objectifs

| ID | Objectif | Indicateur de réussite |
|---|---|---|
| O1 | Centraliser clients, produits, commandes et utilisateurs dans une seule base | Un seul point de saisie ; aucune donnée métier hors base |
| O2 | Sécuriser l'accès selon le rôle | Chaque route sensible est refusée côté serveur avec une page 403 |
| O3 | Fiabiliser les montants et le stock | Total calculé par les vues SQL ; stock décrémenté dans une transaction |
| O4 | Donner une vision synthétique de l'activité | Tableau de bord avec indicateurs datés et graphique |
| O5 | Rester simple à utiliser et à maintenir | Interface responsive, parcours de démonstration complet, tests et analyse statique |

### 1.4. Équipe

- **ETU004168**
- **ETU004360**

Projet réalisé en binôme. La répartition proposée est décrite au §11.

### 1.5. Correspondance avec le README

| Section du README | Où elle est approfondie |
|---|---|
| Équipe | §1.4 |
| Technologies | §10 |
| Rôles | §3 |
| Fonctionnalités (niveaux 1 à 3) | §4 |
| Base de données | §6 |
| Installation et lancement | §10.4 |
| Comptes de démonstration | §15.2 |
| Structure du dépôt | §10.5 |
| Scénario de démonstration | §7.4 et §12.3 |
| Livrables | §14 |

---

## 2. Périmètre

### 2.1. Inclus

| Domaine | Contenu |
|---|---|
| Authentification | Inscription, connexion, déconnexion, sessions, rôles, pages protégées |
| Clients | Liste, détail, création, modification, suppression avec confirmation, corbeille |
| Produits | Catégories, produits, prix, stock, seuil d'alerte |
| Commandes | En-tête, lignes, total, statuts, décrément du stock |
| Listes | Pagination, tri, recherche et filtres côté serveur |
| Tableau de bord | Indicateurs, meilleures ventes, répartition des statuts, commandes récentes |
| Profil | Modification du nom, de l'e-mail et des préférences ; changement de mot de passe |
| Niveau 3 | Mot de passe oublié, journal des actions, corbeille, historique |

### 2.2. Exclu (dans cette version)

- Facturation, gestion TVA et comptabilité.
- Paiement en ligne et caisse.
- Gestion des fournisseurs, bons d'achat et inventaire physique.
- Multi-magasins et synchronisation temps réel.
- Application mobile native.
- Envoi d'e-mails marketing.
- Portail client en libre-service (le client n'est pas un acteur connecté).

> Toute demande hors périmètre est traitée comme une évolution et documentée avant développement.

---

## 3. Acteurs et rôles

### 3.1. Description

| Rôle | Description | Compte en base |
|---|---|---|
| **Visiteur** | Personne non connectée | Aucun (le rôle n'est pas stocké) |
| **Utilisateur** | Employé qui saisit les clients et les commandes | `roles.libelle = 'utilisateur'` |
| **Gestionnaire** | Responsable de l'activité et du catalogue | `roles.libelle = 'gestionnaire'` |
| **Administrateur** | Responsable des comptes et des droits | `roles.libelle = 'administrateur'` |

Le rôle est toujours lu en base à partir de la session. **Il ne vient jamais d'un champ de formulaire ou d'un paramètre d'URL.**

### 3.2. Matrice des droits

Légende : **Oui** = autorisé · **Non** = refusé · **Partiel** = autorisé sous condition.

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|:---:|:---:|:---:|:---:|
| S'inscrire, se connecter | Oui | Non | Non | Non |
| Se déconnecter | Non | Oui | Oui | Oui |
| Tableau de bord complet | Non | Partiel (ses commandes, sans CA global) | Oui | Oui |
| Consulter les clients | Non | Oui | Oui | Oui |
| Créer / modifier un client | Non | Oui | Oui | Oui |
| Supprimer / restaurer un client | Non | Non | Oui | Oui |
| Consulter les produits et catégories | Non | Oui | Oui | Oui |
| Créer / modifier produits et catégories | Non | Non | Oui | Oui |
| Supprimer / restaurer un produit | Non | Non | Oui | Oui |
| Consulter les commandes | Non | Oui | Oui | Oui |
| Créer une commande | Non | Oui | Oui | Oui |
| Modifier une commande en attente | Non | Partiel (les siennes) | Oui | Oui |
| Changer le statut d'une commande | Non | Non | Oui | Oui |
| Supprimer / restaurer une commande | Non | Non | Oui | Oui |
| Corbeille | Non | Non | Oui | Oui |
| Journal des actions | Non | Non | Oui | Oui |
| Gérer les comptes utilisateurs | Non | Non | Non | Oui |
| Modifier son propre profil | Non | Oui | Oui | Oui |
| Accéder aux pages 403 / 404 | Oui | Oui | Oui | Oui |

Règles complémentaires :

- Un utilisateur ne peut modifier que **ses propres commandes encore en attente**.
- Un administrateur ne peut ni se retirer ses propres droits, ni désactiver le dernier administrateur actif.
- Le rôle affiché dans le menu est celui de l'utilisateur connecté ; les entrées de menu non autorisées sont masquées, mais le contrôle serveur reste obligatoire.

---

## 4. Besoins fonctionnels

### 4.1. Conventions

- **N1 / N2 / N3** : niveau du README (socle, complet, avancé).
- **Priorité** : *Obligatoire* (recette bloquante), *Important* (recette non bloquante), *Optionnel*.
- Chaque exigence est vérifiable par au moins un test de recette (§12).

### 4.2. Niveau 1 — Socle

#### 4.2.1. Authentification et comptes

| ID | Exigence | Priorité |
|---|---|---|
| F-AUTH-01 | Un visiteur peut créer un compte avec nom, e-mail, mot de passe et confirmation. | Obligatoire |
| F-AUTH-02 | L'e-mail est unique et normalisé (minuscules, espaces retirés). | Obligatoire |
| F-AUTH-03 | Le rôle d'un compte créé publiquement est **toujours** `utilisateur`. | Obligatoire |
| F-AUTH-04 | Le mot de passe est haché (bcrypt ou Argon2id) et jamais stocké ni journalisé en clair. | Obligatoire |
| F-AUTH-05 | Un utilisateur peut se connecter avec e-mail et mot de passe. | Obligatoire |
| F-AUTH-06 | Le message d'erreur de connexion reste générique (« E-mail ou mot de passe incorrect »). | Obligatoire |
| F-AUTH-07 | La session est régénérée après connexion et détruite après déconnexion. | Obligatoire |
| F-AUTH-08 | Les tentatives échouées sont comptées (`tentatives_echec`) et un blocage temporaire est appliqué (`bloque_jusqua`). | Important |
| F-AUTH-09 | Un compte inactif (`est_actif = 0`) ne peut pas se connecter. | Obligatoire |
| F-AUTH-10 | Les pages internes redirigent un visiteur vers la connexion ; un rôle insuffisant reçoit une page 403. | Obligatoire |
| F-AUTH-11 | Une URL inconnue affiche une page 404 avec retour à l'accueil. | Obligatoire |

#### 4.2.2. Clients

| ID | Exigence | Priorité |
|---|---|---|
| F-CLI-01 | Lister les clients non supprimés avec nom, prénom, e-mail, téléphone, ville et nombre de commandes. | Obligatoire |
| F-CLI-02 | Afficher la fiche d'un client : coordonnées, métadonnées et commandes liées. | Obligatoire |
| F-CLI-03 | Créer un client (nom obligatoire ; e-mail, téléphone et adresse facultatifs). | Obligatoire |
| F-CLI-04 | Modifier un client existant avec les mêmes règles de validation. | Obligatoire |
| F-CLI-05 | Supprimer un client après une **confirmation explicite** ; la suppression est logique (`supprime_le`). | Obligatoire |
| F-CLI-06 | Un e-mail client, s'il est renseigné, est unique (les `NULL` sont autorisés en plusieurs exemplaires). | Obligatoire |
| F-CLI-07 | Un identifiant inexistant affiche une page 404, pas une erreur technique. | Obligatoire |

### 4.3. Niveau 2 — Complet

#### 4.3.1. Produits et catégories

| ID | Exigence | Priorité |
|---|---|---|
| F-PRO-01 | Lister les produits avec référence, nom, catégorie, prix, stock et état (disponible / stock bas). | Obligatoire |
| F-PRO-02 | Filtrer par catégorie et par état de stock ; rechercher par référence ou nom. | Obligatoire |
| F-PRO-03 | Créer, modifier et supprimer (logique) un produit ; la référence est unique. | Obligatoire |
| F-PRO-04 | Gérer les catégories (liste, création, modification, suppression si aucun produit actif). | Obligatoire |
| F-PRO-05 | Signaler les produits dont `stock <= seuil_alerte` dans la liste et sur le tableau de bord. | Obligatoire |
| F-PRO-06 | Refuser un prix ou un stock négatif et un seuil d'alerte négatif. | Obligatoire |

#### 4.3.2. Commandes et lignes

| ID | Exigence | Priorité |
|---|---|---|
| F-COM-01 | Lister les commandes avec numéro, date, client, employé, statut et total (vue SQL). | Obligatoire |
| F-COM-02 | Créer une commande : choisir un client, ajouter des lignes (produit, quantité), calculer le total. | Obligatoire |
| F-COM-03 | Le prix unitaire de la ligne est recopié depuis le produit au moment de l'ajout (prix figé). | Obligatoire |
| F-COM-04 | Vérifier la disponibilité du stock avant enregistrement. | Obligatoire |
| F-COM-05 | Enregistrer la commande et décrémenter le stock dans une **transaction** ; tout échec annule l'ensemble. | Obligatoire |
| F-COM-06 | Afficher le détail d'une commande : en-tête, lignes, total, statut, actions. | Obligatoire |
| F-COM-07 | Modifier une commande en attente (lignes et note) et recalculer le stock en conséquence. | Important |
| F-COM-08 | Faire évoluer le statut : `en_attente → payee → livree` ; `en_attente` ou `payee → annulee`. | Obligatoire |
| F-COM-09 | Une annulation restaure le stock des lignes une seule fois. | Obligatoire |
| F-COM-10 | Supprimer une commande avec confirmation (suppression logique) ; la restaurer depuis la corbeille. | Important |
| F-COM-11 | Une commande payée ou livrée n'est plus modifiable (hors changement de statut par un gestionnaire). | Obligatoire |

#### 4.3.3. Listes

| ID | Exigence | Priorité |
|---|---|---|
| F-LIS-01 | Pagination côté serveur, 10 lignes par défaut, paramètre de page validé. | Obligatoire |
| F-LIS-02 | Tri par colonne avec liste blanche de champs et d'ordres (`asc` / `desc`). | Obligatoire |
| F-LIS-03 | Recherche serveur (nom, e-mail, référence, numéro de commande…). | Obligatoire |
| F-LIS-04 | Filtres conservés dans l'URL et restaurés au retour depuis une fiche. | Obligatoire |
| F-LIS-05 | État vide explicite (« Aucun client ne correspond à votre recherche ») avec action pour réinitialiser. | Obligatoire |
| F-LIS-06 | Paramètres invalides ignorés sans erreur 500 (repli sur les valeurs par défaut). | Obligatoire |

#### 4.3.4. Tableau de bord

| ID | Exigence | Priorité |
|---|---|---|
| F-DAS-01 | Afficher la période concernée et quatre indicateurs : CA payé/livré du mois, commandes, clients, produits en stock bas. | Obligatoire |
| F-DAS-02 | Afficher un graphique des meilleures ventes issu de `vue_top_produits` (quantités). | Obligatoire |
| F-DAS-03 | Afficher la répartition des commandes par statut. | Important |
| F-DAS-04 | Afficher les dernières commandes avec accès au détail. | Obligatoire |
| F-DAS-05 | Les chiffres du tableau de bord et des listes utilisent les mêmes vues / règles de calcul. | Obligatoire |
| F-DAS-06 | Les indicateurs financiers sont réservés aux gestionnaires et administrateurs. | Obligatoire |

#### 4.3.5. Profil

| ID | Exigence | Priorité |
|---|---|---|
| F-PRF-01 | Modifier son nom, son e-mail, sa langue d'affichage et sa préférence de notifications. | Obligatoire |
| F-PRF-02 | Changer son mot de passe en saisissant l'ancien, le nouveau et la confirmation. | Obligatoire |
| F-PRF-03 | Le rôle n'est pas modifiable depuis le profil. | Obligatoire |
| F-PRF-04 | Un e-mail modifié redevient non vérifié (`email_verifie_le = NULL`) et une vérification est demandée. | Important |

### 4.4. Niveau 3 — Avancé

| ID | Exigence | Priorité |
|---|---|---|
| F-AV-01 | Mot de passe oublié : formulaire e-mail, réponse générique dans tous les cas. | Optionnel |
| F-AV-02 | Jeton de réinitialisation stocké **haché**, avec expiration (1 heure) et usage unique. | Optionnel |
| F-AV-03 | Page de réinitialisation accessible uniquement avec un jeton valide, non expiré et non utilisé. | Optionnel |
| F-AV-04 | Journal des actions : création, modification, suppression, restauration, connexion, refus d'accès. | Optionnel |
| F-AV-05 | Corbeille : lister, restaurer ou supprimer définitivement (avec confirmation et contrôle des dépendances). | Optionnel |
| F-AV-06 | Historique des actions sur une fiche (client, commande) pour les gestionnaires. | Optionnel |
| F-AV-07 | Purge des jetons de réinitialisation expirés (tâche manuelle ou commande CLI). | Optionnel |

### 4.5. Exigences transversales

| ID | Exigence | Priorité |
|---|---|---|
| F-TR-01 | Toute entrée est validée côté serveur ; la validation navigateur n'est qu'un confort. | Obligatoire |
| F-TR-02 | Toute écriture est protégée par un jeton CSRF vérifié au POST. | Obligatoire |
| F-TR-03 | Les suppressions et changements de statut se font en POST, jamais en GET. | Obligatoire |
| F-TR-04 | Les requêtes SQL sont préparées ; aucune concaténation d'entrée utilisateur. | Obligatoire |
| F-TR-05 | Les sorties HTML sont échappées (autoescape Twig par défaut). | Obligatoire |
| F-TR-06 | Chaque action importante produit un retour : succès, erreur, avertissement ou chargement. | Obligatoire |
| F-TR-07 | Les formulaires préservent les valeurs saisies après erreur (jamais les mots de passe). | Obligatoire |
| F-TR-08 | Le bouton d'envoi est désactivé après le premier clic pour éviter le double envoi. | Important |
| F-TR-09 | Les messages d'erreur sont en français, compréhensibles et sans détail technique. | Obligatoire |
| F-TR-10 | `PRAGMA foreign_keys = ON` est exécuté à chaque ouverture de connexion SQLite. | Obligatoire |

---

## 5. Règles métier

| ID | Règle |
|---|---|
| RM-01 | Un compte créé publiquement reçoit le rôle `utilisateur`. Seul un administrateur peut changer un rôle, et jamais le sien. |
| RM-02 | Les mots de passe ne sont jamais affichés, journalisés ou renvoyés dans un formulaire. |
| RM-03 | La suppression d'un client, produit ou commande est **logique** : les lignes restent en base, `supprime_le` est renseigné. |
| RM-04 | Un client supprimé n'apparaît plus dans les listes actives, mais ses commandes restent consultables par un gestionnaire. |
| RM-05 | Un produit supprimé ne peut plus être ajouté à une commande ; les lignes existantes conservent leur prix figé. |
| RM-06 | Le total d'une commande est `SUM(quantite × prix_unitaire)` des lignes. Il est calculé par `vue_totaux_commandes`, pas par l'interface. |
| RM-07 | Le stock est décrémenté à l'enregistrement d'une commande, dans une transaction, après vérification de chaque quantité. |
| RM-08 | L'annulation d'une commande restaure le stock une seule fois ; une commande annulée ne peut pas être ré-annulée. |
| RM-09 | Une commande `payee` ou `livree` ne peut plus être modifiée ni annulée sans procédure spécifique (à définir). |
| RM-10 | Les prix sont exprimés en **Ariary (Ar)**. Aucun centime n'est utilisé ; les montants doivent être des entiers ou des valeurs exactes. |
| RM-11 | Les dates sont stockées au format `AAAA-MM-JJ HH:MM:SS` (texte) et affichées au format `JJ/MM/AAAA`. |
| RM-12 | Un e-mail client est unique s'il est renseigné ; plusieurs clients peuvent avoir `NULL`. |
| RM-13 | Une référence produit est unique. |
| RM-14 | Un utilisateur ne peut éditer que ses propres commandes en attente ; un gestionnaire peut éditer toutes les commandes en attente. |
| RM-15 | Le dernier administrateur actif ne peut pas être désactivé ou rétrogradé. |
| RM-16 | Toute action sensible (suppression, restauration, changement de rôle, refus d'accès) est journalisée si le niveau 3 est activé. |

---

## 6. Modèle de données

Le schéma de référence est [`database/papeterie_simple.sql`](../database/papeterie_simple.sql). Il crée le schéma et un jeu de démonstration, et peut être relancé pour repartir de zéro.

### 6.1. Relations principales

```mermaid
erDiagram
    roles ||--o{ utilisateurs : attribue
    langues ||--o{ utilisateurs : prefere
    utilisateurs ||--o{ commandes : saisit
    utilisateurs ||--o{ journal_actions : produit
    utilisateurs ||--o{ reinitialisations_mdp : demande
    clients ||--o{ commandes : passe
    commandes ||--o{ lignes_commande : contient
    produits ||--o{ lignes_commande : concerne
    categories ||--o{ produits : classe
    statuts_commande ||--o{ commandes : qualifie
    types_action ||--o{ journal_actions : qualifie
```

> **Point d'attention** : le script fourni déclare une clé étrangère `langue_id → langues(id)` mais ne crée ni la table `langues`, ni la colonne `langue_id`. Il faut corriger le script (voir §13).

### 6.2. Tables

**Tables de référence**

- `roles` : `id`, `libelle` (unique) — `utilisateur`, `gestionnaire`, `administrateur`.
- `langues` : `id`, `code`, `libelle` — **table à ajouter** (le README la mentionne).
- `statuts_commande` : `id`, `libelle` (unique) — `en_attente`, `payee`, `livree`, `annulee`.
- `types_action` : `id`, `libelle` (unique) — `creation`, `modification`, `suppression`, `restauration`, `connexion`, `refus_acces`.

**Tables principales**

- `utilisateurs` : `id` PK, `nom`, `email` unique, `mot_de_passe_hash`, `role_id` FK → `roles`, `langue_id` FK → `langues`, `notifications` (0/1), `est_actif` (0/1), `email_verifie_le`, `tentatives_echec`, `bloque_jusqua`, `cree_le`.
- `reinitialisations_mdp` : `id` PK, `utilisateur_id` FK → `utilisateurs` (cascade), `jeton_hash` unique, `expire_le`, `utilise_le`, `cree_le`.
- `clients` : `id` PK, `nom`, `prenom`, `email` unique (nullable), `telephone`, `adresse`, `cree_par` FK → `utilisateurs`, `cree_le`, `supprime_le`.
- `categories` : `id` PK, `nom` unique, `description`.
- `produits` : `id` PK, `categorie_id` FK → `categories`, `reference` unique, `nom`, `description`, `prix_unitaire`, `stock`, `seuil_alerte`, `supprime_le`.
- `commandes` : `id` PK, `client_id` FK → `clients`, `utilisateur_id` FK → `utilisateurs`, `statut_id` FK → `statuts_commande`, `date_commande`, `note`, `supprime_le`.
- `lignes_commande` : `id` PK, `commande_id` FK → `commandes` (cascade), `produit_id` FK → `produits`, `quantite`, `prix_unitaire`, contrainte `UNIQUE (commande_id, produit_id)`.
- `journal_actions` : `id` PK, `utilisateur_id` FK → `utilisateurs`, `type_action_id` FK → `types_action`, `entite`, `entite_id`, `details`, `cree_le`.

### 6.3. Vues

| Vue | Rôle | Utilisée par |
|---|---|---|
| `vue_totaux_commandes` | Total d'une commande, son statut et son état de suppression | Liste des commandes, détail, CA du tableau de bord |
| `vue_top_produits` | Quantités vendues et chiffre d'affaires par produit, hors commandes supprimées et sur statuts `payee` / `livree` | Graphique du tableau de bord |

Les vues sont la **seule source** des totaux affichés. L'application ne réimplémente pas les sommes en PHP.

### 6.4. Intégrité et performances

- `PRAGMA foreign_keys = ON` à chaque connexion (à ajouter dans la fabrique de connexion SQLite).
- Index à prévoir (SQLite n'indexe pas automatiquement les colonnes enfant des clés étrangères) :
  - `clients(nom)`, `clients(email)` (déjà unique), `clients(supprime_le)`
  - `produits(categorie_id)`, `produits(reference)` (déjà unique), `produits(supprime_le)`
  - `commandes(client_id)`, `commandes(utilisateur_id)`, `commandes(statut_id)`, `commandes(date_commande)`, `commandes(supprime_le)`
  - `lignes_commande(commande_id)`, `lignes_commande(produit_id)`
  - `journal_actions(cree_le)`, `journal_actions(utilisateur_id)`
  - `reinitialisations_mdp(jeton_hash)` (déjà unique), `reinitialisations_mdp(utilisateur_id)`
- Les contraintes `CHECK` ne sont volontairement pas dans le script : la validation métier est faite côté application. La base conserve les clés étrangères et les `UNIQUE`.
- Toutes les opérations multi-tables (commande + lignes + stock) utilisent une transaction SQLite.

---

## 7. Parcours utilisateurs

### 7.1. Parcours visiteur

1. Arrive sur la page de connexion.
2. Peut ouvrir l'inscription, remplir le formulaire, recevoir les erreurs champ par champ.
3. Après succès, est redirigé vers la connexion avec « Compte créé, vous pouvez vous connecter ».
4. Se connecte et arrive sur le tableau de bord.

### 7.2. Parcours utilisateur (employé)

1. Se connecte.
2. Consulte le tableau de bord restreint (ses commandes, sans CA global).
3. Recherche un client, le crée si besoin.
4. Crée une commande : client, lignes, quantités ; le total se met à jour.
5. Enregistre : le stock baisse, la commande apparaît en « En attente ».
6. Peut modifier sa commande tant qu'elle est en attente.

### 7.3. Parcours gestionnaire / administrateur

1. Se connecte et consulte le tableau de bord complet.
2. Gère le catalogue (produits, catégories, seuils).
3. Suit les commandes, change les statuts, annule si nécessaire.
4. Supprime un élément avec confirmation, puis le restaure depuis la corbeille.
5. Consulte le journal des actions.
6. L'administrateur gère en plus les comptes et les rôles.

### 7.4. Scénario de démonstration (README)

1. **S'inscrire** avec un nouveau compte.
2. **Créer un client** puis **une commande** avec deux lignes.
3. **Filtrer une liste** (clients ou commandes) et vérifier que le filtre reste dans l'URL.
4. **Tenter une action interdite** (par exemple `/utilisateurs` avec un compte utilisateur) : page 403.
5. **Supprimer avec confirmation** un client ou un produit, puis le retrouver dans la corbeille.
6. **Consulter le tableau de bord** et vérifier la cohérence des totaux.

---

## 8. Écrans et maquettes

Les maquettes statiques sont dans [`docs/maquettes/`](maquettes/index.html). Elles servent de référence visuelle : elles ne sont pas connectées à l'application.

| # | Écran | Route prévue | Rôles | Maquette |
|---|---|---|---|---|
| 01 | Connexion | `GET/POST /connexion` | Visiteur | [01-connexion.html](maquettes/01-connexion.html) |
| 02 | Inscription | `GET/POST /inscription` | Visiteur | [02-inscription.html](maquettes/02-inscription.html) |
| 03 | Tableau de bord | `GET /` | Connectés | [03-tableau-de-bord.html](maquettes/03-tableau-de-bord.html) |
| 04 | Liste des clients | `GET /clients` | Connectés | [04-clients-liste.html](maquettes/04-clients-liste.html) |
| 05 | Détail d'un client | `GET /clients/{id}` | Connectés | [05-client-detail.html](maquettes/05-client-detail.html) |
| 06 | Formulaire client | `GET/POST /clients/creer`, `/clients/{id}/modifier` | Connectés | [06-client-formulaire.html](maquettes/06-client-formulaire.html) |
| 07 | Liste des produits | `GET /produits` | Connectés | [07-produits-liste.html](maquettes/07-produits-liste.html) |
| 08 | Liste des commandes | `GET /commandes` | Connectés | [08-commandes-liste.html](maquettes/08-commandes-liste.html) |
| 09 | Nouvelle commande | `GET/POST /commandes/nouvelle` | Connectés | [09-commande-nouvelle.html](maquettes/09-commande-nouvelle.html) |
| 10 | Profil | `GET/POST /profil` | Connectés | [10-profil.html](maquettes/10-profil.html) |
| 11 | Accès refusé (403) | `GET /403` | Tous | [11-acces-refuse.html](maquettes/11-acces-refuse.html) |
| 12 | Journal et corbeille | `GET /journal`, `GET /corbeille` | Gestionnaire, admin | [12-journal-corbeille.html](maquettes/12-journal-corbeille.html) |

### 8.1. Arborescence de navigation

```text
Visiteur
├── /connexion
├── /inscription
└── /mot-de-passe-oublie          (niveau 3)

Connecté
├── /                            tableau de bord
├── /clients
│   ├── /clients/creer
│   └── /clients/{id}             détail
│       └── /clients/{id}/modifier
├── /produits                    (+ /categories)
├── /commandes
│   ├── /commandes/nouvelle
│   └── /commandes/{id}
├── /profil
├── /corbeille                   gestionnaire / admin
├── /journal                     gestionnaire / admin
├── /utilisateurs                admin
├── /403
└── /404
```

### 8.2. Principes d'interface

- Mise en page avec barre latérale sombre, contenu clair sur fond « papier ».
- Titres en serif, texte en sans-serif ; une seule palette (vert encre, terracotta, crème).
- Statuts toujours exprimés par un texte **et** une couleur (jamais la couleur seule).
- Tableaux avec en-têtes explicites, alignement à droite des montants, défilement horizontal sur mobile.
- Formulaires avec libellés associés, astérisque pour les champs obligatoires, erreur sous le champ.
- Actions destructives en rouge, toujours après confirmation.
- États prévus : normal, chargement, vide, erreur, succès, sans permission.

---

## 9. Exigences non fonctionnelles

### 9.1. Sécurité

| ID | Exigence |
|---|---|
| NF-SEC-01 | Mots de passe hachés avec `password_hash` (bcrypt ou Argon2id) et vérifiés avec `password_verify`. |
| NF-SEC-02 | Requêtes préparées via PDO/SimplePdo ; `ATTR_EMULATE_PREPARES = false`. |
| NF-SEC-03 | Jeton CSRF par session, comparé en temps constant, sur tous les POST. |
| NF-SEC-04 | Cookie de session `HttpOnly`, `SameSite=Lax`, `Secure` en production. |
| NF-SEC-05 | Régénération de l'identifiant de session à la connexion, destruction à la déconnexion. |
| NF-SEC-06 | Autorisation vérifiée côté serveur à chaque requête, pas seulement dans le menu. |
| NF-SEC-07 | Aucun secret dans Git ; configuration via `.env` / variables d'environnement. |
| NF-SEC-08 | Messages de connexion génériques ; détails techniques masqués en production. |
| NF-SEC-09 | Limitation des tentatives de connexion et expiration de la session. |
| NF-SEC-10 | Échappement de toutes les sorties ; pas de `|raw` sans justification. |
| NF-SEC-11 | Jetons de réinitialisation stockés hachés, expirants et à usage unique. |
| NF-SEC-12 | HTTPS obligatoire en production. |

Références utiles : [OWASP Password Storage Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html), [NIST SP 800-63B](https://pages.nist.gov/800-63-4/), [SQLite Foreign Keys](https://www.sqlite.org/foreignkeys.html).

### 9.2. Performance

- Temps de réponse local inférieur à 500 ms sur le jeu de démonstration.
- Pagination systématique ; aucune liste complète chargée en mémoire.
- Requêtes des listes avec les index du §6.4 ; éviter le problème N+1 (charger les relations utiles en une requête).
- Les totaux viennent des vues, calculés par SQLite.

### 9.3. Accessibilité et expérience utilisateur

- HTML sémantique, libellés associés, `alt` pertinents.
- Navigation clavier possible, focus visible.
- Contrastes suffisants (objectif WCAG 2.1 AA pour les textes).
- Messages d'erreur textuels, pas uniquement colorés.
- Interface responsive de 360 px à 1920 px.
- Langue de l'interface : français ; encodage UTF-8.

### 9.4. Compatibilité

- Navigateurs récents : Chrome, Edge, Firefox (2 dernières versions), Safari récent.
- Serveur local PHP 8.x avec SQLite 3.
- Pas de dépendance à un CDN pour le fonctionnement de base.

### 9.5. Maintenabilité et qualité

- Respect de l'architecture du squelette : contrôleurs, modèles, middleware, services éventuels, vues Twig.
- Pas de `Flight::` dans la couche métier ; injection de `flight\Engine` et des services.
- PHPStan niveau 8 et PHPUnit passent après chaque changement de code.
- Code commenté seulement là où c'est utile ; noms de variables explicites.
- Migrations SQL versionnées dans `migrations/` ; le script de démonstration reste rejouable.

### 9.6. Sauvegarde et exploitation

- La base SQLite est un fichier : sauvegarde par copie à chaud contrôlée ou `sqlite3 .backup`.
- Restauration testée avant la démonstration.
- Les données de démonstration sont clairement séparées des données réelles (script de remise à zéro).
- Journal des erreurs techniques côté serveur, sans exposition au client.

---

## 10. Contraintes techniques et qualité

### 10.1. Technologies

| Élément | Choix | Justification courte |
|---|---|---|
| Langage / framework | PHP + **FlightPHP** | Framework léger, routes simples, adapté à un petit projet. |
| Base de données | **SQLite** | Aucun serveur à administrer, fichier unique, suffisant pour une papeterie. |
| Interface | **HTML** rendu par Twig | HTML sémantique, templates simples et échappement par défaut. |
| Styles | CSS maison | Pas de framework CSS lourd ; maquettes cohérentes. |
| JavaScript | Progressif, minimal | Confirmation, désactivation du bouton ; l'essentiel fonctionne sans JS. |
| Dépendances | Composer | Standard PHP, installation reproductible. |

### 10.2. Architecture applicative

```text
public/index.php
└── app/
    ├── Controller/       requêtes HTTP, validation d'entrée, réponses
    ├── Model/            accès aux données (ActiveRecord ou requêtes SimplePdo)
    ├── Service/          règles métier (commande, stock, autorisation) si nécessaire
    ├── Middleware/       session, authentification, autorisation, en-têtes
    ├── Utils/            Config, Env, DatabaseFactory, validateurs
    ├── commands/         commandes Runway (migration, purge)
    ├── views/            Twig : layout, pages, partiels
    └── config/           bootstrap, services, routes, config
```

Principes :

- Une route déclarée dans `app/config/routes.php`.
- Les contrôleurs reçoivent leurs dépendances par le conteneur Dice.
- Pas de SQL dans les contrôleurs ni les vues.
- Pas de `$_ENV` ni de `$_SESSION` bruts dans la logique métier ; passer par des services.

### 10.3. Sécurité de la base SQLite

À l'ouverture de chaque connexion :

```sql
PRAGMA foreign_keys = ON;
```

À implémenter dans `DatabaseFactory` (ou juste après la création de la connexion SQLite) et à couvrir par un test.

### 10.4. Installation et lancement

```powershell
composer install
# Créer / réinitialiser la base avec database/papeterie_simple.sql
php -S localhost:8000 -t public
```

La configuration locale se fait dans `.env` (copie de `.env.example`) ; `config.php` ne contient que des valeurs littérales.

### 10.5. Structure du dépôt (proposée)

```text
papeterie/
├── app/                    code applicatif (contrôleurs, modèles, vues…)
├── database/
│   └── papeterie_simple.sql
├── docs/
│   ├── cahier_des_charges.md
│   └── maquettes/          maquettes HTML statiques
├── migrations/
├── public/
├── tests/
├── .env.example
├── composer.json
├── papeterie.db            base locale (non versionnée)
└── README.md
```

---

## 11. Organisation du travail

### 11.1. Répartition proposée (binôme)

| Lot | Contenu | Responsable principal | Relecteur |
|---|---|---|---|
| L0 | Socle : base, configuration, session, middleware, layout | A | B |
| L1 | Authentification, rôles, pages protégées, clients | A | B |
| L2 | Produits, catégories, commandes, stock | B | A |
| L3 | Tableau de bord, listes (tri / filtres / pagination), profil | B | A |
| L4 | Niveau 3 : mot de passe oublié, journal, corbeille | A | B |
| L5 | Maquettes, tests, documentation, note de recherche | A + B | A + B |

Chacun doit pouvoir présenter l'ensemble du projet lors de la démonstration.

### 11.2. Méthode

- Petites itérations par niveau, avec une démonstration à chaque fin de lot.
- Une branche par fonctionnalité, revue croisée avant fusion.
- Commits explicites en français (`feat: ajoute la liste des clients`, `fix: corrige le total des commandes`).
- Critère « terminé » : code + tests + analyse statique + maquette/documentation à jour + démo.

### 11.3. Planning indicatif

| Semaine | Objectif |
|---|---|
| 1 | Conception, maquettes, base, squelette, authentification |
| 2 | Niveau 1 complet (clients, rôles, 403/404) |
| 3 | Niveau 2 : produits, commandes, listes |
| 4 | Tableau de bord, profil, finitions et tests |
| 5 | Niveau 3 si temps, note de recherche, répétition de la démo |

---

## 12. Recette et critères d'acceptation

### 12.1. Tests fonctionnels

| ID | Scénario | Résultat attendu |
|---|---|---|
| T-01 | Inscription valide | Compte créé avec le rôle `utilisateur`, redirection vers la connexion |
| T-02 | Inscription avec e-mail existant | Refus, aucun doublon, valeurs conservées sauf mot de passe |
| T-03 | Connexion valide | Session créée, redirection vers le tableau de bord |
| T-04 | Connexion invalide | Message générique, compteur de tentatives incrémenté |
| T-05 | Accès `/utilisateurs` en tant qu'utilisateur | Page 403, aucune donnée affichée |
| T-06 | Création d'un client | Client visible dans la liste et la fiche |
| T-07 | Modification d'un client avec e-mail déjà pris | Erreur sous le champ, aucune écriture |
| T-08 | Suppression d'un client | Confirmation, suppression logique, disparition de la liste active |
| T-09 | Restauration depuis la corbeille | Client de nouveau visible |
| T-10 | Création d'une commande avec 2 lignes | Total correct, stock décrémenté, statut « En attente » |
| T-11 | Quantité supérieure au stock | Refus, aucun stock modifié (transaction annulée) |
| T-12 | Annulation d'une commande | Stock restauré une seule fois |
| T-13 | Filtre + tri + pagination | Résultats cohérents, paramètres conservés dans l'URL |
| T-14 | Tableau de bord | CA, commandes et top produits cohérents avec les vues SQL |
| T-15 | Changement de mot de passe | Ancien mot de passe exigé, nouveau hash stocké |
| T-16 | URL inconnue | Page 404 |
| T-17 | Double soumission d'un formulaire | Une seule commande créée |

### 12.2. Tests de sécurité

- Accès aux pages internes sans session → redirection connexion.
- Accès à une ressource d'un autre utilisateur / rôle insuffisant → 403.
- Injection SQL dans la recherche (`' OR 1=1 --`) → aucun effet.
- XSS dans le nom d'un client (`<script>alert(1)</script>`) → affiché en texte.
- POST sans jeton CSRF → 419/403.
- Modification du champ `role` dans l'inscription → ignorée.
- Changement d'identifiant dans l'URL (`/clients/999`) → 404 propre.
- Rôle forgé dans un cookie/paramètre → refusé.

### 12.3. Recette de la démonstration

- [ ] S'inscrire
- [ ] Créer un client et une commande
- [ ] Filtrer une liste
- [ ] Tenter une action interdite
- [ ] Supprimer avec confirmation
- [ ] Consulter le tableau de bord
- [ ] Restaurer l'élément supprimé (niveau 3)

---

## 13. Risques et points à trancher

| # | Point | Impact | Décision proposée |
|---|---|---|---|
| 1 | `langues` absente du script alors que la FK existe | La base de démonstration ne peut pas être créée correctement | Ajouter la table `langues` et la colonne `langue_id` avant toute insertion |
| 2 | Montants stockés en `REAL` | Erreurs d'arrondi possibles | Stocker des Ariary entiers (aucun centime) ou des centimes en `INTEGER` |
| 3 | Envoi réel d'e-mails en démonstration | Dépend de l'environnement | Adaptateur mail : vrai envoi en production, fichier de log en démo |
| 4 | Politique de mot de passe | Sécurité vs simplicité | Minimum 8 caractères (NIST), 12 recommandé ; justifier dans la note de recherche |
| 5 | Suppression définitive depuis la corbeille | Risque de perte de données liées | Réserver aux administrateurs, vérifier les dépendances, confirmer |
| 6 | Modification d'une commande payée | Intégrité comptable | Interdire ; prévoir une note ou une correction manuelle documentée |
| 7 | Deux employés modifient le stock en même temps | Stock incohérent | Transaction SQLite + revérification du stock à l'enregistrement |
| 8 | Session et hébergement | Sécurité | Session serveur, cookie `HttpOnly` + `SameSite=Lax`, HTTPS en production |
| 9 | Rôle « Utilisateur » et tableau de bord | Données financières sensibles | Version restreinte pour l'utilisateur, CA global réservé aux gestionnaires/admins |
| 10 | Sauvegarde SQLite | Perte de données | Sauvegarde par copie contrôlée / `.backup` avant chaque démonstration |
| 11 | Interface « HTML » du README vs Twig du squelette | Confusion technique | Twig produit du HTML ; aucune seconde technologie de template |

---

## 14. Livrables

| Livrable | État attendu | Référence |
|---|---|---|
| Dépôt Git avec README | Existant | `README.md` |
| Script SQL du schéma et jeu de données | Existant, à corriger (§13.1) | `database/papeterie_simple.sql` |
| Maquettes de l'interface | **Fournies** | `docs/maquettes/` |
| Cahier des charges | **Fourni** | ce document |
| Tableau des droits par rôle | Inclus au §3.2 | à confirmer avec le README |
| Schéma de données | Inclus au §6 | à compléter éventuellement |
| Application fonctionnelle | À réaliser | `app/` |
| Note de recherche | À réaliser | 3 à 5 lignes par piste, une source par piste |
| Tests et analyse statique | À maintenir | `composer test`, `composer analyse` |

---

## 15. Annexes

### 15.1. Glossaire

- **Soft delete** : suppression logique par date (`supprime_le`) sans effacer la ligne.
- **Corbeille** : liste des éléments « supprimés » restaurables.
- **CSRF** : falsification de requête entre sites ; se protège par un jeton.
- **XSS** : injection de code dans une page ; se protège par l'échappement des sorties.
- **KPI** : indicateur clé de performance.
- **Vue SQL** : requête nommée et réutilisable stockée dans la base.
- **Statut** : état d'une commande (`en_attente`, `payee`, `livree`, `annulee`).

### 15.2. Comptes de démonstration

Mot de passe de tous les comptes : `Passw0rd!` (à changer avant tout usage réel).

| E-mail | Rôle |
|---|---|
| `admin@papeterie.test` | Administrateur |
| `gestion@papeterie.test` | Gestionnaire |
| `lala@papeterie.test` | Utilisateur |
| `toky@papeterie.test` | Utilisateur |

### 15.3. Références

- [Documentation FlightPHP](https://docs.flightphp.com)
- [SQLite Foreign Key Support](https://www.sqlite.org/foreignkeys.html)
- [OWASP Password Storage Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html)
- [NIST SP 800-63B](https://pages.nist.gov/800-63-4/)
- [OWASP Cross-Site Request Forgery Prevention](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html)
- [OWASP XSS Prevention](https://cheatsheetseries.owasp.org/cheatsheets/Cross_Site_Scripting_Prevention_Cheat_Sheet.html)

---

