# RULES.md
# Règles fondamentales de conception et de développement d'applications

> **Document de référence pour tous les futurs projets informatiques.**
>
> Objectif : construire des applications cohérentes, sécurisées, maintenables, évolutives et agréables à utiliser.

---

# 1. Principes généraux

Tout projet doit respecter les principes suivants :

1. **Simplicité** : ne pas complexifier inutilement une fonctionnalité.
2. **Cohérence** : conserver les mêmes conventions dans toute l'application.
3. **Sécurité** : protéger les données et les fonctionnalités.
4. **Maintenabilité** : produire un code compréhensible et facile à modifier.
5. **Évolutivité** : anticiper raisonnablement les futures fonctionnalités.
6. **Performance** : éviter les traitements et chargements inutiles.
7. **Expérience utilisateur** : rendre chaque action compréhensible.
8. **Fiabilité** : gérer les erreurs et les situations inattendues.
9. **Réutilisabilité** : éviter de dupliquer inutilement le code.
10. **Traçabilité** : conserver les informations nécessaires au suivi des opérations importantes.

## Règles absolues

- Ne jamais développer une fonctionnalité sans comprendre son objectif.
- Ne jamais supposer qu'une donnée envoyée par le client est fiable.
- Ne jamais mélanger inutilement les responsabilités du code.
- Ne jamais supprimer une fonctionnalité existante sans vérifier ses dépendances.
- Ne jamais exposer des informations sensibles.
- Ne jamais considérer qu'une fonctionnalité est terminée sans l'avoir testée.
- Ne pas ajouter de complexité technique sans justification.

---

# 2. Les dix besoins fondamentaux d'une application

Chaque application doit examiner les dix besoins suivants et déterminer lesquels sont nécessaires à son fonctionnement.

## 2.1. Authentification

**Objectif : identifier l'utilisateur qui accède à l'application.**

### Éléments typiques

- Inscription.
- Connexion.
- Déconnexion.
- Mot de passe oublié.
- Réinitialisation du mot de passe.
- Vérification de l'adresse e-mail.
- Gestion des sessions ou des jetons JWT.
- Expiration de session.
- Gestion des connexions simultanées, si nécessaire.

### Règles

- Hacher les mots de passe avec un algorithme adapté (Argon2id ou bcrypt).
- Ne jamais stocker un mot de passe en clair.
- Prévoir une expiration des sessions ou des jetons.
- Protéger les secrets et clés de signature.
- Limiter les tentatives de connexion.
- Prévoir une procédure de récupération de compte.
- Utiliser HTTPS en production.

### Erreurs à éviter

- Mot de passe en clair dans la base de données.
- Jeton sans expiration.
- Secret JWT directement écrit dans le code.
- Absence de limitation des tentatives.
- Messages révélant si un compte existe.
- Session non invalidée après déconnexion.

---

## 2.2. Autorisation

**Objectif : déterminer ce que chaque utilisateur a le droit de faire.**

### Éléments typiques

- Gestion des rôles.
- Gestion des permissions.
- Pages protégées.
- Routes API protégées.
- Droits de lecture, création, modification et suppression.
- Gestion de la propriété des données.
- Accès aux fonctionnalités selon le profil.

### Règles

- Vérifier les permissions côté serveur.
- Séparer authentification et autorisation.
- Vérifier les droits pour chaque opération sensible.
- Vérifier que l'utilisateur possède réellement la ressource demandée.
- Appliquer le principe du moindre privilège.
- Centraliser les règles d'autorisation autant que possible.

### Erreurs à éviter

- Contrôle des droits uniquement dans l'interface.
- Rôle accepté directement depuis une requête client.
- Route API oubliée.
- Accès aux données d'un autre utilisateur par modification d'un ID.
- Attribution automatique de droits administrateur.
- Multiplication inutile des rôles.

---

## 2.3. Navigation

**Objectif : permettre à l'utilisateur de se déplacer facilement dans l'application.**

### Éléments typiques

