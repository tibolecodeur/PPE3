# Port de La Rochelle – Gestion des escales

Collaborateurs : Evan Kieffer, Thibault Brebion, Florian Guicheateau, Jonathan Canevet

Application web PHP/MySQL de gestion des escales du port de La Rochelle : navires, armateurs, escales, quais et postes d'accostage, employés.

## Installation (XAMPP / WAMP)

1. Copier le projet dans le dossier web (ex. `htdocs/PPE3`).
2. Créer une base `escale` et importer `database/escale.sql`.
3. Ouvrir `http://localhost/PPE3/` et se connecter avec :
   - login : `admin`
   - mot de passe : `Rochelle-Admin-2026`

   **Changez ce mot de passe immédiatement**, par exemple :
   `php -r 'echo password_hash("NouveauMotDePasse", PASSWORD_DEFAULT);'`
   puis `UPDATE utilisateur SET mdp = '<résultat>' WHERE login = 'admin';`

La connexion MySQL (`root` sans mot de passe) se règle dans `config/config.php`, `model/Connexion.php` et `model/ArmateurModel.php`.

## Mise à jour d'une base existante

Si la base a été importée avant les corrections de décembre 2026, appliquer une fois `database/migration_critique.sql`.

## Sécurité

Le fichier `.htaccess` bloque l'accès web aux dossiers internes (`config`, `model`, `controller`, `view`, `database`). Il nécessite Apache avec `AllowOverride All`. Avec un autre serveur (nginx, `php -S`), il faut reproduire ces règles.
