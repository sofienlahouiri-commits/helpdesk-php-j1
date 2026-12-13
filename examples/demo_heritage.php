<?php

require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';

use App\Entities\Client;
use App\Entities\Technician;

// Création d'un client
$client = new Client(1, "Sofien", "sofien@email.com");

// Création d'un technicien
$technician = new Technician(2, "Thomas", "thomas@email.com", "Réseaux");

// Affichage des informations du client
echo "=== CLIENT ===\n";
echo "Nom : " . $client->getDisplayName() . "\n";
echo "Email : " . $client->getEmail() . "\n";
echo "Rôle : " . $client->getRole() . "\n";

// Affichage des informations du technicien
echo "\n=== TECHNICIEN ===\n";
echo "Nom : " . $technician->getDisplayName() . "\n";
echo "Email : " . $technician->getEmail() . "\n";
echo "Rôle : " . $technician->getRole() . "\n";
echo "Spécialité : " . $technician->getSpeciality() . "\n";