- Page d'accueil.
- Menu principal.
- Menu secondaire.
- Routes.
- Fil d'Ariane.
- Bouton retour.
- Page 404.
- Page 403.
- Pages accessibles selon les rôles.

### Règles

- Chaque écran important doit avoir une adresse ou un moyen d'accès cohérent.
- Les menus doivent refléter les permissions de l'utilisateur.
- Les routes doivent être organisées logiquement.
- Prévoir les pages inexistantes et les accès interdits.
- Conserver les filtres et paramètres utiles lors des navigations.
- Permettre le rafraîchissement d'une page sans casser son fonctionnement.

### Erreurs à éviter

- Liens morts.
- Pages impossibles à retrouver.
- Menu identique pour tous les rôles lorsque les besoins diffèrent.
- Routes mal organisées.
- État perdu après actualisation.
- Navigation trop profonde.

---

## 2.4. Liste

**Objectif : présenter plusieurs enregistrements de manière exploitable.**

### Éléments typiques

- Tableau.
- Affichage sous forme de cartes.
- Recherche.
- Filtres.
- Tri.
- Pagination.
- Nombre total de résultats.
- Exportation, si nécessaire.
- Actions rapides.

### Règles

- Prévoir une pagination pour les grandes quantités de données.
- Effectuer le tri et le filtrage côté serveur lorsque nécessaire.
- Afficher les critères de recherche actifs.
- Prévoir un état de chargement.
- Prévoir un message lorsqu'aucun résultat n'est trouvé.
- Conserver les filtres lors du retour depuis une fiche détaillée.
- Prévoir une taille de page raisonnable.

### Erreurs à éviter

- Charger tous les enregistrements simultanément.
- Effectuer une requête à chaque frappe sans temporisation.
- Trier uniquement les données déjà chargées.
- Afficher une liste vide sans explication.
- Mélanger les filtres et les critères de recherche.
- Ne pas gérer les erreurs de chargement.

---

## 2.5. Détail

**Objectif : présenter toutes les informations utiles concernant un élément.**

### Éléments typiques

- Informations principales.
- Informations complémentaires.
- Relations avec d'autres entités.
- Historique.
- Documents associés.
- Statut.
- Actions disponibles.
- Date de création et de modification.

### Règles

- Organiser les informations par sections.
- Afficher uniquement les données autorisées.
- Prévoir un retour vers la liste.
- Gérer les identifiants inexistants.
- Afficher les relations utiles sans surcharger la page.
- Vérifier les permissions avant chaque action.
- Prévoir un lien partageable lorsque cela est pertinent.

### Erreurs à éviter

- Identifiant inexistant non géré.
- Exposition des données sensibles.
- Trop de requêtes pour afficher une seule fiche.
- Actions visibles sans autorisation.
- Informations importantes cachées.
- Fiche détaillée impossible à partager lorsqu'un lien direct est attendu.

---

## 2.6. Formulaire

**Objectif : permettre la saisie et la modification de données fiables.**

### Éléments typiques

- Champs de texte.
- Champs numériques.
- Dates.
- Listes déroulantes.
- Cases à cocher.
- Boutons radio.
- Sélection de fichiers.
- Validation.
- Messages d'erreur.
- Boutons enregistrer et annuler.

### Règles

- Définir les champs obligatoires.
- Définir les types de données attendus.
- Valider les données côté client et côté serveur.
- Afficher les erreurs à proximité des champs concernés.
- Préserver les données saisies après une erreur.
- Désactiver temporairement le bouton pendant l'envoi.
- Prévoir les valeurs par défaut lorsque c'est pertinent.
- Vérifier les fichiers envoyés : taille, format et contenu.

### Erreurs à éviter

- Validation uniquement côté client.
- Messages d'erreur incompréhensibles.
- Double soumission.
- Perte des données saisies.
- Champs sans indication.
- Absence de confirmation après enregistrement.
- Acceptation de valeurs invalides dans la base.

---

## 2.7. Suppression

**Objectif : gérer la disparition d'un élément sans compromettre l'intégrité des données.**

