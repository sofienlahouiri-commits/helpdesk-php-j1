<?php

require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';

use App\Entities\User;
use App\Entities\Client;
use App\Entities\Technician;

// Création des objets
$client = new Client(1, "Sofien", "sofien@email.com");

$technician = new Technician(
    2,
    "Thomas",
    "thomas@email.com",
    "Réseaux"
);

// Test 1 : vérifier que User est abstraite
if ((new ReflectionClass(User::class))->isAbstract()) {
    echo "Test 1 réussi : User est une classe abstraite.\n";
}

// Test 2 : vérifier le nom et l'email du client
if ($client->getName() === "Sofien" && $client->getEmail() === "sofien@email.com") {
    echo "Test 2 réussi : les informations du client sont correctes.\n";
}

// Test 3 : vérifier le nom et l'email du technicien
if ($technician->getName() === "Thomas" && $technician->getEmail() === "thomas@email.com") {
    echo "Test 3 réussi : les informations du technicien sont correctes.\n";
}

// Test 4 : vérifier le rôle du client
if ($client->getRole() === "Client") {
    echo "Test 4 réussi : le rôle du client est correct.\n";
}

// Test 5 : vérifier le rôle du technicien
if ($technician->getRole() === "Technicien") {
    echo "Test 5 réussi : le rôle du technicien est correct.\n";
}

// Test 6 : vérifier la spécialité du technicien
if ($technician->getSpeciality() === "Réseaux") {
    echo "Test 6 réussi : la spécialité du technicien est correcte.\n";
}

// Test 7 : vérifier l'héritage
if ($client instanceof User && $technician instanceof User) {
    echo "Test 7 réussi : Client et Technician héritent de User.\n";
}
