<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Repositories/TicketRepositoryInterface.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';
require_once __DIR__ . '/../src/Services/TicketService.php';
require_once __DIR__ . '/../src/Controllers/TicketController.php';

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;

$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);
$client = new Client(1, "Sofien", "sofien@email.com");

echo "=== TESTS TICKET CONTROLLER ===" . PHP_EOL;

// Test 1 : afficher la liste
if (count($controller->index()) === 0) {
    echo "Test 1 réussi : liste vide au départ." . PHP_EOL;
}

// Test 2 : créer un ticket
$ticket = $controller->store(
    "Problème imprimante",
    "L'imprimante ne fonctionne plus.",
    $client
);

if ($ticket->getId() === 1) {
    echo "Test 2 réussi : ticket créé depuis le contrôleur." . PHP_EOL;
}

// Test 3 : vérifier la liste
if (count($controller->index()) === 1) {
    echo "Test 3 réussi : ticket présent dans la liste." . PHP_EOL;
}

// Test 4 : afficher le détail
if ($controller->show(1) === $ticket) {
    echo "Test 4 réussi : détail du ticket récupéré." . PHP_EOL;
}

// Test 5 : ticket inexistant
try {
    $controller->show(999);
    echo "Test 5 échoué." . PHP_EOL;
} catch (RuntimeException $e) {
    echo "Test 5 réussi : ticket inexistant signalé." . PHP_EOL;
}

// Test 6 : fermer le ticket
$controller->close(1);

if ($ticket->getStatus() === 'ferme') {
    echo "Test 6 réussi : ticket fermé depuis le contrôleur." . PHP_EOL;
}

// Test 7 : vérifier les règles métier
try {
    $controller->close(1);
    echo "Test 7 échoué." . PHP_EOL;
} catch (RuntimeException $e) {
    echo "Test 7 réussi : double fermeture refusée." . PHP_EOL;
}