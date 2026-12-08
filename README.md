# Projet Helpdesk – TP Jour 1

## Présentation

Ce projet consiste à créer un système simple de gestion de tickets informatiques en PHP.

Il permet de représenter des tickets grâce à la programmation orientée objet.

## Technologies utilisées

- PHP 8.4
- Visual Studio Code
- Git et GitHub

## Structure du projet

- `docs/modelisation.md` : modélisation du projet.
- `docs/bilan-j1.md` : bilan de la première journée.
- `src/Ticket.php` : classe Ticket.
- `tests/test-ticket.php` : tests de la classe Ticket.
- `index.php` : fichier principal.

## Fonctionnalités

- Création de tickets.
- Modification du titre.
- Modification de la priorité.
- Gestion de l'état du ticket.
- Affichage des informations d'un ticket.
- Vérification du fonctionnement avec des tests.

## Exécution

Pour lancer le projet :

```bash
php index.php
```

Pour lancer les tests :

```bash
php tests/test-ticket.php
```