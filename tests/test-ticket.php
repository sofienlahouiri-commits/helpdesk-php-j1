
<?php

require_once __DIR__ . '/../src/Ticket.php';

// Création du ticket
$ticket = new Ticket(
    1,
    "Problème imprimante",
    "L'imprimante ne fonctionne plus.",
    "Moyenne",
    "En attente"
);

// Affichage avant modification
echo "=== AVANT MODIFICATION ===" . PHP_EOL;
$ticket->display();

// Modification du titre
$ticket->changeTitle("Imprimante hors service");

// Modification de la priorité
$ticket->changePriority("Haute");

// Fermeture du ticket
$ticket->close();

// Affichage après modification
echo PHP_EOL . "=== APRÈS MODIFICATION ===" . PHP_EOL;
$ticket->display();
