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

- [ ] Nettoyer les entrées (supprimer les espaces autour du nom et de l'e-mail, e-mail en minuscules)
- [ ] Appeler `validerInscription` ; si des erreurs existent, les renvoyer sans rien écrire en base
- [ ] Vérifier `emailExiste` (l'e-mail doit être unique)
- [ ] Appeler `hacherMotDePasse`
- [ ] Récupérer `roleId` avec `trouverIdRole('utilisateur')` : **le rôle ne vient jamais du formulaire**
- [ ] Récupérer `langueId` avec `trouverIdLangue('fr')`
- [ ] Appeler `creerUtilisateur`
- [ ] Renvoyer `Resultat`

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

- [ ] Nom : obligatoire, longueur maximale à décider
- [ ] E-mail : obligatoire, format valide, unique
- [ ] Mot de passe : obligatoire, longueur minimale à décider **et à justifier avec une source citée**
- [ ] Confirmation : identique au mot de passe
- [ ] Ignorer tout champ `role` envoyé par le client
- [ ] Une validation côté navigateur (attributs HTML) est un confort en plus, jamais la seule

## 6. Formulaire et affichage (`vue_inscription`)

- [ ] Champs : nom, e-mail, mot de passe, confirmation, bouton « S'inscrire »
- [ ] Lien « Déjà un compte ? Se connecter »
- [ ] Afficher chaque erreur à côté de son champ, avec un texte clair (pas de message technique)
- [ ] Réafficher nom et e-mail après une erreur ; **ne jamais** réafficher les mots de passe
- [ ] Désactiver le bouton après le premier clic (éviter le double envoi)
- [ ] Ne pas signaler une erreur uniquement par la couleur (ajouter un texte)

## 7. Sécurité

- [ ] Hachage avec un algorithme dédié aux mots de passe (bcrypt ou argon2), choix justifié dans la note de recherche
- [ ] Jeton anti-CSRF dans le formulaire, vérifié au `POST`
- [ ] Requêtes SQL paramétrées (aucune concaténation de texte saisi)
- [ ] Ne jamais écrire le mot de passe dans les logs ni dans les messages d'erreur
- [ ] Activer `PRAGMA foreign_keys = ON` à l'ouverture de la connexion

## 8. Après l'inscription

- [ ] Succès : rediriger vers la page de connexion avec le message « Compte créé, vous pouvez vous connecter »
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

- [ ] Comment stocker un mot de passe en sécurité ?
- [ ] Où valider les données ? Comment éviter le double envoi ?
- [ ] Longueur minimale d'un mot de passe : quelle valeur recommandée ?
- [ ] Un message « e-mail déjà utilisé » révèle-t-il trop d'information ? Point à trancher et à justifier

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

- [ ] Nettoyer les entrées : `trim` sur nom, référence et description, référence en majuscules, prix « 1 500,50 » converti en `1500.50`, stock et seuil convertis en entiers
- [ ] Appeler `validerProduit` ; si des erreurs existent, les renvoyer sans rien écrire en base
- [ ] Vérifier que la catégorie existe avec `trouverCategorie`
- [ ] Vérifier `referenceExiste` (la référence doit être unique)
- [ ] Appeler `creerProduit` avec `supprime_le = NULL`
- [ ] Renvoyer `Resultat` avec l'id créé

## 4. Règles des services catégorie et des modifications

- [ ] `modifierProduit` : mêmes contrôles que la création, en excluant le produit courant du test d'unicité de la référence ; refuser un produit inconnu ou supprimé
- [ ] `supprimerProduit` : suppression logique (`supprime_le = date et heure UTC`), **jamais** `DELETE`, car `lignes_commande.produit_id` référence la ligne
- [ ] `restaurerProduit` (optionnel) : remettre `supprime_le = NULL`
- [ ] `creerCategorie` / `modifierCategorie` : vérifier l'unicité du nom (voir la casse au point 6)
- [ ] `supprimerCategorie` : refuser si `compterProduits(id) > 0`, même si les produits sont supprimés logiquement (leur ligne existe encore) ; proposer de déplacer ou supprimer les produits d'abord
- [ ] N'accepter que les champs prévus : ignorer `id`, `supprime_le` ou tout autre champ envoyé par le client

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

- [ ] Nom de catégorie : obligatoire, 2 à 100 caractères, unique **sans tenir compte de la casse** (SQLite est sensible à la casse par défaut : comparer avec `LOWER()` ou `COLLATE NOCASE`)
- [ ] Description de catégorie : facultative, 255 caractères maximum
- [ ] Référence produit : obligatoire, 2 à 50 caractères, unique, format décidé (ex. lettres majuscules, chiffres et tirets), normalisée en majuscules
- [ ] Nom de produit : obligatoire, 2 à 150 caractères
- [ ] Catégorie : obligatoire et doit exister
- [ ] Prix : obligatoire, nombre > 0, deux décimales maximum, borne haute à décider ; refuser le texte, `NaN`, l'infini et les valeurs négatives
- [ ] Stock : obligatoire, entier >= 0
- [ ] Seuil d'alerte : obligatoire, entier >= 0 ; avertir (sans bloquer) si `seuil_alerte > stock`
- [ ] Ignorer tout champ `id`, `supprime_le` ou date envoyé par le client
- [ ] La validation navigateur (`required`, `min`, `type=number`) est un confort, jamais la seule

## 7. Pages et affichage

### Liste des catégories

- [ ] Colonnes : nom, description, nombre de produits, actions Modifier / Supprimer
- [ ] Confirmation avant suppression ; message clair si la suppression est refusée
- [ ] État vide : « Aucune catégorie »

### Liste des produits

- [ ] Colonnes : référence, nom, catégorie, prix, stock, seuil, état (OK / en alerte)
- [ ] Recherche par nom ou référence, filtre par catégorie, filtre « en alerte » (`stock <= seuil_alerte`)
- [ ] Masquer par défaut les produits supprimés (`supprime_le IS NOT NULL`)
- [ ] Prix formaté lisiblement (ex. « 1 500 Ar »), sans perdre la valeur exacte en base
- [ ] Pagination ou limite si la liste devient longue

### Formulaires

- [ ] Champs avec label, erreur à côté du champ, texte compréhensible (pas de message technique)
- [ ] Réafficher les valeurs saisies après une erreur et conserver la catégorie sélectionnée
- [ ] Désactiver le bouton après le premier clic (éviter le double envoi)
- [ ] Ne pas signaler une erreur uniquement par la couleur (ajouter un texte)

## 8. Sécurité

- [ ] Création, modification et suppression réservées aux rôles `gestionnaire` et `administrateur`, vérifiées côté serveur (pas seulement en masquant les liens)
- [ ] Jeton anti-CSRF dans chaque formulaire, vérifié au `POST`
- [ ] Requêtes SQL paramétrées (aucune concaténation de texte saisi)
- [ ] Échapper les sorties (auto-échappement du moteur de template)
- [ ] Convertir prix en nombre décimal et stock/seuil en entiers ; refuser `NaN`, l'infini et les débordements
- [ ] Interdire la suppression physique d'un produit référencé par une commande
- [ ] Vérifier que `categorie_id` correspond à une catégorie existante (ne jamais faire confiance au formulaire)
- [ ] `PRAGMA foreign_keys = ON` à l'ouverture de la connexion

## 9. Après une action

- [ ] Succès : rediriger vers la liste avec un message (« Produit créé », « Catégorie modifiée », etc.)
- [ ] Échec : rester sur le formulaire avec les erreurs et les valeurs saisies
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