
<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Entities/Comment.php';

use App\Entities\Client;
use App\Entities\Ticket;
use App\Entities\Comment;
use App\Contract\NotifiableInterface;

// Fonction polymorphe
function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . PHP_EOL;
}

// Création des objets
$client = new Client(1, "Sofien", "sofien@email.com");

$ticket = new Ticket(
    12,
    "Connexion impossible",
    "Je n'arrive pas à me connecter.",
    "haute",
    "ouvert",
    $client
);

$comment = new Comment(
    1,
    "Le problème a été signalé.",
    $client,
    12
);

// Test 1 : Ticket implémente l'interface
if ($ticket instanceof NotifiableInterface) {
    echo "Test 1 réussi : Ticket implémente NotifiableInterface." . PHP_EOL;
}

// Test 2 : Comment implémente l'interface
if ($comment instanceof NotifiableInterface) {
    echo "Test 2 réussi : Comment implémente NotifiableInterface." . PHP_EOL;
}

// Test 3 : Les deux objets retournent un message
if (
    $ticket->getNotificationMessage() !== ""
    && $comment->getNotificationMessage() !== ""
) {
    echo "Test 3 réussi : les deux objets retournent un message." . PHP_EOL;
}

// Test 4 : Appel de la fonction avec un ticket
echo "Test 4 : ";
displayNotification($ticket);

// Test 5 : Appel de la fonction avec un commentaire
echo "Test 5 : ";
displayNotification($comment);

// Test 6 : Parcours d'une collection
echo "Test 6 : Parcours de la collection." . PHP_EOL;

$items = [$ticket, $comment];

foreach ($items as $item) {
    displayNotification($item);
}