### Éléments typiques

- Confirmation.
- Suppression logique (soft delete).
- Suppression définitive.
- Corbeille.
- Restauration.
- Journalisation.
- Gestion des dépendances.

### Règles

- Vérifier les permissions avant toute suppression.
- Demander une confirmation pour les actions destructives.
- Vérifier les dépendances avant de supprimer.
- Déterminer si la suppression logique est préférable.
- Prévoir une restauration lorsque le métier le nécessite.
- Journaliser les suppressions importantes.
- Définir clairement le comportement des clés étrangères.

### Erreurs à éviter

- Suppression sans confirmation.
- Suppression de données liées sans réflexion.
- Utilisation abusive de ON DELETE CASCADE.
- Suppression sans contrôle des droits.
- Absence de possibilité de restauration lorsqu'elle est nécessaire.
- Suppression définitive de données devant être conservées pour des raisons métier ou légales.

---

## 2.8. Tableau de bord

**Objectif : donner une vision synthétique de l'activité de l'application.**

### Éléments typiques

- Indicateurs clés (KPI).
- Graphiques.
- Statistiques.
- Comparaison de périodes.
- Alertes.
- Activités récentes.
- Raccourcis.
- Filtres temporels.

### Règles

- Chaque indicateur doit répondre à une question métier.
- Afficher la période concernée.
- Définir précisément les méthodes de calcul.
- Adapter les graphiques aux données.
- Contrôler les permissions d'accès aux statistiques.
- Optimiser les calculs lourds.
- Utiliser les mêmes règles de calcul que les autres écrans.

### Erreurs à éviter

- Trop d'indicateurs.
- Graphiques décoratifs sans utilité.
- Chiffres sans période.
- Calculs lourds à chaque ouverture.
- Totaux incohérents avec les listes.
- Affichage de statistiques auxquelles l'utilisateur ne devrait pas accéder.

---

## 2.9. Profil et paramètres

**Objectif : permettre à l'utilisateur de gérer son compte et ses préférences.**

### Éléments typiques

- Informations personnelles.
- Photo de profil.
- Adresse e-mail.
- Changement de mot de passe.
- Préférences d'affichage.
- Langue.
- Notifications.
- Gestion des sessions.
- Suppression ou désactivation du compte.

### Règles

- Vérifier l'identité avant les modifications sensibles.
- Vérifier l'adresse e-mail après un changement.
- Ne jamais autoriser la modification libre du rôle depuis le profil.
- Conserver les préférences de manière appropriée.
- Protéger les informations personnelles.
- Prévoir une procédure de désactivation du compte.

### Erreurs à éviter

- Changement de mot de passe sans vérification appropriée.
- Rôle modifiable depuis un formulaire utilisateur.
- Préférences perdues inutilement.
- Modification d'e-mail sans vérification.
- Paramètres dispersés.
- Informations personnelles accessibles publiquement sans raison.

---

## 2.10. Retour utilisateur

**Objectif : informer l'utilisateur de ce qui se passe après chacune de ses actions.**

### Éléments typiques

- Messages de succès.
- Messages d'erreur.
- Indicateurs de chargement.
- Notifications.
- Fenêtres de confirmation.
- États vides.
- États désactivés.
- Indicateurs de progression.

### Règles

- Toute action importante doit produire un retour compréhensible.
- Différencier succès, avertissement et erreur.
- Ne pas afficher directement les erreurs techniques internes.
- Prévoir un état de chargement.
- Prévoir les délais d'attente.
- Utiliser du texte et des icônes, pas uniquement des couleurs.
- Rendre les messages accessibles.

### Erreurs à éviter

- Chargement infini.
- Aucun retour après une action.
- Message qui disparaît trop rapidement.
- Erreur technique brute affichée à l'utilisateur.
- Bouton cliquable plusieurs fois pendant une opération.
- Absence de gestion des erreurs réseau.

---

# 3. Règles de conception de la base de données

La base de données constitue une partie fondamentale de l'application.

## 3.1. Structure

