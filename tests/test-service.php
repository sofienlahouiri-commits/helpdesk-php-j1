<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Repositories/TicketRepositoryInterface.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';
require_once __DIR__ . '/../src/Services/TicketService.php';

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$client = new Client(1, "Sofien", "sofien@email.com");

echo "=== TESTS TICKETS SERVICE ===" . PHP_EOL;

// Test 1 : création d'un ticket
$ticket = $service->createTicket(
    "Problème réseau",
    "Impossible de se connecter.",
    $client
);

if ($ticket->getId() === 1) {
    echo "Test 1 réussi : ticket créé." . PHP_EOL;
}

// Test 2 : vérification de l'enregistrement
if ($service->getTicket(1) === $ticket) {
    echo "Test 2 réussi : ticket enregistré dans le repository." . PHP_EOL;
}

// Test 3 : refus d'un titre vide
try {
    $service->createTicket("", "Description valide.", $client);
    echo "Test 3 échoué." . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo "Test 3 réussi : titre vide refusé." . PHP_EOL;
}

// Test 4 : refus d'une description vide
try {
    $service->createTicket("Titre valide", "", $client);
    echo "Test 4 échoué." . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo "Test 4 réussi : description vide refusée." . PHP_EOL;
}

// Test 5 : fermeture d'un ticket ouvert
$service->closeTicket(1);

if ($ticket->getStatus() === 'ferme') {
    echo "Test 5 réussi : ticket fermé." . PHP_EOL;
}

// Test 6 : refus de fermer un ticket déjà fermé
try {
    $service->closeTicket(1);
    echo "Test 6 échoué." . PHP_EOL;
} catch (RuntimeException $e) {
    echo "Test 6 réussi : double fermeture refusée." . PHP_EOL;
}

// Test 7 : refus de consulter un ticket inexistant
try {
    $service->getTicket(999);
    echo "Test 7 échoué." . PHP_EOL;
} catch (RuntimeException $e) {
    echo "Test 7 réussi : ticket inexistant signalé." . PHP_EOL;
}

// Test 8 : suppression d'un ticket
if ($service->deleteTicket(1) === true) {
    echo "Test 8 réussi : ticket supprimé." . PHP_EOL;
}

// Test 9 : suppression d'un ticket inexistant
try {
    $service->deleteTicket(999);
    echo "Test 9 échoué." . PHP_EOL;
} catch (RuntimeException $e) {
    echo "Test 9 réussi : suppression d'un ticket inexistant refusée." . PHP_EOL;
}