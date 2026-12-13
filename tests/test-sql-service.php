<?php

require_once __DIR__ . '/../autoload.php';

use App\Database\Database;
use App\Entities\Client;
use App\Entities\Ticket;
use App\Repositories\MySqlTicketRepository;
use App\Services\SqlTicketService;

try {
    $connection = Database::getConnection();

    // Création d'un utilisateur de test
    $email = 'service_' . uniqid() . '@example.com';
    $password = password_hash('Test123456!', PASSWORD_DEFAULT);

    $stmt = $connection->prepare(
        "INSERT INTO users (firstname, lastname, email, password, role)
         VALUES ('Test', 'Service', :email, :password, 'user')"
    );

    $stmt->execute([
        'email' => $email,
        'password' => $password
    ]);

    $userId = (int) $connection->lastInsertId();

    $client = new Client($userId, 'Test Service', $email);

    $repository = new MySqlTicketRepository();
    $service = new SqlTicketService($repository);

    // 1. Création avec une apostrophe
    $ticket = new Ticket(
        0,
        "Problème d'imprimante",
        'Mon ordinateur ne démarre plus',
        'normale',
        'ouvert',
        $client
    );

    $ticketId = $service->createTicket($ticket);
    echo "1. Création avec apostrophe : OK (ID $ticketId)\n";

    // 2. Consultation
    $result = $service->getTicket($ticketId, $userId, 'user');
    echo "2. Consultation : " . $result['title'] . "\n";

    // 3. Liste des tickets de l'utilisateur
    $tickets = $service->getTicketsByUser(
        $userId,
        $userId,
        'user'
    );

    echo "3. Tickets utilisateur : " . count($tickets) . "\n";

    // 4. Accès non autorisé
    try {
        $service->getTicket($ticketId, 999999, 'user');
        echo "4. ERREUR : accès non autorisé accepté\n";
    } catch (RuntimeException $e) {
        echo "4. Accès non autorisé refusé : OK\n";
    }

    // 5. Suppression non autorisée
    try {
        $service->deleteTicket($ticketId, 999999, 'user');
        echo "5. ERREUR : suppression non autorisée acceptée\n";
    } catch (RuntimeException $e) {
        echo "5. Suppression non autorisée refusée : OK\n";
    }

    // 6. Modification non autorisée
    try {
        $unauthorizedTicket = new Ticket(
            $ticketId,
            'Titre modifié',
            'Tentative de modification non autorisée',
            'normale',
            'ouvert',
            $client
        );

        $service->updateTicket(
            $unauthorizedTicket,
            999999,
            'user'
        );

        echo "6. ERREUR : modification non autorisée acceptée\n";
    } catch (RuntimeException $e) {
        echo "6. Modification non autorisée refusée : OK\n";
    }

    // 7. Description trop courte
    try {
        $invalidTicket = new Ticket(
            0,
            'Test',
            'Court',
            'normale',
            'ouvert',
            $client
        );

        $service->createTicket($invalidTicket);
        echo "7. ERREUR : description trop courte acceptée\n";
    } catch (InvalidArgumentException $e) {
        echo "7. Description trop courte refusée : OK\n";
    }

    // 8. Tentative d'injection SQL
    $injectionTicket = new Ticket(
        0,
        "' OR '1'='1",
        'Tentative injection SQL pour vérifier la sécurité',
        'normale',
        'ouvert',
        $client
    );

    $injectionId = $service->createTicket($injectionTicket);

    $injectionResult = $service->getTicket(
        $injectionId,
        $userId,
        'user'
    );

    if ($injectionResult['title'] === "' OR '1'='1") {
        echo "8. Injection SQL : OK\n";
    } else {
        echo "8. Injection SQL : ERREUR\n";
    }

    $service->deleteTicket($injectionId, $userId, 'user');

    // 9. Test : titre contenant du HTML
    $htmlTitle = "<script>alert('test')</script>";

    $htmlTicket = new Ticket(
        0,
        $htmlTitle,
        'Test de protection contre le code HTML malveillant',
        'normale',
        'ouvert',
        $client
    );

    $htmlId = $service->createTicket($htmlTicket);

    $htmlResult = $service->getTicket(
        $htmlId,
        $userId,
        'user'
    );

    if ($htmlResult['title'] === $htmlTitle) {
        echo "9. HTML : OK (texte conservé en base sans exécution)\n";
    } else {
        echo "9. HTML : ERREUR\n";
    }

    $service->deleteTicket($htmlId, $userId, 'user');

    // 10. Vérifier les droits de consultation de tous les tickets

    // Un utilisateur classique ne doit pas pouvoir tout consulter
    try {
        $service->getAllTickets($userId, 'user');
        echo "10. ERREUR : utilisateur autorisé à tout consulter\n";
    } catch (RuntimeException $e) {
        echo "10. Utilisateur : accès global refusé : OK\n";
    }

    // Un technicien peut consulter tous les tickets
    $technicianTickets = $service->getAllTickets(
        $userId,
        'technician'
    );

    echo "11. Technicien : accès global autorisé : OK\n";

    // Un administrateur peut consulter tous les tickets
    $adminTickets = $service->getAllTickets(
        $userId,
        'admin'
    );

    echo "12. Administrateur : accès global autorisé : OK\n";

    // Un rôle inconnu doit être refusé
    try {
        $service->getAllTickets($userId, 'visiteur');
        echo "13. ERREUR : rôle inconnu accepté\n";
    } catch (RuntimeException $e) {
        echo "13. Rôle inconnu refusé : OK\n";
    }

    // 14. Suppression du ticket principal
    $service->deleteTicket($ticketId, $userId, 'user');
    echo "14. Suppression : OK\n";

    // 15. Nettoyage
    $stmt = $connection->prepare(
        "DELETE FROM users WHERE id = :id"
    );

    $stmt->execute(['id' => $userId]);

    echo "15. Nettoyage : OK\n";

} catch (Throwable $e) {
    echo "ERREUR : " . $e->getMessage() . "\n";
}
