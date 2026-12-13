<?php

require_once __DIR__ . '/../autoload.php';

use App\Entities\Client;
use App\Entities\Ticket;
use App\Controllers\SqlTicketController;
use App\Repositories\MySqlTicketRepository;
use App\Services\SqlTicketService;

session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'POST'], true)) {
    http_response_code(405);
    exit('Méthode non autorisée.');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    http_response_code(400);
    exit('Identifiant de ticket invalide.');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$repository = new MySqlTicketRepository();
$service = new SqlTicketService($repository);
$controller = new SqlTicketController($service);

$error = '';

try {
    // Vérifier les droits et récupérer le ticket
    $existingTicket = $controller->show($id);

    $priorities = [
        'low' => 'basse',
        'normal' => 'normale',
        'high' => 'haute',
        'urgent' => 'critique'
    ];

    $statuses = [
        'open' => 'ouvert',
        'in_progress' => 'en_cours',
        'waiting' => 'en_cours',
        'closed' => 'ferme'
    ];

    $user = $_SESSION['user'];

    $client = new Client(
        (int) $existingTicket['user_id'],
        $user['firstname'] . ' ' . $user['lastname'],
        $user['email']
    );

    $ticket = new Ticket(
        (int) $existingTicket['id'],
        $existingTicket['title'],
        $existingTicket['description'],
        $priorities[$existingTicket['priority']] ?? 'normale',
        $statuses[$existingTicket['status']] ?? 'ouvert',
        $client
    );

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Jeton de sécurité invalide.');
        }

        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $priority = $_POST['priority'] ?? '';

        $ticket = new Ticket(
            $id,
            $title,
            $description,
            $priority,
            $statuses[$existingTicket['status']] ?? 'ouvert',
            $client
        );

        $controller->update($ticket);

        header('Location: tickets.php');
        exit;
    }

} catch (InvalidArgumentException $e) {
    $error = $e->getMessage();

} catch (RuntimeException $e) {
    http_response_code(403);
    $error = 'Vous ne pouvez pas accéder à ce ticket.';

} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    $error = 'Une erreur est survenue.';
}

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$title = $_POST['title'] ?? $existingTicket['title'] ?? '';
$description = $_POST['description'] ?? $existingTicket['description'] ?? '';
$priority = $_POST['priority'] ?? ($priorities[$existingTicket['priority']] ?? 'normale');

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier un ticket - Helpdesk</title>
</head>
<body>

    <h1>Modifier le ticket n°<?= (int) $id ?></h1>

    <p><a href="tickets.php">Retour aux tickets</a></p>

    <?php if ($error !== ''): ?>
        <p style="color: red;">
            <?= escapeHtml($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="edit-ticket.php?id=<?= (int) $id ?>">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= escapeHtml($_SESSION['csrf_token']) ?>"
        >

        <div>
            <label for="title">Titre :</label><br>
            <input
                type="text"
                id="title"
                name="title"
                maxlength="255"
                required
                value="<?= escapeHtml($title) ?>"
            >
        </div>

        <br>

        <div>
            <label for="description">Description :</label><br>
            <textarea
                id="description"
                name="description"
                required
            ><?= escapeHtml($description) ?></textarea>
        </div>

        <br>

        <div>
            <label for="priority">Priorité :</label><br>
            <select id="priority" name="priority" required>
                <option value="basse" <?= $priority === 'basse' ? 'selected' : '' ?>>Basse</option>
                <option value="normale" <?= $priority === 'normale' ? 'selected' : '' ?>>Normale</option>
                <option value="haute" <?= $priority === 'haute' ? 'selected' : '' ?>>Haute</option>
                <option value="critique" <?= $priority === 'critique' ? 'selected' : '' ?>>Critique</option>
            </select>
        </div>

        <br>

        <button type="submit">Enregistrer les modifications</button>

    </form>

</body>
</html>