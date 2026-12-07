
<?php

require_once 'src/Ticket.php';

// Création du premier ticket
$ticket1 = new Ticket(
    1,
    "Problème de connexion",
    "Impossible de se connecter au réseau",
    "Haute",
    "En attente"
);

// Création du deuxième ticket
$ticket2 = new Ticket(
    2,
    "Ordinateur lent",
    "Mon ordinateur met du temps à démarrer",
    "Moyenne",
    "En cours"
);

var_dump($ticket1);
var_dump($ticket2);
