<?php

require_once __DIR__ . '/../autoload.php';

use App\Controllers\SqlTicketController;
use App\Repositories\MySqlTicketRepository;
use App\Services\SqlTicketService;

session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    http_response_code(400);
    exit('Identifiant de ticket invalide.');
}

$ticket = null;
$error = '';

try {
    $repository = new MySqlTicketRepository();
    $service = new SqlTicketService($repository);
    $controller = new SqlTicketController($service);

    $ticket = $controller->show($id);

} catch (RuntimeException $e) {
    http_response_code(404);
    $error = 'Ticket introuvable ou accès non autorisé.';

} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    $error = 'Une erreur est survenue.';
}

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$priorities = [
    'low' => 'Basse',
    'normal' => 'Normale',
    'high' => 'Haute',
    'urgent' => 'Critique'
];

$statuses = [
    'open' => 'Ouvert',
    'in_progress' => 'En cours',
    'waiting' => 'En attente',
    'closed' => 'Fermé'
];

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détail du ticket - Helpdesk</title>
</head>
<body>

    <h1>Détail du ticket n°<?= (int) $id ?></h1>

    <p>
        <a href="tickets.php">Retour aux tickets</a>
    </p>

    <?php if ($error !== ''): ?>

        <p style="color: red;">
            <?= escapeHtml($error) ?>
        </p>

    <?php elseif ($ticket !== null): ?>

        <h2><?= escapeHtml($ticket['title']) ?></h2>

        <p>
            <strong>Description :</strong><br>
            <?= nl2br(escapeHtml($ticket['description'])) ?>
        </p>

        <p>
            <strong>Priorité :</strong>
            <?= escapeHtml($priorities[$ticket['priority']] ?? 'Inconnue') ?>
        </p>

        <p>
            <strong>Statut :</strong>
            <?= escapeHtml($statuses[$ticket['status']] ?? 'Inconnu') ?>
        </p>

        <p>
            <strong>Date de création :</strong>
            <?= escapeHtml($ticket['created_at'] ?? 'Non renseignée') ?>
        </p>

        <p>
            <a href="edit-ticket.php?id=<?= (int) $id ?>">
                Modifier ce ticket
            </a>
        </p>

    <?php endif; ?>

</body>
</html>
