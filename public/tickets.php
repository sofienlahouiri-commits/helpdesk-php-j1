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

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    exit('Méthode non autorisée.');
}

try {
    $repository = new MySqlTicketRepository();
    $service = new SqlTicketService($repository);
    $controller = new SqlTicketController($service);

    $tickets = $controller->index();

} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Impossible d’afficher les tickets.');
}

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$user = $_SESSION['user'];

$priorities = [
    'low' => 'Basse',
    'normal' => 'Normale',
    'high' => 'Haute',
    'urgent' => 'Critique'
];

$priorityColors = [
    'low' => 'secondary',
    'normal' => 'primary',
    'high' => 'warning',
    'urgent' => 'danger'
];

$statuses = [
    'open' => 'Ouvert',
    'in_progress' => 'En cours',
    'waiting' => 'En attente',
    'closed' => 'Fermé'
];

$statusColors = [
    'open' => 'success',
    'in_progress' => 'primary',
    'waiting' => 'warning',
    'closed' => 'secondary'
];

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Mes tickets - Helpdesk</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            Helpdesk
        </a>

        <span class="navbar-text text-white">
            <?= escapeHtml($user['firstname']) ?>
            <?= escapeHtml($user['lastname']) ?>
        </span>
    </div>
</nav>

<main class="container py-5">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h1 class="h2 mb-1">Gestion des tickets</h1>
            <p class="text-muted mb-0">
                Consultez et gérez vos demandes d'assistance.
            </p>
        </div>

        <a href="create-ticket.php" class="btn btn-primary">
            + Nouveau ticket
        </a>

    </div>

    <div class="mb-4">
        <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">
            Retour au tableau de bord
        </a>
    </div>

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h2 class="h5 mb-0">Liste des tickets</h2>
        </div>

        <div class="card-body">

            <?php if (empty($tickets)): ?>

                <div class="text-center py-5">
                    <h3 class="h5">Aucun ticket</h3>
                    <p class="text-muted">
                        Vous n'avez aucun ticket pour le moment.
                    </p>

                    <a href="create-ticket.php" class="btn btn-primary">
                        Créer mon premier ticket
                    </a>
                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Titre</th>
                                <th>Priorité</th>
                                <th>Statut</th>
                                <th>Date de création</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php foreach ($tickets as $ticket): ?>

                            <?php
                            $priority = $ticket['priority'];
                            $status = $ticket['status'];

                            $priorityLabel = $priorities[$priority] ?? 'Inconnue';
                            $priorityColor = $priorityColors[$priority] ?? 'secondary';

                            $statusLabel = $statuses[$status] ?? 'Inconnu';
                            $statusColor = $statusColors[$status] ?? 'secondary';
                            ?>

                            <tr>

                                <td>
                                    #<?= (int) $ticket['id'] ?>
                                </td>

                                <td class="fw-semibold">
                                    <?= escapeHtml($ticket['title']) ?>
                                </td>

                                <td>
                                    <span class="badge text-bg-<?= $priorityColor ?>">
                                        <?= escapeHtml($priorityLabel) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="badge text-bg-<?= $statusColor ?>">
                                        <?= escapeHtml($statusLabel) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= escapeHtml($ticket['created_at']) ?>
                                </td>

                                <td>
                                    <div class="d-flex gap-2">

                                        <a
                                            href="ticket.php?id=<?= (int) $ticket['id'] ?>"
                                            class="btn btn-outline-primary btn-sm"
                                        >
                                            Détails
                                        </a>

                                        <a
                                            href="edit-ticket.php?id=<?= (int) $ticket['id'] ?>"
                                            class="btn btn-outline-secondary btn-sm"
                                        >
                                            Modifier
                                        </a>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
```