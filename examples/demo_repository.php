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

// Création du repository
$repository = new InMemoryTicketRepository();

// Création d'un client
$client = new Client(1, "Sofien", "sofien@email.com");

// Création du premier ticket
$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "L'ordinateur ne s'allume plus.",
    "haute",
    "ouvert",
    $client
);

// Enregistrement du ticket
$repository->save($ticket1);

// Affichage du ticket enregistré
echo "=== TICKET ENREGISTRÉ ===" . PHP_EOL;
echo $repository->findById(1)->getTitle() . PHP_EOL;

// Création du deuxième ticket
$ticket2 = new Ticket(
    2,
    "Problème de connexion réseau",
    "Impossible de se connecter à Internet.",
    "normale",
    "ouvert",
    $client
);

// Création du troisième ticket
$ticket3 = new Ticket(
    3,
    "Installation d'un logiciel",
    "Installation demandée par un utilisateur.",
    "basse",
    "en_cours",
    $client
);

// Enregistrement des deux tickets
$repository->save($ticket2);
$repository->save($ticket3);

// Affichage de tous les tickets
echo PHP_EOL . "=== LISTE DES TICKETS ===" . PHP_EOL;

foreach ($repository->findAll() as $ticket) {
    echo $ticket->getId() . " - " . $ticket->getTitle() . PHP_EOL;
}

// Recherche d'un ticket existant
echo PHP_EOL . "=== RECHERCHE ===" . PHP_EOL;

$ticket = $repository->findById(2);

if ($ticket !== null) {
    echo "Ticket trouvé : " . $ticket->getTitle() . PHP_EOL;
}

// Recherche d'un ticket inexistant
$ticketInexistant = $repository->findById(99);

if ($ticketInexistant === null) {
    echo "Ticket 99 introuvable." . PHP_EOL;
}

// Suppression d'un ticket
echo PHP_EOL . "=== SUPPRESSION ===" . PHP_EOL;

if ($repository->delete(2)) {
    echo "Ticket 2 supprimé." . PHP_EOL;
}

// Vérification de la suppression
if ($repository->findById(2) === null) {
    echo "Le ticket 2 n'existe plus." . PHP_EOL;
}

// Suppression d'un ticket inexistant
if (!$repository->delete(99)) {
    echo "Impossible de supprimer le ticket 99." . PHP_EOL;
}