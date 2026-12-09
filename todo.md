# Todo : module Inscription

Les noms sont écrits sans technologie précise. Adaptez-les à votre framework (noms de fichiers, syntaxe, façon de déclarer les routes).
Les noms de tables et de colonnes viennent de `papeterie_simple.sql`.

## 1. Fichiers à créer

| Fichier | Rôle |
|---|---|
| `routes` (ajout) | `GET /inscription` et `POST /inscription` |
| `controleur_inscription` | Reçoit la requête, appelle le service, choisit la réponse |
| `service_inscription` | Logique : valider, hacher, créer le compte |
| `depot_utilisateur` | Seul fichier qui écrit du SQL sur `utilisateurs` et `roles` |
| `validation_inscription` | Règles de validation des champs |
| `securite` | Hachage du mot de passe |
| `vue_inscription` | Formulaire HTML |
| `messages` | Textes des erreurs et du succès, centralisés |
| `test_inscription` | Tests du service et de la validation |

## 2. Signatures à écrire

```
# --- depot_utilisateur ---
emailExiste(email: texte) -> booleen
trouverIdRole(libelle: texte) -> entier            # ex. 'utilisateur'
trouverIdLangue(code: texte) -> entier             # ex. 'fr'
creerUtilisateur(nom, email, motDePasseHash, roleId, langueId) -> entier   # renvoie l'id créé

# --- securite ---
hacherMotDePasse(motDePasse: texte) -> texte       # renvoie le hash à stocker

# --- validation_inscription ---
validerInscription(donnees: dict) -> dict          # {champ: message}, dict vide si tout est valide
validerNom(nom: texte) -> texte | null             # renvoie un message d'erreur ou null
validerEmail(email: texte) -> texte | null
validerMotDePasse(motDePasse: texte) -> texte | null
validerConfirmation(motDePasse, confirmation) -> texte | null

# --- service_inscription ---
inscrire(donnees: dict) -> Resultat
#   Resultat = { ok: booleen, erreurs: dict, utilisateurId: entier | null }

# --- controleur_inscription ---
afficherFormulaire() -> reponse                    # GET /inscription
traiterInscription(requete) -> reponse             # POST /inscription
```

## 3. Ce que doit faire `inscrire` (dans l'ordre)

