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

// Générer le jeton CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';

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

    try {
        $user = $_SESSION['user'];

        // Créer l'utilisateur connecté
        $client = new Client(
            (int) $user['id'],
            $user['firstname'] . ' ' . $user['lastname'],
            $user['email']
        );

        // Créer le ticket
        $ticket = new Ticket(
            0,
            $title,
            $description,
            $priority,
            'ouvert',
            $client
        );

        // Appeler le contrôleur
        $repository = new MySqlTicketRepository();
        $service = new SqlTicketService($repository);
        $controller = new SqlTicketController($service);

        $controller->store($ticket);

        header('Location: tickets.php');
        exit;

    } catch (InvalidArgumentException | RuntimeException $e) {
        $error = $e->getMessage();
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $error = 'Une erreur est survenue. Veuillez réessayer.';
    }
}

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Créer un ticket - Helpdesk</title>
</head>
<body>

    <h1>Créer un nouveau ticket</h1>

    <p><a href="tickets.php">Retour aux tickets</a></p>

    <?php if ($error !== ''): ?>
        <p style="color: red;">
            <?= escapeHtml($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="create-ticket.php">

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
                value="<?= escapeHtml($_POST['title'] ?? '') ?>"
            >
        </div>

        <br>

        <div>
            <label for="description">Description :</label><br>
            <textarea
                id="description"
                name="description"
                required
            ><?= escapeHtml($_POST['description'] ?? '') ?></textarea>
        </div>

        <br>

        <div>
            <label for="priority">Priorité :</label><br>
            <select id="priority" name="priority" required>
                <option value="basse">Basse</option>
                <option value="normale" selected>Normale</option>
                <option value="haute">Haute</option>
                <option value="critique">Critique</option>
            </select>
        </div>

        <br>

        <button type="submit">Créer le ticket</button>

    </form>

</body>
</html>
