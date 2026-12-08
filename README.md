# Application de gestion : Papeterie

Projet en binôme réalisé, le cahier des charges « Papeterie ».

Application web qui permet à une petite papeterie de gérer ses **clients**, ses **produits** et ses **commandes**.

## Équipe

- ETU004168
- ETU004360

## Technologies

| Élément | Choix |
|---|---|
| Langage / framework | `flightphp` |
| Base de données | SQLite |
| Interface | `html` |

> Chaque choix technique est justifié dans la note de recherche.

## Rôles

| Rôle | Description |
|---|---|
| Visiteur | Personne non connectée |
| Utilisateur | Employé qui saisit les commandes |
| Gestionnaire | Responsable de l'activité |
| Administrateur | Responsable des comptes et des droits |

Le tableau détaillé des droits de chaque rôle est dans `docs/droits_par_role.md` (`<à compléter>`).

## Fonctionnalités

**Niveau 1 : socle**
- [ ] Inscription, connexion, déconnexion
- [ ] Rôles et pages protégées
- [ ] Clients : liste, détail, création, modification, suppression avec confirmation

**Niveau 2 : complet**
- [ ] Produits et catégories
- [ ] Commandes avec lignes de commande
- [ ] Pagination, tri, recherche et filtres
- [ ] Tableau de bord (indicateurs clés et graphique)
- [ ] Profil : modification des informations et du mot de passe

**Niveau 3 : avancé**
- [ ] Mot de passe oublié par e-mail
- [ ] Historique, corbeille, journal des actions

## Base de données

Le script `papeterie_simple.sql` crée le schéma et un jeu de données de démonstration.

**Tables principales :** `utilisateurs`, `clients`, `categories`, `produits`, `commandes`, `lignes_commande`, `journal_actions`, `reinitialisations_mdp`.

**Tables de référence :** `roles`, `langues`, `statuts_commande`, `types_action`.

**Relations :**
- un client passe plusieurs commandes
- une commande contient plusieurs lignes
- chaque ligne concerne un produit

**Vues :** `vue_totaux_commandes` et `vue_top_produits`, pour que la liste et le tableau de bord affichent les mêmes totaux.

### Créer la base

Dans le dossier du projet :

```powershell
    sqlite3 papeterie.db
```

Le script supprime et recrée les tables : il peut être relancé pour remettre la base à zéro.

> SQLite n'applique les clés étrangères que si `PRAGMA foreign_keys = ON;` est exécuté à chaque ouverture de connexion. Le code de l'application doit le faire.

## Installation et lancement

```
 composer create-project flightphp/skeleton papeterie
php -S localhost:8000 -t public
```

## Comptes de démonstration

Mot de passe de tous les comptes : `Passw0rd!`

| E-mail | Rôle |
|---|---|
| `admin@papeterie.test` | Administrateur |
| `gestion@papeterie.test` | Gestionnaire |
| `lala@papeterie.test` | Utilisateur |
| `toky@papeterie.test` | Utilisateur |

> Ces comptes sont réservés à la démonstration : à changer avant tout usage réel.

## Structure du dépôt

```
<à compléter>
├── papeterie_simple.sql     # schéma + données de démonstration
├── README.md
├── docs/                    # maquettes, schéma de données, droits par rôle, note de recherche
└── ...
```

## Scénario de démonstration

1. S'inscrire
2. Créer un client et une commande
3. Filtrer une liste
4. Tenter une action interdite
5. Supprimer avec confirmation
6. Consulter le tableau de bord

## Livrables

- [x] Dépôt Git avec ce README
- [x] Script SQL du schéma et jeu de données
- [x] Maquettes de l'interface (`docs/maquettes/`)
- [ ] Application fonctionnelle
- [ ] Note de recherche (une réponse courte par piste, avec les sources)