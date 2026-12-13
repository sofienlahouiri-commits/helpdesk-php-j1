# Projet Helpdesk – PHP orienté objet

## 1. Présentation

Ce projet consiste à développer une application de gestion de tickets informatiques en PHP.

Il est réalisé dans le cadre des travaux pratiques IPSSI. Il permet de mettre en pratique la programmation orientée objet, l'héritage, les interfaces, l'architecture en couches, la connexion à une base de données et la sécurisation d'une application web.

L'objectif est de construire une application permettant de créer, consulter, modifier et gérer des tickets informatiques.

## 2. Technologies utilisées

- PHP 8.4
- MySQL
- PDO
- HTML5
- Bootstrap 5
- Visual Studio Code
- Git et GitHub
- Programmation orientée objet (POO)

## 3. Structure du projet

```text
helpdesk/
│
├── autoload.php
├── index.php
├── README.md
│
├── database/
│   └── schema.sql
│
├── docs/
│   ├── bilan-j1.md
│   ├── bilan-j4.md
│   └── modelisation.md
│
├── public/
│   ├── index.php
│   ├── login.php
│   ├── dashboard.php
│   ├── logout.php
│   ├── tickets.php
│   ├── create-ticket.php
│   └── edit-ticket.php
│
├── examples/
│   ├── .gitignore
│   ├── demo.php
│   ├── demo_heritage.php
│   ├── demo_polymorphisme.php
│   ├── demo_relations.php
│   ├── demo_repository.php
│   ├── demo_service.php
│   ├── demo_controller.php
│   └── Readme.md
│
├── src/
│   ├── Contract/
│   ├── Controllers/
│   ├── Database/
│   ├── Entities/
│   ├── Exceptions/
│   ├── Repositories/
│   └── Services/
│
└── tests/
    ├── TicketTest.php
    ├── create-test-user.php
    ├── notificationtest.php
    ├── test-auth.php
    ├── test-controller.php
    ├── test-csrf.php
    ├── test-mysql-repository.php
    ├── test-repository.php
    ├── test-service.php
    ├── test-sql-controller.php
    ├── test-sql-service.php
    ├── test-ticket.php
    └── usertest.php
```

## 4. Fonctionnalités développées

### TP1 – Bases de la programmation orientée objet

- Création de tickets.
- Modification du titre.
- Modification de la priorité.
- Gestion du statut des tickets.
- Encapsulation des propriétés.
- Validation des données.
- Affichage des informations d'un ticket.

### TP2 – Programmation orientée objet avancée

- Création des classes User, Client et Technician.
- Utilisation de l'héritage.
- Utilisation des classes abstraites.
- Mise en place des interfaces.
- Utilisation du polymorphisme.
- Gestion des relations entre les tickets, les utilisateurs et les commentaires.
- Gestion des notifications.

### TP3 – Architecture en couches

- Organisation du projet en plusieurs couches.
- Création d'un repository en mémoire pour stocker les tickets.
- Création d'une interface TicketRepositoryInterface.
- Création du service métier TicketService.
- Création du contrôleur TicketController.
- Mise en place d'un autoloader PHP.
- Communication entre les différentes couches.
- Création d'un scénario complet de gestion de tickets.

### TP4 – Base de données, authentification et sécurité

- Création et utilisation d'une base de données MySQL.
- Création des tables users et tickets.
- Connexion à MySQL avec PDO.
- Configuration centralisée de la connexion à la base de données.
- Utilisation des requêtes préparées.
- Création d'un repository MySQL pour les tickets.
- Mise en place des opérations CRUD :
  - Création d'un ticket.
  - Consultation d'un ticket.
  - Affichage des tickets.
  - Modification d'un ticket.
  - Suppression d'un ticket.
- Création d'un service SQL pour appliquer les règles métier.
- Création d'un contrôleur SQL.
- Mise en place d'un système d'authentification.
- Vérification des mots de passe avec password_verify().
- Utilisation des sessions PHP.
- Gestion des rôles utilisateur, technicien et administrateur.
- Contrôle des droits d'accès aux tickets.
- Création des formulaires web de création et de modification des tickets.
- Protection CSRF des formulaires de connexion, déconnexion, création et modification.
- Validation des données côté serveur.
- Protection contre les injections SQL.
- Échappement des données affichées avec htmlspecialchars().
- Restriction des méthodes HTTP.

## 5. Organisation des couches

Le projet est organisé selon une architecture en couches afin de séparer les responsabilités.

- **Entities :** contiennent les classes représentant les objets métier (Ticket, User, Client, Technician et Comment).
- **Contract :** contient les interfaces utilisées par les classes.
- **Database :** centralise la connexion à la base de données.
- **Repositories :** assurent le stockage et la récupération des tickets et des utilisateurs.
- **Services :** contiennent les traitements et les règles métier.
- **Controllers :** coordonnent les demandes et appellent les services.
- **Exceptions :** dossier prévu pour les exceptions personnalisées.
- **public :** contient les pages accessibles depuis le navigateur.
- **tests :** contient les scripts de vérification des fonctionnalités.

