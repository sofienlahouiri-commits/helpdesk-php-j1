<?php

require_once __DIR__ . '/../autoload.php';

use App\Database\Database;
use App\Entities\Client;
use App\Entities\Ticket;
use App\Repositories\MySqlTicketRepository;
use App\Services\SqlTicketService;
use App\Controllers\SqlTicketController;

try {
    $connection = Database::getConnection();

    // Création d'un utilisateur de test
    $email = 'controller_' . uniqid() . '@example.com';

    $stmt = $connection->prepare(
        "INSERT INTO users (firstname, lastname, email, password, role)
         VALUES ('Test', 'Controller', :email, 'motdepasse_test', 'user')"
    );
    $stmt->execute(['email' => $email]);

    $userId = (int) $connection->lastInsertId();

    // Simuler un utilisateur connecté
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION['user'] = [
    'id' => $userId,
    'firstname' => 'Test',
    'lastname' => 'Controller',
    'email' => $email,
    'role' => 'user'
];

    $client = new Client($userId, 'Test Controller', $email);

    // Initialisation des couches
    $repository = new MySqlTicketRepository();
    $service = new SqlTicketService($repository);
    $controller = new SqlTicketController($service);

    // Test de sécurité : accès sans connexion
$_SESSION = [];

try {
    $controller->index();
    echo "Test sans connexion : ERREUR\n";

} catch (RuntimeException $e) {
    echo "Test sans connexion : OK\n";
}

// Reconnecter l'utilisateur pour les tests suivants
$_SESSION['user'] = [
    'id' => $userId,
    'firstname' => 'Test',
    'lastname' => 'Controller',
    'email' => $email,
    'role' => 'user'
];

    // Création
    $ticket = new Ticket(
        0,
        'Test contrôleur SQL',
        'Description complète pour tester le contrôleur',
        'normale',
        'ouvert',
        $client
    );

    $ticketId = $controller->store($ticket);
    echo "1. Création : OK (ID $ticketId)\n";

    // Liste
    $tickets = $controller->index();
    echo "2. Liste des tickets : " . count($tickets) . "\n";

    // Consultation
    $result = $controller->show($ticketId);
    echo "3. Consultation : " . $result['title'] . "\n";

    // Modification
$ticketToUpdate = new Ticket(
    $ticketId,
    'Ticket contrôleur modifié',
    'Description complète pour tester le contrôleur',
    'haute',
    'ouvert',
    $client
);

$controller->update($ticketToUpdate);
echo "4. Modification : OK\n";

    // Suppression
    $controller->delete($ticketId);
    echo "5. Suppression : OK\n";

    // Nettoyage
    $stmt = $connection->prepare("DELETE FROM users WHERE id = :id");
    $stmt->execute(['id' => $userId]);

    echo "6. Nettoyage : OK\n";

} catch (Throwable $e) {
    echo "ERREUR : " . $e->getMessage() . "\n";
}
