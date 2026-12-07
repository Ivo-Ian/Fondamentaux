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
| `langue_id` | id de la langue `fr` |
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