- Chaque table doit avoir une responsabilité claire.
- Chaque table doit posséder une clé primaire.
- Utiliser des clés étrangères pour les relations.
- Définir les types de données appropriés.
- Définir les contraintes NOT NULL lorsque nécessaire.
- Utiliser UNIQUE pour les valeurs qui doivent être uniques.
- Définir les valeurs par défaut pertinentes.
- Normaliser les données pour éviter les incohérences.

## 3.2. Relations

- Identifier les relations 1–1, 1–N et N–N.
- Utiliser une table intermédiaire pour les relations N–N.
- Définir les règles de suppression et de mise à jour.
- Éviter les relations circulaires inutiles.
- Éviter les colonnes contenant plusieurs valeurs.

## 3.3. Traçabilité

Selon les besoins du projet, prévoir :

- date_creation.
- date_modification.
- utilisateur_creation.
- utilisateur_modification.
- statut.
- historique des changements.
- journal d'audit.

## 3.4. Erreurs à éviter

- Stocker plusieurs informations dans une seule colonne.
- Dupliquer inutilement les données.
- Utiliser des relations sans clés étrangères.
- Stocker des montants financiers dans des types approximatifs.
- Oublier les index sur les colonnes fréquemment recherchées.
- Supprimer des tables sans analyser leurs dépendances.
- Utiliser des noms incohérents.
- Mélanger les données métier et les données techniques sans raison.

---

# 4. Règles d'architecture et d'organisation du code

## 4.1. Séparation des responsabilités

Chaque partie de l'application doit avoir un rôle précis.

Exemple d'organisation :

- **Interface** : présentation et interaction.
- **Contrôleur** : réception et traitement des requêtes.
- **Service** : logique métier.
- **Repository / DAO** : accès aux données.
- **Modèle / Entité** : représentation des données.
- **Middleware** : contrôles transversaux.
- **Configuration** : paramètres techniques.

## 4.2. Règles de développement

- Une fonction doit avoir une responsabilité identifiable.
- Éviter les fonctions excessivement longues.
- Éviter la duplication de code.
- Utiliser des noms explicites.
- Respecter une convention de nommage constante.
- Séparer la logique métier de l'affichage.
- Centraliser les traitements réutilisables.
- Éviter les dépendances inutiles.
- Documenter les traitements complexes.

## 4.3. Erreurs à éviter

- Tout mettre dans un seul fichier.
- Mélanger SQL, HTML et logique métier sans nécessité.
- Répéter les mêmes traitements.
- Créer des fonctions qui font trop de choses.
- Utiliser des variables aux noms incompréhensibles.
- Ajouter des bibliothèques pour des besoins simples.
- Construire une architecture complexe pour une petite application.

---

# 5. Règles de sécurité

La sécurité doit être intégrée dès la conception.

### Obligations

- Protéger contre les injections SQL.
- Utiliser des requêtes préparées.
- Échapper les données affichées pour éviter les XSS.
- Protéger les formulaires contre les CSRF lorsque nécessaire.
- Vérifier les fichiers téléversés.
- Protéger les API.
- Limiter les tentatives d'accès.
- Utiliser HTTPS en production.
- Stocker les secrets dans des variables d'environnement ou un gestionnaire de secrets.
- Ne jamais exposer les mots de passe, clés API ou jetons.
- Appliquer les permissions minimales nécessaires.

### Erreurs à éviter

- Requêtes SQL construites directement avec des entrées utilisateur.
- Secrets dans Git.
- API publiques sans contrôle d'accès lorsqu'elles exposent des données privées.
- Fichiers téléversés exécutables accessibles directement.
- Messages d'erreur révélant des informations internes.
- Confiance accordée aux validations du navigateur.

---

# 6. Règles d'interface et d'expérience utilisateur

## 6.1. Cohérence visuelle

- Utiliser une palette de couleurs définie.
- Définir une typographie principale et secondaire.
- Conserver une hiérarchie visuelle.
- Utiliser des espacements cohérents.
- Uniformiser les boutons et les formulaires.
- Employer un système d'icônes cohérent.
- Prévoir les versions responsive.

