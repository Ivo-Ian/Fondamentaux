# Todo list : projet de gestion en binôme

## Préparation
- [ ] Choisir le contexte (papeterie) et le valider ensemble
- [ ] Créer le dépôt Git + README
- [ ] Choisir la techno (langage, framework) et se répartir les tâches

## Conception
- [ ] Tableau des droits par rôle (Visiteur, Utilisateur, Gestionnaire, Administrateur)
- [ ] Schéma du modèle de données (diagramme)
- [ ] Maquettes des écrans : connexion, liste, détail, formulaire, tableau de bord, profil

## Base de données
- [ ] Exécuter `papeterie_simple.sql`
- [ ] Activer `PRAGMA foreign_keys = ON` à chaque connexion

## Niveau 1 : socle
- [ ] Inscription, connexion, déconnexion
- [ ] Mot de passe haché
- [ ] Rôles et pages protégées (vérification côté serveur)
- [ ] Clients : liste, détail, formulaire (création/modification), suppression avec confirmation
- [ ] Menu + page 404

## Niveau 2 : complet
- [ ] Produits et catégories (CRUD)
- [ ] Commandes avec lignes (calcul du total, baisse du stock)
- [ ] Pagination, tri, recherche, filtres sur les listes
- [ ] Tableau de bord : quelques indicateurs + un graphique
- [ ] Profil : modifier infos et mot de passe (demander l'ancien)

## Niveau 3 : avancé (si le temps le permet)
- [ ] Mot de passe oublié par e-mail
- [ ] Historique, corbeille, journal des actions

## Transversal
- [ ] Validation des données côté serveur
- [ ] Messages de succès, d'erreur, de chargement et « liste vide »
- [ ] Éviter le double envoi des formulaires

## Livrables
- [ ] Note de recherche : 3 à 5 lignes par piste, avec au moins une source
- [ ] Justifier chaque choix technique et signaler les points non résolus
- [ ] Données de démonstration prêtes
- [ ] Répéter la démo : s'inscrire, créer un client et une commande, filtrer une liste, tenter une action interdite, supprimer avec confirmation, consulter le tableau de bord
- [ ] Chacun sait présenter l'ensemble du projet
