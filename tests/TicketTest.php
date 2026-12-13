
<?php

// Charger les classes
require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Technician.php';
require_once __DIR__ . '/../src/Entities/Comment.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';

// Créer les objets
$user = new User(1, "Sofien", "sofien@email.com");

$technician = new Technician(1, "Thomas", "thomas@email.com");

$ticket = new Ticket(
    1,
    "Ordinateur en panne",
    "Mon ordinateur ne démarre plus.",
    "haute",
    "ouvert",
    $user
);

// Test 1 : vérifier le créateur
if ($ticket->getCreator() === $user) {
    echo "Test 1 réussi : le créateur est correct." . PHP_EOL;
} else {
    echo "Test 1 échoué." . PHP_EOL;
}

// Test 2 : affecter et vérifier le technicien
$ticket->assignTo($technician);

if ($ticket->getAssignedTechnician() === $technician) {
    echo "Test 2 réussi : le technicien est correct." . PHP_EOL;
} else {
    echo "Test 2 échoué." . PHP_EOL;
}

// Test 3 : retirer le technicien
$ticket->unassign();

if ($ticket->getAssignedTechnician() === null) {
    echo "Test 3 réussi : aucun technicien affecté." . PHP_EOL;
} else {
    echo "Test 3 échoué." . PHP_EOL;
}

// Test 4 : ajouter deux commentaires
$comment1 = new Comment(1, "Mon ordinateur est en panne.", $user);
$comment2 = new Comment(2, "Je vais regarder le problème.", $user);

$ticket->addComment($comment1);
$ticket->addComment($comment2);

if (count($ticket->getComments()) === 2) {
    echo "Test 4 réussi : deux commentaires ajoutés." . PHP_EOL;
} else {
    echo "Test 4 échoué." . PHP_EOL;
}

// Test 5 : vérifier le nombre de commentaires
if (count($ticket->getComments()) === 2) {
    echo "Test 5 réussi : le nombre de commentaires est correct." . PHP_EOL;
} else {
    echo "Test 5 échoué." . PHP_EOL;
}

// Test 6 : vérifier les commentaires récupérés
$comments = $ticket->getComments();

if ($comments[0] === $comment1 && $comments[1] === $comment2) {
    echo "Test 6 réussi : les commentaires récupérés sont corrects." . PHP_EOL;
} else {
    echo "Test 6 échoué." . PHP_EOL;
}