## 6.2. Accessibilité

- Utiliser des contrastes suffisants.
- Associer les champs à leurs libellés.
- Prévoir des textes alternatifs pour les images utiles.
- Permettre la navigation au clavier.
- Ne pas utiliser uniquement la couleur pour transmettre une information.
- Prévoir des messages accessibles aux lecteurs d'écran.

## 6.3. États de l'interface

Chaque écran concerné doit anticiper :

1. État initial.
2. État de chargement.
3. État normal.
4. État vide.
5. État d'erreur.
6. État de succès.
7. État sans permission.

### Erreurs à éviter

- Boutons avec des styles différents pour une même action.
- Trop de couleurs.
- Informations surchargées.
- Formulaires difficiles à comprendre.
- Absence de responsive design.
- Utilisation d'icônes ambiguës sans indication.
- Interface qui ne donne aucun retour.

---

# 7. Règles de performance

### Obligations

- Éviter les requêtes inutiles.
- Utiliser la pagination.
- Optimiser les requêtes SQL.
- Ajouter des index adaptés.
- Éviter le problème N+1.
- Optimiser les images.
- Charger les ressources à la demande lorsque pertinent.
- Utiliser le cache lorsque cela apporte un bénéfice réel.
- Surveiller les temps de réponse des API.

### Erreurs à éviter

- Charger toutes les données simultanément.
- Effectuer plusieurs requêtes identiques.
- Charger des images trop volumineuses.
- Utiliser des boucles coûteuses inutilement.
- Recalculer des statistiques lourdes à chaque requête.
- Mettre en cache des données sans stratégie d'invalidation.

---

# 8. Règles de gestion des erreurs et des données

### Obligations

- Vérifier les données reçues.
- Gérer les valeurs nulles.
- Gérer les identifiants inexistants.
- Prévoir les erreurs de connexion à la base.
- Gérer les transactions pour les opérations liées.
- Prévoir des messages d'erreur compréhensibles.
- Journaliser les erreurs techniques.
- Ne pas exposer les traces d'exécution en production.

### Cas à tester

- Données manquantes.
- Données incorrectes.
- Données dupliquées.
- Identifiant inexistant.
- Utilisateur non autorisé.
- Connexion interrompue.
- Base de données indisponible.
- Double soumission.
- Fichier invalide.
- Opération interrompue.

---

# 9. Règles de tests et de validation

Aucune fonctionnalité ne doit être considérée comme terminée sans validation.

## 9.1. Tests fonctionnels

Vérifier :

- Création.
- Lecture.
- Modification.
- Suppression.
- Recherche.
- Filtrage.
- Tri.
- Pagination.
- Authentification.
- Autorisation.

## 9.2. Tests de sécurité

Vérifier :

- Accès non authentifié.
- Accès non autorisé.
- Injection SQL.
- Entrées malveillantes.
- Modification des identifiants.
- Accès aux données d'autrui.
- Manipulation des requêtes API.

## 9.3. Tests d'interface

Vérifier :

- Affichage sur ordinateur.
- Affichage sur mobile.
- Navigation.
- Formulaires.
- Messages d'erreur.
- États de chargement.
- États vides.

## 9.4. Erreurs à éviter

- Tester uniquement les cas normaux.
- Tester uniquement avec un compte administrateur.
- Considérer qu'une page qui s'affiche est une fonctionnalité terminée.
- Ignorer les erreurs de console.
- Ne jamais tester les cas limites.

---

# 10. Règles Git et gestion du projet

### Obligations

- Utiliser Git dès le début du projet.
- Organiser les branches selon les besoins.
- Faire des commits réguliers.
- Écrire des messages de commit explicites.
- Ne pas versionner les fichiers sensibles.
- Utiliser un `.gitignore`.
- Documenter les changements importants.
- Tester avant de fusionner des modifications.

### Erreurs à éviter

