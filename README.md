# Projet Helpdesk – PHP orienté objet

## 1. Présentation

Ce projet consiste à développer une application de gestion de tickets informatiques en PHP.

Il est réalisé dans le cadre des travaux pratiques IPSSI. Il permet de mettre en pratique la programmation orientée objet, l'héritage, les interfaces et l'organisation d'une application en couches.

L'objectif est de construire une application permettant de créer, consulter, modifier et gérer des tickets informatiques.

## 2. Technologies utilisées

- PHP 8.4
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
├── docs/
│   ├── bilan-j1.md
│   └── modelisation.md
│
├── public/
│   └── index.php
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
│   │   ├── AssignableInterface.php
│   │   └── NotifiableInterface.php
│   │
│   ├── Controllers/
│   │   └── TicketController.php
│   │
│   ├── Entities/
│   │   ├── Client.php
│   │   ├── Comment.php
│   │   ├── Technician.php
│   │   ├── Ticket.php
│   │   └── User.php
│   │
│   ├── Exceptions/
│   │
│   ├── Repositories/
│   │   ├── InMemoryTicketRepository.php
│   │   └── TicketRepositoryInterface.php
│   │
│   └── Services/
│       └── TicketService.php
│
└── tests/
    ├── TicketTest.php
    ├── notificationtest.php
    ├── test-controller.php
    ├── test-repository.php
    ├── test-service.php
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

## 5. Organisation des couches

Le projet est organisé selon une architecture en couches afin de séparer les responsabilités.

- **Entities :** contiennent les classes représentant les objets métier (Ticket, User, Client, Technician et Comment).
- **Contract :** contient les interfaces utilisées par les classes.
- **Repositories :** assurent le stockage et la récupération des tickets.
- **Services :** contiennent les traitements et les règles métier.
- **Controllers :** coordonnent les demandes et appellent les services.
- **Exceptions :** dossier prévu pour les exceptions personnalisées.
- **public :** contient le point d'entrée de l'application.

## 6. Autoloading

Le fichier `autoload.php` utilise `spl_autoload_register()` pour charger automatiquement les classes appartenant au namespace `App\`.

Cela évite de devoir utiliser plusieurs `require_once` pour charger chaque classe dans le fichier principal.

## 7. Exécution du projet

Depuis la racine du projet, exécuter la commande suivante :

```bash
php public/index.php
```

Ce fichier exécute un scénario complet comprenant :

1. La création d'un utilisateur demandeur.
2. La création de deux tickets.
3. L'affichage de la liste des tickets.
4. La consultation du premier ticket.
5. La fermeture du premier ticket.
6. L'affichage de la nouvelle liste.
7. La vérification du statut du ticket.
8. Le refus d'une deuxième fermeture.

## 8. Exécution des tests

Les tests peuvent être exécutés individuellement depuis la racine du projet :

```bash
php tests/test-ticket.php
php tests/TicketTest.php
php tests/usertest.php
php tests/notificationtest.php
php tests/test-repository.php
php tests/test-service.php
php tests/test-controller.php
```

## 9. Exemples et démonstrations

Le dossier `examples` contient plusieurs scripts de démonstration permettant de vérifier le fonctionnement des différentes fonctionnalités.

Exemples :

```bash
php examples/demo_heritage.php
php examples/demo_polymorphisme.php
php examples/demo_relations.php
php examples/demo_repository.php
php examples/demo_service.php
php examples/demo_controller.php
```

## 10. Vérification de la syntaxe PHP

Pour vérifier la syntaxe de tous les fichiers PHP du projet :

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

## 11. État d'avancement

- TP1 : bases de la programmation orientée objet.
- TP2 : héritage, interfaces, polymorphisme et relations entre objets.
- TP3 : organisation en couches, repository, service, contrôleur et intégration.

Les TP1, TP2 et TP3 ont été développés et testés.

Le stockage des tickets est actuellement réalisé en mémoire à l'aide d'un tableau PHP. La connexion à une base de données sera abordée dans les prochaines étapes du projet.
