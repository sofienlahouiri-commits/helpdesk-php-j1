<?php

require_once __DIR__ . '/../autoload.php';

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;

// 1. Créer le repository
$repository = new InMemoryTicketRepository();

// 2. Créer le service
$service = new TicketService($repository);

// 3. Créer le contrôleur
$controller = new TicketController($service);

// 4. Créer un utilisateur demandeur
$client = new Client(1, "Sofien", "sofien@email.com");

echo "========== GESTION HELPDESK ==========" . PHP_EOL;

// 5. Créer le premier ticket
echo PHP_EOL . "=== CREATION DES TICKETS ===" . PHP_EOL;

$ticket1 = $controller->store(
    "Écran noir au démarrage",
    "L'ordinateur affiche un écran noir au démarrage.",
    $client
);

$ticket2 = $controller->store(
    "Problème de messagerie",
    "Impossible d'envoyer et de recevoir des emails.",
    $client
);

echo "Ticket 1 créé : " . $ticket1->getTitle() . PHP_EOL;
echo "Ticket 2 créé : " . $ticket2->getTitle() . PHP_EOL;

// 6. Afficher la liste des tickets
echo PHP_EOL . "=== LISTE DES TICKETS ===" . PHP_EOL;

foreach ($controller->index() as $ticket) {
    echo $ticket->getId() . " - " . $ticket->getTitle()
        . " - " . $ticket->getStatus() . PHP_EOL;
}

// 7. Consulter le premier ticket
echo PHP_EOL . "=== DETAIL DU PREMIER TICKET ===" . PHP_EOL;

$detail = $controller->show($ticket1->getId());

echo $detail->getTitle() . PHP_EOL;
echo "Statut : " . $detail->getStatus() . PHP_EOL;

// 8. Fermer le premier ticket
echo PHP_EOL . "=== FERMETURE DU PREMIER TICKET ===" . PHP_EOL;

$controller->close($ticket1->getId());

echo "Nouveau statut : " . $ticket1->getStatus() . PHP_EOL;

// 9. Afficher à nouveau la liste
echo PHP_EOL . "=== NOUVELLE LISTE DES TICKETS ===" . PHP_EOL;

foreach ($controller->index() as $ticket) {
    echo $ticket->getId() . " - " . $ticket->getTitle()
        . " - " . $ticket->getStatus() . PHP_EOL;
}

// 10. Vérifier que le ticket est fermé
echo PHP_EOL . "=== VERIFICATION ===" . PHP_EOL;

if ($ticket1->getStatus() === 'ferme') {
    echo "Confirmation : le premier ticket est fermé." . PHP_EOL;
}

// 11. Tenter une deuxième fermeture
echo PHP_EOL . "=== TEST DE DOUBLE FERMETURE ===" . PHP_EOL;

try {
    $controller->close($ticket1->getId());
    echo "Erreur : le ticket aurait dû être refusé." . PHP_EOL;
} catch (RuntimeException $e) {
    echo "Opération refusée : " . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . "========== FIN DU SCENARIO ==========" . PHP_EOL;