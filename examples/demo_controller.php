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

echo "=== CREATION ===" . PHP_EOL;

$ticket = $controller->store(
    "Problème de connexion",
    "Impossible de se connecter au réseau.",
    $client
);

echo "Ticket créé : " . $ticket->getId() . " - " . $ticket->getTitle() . PHP_EOL;

echo PHP_EOL . "=== LISTE DES TICKETS ===" . PHP_EOL;

foreach ($controller->index() as $item) {
    echo $item->getId() . " - " . $item->getTitle() . PHP_EOL;
}

echo PHP_EOL . "=== DETAIL DU TICKET ===" . PHP_EOL;

$detail = $controller->show($ticket->getId());
echo $detail->getTitle() . PHP_EOL;

echo PHP_EOL . "=== FERMETURE DU TICKET ===" . PHP_EOL;

$controller->close($ticket->getId());
echo "Statut : " . $ticket->getStatus() . PHP_EOL;