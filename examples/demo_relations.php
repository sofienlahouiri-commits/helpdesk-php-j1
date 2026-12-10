
<?php

require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';

// 1. Créer un utilisateur
$user = new Client(1, "Sofien", "sofien@email.com");

// 2. Créer un technicien
$technician = new Technician(1, "Thomas", "thomas@email.com", "Réseaux");

// 3. Créer un ticket appartenant à l'utilisateur
$ticket = new Ticket(
    1,
    "Ordinateur en panne",
    "Mon ordinateur ne démarre plus.",
    "haute",
    "ouvert",
    $user
);

// 4. Affecter le ticket au technicien
$ticket->assignTo($technician);

// 5. Créer deux commentaires
$comment1 = new Comment(1, "Bonjour, j'ai un problème avec mon ordinateur.", $user, 1);
$comment2 = new Comment(2, "Je vais regarder votre problème.", $technician, 1);

// 6. Ajouter les commentaires au ticket
$ticket->addComment($comment1);
$ticket->addComment($comment2);

// 7. Afficher les informations du ticket
$ticket->display();
