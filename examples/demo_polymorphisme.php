
<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Entity/Comment.php';

// Fonction polymorphe
function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . PHP_EOL;
}

// Création d'un client
$client = new Client(1, "Sofien", "sofien@email.com");

// Création d'un ticket
$ticket = new Ticket(
    12,
    "Connexion impossible",
    "Je n'arrive pas à me connecter.",
    "haute",
    "ouvert",
    $client
);

// Création d'un commentaire lié au ticket 12
$comment = new Comment(
    1,
    "Le problème a été signalé.",
    $client,
    12
);

// Affichage des notifications
echo "=== NOTIFICATIONS ===" . PHP_EOL;

displayNotification($ticket);
displayNotification($comment);

// Collection de plusieurs objets notifiables
$items = [
    $ticket,
    $comment
];

// Parcourir la collection
echo PHP_EOL . "=== COLLECTION ===" . PHP_EOL;

foreach ($items as $item) {
    displayNotification($item);
}
