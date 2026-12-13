
<?php

require_once __DIR__ . '/../autoload.php';

use App\Database\Database;
use App\Entities\Client;
use App\Entities\Ticket;
use App\Repositories\MySqlTicketRepository;

try {
    $connection = Database::getConnection();
    $repository = new MySqlTicketRepository();

    // Création d'un utilisateur de test
    $email = 'test_' . uniqid() . '@example.com';

    $sql = "INSERT INTO users (firstname, lastname, email, password, role)
            VALUES ('Test', 'Client', :email, 'motdepasse_test', 'user')";

    $stmt = $connection->prepare($sql);
    $stmt->execute(['email' => $email]);

    $userId = (int) $connection->lastInsertId();

    $client = new Client($userId, 'Test Client', $email);

    // Création d'un ticket
    $ticket = new Ticket(
        0,
        'Test MySQL',
        'Description du ticket de test',
        'normale',
        'ouvert',
        $client
    );

    $ticketId = $repository->create($ticket);
    echo "1. Création : OK (ID $ticketId)\n";

    // Recherche par ID
    $result = $repository->findById($ticketId);

    if ($result !== null) {
        echo "2. Recherche par ID : OK\n";
    }

    // Recherche par utilisateur
    $results = $repository->findByUserId($userId);
    echo "3. Recherche par utilisateur : " . count($results) . " ticket(s)\n";

    // Modification
    $ticket->changeTitle('Ticket modifié');
    $ticket->changePriority('haute');

    if ($repository->update($ticket)) {
        echo "4. Modification : OK\n";
    }

    // Suppression
    if ($repository->delete($ticketId)) {
        echo "5. Suppression : OK\n";
    }

    // Nettoyage de l'utilisateur de test
    $stmt = $connection->prepare("DELETE FROM users WHERE id = :id");
    $stmt->execute(['id' => $userId]);

    echo "6. Nettoyage : OK\n";

} catch (Throwable $e) {
    echo "ERREUR : " . $e->getMessage() . "\n";
}
