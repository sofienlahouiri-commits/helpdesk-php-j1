# Helpdesk — Application de gestion des tickets informatiques

## 1. Présentation

Application web de gestion de tickets informatiques développée en PHP dans le cadre des travaux pratiques IPSSI.

Elle permet aux utilisateurs de créer, consulter et modifier leurs tickets d'assistance informatique.

Le projet met en pratique la programmation orientée objet, l'architecture MVC et en couches, MySQL, PDO, l'authentification et la sécurité web.

## 2. Fonctionnalités

- Création et consultation des tickets.
- Modification du titre, de la description et de la priorité.
- Modification du statut : ouvert, en cours et fermé.
- Affichage du détail d'un ticket.
- Authentification et déconnexion.
- Gestion des rôles : utilisateur, technicien et administrateur.
- Contrôle des droits d'accès.
- Stockage des données dans MySQL.
- Interface web responsive avec Bootstrap.

## 3. Technologies utilisées

- PHP 8.4
- MySQL 9
- PDO
- HTML5
- Bootstrap 5
- Git et GitHub
- Visual Studio Code

## 4. Architecture du projet

Le projet est organisé en plusieurs couches :

- `Entities` : classes représentant les objets métier.
- `Contract` : interfaces.
- `Controllers` : gestion des requêtes.
- `Services` : règles métier et validations.
- `Repositories` : accès aux données.
- `Database` : connexion à MySQL.
- `public` : pages accessibles depuis le navigateur.
- `database` : scripts SQL.
- `tests` : scripts de tests.
- `docs` : documentation des travaux pratiques.

## 5. Installation

### Prérequis

- PHP 8.4 ou supérieur.
- MySQL.
- Extension PHP `pdo_mysql`.
- Extension PHP `pdo`.
- Navigateur web.

### Récupération du projet

```bash
git clone https://github.com/sofienlahouiiri-commits/helpdesk-php-j1.git
cd helpdesk-php-j1
```

### Création de la base de données

Créer une base de données appelée `helpdesk`, puis importer le fichier :

`database/schema.sql`

Exemple avec MySQL :

```bash
mysql -u root -p -e "CREATE DATABASE helpdesk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p helpdesk < database/schema.sql
```

### Configuration de la connexion

La connexion est centralisée dans :

`src/Database/Database.php`

Les paramètres peuvent être configurés avec les variables d'environnement :

- `DB_HOST` : adresse du serveur MySQL.
- `DB_PORT` : port MySQL.
- `DB_NAME` : nom de la base.
- `DB_USER` : utilisateur MySQL.
- `DB_PASSWORD` : mot de passe MySQL.

Valeurs locales par défaut du projet :

- Hôte : `127.0.0.1`
- Port : `3306`
- Base : `helpdesk`
- Utilisateur : `root`
- Mot de passe : vide

Ces valeurs sont destinées à l'environnement local de développement. En production, utiliser un compte dédié et un mot de passe sécurisé.

## 6. Lancement de l'application

Depuis la racine du projet, exécuter :

```powershell
php -S localhost:8000 -t public
```

Ouvrir ensuite :

`http://localhost:8000/login.php`

Une base de données configurée et un compte utilisateur existant sont nécessaires pour se connecter.

## 7. Sécurité

Les protections mises en place comprennent :

- Requêtes SQL préparées avec PDO.
- Hachage des mots de passe avec `password_hash()`.
- Vérification des mots de passe avec `password_verify()`.
- Gestion des sessions.
- Vérification des droits d'accès.
- Protection CSRF des formulaires concernés.
- Validation des données côté serveur.
- Contrôle des priorités et des statuts autorisés.
- Échappement HTML avec `htmlspecialchars()`.
- Gestion contrôlée des erreurs.
- Restriction des méthodes HTTP.

## 8. Tests

Les tests sont disponibles dans le dossier `tests`.

### Tests d'authentification et de sécurité

```powershell
php tests/test-auth.php
php tests/test-csrf.php
```

### Tests de gestion des tickets

```powershell
php tests/test-mysql-repository.php
php tests/test-sql-service.php
php tests/test-sql-controller.php
```

### Vérification de la syntaxe PHP

```powershell
Get-ChildItem -Path src,public,tests -Filter *.php -Recurse | ForEach-Object {
    php -l $_.FullName
}
```

## 9. Documentation des travaux pratiques

Les documents de suivi sont disponibles dans le dossier `docs` :

- `modelisation.md` : modélisation du projet.
- `bilan-j1.md` : bilan du TP1.
- `bilan-j4.md` : bilan du TP4.
- `recette-j5.md` : tests de recette fonctionnelle.
- `revue-securite-j5.md` : revue de sécurité et robustesse.

## 10. Limites connues

- Application réalisée dans un environnement pédagogique local.
- Les tests ont été effectués sur un environnement de développement.
- Une configuration spécifique sera nécessaire avant une mise en production.
- Les captures d'écran et les tests dépendent de l'environnement utilisé.

## 11. Historique des travaux pratiques

- **TP1 :** programmation orientée objet et gestion des tickets.
- **TP2 :** héritage, interfaces, polymorphisme et relations entre objets.
- **TP3 :** architecture en couches, repositories, services et contrôleurs.
- **TP4 :** base de données MySQL, PDO, CRUD, authentification et sécurité.
- **TP5 :** recette fonctionnelle, correction des anomalies, sécurité, amélioration de l'interface et documentation.

## 12. Auteur

Projet pédagogique réalisé dans le cadre du BTS SIO — option SISR, IPSSI.