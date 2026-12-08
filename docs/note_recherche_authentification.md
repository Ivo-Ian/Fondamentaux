# Note de recherche — Authentification (inscription / connexion)

Réponses courtes aux pistes du module d'inscription, avec une source par piste.

## 1. Comment stocker un mot de passe en sécurité ?

Un mot de passe ne se stocke jamais en clair ni avec un simple SHA : on utilise une fonction
de hachage lente, salée automatiquement et dédiée aux mots de passe (`password_hash` /
`password_verify`). Ce projet utilise bcrypt (coût 12), disponible sur tout PHP 7.4+ ;
Argon2id serait un bon choix équivalent si le build PHP le fournit. Le sel est inclus dans
le hash, on ne compare donc jamais deux hashs à la main.

Source : OWASP, *Password Storage Cheat Sheet* —
https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html

## 2. Où valider les données ? Comment éviter le double envoi ?

La validation côté navigateur (attributs HTML `required`, `type="email"`, `minlength`) n'est
qu'un confort : la même règle est rejouée côté serveur avant toute écriture en base, car la
requête peut être forgée. Pour le double envoi, le bouton est désactivé au premier clic en
JavaScript, et la contrainte `UNIQUE` sur l'e-mail sert de dernière barrière côté base.
Le jeton CSRF empêche aussi une soumission depuis un autre site.

Source : OWASP, *Input Validation Cheat Sheet* —
https://cheatsheetseries.owasp.org/cheatsheets/Input_Validation_Cheat_Sheet.html

## 3. Longueur minimale d'un mot de passe : quelle valeur recommandée ?

Le NIST recommande au moins 8 caractères pour un mot de passe à facteur unique, en privilégiant
la longueur plutôt que des règles de composition (majuscule/chiffre/symbole) qui poussent à des
mots de passe prévisibles. Ce projet applique donc un minimum de 8 caractères, affiche cette
règle dans le formulaire, et borne à 72 octets (limite de bcrypt au-delà de laquelle la fin du
mot de passe serait ignorée silencieusement).

Source : NIST, *SP 800-63B, Digital Identity Guidelines* —
https://pages.nist.gov/800-63-4/

## 4. Un message « e-mail déjà utilisé » révèle-t-il trop d'information ?

À la connexion, oui : le message reste générique (« E-mail ou mot de passe incorrect ») pour ne
pas révéler si un compte existe. À l'inscription, le point est tranché autrement : on affiche
« Cet e-mail est déjà utilisé », car l'utilisateur doit pouvoir corriger sa saisie, et
l'énumération y est déjà possible par nature (un e-mail valide reçoit une réponse différente).
La compensation est ailleurs : message générique au login et limitation des tentatives.

Source : OWASP, *Authentication Cheat Sheet* (section « Login ») —
https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html