## 6. Autoloading

Le fichier `autoload.php` utilise `spl_autoload_register()` pour charger automatiquement les classes appartenant au namespace `App\`.

Cela évite de devoir utiliser plusieurs `require_once` pour charger chaque classe dans le projet.

## 7. Base de données

Le projet utilise une base de données MySQL appelée `helpdesk`.

Elle contient deux tables principales :

- **users :** stocke les informations des utilisateurs, leurs adresses e-mail, leurs mots de passe hachés et leurs rôles.
- **tickets :** stocke les tickets informatiques, leur titre, leur description, leur priorité, leur statut et l'identifiant de leur créateur.

La table `tickets` possède une clé étrangère `user_id` qui référence la clé primaire `id` de la table `users`.

La contrainte `ON DELETE RESTRICT` empêche la suppression d'un utilisateur possédant des tickets associés.

La base utilise également :
- Une adresse e-mail unique pour chaque utilisateur.
- Des valeurs contrôlées pour les rôles, les priorités et les statuts.
- Des index pour faciliter les recherches par statut, utilisateur et date de création.
- Le moteur InnoDB et l'encodage utf8mb4.

Le script de création de la base et des tables est disponible dans `database/schema.sql`.

La connexion à la base de données est centralisée dans `src/Database/Database.php`.

Les échanges avec MySQL sont réalisés avec PDO et des requêtes préparées.

Les paramètres de connexion peuvent être fournis avec les variables d'environnement suivantes :

- `DB_HOST`
- `DB_PORT`
- `DB_NAME`
- `DB_USER`
- `DB_PASSWORD`

## 8. Authentification et sécurité

L'application comprend un système de connexion et de déconnexion.

Les principales protections mises en place sont :

- Vérification des identifiants.
- Hachage et vérification des mots de passe.
- Gestion des sessions.
- Vérification de l'authentification avant l'accès aux pages privées.
- Contrôle des permissions selon le rôle.
- Protection CSRF des formulaires.
- Requêtes SQL préparées.
- Validation des données côté serveur.
- Échappement des données affichées en HTML.
- Restriction des méthodes HTTP autorisées.
- Vérification des droits avant la consultation, la modification ou la suppression des tickets.

Les contrôles d'accès aux tickets sont également appliqués dans le service SQL et le contrôleur.

## 9. Exécution du projet

### Démarrer le serveur PHP

Depuis la racine du projet :

```powershell
php -S localhost:8000 -t public
```

L'application est ensuite accessible à l'adresse :

```text
http://localhost:8000/login.php
```

La connexion à MySQL doit être opérationnelle avant d'utiliser l'application.

La configuration de la connexion est centralisée dans `src/Database/Database.php`.

## 10. Exécution des tests

Les tests peuvent être exécutés individuellement depuis la racine du projet.

### Tests des TP précédents

```powershell
php tests/test-ticket.php
php tests/TicketTest.php
php tests/usertest.php
php tests/notificationtest.php
php tests/test-repository.php
php tests/test-service.php
php tests/test-controller.php
```

### Tests du TP4

```powershell
php tests/test-auth.php
php tests/test-csrf.php
php tests/test-mysql-repository.php
php tests/test-sql-service.php
php tests/test-sql-controller.php
```

Les tests réalisés vérifient notamment :

- L'authentification et la déconnexion.
- La création et la gestion des sessions.
- La vérification des mots de passe.
- Les opérations SQL.
- Les permissions des utilisateurs.
- Les accès non autorisés aux tickets.
- La validation des données.
- Le refus des tentatives d'injection SQL.
- La conservation des caractères HTML sans exécution.
- Le refus des jetons CSRF incorrects.
- Le refus des méthodes HTTP non autorisées.

## 11. Exemples et démonstrations

Le dossier `examples` contient plusieurs scripts de démonstration permettant de vérifier le fonctionnement des différentes fonctionnalités.

Exemples :

```powershell
php examples/demo_heritage.php
php examples/demo_polymorphisme.php
php examples/demo_relations.php
php examples/demo_repository.php
php examples/demo_service.php
php examples/demo_controller.php
```

## 12. Vérification de la syntaxe PHP

Pour vérifier la syntaxe de tous les fichiers PHP du projet :

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object {
    php -l $_.FullName
}
```

## 13. État d'avancement

- **TP1 :** bases de la programmation orientée objet.
- **TP2 :** héritage, interfaces, polymorphisme et relations entre objets.
- **TP3 :** organisation en couches, repository, service et contrôleur.
- **TP4 :** connexion MySQL, PDO, CRUD, authentification, gestion des rôles, formulaires de tickets et sécurité.

Les TP1, TP2 et TP3 ont été développés et sauvegardés sur GitHub.

Le TP4 comprend les fonctionnalités de connexion à MySQL, de gestion des tickets côté repository et service, d'authentification et de contrôles de sécurité. Les principaux tests fonctionnels et de sécurité ont été exécutés avec succès.

Le projet utilise désormais un stockage MySQL pour la gestion des tickets, en complément du repository en mémoire utilisé dans les TP précédents.
