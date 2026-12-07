
<?php

require_once __DIR__ . '/../src/Ticket.php';

// Premier ticket
$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "L'ordinateur ne s'allume plus lorsque j'appuie sur le bouton.",
    "Haute",
    "En attente"
);

// Deuxième ticket
$ticket2 = new Ticket(
    2,
    "Impossible d'accéder à la messagerie",
    "Je n'arrive plus à me connecter à ma boîte mail professionnelle.",
    "Moyenne",
    "En cours"
);

// Affichage des titres
echo $ticket1->title . PHP_EOL;
echo $ticket2->title . PHP_EOL;