- [x] Nettoyer les entrées (supprimer les espaces autour du nom et de l'e-mail, e-mail en minuscules)
- [x] Appeler `validerInscription` ; si des erreurs existent, les renvoyer sans rien écrire en base
- [x] Vérifier `emailExiste` (l'e-mail doit être unique)
- [x] Appeler `hacherMotDePasse`
- [x] Récupérer `roleId` avec `trouverIdRole('utilisateur')` : **le rôle ne vient jamais du formulaire**
- [x] Récupérer `langueId` avec `trouverIdLangue('fr')`
- [x] Appeler `creerUtilisateur`
- [x] Renvoyer `Resultat`

## 4. Valeurs à fournir à l'insertion (pas de DEFAULT dans la base)

| Colonne | Valeur |
|---|---|
| `nom`, `email` | saisis, après nettoyage |
| `mot_de_passe_hash` | résultat de `hacherMotDePasse` |
| `role_id` | id du rôle `utilisateur` |
| `notifications` | `1` |
| `est_actif` | `1` |
| `email_verifie_le` | `NULL` |
| `tentatives_echec` | `0` |
| `bloque_jusqua` | `NULL` |
| `cree_le` | date et heure actuelles (UTC), format `AAAA-MM-JJ HH:MM:SS` |

## 5. Règles de validation (côté serveur obligatoire)

- [x] Nom : obligatoire, longueur maximale à décider
- [x] E-mail : obligatoire, format valide, unique
- [x] Mot de passe : obligatoire, longueur minimale à décider **et à justifier avec une source citée**
- [x] Confirmation : identique au mot de passe
- [x] Ignorer tout champ `role` envoyé par le client
- [x] Une validation côté navigateur (attributs HTML) est un confort en plus, jamais la seule

## 6. Formulaire et affichage (`vue_inscription`)

- [x] Champs : nom, e-mail, mot de passe, confirmation, bouton « S'inscrire »
- [x] Lien « Déjà un compte ? Se connecter »
- [x] Afficher chaque erreur à côté de son champ, avec un texte clair (pas de message technique)
- [x] Réafficher nom et e-mail après une erreur ; **ne jamais** réafficher les mots de passe
- [x] Désactiver le bouton après le premier clic (éviter le double envoi)
- [x] Ne pas signaler une erreur uniquement par la couleur (ajouter un texte)

## 7. Sécurité

- [x] Hachage avec un algorithme dédié aux mots de passe (bcrypt ou argon2), choix justifié dans la note de recherche
- [x] Jeton anti-CSRF dans le formulaire, vérifié au `POST`
- [x] Requêtes SQL paramétrées (aucune concaténation de texte saisi)
- [x] Ne jamais écrire le mot de passe dans les logs ni dans les messages d'erreur
- [x] Activer `PRAGMA foreign_keys = ON` à l'ouverture de la connexion

## 8. Après l'inscription

- [x] Succès : rediriger vers la page de connexion avec le message « Compte créé, vous pouvez vous connecter »
- [ ] Optionnel : ajouter une ligne dans `journal_actions` (type `creation`, entité `utilisateurs`)
- [ ] Optionnel (niveau 3) : envoyer un e-mail de vérification et remplir `email_verifie_le`

## 9. Tests à écrire

- [ ] Inscription valide : le compte existe, avec le rôle `utilisateur`
- [ ] Le mot de passe stocké n'est pas le mot de passe saisi
- [ ] E-mail déjà utilisé : refus, aucun doublon en base
- [ ] E-mail au format invalide : refus
- [ ] Mot de passe trop court : refus
- [ ] Confirmation différente : refus
- [ ] Champ `role` envoyé dans la requête : ignoré
- [ ] Champs vides : toutes les erreurs sont renvoyées

## 10. Pistes de recherche à citer (3 à 5 lignes + une source chacune)

- [x] Comment stocker un mot de passe en sécurité ?
- [x] Où valider les données ? Comment éviter le double envoi ?
- [x] Longueur minimale d'un mot de passe : quelle valeur recommandée ?
- [x] Un message « e-mail déjà utilisé » révèle-t-il trop d'information ? Point à trancher et à justifier

---
---
---
---
---
---
---

# Todo : module Produit et Catégorie

Les noms sont écrits sans technologie précise. Adaptez-les à votre framework (noms de fichiers, syntaxe, façon de déclarer les routes).
Les noms de tables et de colonnes viennent de `papeterie_simple.sql`.

## 1. Fichiers à créer

| Fichier | Rôle |
|---|---|
| `routes` (ajout) | `GET/POST /categories`, `GET/POST /categories/{id}/modifier`, `POST /categories/{id}/supprimer` ; idem pour `/produits` |
| `controleur_categorie` | Reçoit la requête, appelle le service, choisit la réponse |
| `controleur_produit` | Reçoit la requête, appelle le service, choisit la réponse |
| `service_categorie` | Logique : valider, vérifier l'unicité, créer/modifier/supprimer |
| `service_produit` | Logique : valider, vérifier référence et catégorie, créer/modifier/supprimer |
| `depot_categorie` | Seul fichier qui écrit du SQL sur `categories` |
| `depot_produit` | Seul fichier qui écrit du SQL sur `produits` |
| `validation_categorie` | Règles de validation des champs d'une catégorie |
| `validation_produit` | Règles de validation des champs d'un produit |
| `vue_liste_categories` | Tableau des catégories + nombre de produits |
| `vue_formulaire_categorie` | Formulaire de création/modification |
| `vue_liste_produits` | Tableau filtrable des produits |
| `vue_formulaire_produit` | Formulaire de création/modification |
| `messages` (ajout) | Textes des erreurs et des succès, centralisés |
| `test_categorie` | Tests du service et de la validation des catégories |
| `test_produit` | Tests du service et de la validation des produits |

## 2. Signatures à écrire

```
# --- depot_categorie ---
listerCategories() -> liste
trouverCategorie(id: entier) -> dict | null
nomCategorieExiste(nom: texte, idIgnore: entier | null) -> booleen
compterProduits(categorieId: entier) -> entier          # toutes les lignes produits, même supprimées
creerCategorie(nom, description) -> entier              # renvoie l'id créé
modifierCategorie(id, nom, description) -> booleen
supprimerCategorie(id) -> booleen

# --- depot_produit ---
listerProduits(filtres: dict) -> liste                  # {recherche, categorieId, alerteSeulement, tri}
trouverProduit(id: entier) -> dict | null
referenceExiste(reference: texte, idIgnore: entier | null) -> booleen
creerProduit(categorieId, reference, nom, description, prixUnitaire, stock, seuilAlerte) -> entier
modifierProduit(id, categorieId, reference, nom, description, prixUnitaire, stock, seuilAlerte) -> booleen
supprimerProduit(id) -> booleen                         # supprime_le = maintenant (suppression logique)
restaurerProduit(id) -> booleen                         # optionnel : supprime_le = NULL

# --- validation_categorie ---
validerCategorie(donnees: dict) -> dict                # {champ: message}, dict vide si tout est valide
validerNomCategorie(nom: texte) -> texte | null
validerDescriptionCategorie(description: texte) -> texte | null

# --- validation_produit ---
validerProduit(donnees: dict) -> dict
validerReference(reference: texte) -> texte | null
validerNomProduit(nom: texte) -> texte | null
validerCategorieId(categorieId: texte) -> texte | null
validerPrix(prix: texte) -> texte | null
validerStock(stock: texte) -> texte | null
validerSeuilAlerte(seuil: texte) -> texte | null

# --- service_categorie ---
creerCategorie(donnees: dict) -> Resultat
modifierCategorie(id: entier, donnees: dict) -> Resultat
supprimerCategorie(id: entier) -> Resultat
#   Resultat = { ok: booleen, erreurs: dict, categorieId: entier | null }

# --- service_produit ---
creerProduit(donnees: dict) -> Resultat
modifierProduit(id: entier, donnees: dict) -> Resultat
supprimerProduit(id: entier) -> Resultat
#   Resultat = { ok: booleen, erreurs: dict, produitId: entier | null }

# --- controleur_categorie ---
lister() -> reponse
afficherFormulaireCreation() -> reponse
creer(requete) -> reponse
afficherFormulaireModification(id) -> reponse
modifier(id, requete) -> reponse
supprimer(id, requete) -> reponse

# --- controleur_produit ---
lister(requete) -> reponse
afficherFormulaireCreation() -> reponse
creer(requete) -> reponse
afficherFormulaireModification(id) -> reponse
modifier(id, requete) -> reponse
supprimer(id, requete) -> reponse
```

## 3. Ce que doit faire `creerProduit` (dans l'ordre)

- [x] Nettoyer les entrées : `trim` sur nom, référence et description, référence en majuscules, prix « 1 500,50 » converti en `1500.50`, stock et seuil convertis en entiers
- [x] Appeler `validerProduit` ; si des erreurs existent, les renvoyer sans rien écrire en base
- [x] Vérifier que la catégorie existe avec `trouverCategorie`
- [x] Vérifier `referenceExiste` (la référence doit être unique)
- [x] Appeler `creerProduit` avec `supprime_le = NULL`
- [x] Renvoyer `Resultat` avec l'id créé

## 4. Règles des services catégorie et des modifications

- [x] `modifierProduit` : mêmes contrôles que la création, en excluant le produit courant du test d'unicité de la référence ; refuser un produit inconnu ou supprimé
- [x] `supprimerProduit` : suppression logique (`supprime_le = date et heure UTC`), **jamais** `DELETE`, car `lignes_commande.produit_id` référence la ligne
- [ ] `restaurerProduit` (optionnel) : remettre `supprime_le = NULL`
- [x] `creerCategorie` / `modifierCategorie` : vérifier l'unicité du nom (voir la casse au point 6)
- [x] `supprimerCategorie` : refuser si `compterProduits(id) > 0`, même si les produits sont supprimés logiquement (leur ligne existe encore) ; proposer de déplacer ou supprimer les produits d'abord
- [x] N'accepter que les champs prévus : ignorer `id`, `supprime_le` ou tout autre champ envoyé par le client

## 5. Valeurs à fournir à l'insertion (pas de DEFAULT dans la base)

### Catégorie

| Colonne | Valeur |
|---|---|
| `nom` | saisi, après nettoyage |
| `description` | saisi, ou `NULL` si vide |

### Produit

| Colonne | Valeur |
|---|---|
| `categorie_id` | id choisi dans la liste des catégories existantes |
| `reference` | saisie, normalisée en majuscules |
| `nom` | saisi, après nettoyage |
| `description` | saisi, ou `NULL` si vide |
| `prix_unitaire` | nombre décimal > 0, converti côté serveur |
| `stock` | entier >= 0 |
| `seuil_alerte` | entier >= 0 |
| `supprime_le` | `NULL` à la création |

## 6. Règles de validation (côté serveur obligatoire)

- [x] Nom de catégorie : obligatoire, 2 à 100 caractères, unique **sans tenir compte de la casse** (SQLite est sensible à la casse par défaut : comparer avec `LOWER()` ou `COLLATE NOCASE`)
- [x] Description de catégorie : facultative, 255 caractères maximum
- [x] Référence produit : obligatoire, 2 à 50 caractères, unique, format décidé (ex. lettres majuscules, chiffres et tirets), normalisée en majuscules
- [x] Nom de produit : obligatoire, 2 à 150 caractères
- [x] Catégorie : obligatoire et doit exister
- [x] Prix : obligatoire, nombre > 0, deux décimales maximum, borne haute à décider ; refuser le texte, `NaN`, l'infini et les valeurs négatives
- [x] Stock : obligatoire, entier >= 0
- [x] Seuil d'alerte : obligatoire, entier >= 0 ; avertir (sans bloquer) si `seuil_alerte > stock`
- [x] Ignorer tout champ `id`, `supprime_le` ou date envoyé par le client
- [x] La validation navigateur (`required`, `min`, `type=number`) est un confort, jamais la seule

## 7. Pages et affichage

### Liste des catégories

- [x] Colonnes : nom, description, nombre de produits, actions Modifier / Supprimer
- [x] Confirmation avant suppression ; message clair si la suppression est refusée
- [x] État vide : « Aucune catégorie »

### Liste des produits

- [x] Colonnes : référence, nom, catégorie, prix, stock, seuil, état (OK / en alerte)
- [x] Recherche par nom ou référence, filtre par catégorie, filtre « en alerte » (`stock <= seuil_alerte`)
- [x] Masquer par défaut les produits supprimés (`supprime_le IS NOT NULL`)
- [x] Prix formaté lisiblement (ex. « 1 500 Ar »), sans perdre la valeur exacte en base
- [x] Pagination ou limite si la liste devient longue

### Formulaires

- [x] Champs avec label, erreur à côté du champ, texte compréhensible (pas de message technique)
- [x] Réafficher les valeurs saisies après une erreur et conserver la catégorie sélectionnée
- [x] Désactiver le bouton après le premier clic (éviter le double envoi)
- [x] Ne pas signaler une erreur uniquement par la couleur (ajouter un texte)

## 8. Sécurité

- [x] Création, modification et suppression réservées aux rôles `gestionnaire` et `administrateur`, vérifiées côté serveur (pas seulement en masquant les liens)
- [x] Jeton anti-CSRF dans chaque formulaire, vérifié au `POST`
- [x] Requêtes SQL paramétrées (aucune concaténation de texte saisi)
- [x] Échapper les sorties (auto-échappement du moteur de template)
- [x] Convertir prix en nombre décimal et stock/seuil en entiers ; refuser `NaN`, l'infini et les débordements
- [x] Interdire la suppression physique d'un produit référencé par une commande
- [x] Vérifier que `categorie_id` correspond à une catégorie existante (ne jamais faire confiance au formulaire)
- [x] `PRAGMA foreign_keys = ON` à l'ouverture de la connexion

## 9. Après une action

- [x] Succès : rediriger vers la liste avec un message (« Produit créé », « Catégorie modifiée », etc.)
- [x] Échec : rester sur le formulaire avec les erreurs et les valeurs saisies
- [ ] Optionnel : ajouter une ligne dans `journal_actions` (type `creation`, `modification` ou `suppression`, entité `produits` ou `categories`, `entite_id`, `utilisateur_id`, `cree_le`)

## 10. Tests à écrire

### Catégories

- [ ] Création valide : la catégorie existe
- [ ] Nom en double refusé, y compris avec une casse différente
- [ ] Nom vide refusé
- [ ] Suppression refusée si des produits existent
- [ ] Suppression acceptée si aucun produit

### Produits

- [ ] Création valide : le produit existe, avec la bonne catégorie et `supprime_le = NULL`
- [ ] Référence en double refusée (aussi en modification, en excluant l'id courant)
- [ ] Catégorie inexistante : refus
- [ ] Prix à 0, négatif ou non numérique : refus
- [ ] Stock négatif ou non entier : refus
- [ ] Suppression logique : le produit disparaît de la liste mais la ligne et les lignes de commande restent
- [ ] Filtre « en alerte » : ne renvoie que les produits avec `stock <= seuil_alerte`
- [ ] Champs `id` / `supprime_le` envoyés par le client : ignorés
- [ ] Utilisateur non autorisé : accès refusé (403), même s'il connaît l'URL

## 11. Pistes de recherche à citer (3 à 5 lignes + une source chacune)

- [ ] Suppression logique ou physique d'un produit ? Pourquoi la colonne `supprime_le` existe-t-elle dans `produits` ?
- [ ] Pourquoi éviter les nombres flottants pour un prix, ou comment les arrondir correctement ? (`REAL` en SQLite)
- [ ] Unicité sans tenir compte de la casse en SQLite : `COLLATE NOCASE` ou `LOWER()` ?
- [ ] Pourquoi vérifier le rôle côté serveur et pas seulement cacher le bouton ?
- [ ] Deux utilisateurs modifient le stock en même temps : comment éviter de perdre une mise à jour ? (transaction)

---
---
---
---
---

# Todo : module Client

Les noms sont écrits sans technologie précise. Adaptez-les à votre framework (noms de fichiers, syntaxe, façon de déclarer les routes).
Les noms de tables et de colonnes viennent de `papeterie_simple.sql`.

## 1. Fichiers à créer

| Fichier | Rôle |
|---|---|
| `routes` (ajout) | `GET /clients`, `GET/POST /clients/creer`, `GET/POST /clients/{id}/modifier`, `POST /clients/{id}/supprimer`, optionnel `POST /clients/{id}/restaurer` |
| `controleur_client` | Reçoit la requête, appelle le service, choisit la réponse |
| `service_client` | Logique : valider, vérifier l'e-mail, créer/modifier/supprimer |
| `depot_client` | Seul fichier qui écrit du SQL sur `clients` |
| `validation_client` | Règles de validation des champs |
| `vue_liste_clients` | Tableau filtrable des clients |
| `vue_formulaire_client` | Formulaire de création/modification |
| `vue_detail_client` (optionnel) | Fiche d'un client et de ses commandes |
| `messages` (ajout) | Textes des erreurs et des succès, centralisés |
| `test_client` | Tests du service et de la validation |

## 2. Signatures à écrire

```
# --- depot_client ---
listerClients(filtres: dict) -> liste                   # {recherche, tri, inclureSupprimes}
trouverClient(id: entier) -> dict | null
emailClientExiste(email: texte, idIgnore: entier | null) -> booleen
compterCommandes(clientId: entier) -> entier
creerClient(nom, prenom, email, telephone, adresse, creePar) -> entier   # renvoie l'id créé
modifierClient(id, nom, prenom, email, telephone, adresse) -> booleen
supprimerClient(id) -> booleen                          # supprime_le = maintenant (suppression logique)
restaurerClient(id) -> booleen                          # optionnel : supprime_le = NULL

# --- validation_client ---
validerClient(donnees: dict) -> dict                    # {champ: message}, dict vide si tout est valide
validerNomClient(nom: texte) -> texte | null
validerPrenomClient(prenom: texte) -> texte | null
validerEmailClient(email: texte) -> texte | null
validerTelephone(telephone: texte) -> texte | null
validerAdresse(adresse: texte) -> texte | null

# --- service_client ---
creerClient(donnees: dict, utilisateurId: entier | null) -> Resultat
modifierClient(id: entier, donnees: dict) -> Resultat
supprimerClient(id: entier) -> Resultat
#   Resultat = { ok: booleen, erreurs: dict, clientId: entier | null }

# --- controleur_client ---
lister(requete) -> reponse
afficherFormulaireCreation() -> reponse
creer(requete) -> reponse
afficherFormulaireModification(id) -> reponse
modifier(id, requete) -> reponse
supprimer(id, requete) -> reponse
restaurer(id, requete) -> reponse                       # optionnel
```

## 3. Ce que doit faire `creerClient` (dans l'ordre)

- [ ] Nettoyer les entrées : `trim`, e-mail en minuscules, téléphone normalisé (chiffres et `+` conservé), chaîne vide convertie en `NULL` pour prénom, e-mail, téléphone et adresse
- [ ] Appeler `validerClient` ; si des erreurs existent, les renvoyer sans rien écrire en base
- [ ] Si un e-mail est fourni, vérifier `emailClientExiste` (l'e-mail doit être unique)
- [ ] Récupérer `creePar` depuis la session (utilisateur connecté) : **jamais depuis le formulaire**
- [ ] Appeler `creerClient` avec `cree_le` = date et heure UTC et `supprime_le = NULL`
- [ ] Renvoyer `Resultat` avec l'id créé

## 4. Règles des services et des modifications

- [ ] `modifierClient` : mêmes contrôles que la création, en excluant le client courant du test d'unicité de l'e-mail ; refuser un client inconnu ou supprimé
- [ ] `modifierClient` ne touche jamais à `cree_par`, `cree_le` ni `supprime_le`
- [ ] `supprimerClient` : suppression logique (`supprime_le = date et heure UTC`), **jamais** `DELETE`, car `commandes.client_id` référence la ligne
- [ ] La suppression logique reste possible même si le client a des commandes : l'historique des commandes est conservé
- [ ] `restaurerClient` (optionnel) : remettre `supprime_le = NULL`
- [ ] Un e-mail vide est stocké `NULL`, jamais `''` : sinon l'index `UNIQUE` interdirait un deuxième client sans e-mail
- [ ] Comparer l'e-mail sans tenir compte de la casse (SQLite est sensible à la casse par défaut)
- [ ] N'accepter que les champs prévus : ignorer `id`, `cree_par`, `cree_le`, `supprime_le` envoyés par le client

## 5. Valeurs à fournir à l'insertion (pas de DEFAULT dans la base)

| Colonne | Valeur |
|---|---|
| `nom` | saisi, après nettoyage |
| `prenom` | saisi, ou `NULL` si vide |
| `email` | saisi en minuscules, ou `NULL` si vide |
| `telephone` | normalisé, ou `NULL` si vide |
| `adresse` | saisie, ou `NULL` si vide |
| `cree_par` | id de l'utilisateur connecté (session), `NULL` si aucun |
| `cree_le` | date et heure actuelles (UTC), format `AAAA-MM-JJ HH:MM:SS` |
| `supprime_le` | `NULL` |

## 6. Règles de validation (côté serveur obligatoire)

- [ ] Nom : obligatoire, 2 à 100 caractères
- [ ] Prénom : facultatif, 100 caractères maximum
- [ ] E-mail : facultatif, format valide, 254 caractères maximum, unique (casse ignorée) ; décider s'il devient obligatoire quand aucun téléphone n'est fourni (recommandé : exiger au moins un des deux)
- [ ] Téléphone : facultatif, 30 caractères maximum, caractères autorisés (chiffres, espaces, `+`, `-`, parenthèses), normalisé avant stockage
- [ ] Adresse : facultative, 255 caractères maximum
- [ ] Ignorer `id`, `cree_par`, `cree_le`, `supprime_le` envoyés par le client
- [ ] La validation navigateur (`type=email`, `maxlength`) est un confort, jamais la seule

## 7. Pages et affichage

### Liste des clients

- [ ] Colonnes : nom, prénom, e-mail, téléphone, nombre de commandes, date de création, actions
- [ ] Recherche par nom, prénom, e-mail ou téléphone
- [ ] Masquer par défaut les clients supprimés (`supprime_le IS NOT NULL`)
- [ ] État vide : « Aucun client »
- [ ] Pagination ou limite si la liste devient longue
- [ ] Ne pas afficher toutes les données personnelles à un rôle non habilité (règle à trancher)

### Fiche client (optionnel)

- [ ] Informations du client + liste de ses commandes (via `commandes.client_id`)
- [ ] Actions Modifier / Supprimer

### Formulaire

- [ ] Champs : nom, prénom, e-mail, téléphone, adresse, bouton « Enregistrer »
- [ ] Erreur à côté de chaque champ, avec un texte clair (pas de message technique)
- [ ] Réafficher les valeurs saisies après une erreur
- [ ] Désactiver le bouton après le premier clic (éviter le double envoi)
- [ ] Ne pas signaler une erreur uniquement par la couleur (ajouter un texte)

## 8. Sécurité

- [ ] Routes réservées aux utilisateurs connectés ; suppression réservée aux rôles `gestionnaire` et `administrateur` (règle à trancher), vérifiée côté serveur (pas seulement en masquant les liens)
- [ ] Jeton anti-CSRF dans chaque formulaire, vérifié au `POST`
- [ ] Requêtes SQL paramétrées (aucune concaténation de texte saisi)
- [ ] Échapper les sorties (auto-échappement du moteur de template)
- [ ] Valider l'id de l'URL comme entier : 404 si inconnu, pas d'erreur 500
- [ ] Données personnelles : ne collecter que le nécessaire et ne pas les écrire dans les logs
- [ ] Ne jamais faire confiance au formulaire pour `cree_par`
- [ ] `PRAGMA foreign_keys = ON` à l'ouverture de la connexion

## 9. Après une action

- [ ] Succès : rediriger vers la liste avec un message (« Client créé », « Client modifié », etc.)
- [ ] Échec : rester sur le formulaire avec les erreurs et les valeurs saisies
- [ ] Optionnel : ajouter une ligne dans `journal_actions` (type `creation`, `modification` ou `suppression`, entité `clients`, `entite_id`, `utilisateur_id`, `cree_le`)

## 10. Tests à écrire

- [ ] Création valide : le client existe, `cree_par` = utilisateur de session, `cree_le` rempli, `supprime_le = NULL`
- [ ] Nom vide : refus
- [ ] E-mail au format invalide : refus
- [ ] E-mail en double refusé, même avec une casse différente
- [ ] Deux clients sans e-mail acceptés (stockage `NULL`, pas `''`)
- [ ] Champs `cree_par` / `supprime_le` envoyés dans la requête : ignorés
- [ ] Modification : `cree_par` et `cree_le` inchangés
- [ ] Suppression logique : le client disparaît de la liste mais ses commandes restent
- [ ] Restauration : le client réapparaît
- [ ] Recherche : filtre correctement par nom, e-mail et téléphone
- [ ] Utilisateur non connecté : redirection ou refus
- [ ] Rôle non autorisé : accès refusé (403), même s'il connaît l'URL
- [ ] Jeton CSRF invalide : requête rejetée
- [ ] Id inexistant ou non numérique : 404, pas d'erreur 500

## 11. Pistes de recherche à citer (3 à 5 lignes + une source chacune)

- [ ] Suppression logique ou physique d'un client ? Pourquoi la colonne `supprime_le` existe-t-elle dans `clients` ?
- [ ] En SQLite, une colonne `UNIQUE` accepte-t-elle plusieurs `NULL` ? Pourquoi stocker `NULL` plutôt que `''` ?
- [ ] Comment normaliser un numéro de téléphone ? (E.164, libphonenumber)
- [ ] Quelles données personnelles collecter au minimum ? (minimisation, RGPD)
- [ ] Pourquoi vérifier les droits côté serveur et pas seulement cacher le bouton ?

---

# Todo : module Gestion de stock

Les noms sont écrits sans technologie précise. Adaptez-les à votre framework (noms de fichiers, syntaxe, façon de déclarer les routes).
Les noms de tables et de colonnes viennent de `papeterie_simple.sql`.

> Le schéma ne contient **pas** de table de mouvements de stock : le stock courant est `produits.stock`, le seuil est `produits.seuil_alerte`, et l'historique peut être tracé dans `journal_actions`. Une table dédiée serait une migration à part (optionnel, niveau 3).

## 1. Fichiers à créer

| Fichier | Rôle |
|---|---|
| `routes` (ajout) | `GET /stock`, `GET/POST /stock/{id}/entree`, `GET/POST /stock/{id}/sortie`, `GET/POST /stock/{id}/correction`, `POST /stock/{id}/seuil`, `GET /stock/{id}/historique` |
| `controleur_stock` | Reçoit la requête, appelle le service, choisit la réponse |
| `service_stock` | Logique : valider, lire le stock, calculer, mettre à jour, tracer |
| `depot_stock` | Seul fichier qui écrit `produits.stock`, `produits.seuil_alerte` et les lignes de stock de `journal_actions` |
| `validation_stock` | Règles de validation des quantités, motifs et seuils |
| `vue_stock_liste` | Tableau du stock avec état (rupture / stock bas / OK) et filtres |
| `vue_stock_mouvement` | Formulaire entrée / sortie / correction / seuil |
| `vue_stock_historique` (optionnel) | Historique des mouvements d'un produit |
| `messages` (ajout) | Textes des erreurs et des succès, centralisés |
| `test_stock` | Tests du service, de la validation et des mouvements |

## 2. Signatures à écrire

```
# --- depot_stock ---
listerStock(filtres: dict) -> liste                    # {recherche, categorieId, alerteSeulement, ruptureSeulement, tri}
trouverStock(produitId: entier) -> dict | null         # {id, reference, nom, categorie_nom, stock, seuil_alerte}
lireStock(produitId: entier) -> entier | null          # lecture dans la transaction, produit non supprimé
mettreAJourStock(produitId: entier, nouveauStock: entier) -> booleen
mettreAJourSeuil(produitId: entier, seuil: entier) -> booleen
enregistrerMouvement(produitId, motif, stockAvant, stockApres, utilisateurId) -> entier
listerMouvements(produitId: entier | null, filtres: dict) -> liste
compterAlertes() -> dict                              # {rupture: entier, stock_bas: entier}

# --- validation_stock ---
validerMouvement(donnees: dict) -> dict                # {champ: message}, dict vide si tout est valide
validerQuantite(quantite: texte) -> texte | null
validerMotif(motif: texte) -> texte | null
validerNote(note: texte) -> texte | null
validerSeuil(seuil: texte) -> texte | null

# --- service_stock ---
entrerStock(produitId: entier, donnees: dict, utilisateurId: entier) -> Resultat
sortirStock(produitId: entier, donnees: dict, utilisateurId: entier) -> Resultat
corrigerStock(produitId: entier, donnees: dict, utilisateurId: entier) -> Resultat
modifierSeuil(produitId: entier, donnees: dict, utilisateurId: entier) -> Resultat
#   Resultat = { ok: booleen, erreurs: dict, stock: entier | null }

# --- service_stock (pour le module Commandes, optionnel) ---
decrementerPourCommande(lignes: liste, utilisateurId: entier) -> Resultat   # une seule transaction

# --- controleur_stock ---
lister(requete) -> reponse
afficherMouvement(produitId: entier, type: texte) -> reponse
entrer(produitId: entier, requete) -> reponse
sortir(produitId: entier, requete) -> reponse
corriger(produitId: entier, requete) -> reponse
modifierSeuil(produitId: entier, requete) -> reponse
historique(produitId: entier, requete) -> reponse
```

## 3. Ce que doit faire `entrerStock` (dans l'ordre)

- [ ] Nettoyer la quantité (espaces, espaces insécables) et le motif
- [ ] Appeler `validerMouvement` ; si des erreurs existent, les renvoyer sans rien écrire en base
- [ ] Ouvrir une transaction (`BEGIN IMMEDIATE` en SQLite pour prendre le verrou d'écriture tout de suite)
- [ ] Relire le stock courant en base avec `lireStock` (produit non supprimé) : **ne jamais utiliser un stock envoyé par le formulaire**
- [ ] Calculer `nouveauStock = stock + quantite` et vérifier qu'il reste dans les bornes (pas de débordement)
- [ ] Mettre à jour avec une condition sur la valeur lue : `UPDATE produits SET stock = ? WHERE id = ? AND stock = ?` (ou `stock = stock + ?`)
- [ ] Vérifier que la mise à jour a touché une ligne ; sinon annuler la transaction
- [ ] Enregistrer le mouvement dans `journal_actions` (même transaction)
- [ ] Valider la transaction (`COMMIT`) et renvoyer `Resultat` ; en cas d'erreur, `ROLLBACK`

## 4. Règles des mouvements

- [ ] Entrée : quantité entière > 0, le stock augmente
- [ ] Sortie : quantité entière > 0 et <= stock disponible, le stock diminue ; jamais de stock négatif
- [ ] Correction : stock cible entier >= 0, `delta = cible - stock courant`, motif obligatoire
- [ ] Seuil : entier >= 0, ne modifie pas le stock ; avertir (sans bloquer) si `seuil > stock`
- [ ] Motif obligatoire et choisi dans une liste blanche (ex. `achat`, `retour_client`, `vente`, `casse`, `perte`, `inventaire`, `autre`)
- [ ] Refuser un produit inconnu ou supprimé logiquement
- [ ] Une sortie impossible renvoie une erreur claire et laisse le stock inchangé
- [ ] À la création d'un produit, le stock initial reste autorisé ; ensuite, le champ stock du formulaire produit devient **lecture seule** (tout changement passe par ce module)
- [ ] Pour une commande : décrémenter le stock dans la même transaction que la commande ; si une ligne manque de stock, toute la commande est annulée
- [ ] Ne jamais écrire un stock absolu venant du formulaire ; seul le dépôt écrit après calcul

## 5. Valeurs à fournir

### Mise à jour du stock

| Colonne | Valeur |
|---|---|
| `produits.stock` | `stock courant + quantité` (entrée), `stock courant - quantité` (sortie) ou cible exacte (correction) |
| `produits.seuil_alerte` | seuil saisi, après validation |

### Trace dans `journal_actions`

| Colonne | Valeur |
|---|---|
| `utilisateur_id` | id de l'utilisateur connecté (session), `NULL` si aucun |
| `type_action_id` | id du type `modification` (ou `entree_stock` / `sortie_stock` si ces libellés sont ajoutés à `types_action`) |
| `entite` | `produits` |
| `entite_id` | id du produit |
| `details` | motif, quantité, `stock_avant`, `stock_apres` (texte ou JSON) |
| `cree_le` | date et heure actuelles (UTC), format `AAAA-MM-JJ HH:MM:SS` |

## 6. Règles de validation (côté serveur obligatoire)

- [ ] Quantité : obligatoire, entier strict > 0 (pas de décimale, pas de signe, pas de texte, pas de `NaN`), borne haute à décider
- [ ] Stock cible (correction) : obligatoire, entier >= 0
- [ ] Seuil : obligatoire, entier >= 0
- [ ] Motif : obligatoire, dans la liste blanche
- [ ] Note facultative : longueur maximale à décider (ex. 255)
- [ ] Id du produit : entier positif venant de l'URL ; 404 si inconnu ou supprimé
- [ ] Ignorer tout champ `stock`, `id` ou date envoyé par le client
- [ ] La validation navigateur (`min`, `step`, `type=number`) est un confort, jamais la seule

## 7. Pages et affichage

### Liste du stock

- [ ] Colonnes : référence, produit, catégorie, stock, seuil, état (Rupture / Stock bas / OK), actions Entrée / Sortie / Corriger / Seuil / Historique
- [ ] Recherche par nom ou référence, filtre par catégorie, filtre « en alerte » (`stock <= seuil_alerte`), filtre « en rupture » (`stock = 0`)
- [ ] Tri par stock croissant (le plus critique d'abord) et par nom
- [ ] Compteurs en tête : nombre de ruptures et de stocks bas
- [ ] Masquer les produits supprimés ; état vide : « Aucun produit »
- [ ] Pagination ou limite si la liste devient longue
- [ ] Actions d'écriture visibles seulement pour les rôles autorisés

### Formulaire de mouvement

- [ ] Rappel du produit et du stock courant (valeur lue en base à l'affichage)
- [ ] Champs : quantité, motif (liste), note, bouton d'action
- [ ] Erreurs à côté des champs, avec un texte clair
- [ ] Réafficher la quantité et le motif après une erreur, pas l'ancien stock
- [ ] Désactiver le bouton après le premier clic (éviter le double envoi)
- [ ] Ne pas signaler une erreur uniquement par la couleur

### Historique (optionnel)

- [ ] Colonnes : date, utilisateur, motif, delta, stock avant, stock après
- [ ] Filtre par produit et par période, pagination

## 8. Sécurité

- [ ] Consultation réservée aux utilisateurs connectés ; entrées, sorties, corrections et seuils réservés aux rôles `gestionnaire` et `administrateur`, vérifiés côté serveur
- [ ] Jeton anti-CSRF dans chaque formulaire, vérifié au `POST`
- [ ] Requêtes SQL paramétrées (aucune concaténation de texte saisi)
- [ ] Échapper les sorties (auto-échappement du moteur de template)
- [ ] Transaction obligatoire pour toute modification de stock, avec `UPDATE` conditionnel (pas de lecture puis écriture sans verrou)
- [ ] Refuser les quantités négatives, nulles, décimales ou non numériques ; refuser un stock négatif
- [ ] Ne jamais faire confiance au stock affiché dans un champ caché
- [ ] `PRAGMA foreign_keys = ON` à l'ouverture de la connexion

## 9. Après un mouvement

- [ ] Succès : rediriger vers la liste du stock (ou l'historique du produit) avec un message (« Stock mis à jour », etc.)
- [ ] Échec : rester sur le formulaire avec les erreurs et le stock courant recalculé
- [ ] Tracer le mouvement dans `journal_actions` dans la même transaction que la mise à jour (sinon l'historique peut diverger du stock)

## 10. Tests à écrire

- [ ] Entrée de 10 : le stock augmente de 10 et un mouvement est enregistré
- [ ] Sortie de 3 : le stock diminue de 3
- [ ] Sortie supérieure au stock : refus, stock inchangé
- [ ] Sortie égale au stock : acceptée, stock à 0
- [ ] Quantité 0, négative, décimale ou non numérique : refus
- [ ] Motif vide ou hors liste : refus
- [ ] Correction vers 0 ou vers une valeur supérieure : le stock vaut exactement la cible
- [ ] Correction négative : refus
- [ ] Modification du seuil : seuil mis à jour, stock inchangé
- [ ] Produit inconnu ou supprimé : refus / 404
- [ ] Deux sorties concurrentes sur un stock de 5 (4 + 4) : une seule réussit, le stock ne devient jamais négatif
- [ ] Échec d'une commande : le stock des lignes est annulé (rollback)
- [ ] Jeton CSRF invalide : requête rejetée
- [ ] Rôle non autorisé : accès refusé (403), même en connaissant l'URL
- [ ] Filtre « en alerte » : ne renvoie que `stock <= seuil_alerte`
- [ ] Le formulaire produit en modification ne permet plus de changer le stock directement

## 11. Pistes de recherche à citer (3 à 5 lignes + une source chacune)

- [ ] Comment éviter deux mises à jour perdues quand deux personnes modifient le stock en même temps ? (transaction, `UPDATE` conditionnel, verrou SQLite)
- [ ] Faut-il stocker le stock ou le recalculer depuis les mouvements ? (source de vérité, réconciliation)
- [ ] Pourquoi tracer chaque mouvement de stock ? (audit, responsabilité, détection d'écarts)
- [ ] `BEGIN IMMEDIATE` ou transaction différée en SQLite : quelle différence pour un compteur partagé ?
- [ ] Faut-il ajouter une contrainte `CHECK (stock >= 0)` en base en plus du contrôle applicatif ? (défense en profondeur)

---

# Todo : module Commande

Les noms sont écrits sans technologie précise. Adaptez-les à votre framework (noms de fichiers, syntaxe, façon de déclarer les routes).
Les noms de tables et de colonnes viennent de `papeterie_simple.sql`.

> Une commande = un en-tête `commandes` + plusieurs `lignes_commande`. Le total n'est pas stocké : il se calcule avec `vue_totaux_commandes` (ou `SUM(quantite * prix_unitaire)`). Les statuts viennent de `statuts_commande` : `en_attente`, `payee`, `livree`, `annulee`.

## 1. Fichiers à créer

| Fichier | Rôle |
|---|---|
| `routes` (ajout) | `GET /commandes`, `GET/POST /commandes/nouvelle`, `GET /commandes/{id}`, `POST /commandes/{id}/statut`, `POST /commandes/{id}/supprimer`, `POST /commandes/{id}/restaurer` |
| `controleur_commande` | Reçoit la requête, appelle le service, choisit la réponse |
| `service_commande` | Logique : valider, vérifier client et produits, calculer, créer dans une transaction |
| `depot_commande` | Seul fichier qui écrit du SQL sur `commandes` et `lignes_commande` ; lit `statuts_commande` et `vue_totaux_commandes` |
| `validation_commande` | Règles de validation de l'en-tête et des lignes |
| `vue_liste_commandes` | Tableau filtrable des commandes |
| `vue_formulaire_commande` | Saisie d'une commande : client, lignes, note |
| `vue_detail_commande` | En-tête, lignes, total et actions de statut |
| `messages` (ajout) | Textes des erreurs et des succès, centralisés |
| `test_commande` | Tests du service, de la validation et des transitions de statut |

## 2. Signatures à écrire

```
# --- depot_commande ---
listerCommandes(filtres: dict) -> liste                 # {rechercheClient, statutId, dateDebut, dateFin, inclureSupprimes, tri, limite, decalage}
compterCommandes(filtres: dict) -> entier
trouverCommande(id: entier) -> dict | null              # en-tête + client + statut + total
listerLignes(commandeId: entier) -> liste               # lignes + référence/nom du produit
listerStatuts() -> liste                               # statuts_commande
trouverStatutId(libelle: texte) -> entier              # ex. 'en_attente'
totalCommande(commandeId: entier) -> float             # via vue_totaux_commandes
creerCommande(clientId, utilisateurId, statutId, note, dateCommande) -> entier
ajouterLigne(commandeId, produitId, quantite, prixUnitaire) -> entier
modifierStatut(commandeId, statutId) -> booleen
supprimerCommande(id: entier) -> booleen                # supprime_le = maintenant
restaurerCommande(id: entier) -> booleen

# --- validation_commande ---
validerCommande(donnees: dict) -> dict                 # {champ: message}, dict vide si tout est valide
validerClientId(clientId: texte) -> texte | null
validerLignes(lignes: liste) -> dict                   # erreurs par index ou par produit
validerQuantite(quantite: texte) -> texte | null
validerNote(note: texte) -> texte | null
validerStatut(libelle: texte, statutActuel: texte) -> texte | null

# --- service_commande ---
creerCommande(donnees: dict, utilisateurId: entier) -> Resultat
changerStatut(commandeId: entier, statut: texte, utilisateurId: entier) -> Resultat
supprimerCommande(commandeId: entier, utilisateurId: entier) -> Resultat
restaurerCommande(commandeId: entier, utilisateurId: entier) -> Resultat
#   Resultat = { ok: booleen, erreurs: dict, commandeId: entier | null }

# --- controleur_commande ---
lister(requete) -> reponse
afficherFormulaire() -> reponse
creer(requete) -> reponse
detail(id: entier) -> reponse
changerStatut(id: entier, requete) -> reponse
supprimer(id: entier, requete) -> reponse
restaurer(id: entier, requete) -> reponse
```

## 3. Ce que doit faire `creerCommande` (dans l'ordre)

- [ ] Nettoyer les entrées : ids convertis en entiers, quantités entières, note `trim`, lignes vides ignorées
- [ ] Appeler `validerCommande` ; si des erreurs existent, les renvoyer sans rien écrire en base
- [ ] Vérifier que le client existe et n'est pas supprimé
- [ ] Fusionner les lignes en double (même produit) ou les refuser : la contrainte `UNIQUE (commande_id, produit_id)` l'impose
- [ ] Pour chaque ligne, relire le produit en base : il doit exister, ne pas être supprimé, et fournir son **prix courant** et son stock
- [ ] Ouvrir une transaction
- [ ] Insérer l'en-tête `commandes` avec `statut_id` = id de `en_attente`, `utilisateur_id` = session, `date_commande` = maintenant UTC, `supprime_le = NULL`
- [ ] Décrémenter le stock de chaque ligne avec un `UPDATE` conditionnel (`stock >= quantite`) ; si une ligne échoue, annuler toute la commande
- [ ] Insérer chaque `lignes_commande` avec le **prix lu en base** (jamais celui du formulaire)
- [ ] Valider la transaction et renvoyer `Resultat` ; en cas d'erreur, `ROLLBACK`

## 4. Règles de statut et d'annulation

- [ ] Statuts autorisés : `en_attente` → `payee` → `livree`, ou `annulee`
- [ ] `annulee` n'est possible que depuis `en_attente` ou `payee` (à trancher) ; `livree` et `annulee` sont finaux
- [ ] Refuser une transition invalide (ex. `livree` → `en_attente`) avec un message clair
- [ ] À l'annulation : réincrémenter le stock des lignes dans la **même transaction** que le changement de statut
- [ ] Suppression logique (`supprime_le`) : refusée tant que la commande n'est ni `annulee` ni `livree` ; elle ne modifie pas le stock
- [ ] Restauration : remettre `supprime_le = NULL`, sans recréer de lignes ni modifier le stock
- [ ] Ne jamais modifier une commande `livree` ou `annulee` (ni lignes, ni statut, sauf restauration)

## 5. Valeurs à fournir à l'insertion

### `commandes`

| Colonne | Valeur |
|---|---|
| `client_id` | id choisi dans la liste des clients actifs, vérifié en base |
| `utilisateur_id` | id de l'utilisateur connecté (session) |
| `statut_id` | id du statut `en_attente` |
| `date_commande` | date et heure actuelles (UTC), format `AAAA-MM-JJ HH:MM:SS` |
| `note` | saisie, ou `NULL` si vide |
| `supprime_le` | `NULL` |

### `lignes_commande`

| Colonne | Valeur |
|---|---|
| `commande_id` | id de la commande créée |
| `produit_id` | id du produit choisi, vérifié en base |
| `quantite` | quantités fusionnées, entier > 0 |
| `prix_unitaire` | `produits.prix_unitaire` lu au moment de la commande (prix figé) |

## 6. Règles de validation (côté serveur obligatoire)

- [ ] Client : obligatoire, entier, doit exister et ne pas être supprimé
- [ ] Lignes : au moins une ligne avec un produit valide
- [ ] Produit : obligatoire, entier, doit exister et ne pas être supprimé
- [ ] Quantité : obligatoire, entier strict > 0, borne haute à décider ; refuser 0, négatif, décimal, texte, `NaN`
- [ ] Quantité <= stock disponible au moment de la création
- [ ] Ligne en double pour le même produit : fusionner les quantités avant vérification du stock
- [ ] Note : facultative, longueur maximale à décider (ex. 255)
- [ ] Statut : obligatoire pour un changement, uniquement une transition autorisée
- [ ] Ignorer tout champ `prix_unitaire`, `total`, `utilisateur_id`, `date_commande` ou `supprime_le` envoyé par le client
- [ ] La validation navigateur (`min`, `step`, `type=number`) est un confort, jamais la seule

## 7. Pages et affichage

### Liste des commandes

- [ ] Colonnes : id, date, client, statut, nombre d'articles, total, actions Voir / Supprimer
- [ ] Filtres : recherche par nom de client, statut, période ; tri par date décroissante par défaut
- [ ] Badge de statut avec un texte (pas seulement une couleur)
- [ ] Masquer par défaut les commandes supprimées ; état vide : « Aucune commande »
- [ ] Pagination ou limite si la liste devient longue
- [ ] Actions d'écriture visibles seulement pour les rôles autorisés

### Formulaire de commande

- [ ] Sélection du client (liste active) + lien « Nouveau client »
- [ ] Lignes dynamiques : produit, prix affiché en lecture seule, stock disponible, quantité
- [ ] Ajouter / retirer une ligne, sans perdre les valeurs déjà saisies
- [ ] Note facultative
- [ ] Erreurs à côté des champs concernés, texte clair
- [ ] Réafficher client, lignes et quantités après une erreur
- [ ] Désactiver le bouton après le premier clic
- [ ] Ne pas signaler une erreur uniquement par la couleur

### Détail de la commande

- [ ] En-tête : id, date, client, statut, utilisateur qui a saisi, note
- [ ] Tableau des lignes : référence, produit, quantité, prix unitaire, sous-total
- [ ] Total affiché depuis `vue_totaux_commandes` (ou `SUM` SQL), jamais recalculé à partir de valeurs client
- [ ] Actions de statut : marquer payée, livrée, annuler (avec confirmation et texte explicite)
- [ ] Supprimer / restaurer avec confirmation
- [ ] Commande supprimée : bandeau « commande supprimée » et données en lecture seule

## 8. Sécurité

- [ ] Routes réservées aux utilisateurs connectés ; annulation, suppression et restauration réservées aux rôles `gestionnaire` et `administrateur` (règle à trancher), vérifiées côté serveur
- [ ] Jeton anti-CSRF dans chaque formulaire, vérifié au `POST`
- [ ] Requêtes SQL paramétrées (aucune concaténation de texte saisi)
- [ ] Échapper les sorties (auto-échappement du moteur de template)
- [ ] Transaction obligatoire pour commande + lignes + stock + statut
- [ ] Prix et total toujours relus en base, jamais acceptés depuis le formulaire
- [ ] `utilisateur_id` toujours pris dans la session
- [ ] Valider l'id de l'URL comme entier : 404 si inconnu, pas d'erreur 500
- [ ] Refuser un stock négatif et une quantité non entière
- [ ] `PRAGMA foreign_keys = ON` à l'ouverture de la connexion

## 9. Après une action

- [ ] Succès : rediriger vers la liste ou le détail avec un message (« Commande créée », « Statut mis à jour », « Commande annulée », etc.)
- [ ] Échec : rester sur le formulaire avec les erreurs et les valeurs saisies
- [ ] Optionnel : ajouter une ligne dans `journal_actions` (type `creation`, `modification` ou `suppression`, entité `commandes`, `entite_id`, `utilisateur_id`, `cree_le`)

## 10. Tests à écrire

- [ ] Commande valide : l'en-tête et les lignes existent, le total est correct, le stock a diminué
- [ ] Le prix stocké sur la ligne est celui du produit en base, pas celui envoyé par le client
- [ ] Aucune ligne : refus
- [ ] Client inexistant ou supprimé : refus
- [ ] Produit inexistant ou supprimé : refus
- [ ] Quantité 0, négative, décimale ou non numérique : refus
- [ ] Quantité supérieure au stock : refus et aucune ligne insérée (rollback complet)
- [ ] Lignes en double pour un même produit : fusionnées ou refusées, jamais deux lignes en base
- [ ] `total` ou `prix_unitaire` envoyés par le client : ignorés
- [ ] Transition valide (`en_attente` → `payee` → `livree`) acceptée
- [ ] Transition invalide (`livree` → `en_attente`) refusée
- [ ] Annulation : statut `annulee` et stock restauré
- [ ] Suppression d'une commande active : refusée
- [ ] Suppression logique d'une commande annulée : disparaît de la liste, les lignes restent
- [ ] Restauration : la commande réapparaît
- [ ] Deux commandes concurrentes sur un stock insuffisant : une seule réussit, jamais de stock négatif
- [ ] Filtres (client, statut, période) corrects
- [ ] Jeton CSRF invalide : requête rejetée
- [ ] Rôle non autorisé : accès refusé (403), même en connaissant l'URL
- [ ] Id inconnu ou non numérique : 404, pas d'erreur 500

## 11. Pistes de recherche à citer (3 à 5 lignes + une source chacune)

- [ ] Pourquoi figer `prix_unitaire` sur la ligne de commande plutôt que relire le produit plus tard ?
- [ ] Pourquoi le total doit-il être calculé côté base ou serveur, et jamais accepté du client ?
- [ ] Pourquoi une seule transaction pour la commande, ses lignes et le stock ?
- [ ] Comment éviter la survente quand deux commandes arrivent en même temps ?
- [ ] Annulation ou suppression logique : quelle différence pour l'historique et le stock ?