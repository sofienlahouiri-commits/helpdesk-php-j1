<?php

require_once __DIR__ . '/../src/Entities/Ticket.php';

use App\Entities\Ticket;
use App\Entities\Client;

require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';

$client = new Client(1, "Sofien", "sofien@email.com");

// Création du ticket
$ticket = new Ticket(
    1,
    "Problème imprimante",
    "L'imprimante ne fonctionne plus.",
    "normale",
    "ouvert",
    $client
);

// Lecture du titre
echo "=== TEST GETTER ===" . PHP_EOL;
echo $ticket->getTitle() . PHP_EOL;

// Modification avec un titre valide
echo PHP_EOL . "=== TITRE VALIDE ===" . PHP_EOL;
$ticket->changeTitle("Imprimante hors service");
echo $ticket->getTitle() . PHP_EOL;

// Modification avec un titre vide
echo PHP_EOL . "=== TITRE INVALIDE ===" . PHP_EOL;
try {
    $ticket->changeTitle("   ");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}

// Modification avec une priorité invalide
echo PHP_EOL . "=== PRIORITE INVALIDE ===" . PHP_EOL;
try {
    $ticket->changePriority("urgente++");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}

// Modification avec une priorité valide
echo PHP_EOL . "=== PRIORITE VALIDE ===" . PHP_EOL;
$ticket->changePriority("critique");
echo $ticket->getPriority() . PHP_EOL;

// Test de l'accès direct à une propriété privée
echo PHP_EOL . "=== TEST ENCAPSULATION ===" . PHP_EOL;
try {
    echo $ticket->title;
} catch (Error $e) {
    echo "Accès refuse : la propriété est privée." . PHP_EOL;
}

// Affichage final
echo PHP_EOL . "=== ETAT FINAL DU TICKET ===" . PHP_EOL;
$ticket->display();