- Un seul commit pour tout le projet.
- Commits sans description.
- Modification directe de la branche principale sans précaution.
- Fichiers `.env` envoyés sur Git.
- Dépendances générées inutilement versionnées.
- Fusion sans vérification.
- Suppression accidentelle de fonctionnalités existantes.

---

# 11. Documentation obligatoire

Chaque projet doit disposer d'une documentation adaptée à sa complexité.

### Fichiers recommandés

| Fichier | Responsabilité |
|---|---|
| README.md | Présentation et installation |
| RULES.md | Règles de développement |
| ARCHITECTURE.md | Organisation technique |
| DATABASE.md | Structure et relations de la base |
| API.md | Documentation des API |
| INSTALLATION.md | Procédure d'installation |
| CHANGELOG.md | Historique des versions |
| .env.example | Exemple de configuration |

Ces fichiers ne sont pas tous obligatoires pour chaque petit projet. Leur nécessité dépend de la taille et de la complexité de l'application.

### Erreurs à éviter

- Documentation obsolète.
- Instructions d'installation incomplètes.
- Configuration manquante.
- API non documentée.
- Absence d'exemples d'utilisation.

---

# 12. Checklist avant de considérer une fonctionnalité terminée

Une fonctionnalité doit être vérifiée selon les points suivants :

- [ ] Son objectif métier est clair.
- [ ] Son interface est cohérente.
- [ ] Ses données sont correctement structurées.
- [ ] Les validations sont présentes.
- [ ] Les permissions sont vérifiées côté serveur.
- [ ] Les erreurs sont gérées.
- [ ] Les retours utilisateur sont présents.
- [ ] Les cas limites ont été testés.
- [ ] Les performances sont acceptables.
- [ ] La documentation est actualisée si nécessaire.

---

# 13. Checklist avant la livraison d'un projet

## Fonctionnement

- [ ] Toutes les fonctionnalités prévues sont présentes.
- [ ] Les parcours utilisateurs sont testés.
- [ ] Les erreurs importantes sont corrigées.
- [ ] Les données sont cohérentes.

## Sécurité

- [ ] Les mots de passe sont correctement hachés.
- [ ] Les accès sont contrôlés.
- [ ] Les secrets sont protégés.
- [ ] Les entrées utilisateur sont validées.
- [ ] Les erreurs techniques ne sont pas exposées.

## Interface

- [ ] Les pages sont cohérentes.
- [ ] Les écrans mobiles sont vérifiés si nécessaire.
- [ ] Les chargements et erreurs sont gérés.
- [ ] Les formulaires sont fonctionnels.

## Technique

- [ ] La base de données est documentée.
- [ ] Les dépendances sont identifiées.
- [ ] Les variables d'environnement sont documentées.
- [ ] L'installation a été testée.
- [ ] Les sauvegardes nécessaires sont prévues.

## Documentation

- [ ] README.md est à jour.
- [ ] Les instructions d'installation sont disponibles.
- [ ] Les fonctionnalités principales sont documentées.
- [ ] Les éventuelles limitations sont indiquées.

---

# 14. Règle de décision pour les futurs projets

Avant d'ajouter une fonctionnalité ou une solution technique, se poser ces questions :

1. Est-ce réellement nécessaire ?
2. Quel problème cela résout-il ?
3. Est-ce cohérent avec l'architecture actuelle ?
4. Est-ce sécurisé ?
5. Est-ce que cela risque de casser une fonctionnalité existante ?
6. Est-ce maintenable ?
7. Existe-t-il une solution plus simple ?
8. Comment vérifier que cela fonctionne ?

**Principe final :**

> Une bonne application n'est pas celle qui possède le plus de fonctionnalités ou le plus de technologies. C'est celle qui répond correctement aux besoins, protège ses données, reste compréhensible et peut évoluer sans devoir être reconstruite à chaque modification.

---

**Fin du document — RULES.md**

*Ces règles constituent une base commune. Elles doivent être adaptées aux besoins métier, aux contraintes techniques et à la taille de chaque projet.*