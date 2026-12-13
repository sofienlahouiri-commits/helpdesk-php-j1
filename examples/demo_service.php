<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Repositories/TicketRepositoryInterface.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';
require_once __DIR__ . '/../src/Services/TicketService.php';

use App\Entities\Client;
use App\Services\TicketService;
use App\Repositories\InMemoryTicketRepository;

$repository = new InMemoryTicketRepository();
$ticketService = new TicketService($repository);
$client = new Client(1, "Sofien", "sofien@email.com");

echo "=== CREATION ===" . PHP_EOL;

$ticket = $ticketService->createTicket(
    "Ordinateur en panne",
    "Le poste ne démarre plus.",
    $client
);

echo "Ticket créé : " . $ticket->getId() . " - " . $ticket->getTitle() . PHP_EOL;

echo PHP_EOL . "=== CONSULTATION ===" . PHP_EOL;

$ticketConsulte = $ticketService->getTicket($ticket->getId());
echo $ticketConsulte->getTitle() . PHP_EOL;

echo PHP_EOL . "=== FERMETURE ===" . PHP_EOL;

$ticketService->closeTicket($ticket->getId());
echo "Statut : " . $ticket->getStatus() . PHP_EOL;

echo PHP_EOL . "=== LISTE DES TICKETS ===" . PHP_EOL;

foreach ($ticketService->getAllTickets() as $item) {
    echo $item->getId() . " - " . $item->getTitle() . PHP_EOL;
}