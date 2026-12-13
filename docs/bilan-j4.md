# Bilan TP4 – Base de données, authentification et sécurité

## 1. Objectif du TP

L'objectif de ce TP était de faire évoluer l'application Helpdesk en ajoutant une base de données MySQL, un système d'authentification et des protections de sécurité.

Le projet utilise désormais PDO pour communiquer avec MySQL et une architecture en couches pour séparer les responsabilités.

## 2. Base de données

Une base de données appelée `helpdesk` a été créée.

Elle contient deux tables principales :

- `users` : informations des utilisateurs, mots de passe hachés et rôles.
- `tickets` : informations des tickets et identifiant de leur créateur.

Une relation est établie entre les deux tables grâce à la clé étrangère `tickets.user_id`, qui référence `users.id`.

La contrainte `ON DELETE RESTRICT` empêche la suppression d'un utilisateur possédant des tickets.

Des index ont été ajoutés pour faciliter les recherches par statut, utilisateur et date de création.

Le script SQL est disponible dans `database/schema.sql`.

## 3. Connexion à MySQL avec PDO

La connexion à la base de données est centralisée dans :

`src/Database/Database.php`

La connexion utilise PDO avec :

- Le pilote MySQL.
- L'encodage utf8mb4.
- Le mode exception pour les erreurs SQL.
- Les requêtes préparées natives.
- Une connexion centralisée réutilisable.

## 4. Repository SQL

Les fichiers suivants ont été créés :

- `SqlTicketRepositoryInterface.php`
- `MySqlTicketRepository.php`

Le repository permet d'effectuer les opérations suivantes :

- Créer un ticket.
- Consulter un ticket par son identifiant.
- Consulter les tickets d'un utilisateur.
- Afficher les tickets.
- Modifier un ticket.
- Supprimer un ticket.

Les requêtes SQL sont séparées des entités et des contrôleurs.

## 5. Service et contrôleur SQL

Le service `SqlTicketService.php` applique les règles métier :

- Le titre ne doit pas être vide.
- La description doit contenir au moins 10 caractères.
- La priorité doit être valide.
- Les accès aux tickets doivent respecter les permissions de l'utilisateur.
- Les opérations de modification et de suppression vérifient les droits d'accès.

Le contrôleur `SqlTicketController.php` récupère l'utilisateur connecté et transmet les demandes au service.

## 6. Authentification

Un système d'authentification a été ajouté avec :

- `UserRepository.php`
- `AuthService.php`
- `AuthController.php`
- `public/login.php`
- `public/dashboard.php`
- `public/logout.php`

Les mots de passe sont vérifiés avec `password_verify()`.

Les sessions PHP permettent de conserver les informations nécessaires à l'utilisateur connecté.

Le tableau de bord et les pages privées sont protégés par une vérification de session.

## 7. Gestion des tickets dans le navigateur

Trois pages web ont été ajoutées :

- `public/tickets.php` : affichage des tickets accessibles à l'utilisateur connecté.
- `public/create-ticket.php` : formulaire de création d'un ticket.
- `public/edit-ticket.php` : formulaire de modification d'un ticket existant.

La création et la modification ont été testées avec succès dans le navigateur.

Un ticket de test a été créé puis modifié. Les changements ont bien été enregistrés dans MySQL.

## 8. Sécurité

Plusieurs protections ont été mises en place :

- Requêtes SQL préparées pour limiter les injections SQL.
- Validation des données côté serveur.
- Échappement des données HTML avec `htmlspecialchars()`.
- Jetons CSRF sur les formulaires de connexion et de déconnexion.
- Jetons CSRF sur les formulaires de création et de modification des tickets.
- Vérification des droits d'accès aux tickets.
- Restriction des méthodes HTTP.
- Vérification de l'authentification avant l'accès aux pages privées.
- Gestion des erreurs sans afficher les informations techniques à l'utilisateur.

## 9. Tests réalisés

Les tests suivants ont été exécutés :

- `test-auth.php` : vérification de la connexion, des sessions et de la déconnexion.
- `test-csrf.php` : vérification de la comparaison des jetons CSRF.
- `test-sql-service.php` : vérification des règles métier, des droits et des injections SQL.
- `test-sql-controller.php` : vérification du contrôleur et de l'accès sans connexion.
- `test-mysql-repository.php` : vérification du repository MySQL.

Des tests complémentaires ont également vérifié :

- La création d'un ticket avec apostrophe.
- Le refus d'une description trop courte.
- Le refus des accès non autorisés.
- Le refus des méthodes HTTP non autorisées sur les pages testées.
- La création et la modification d'un ticket dans le navigateur.
- La syntaxe de l'ensemble des fichiers PHP.
- La structure des tables MySQL et leurs contraintes.

## 10. Difficultés rencontrées

Les principales difficultés ont concerné :

- La connexion entre PHP et MySQL.
- L'adaptation des entités existantes à la base de données.
- La séparation entre le repository en mémoire et le repository SQL.
- La gestion des sessions et des droits d'accès.
- La mise en place des protections contre les injections SQL et les attaques CSRF.

Ces difficultés ont permis de mieux comprendre l'architecture en couches et la sécurisation d'une application web.

## 11. Conclusion

Ce TP a permis de faire évoluer le projet Helpdesk vers une application utilisant une véritable base de données MySQL.

Les opérations SQL, l'authentification, les sessions, les rôles, les formulaires de gestion des tickets et plusieurs protections de sécurité ont été mis en place.

Les principaux tests fonctionnels et de syntaxe ont été exécutés avec succès.

Le projet dispose désormais d'une gestion des tickets avec MySQL, en complément du repository en mémoire utilisé dans les TP précédents.
