
<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Repositories/TicketRepositoryInterface.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';

use App\Entities\Client;
use App\Entities\Ticket;
use App\Repositories\InMemoryTicketRepository;

$repository = new InMemoryTicketRepository();

$client = new Client(1, "Sofien", "sofien@email.com");

// Test 1 : enregistrer un premier ticket
$ticket1 = new Ticket(1, "Panne ordinateur", "Ne démarre plus", "haute", "ouvert", $client);
$repository->save($ticket1);
echo "Test 1 réussi : premier ticket enregistré." . PHP_EOL;

// Test 2 : vérifier sa présence
if ($repository->findById(1) !== null) {
    echo "Test 2 réussi : ticket retrouvé." . PHP_EOL;
}

// Test 3 : enregistrer deux autres tickets
$ticket2 = new Ticket(2, "Problème réseau", "Pas de connexion", "normale", "ouvert", $client);
$ticket3 = new Ticket(3, "Installation logiciel", "Installer un logiciel", "basse", "en_cours", $client);

$repository->save($ticket2);
$repository->save($ticket3);
echo "Test 3 réussi : deux autres tickets enregistrés." . PHP_EOL;

// Test 4 : vérifier qu'il y a trois tickets
if (count($repository->findAll()) === 3) {
    echo "Test 4 réussi : trois tickets présents." . PHP_EOL;
}

// Test 5 : rechercher un ticket inexistant
if ($repository->findById(99) === null) {
    echo "Test 5 réussi : ticket inexistant non trouvé." . PHP_EOL;
}

// Test 6 : supprimer un ticket existant
if ($repository->delete(2) === true) {
    echo "Test 6 réussi : ticket 2 supprimé." . PHP_EOL;
}

// Test 7 : vérifier que le ticket supprimé n'existe plus
if ($repository->findById(2) === null) {
    echo "Test 7 réussi : ticket 2 absent du repository." . PHP_EOL;
}

// Test 8 : supprimer un ticket inexistant
if ($repository->delete(99) === false) {
    echo "Test 8 réussi : suppression impossible pour un ticket absent." . PHP_EOL;
}
