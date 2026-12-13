<?php

require_once __DIR__ . '/../autoload.php';

use App\Controllers\SqlTicketController;
use App\Repositories\MySqlTicketRepository;
use App\Services\SqlTicketService;

session_start();

// Vérifier la connexion
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// Autoriser uniquement les requêtes GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    exit('Méthode non autorisée.');
}

// Créer les objets nécessaires
$repository = new MySqlTicketRepository();
$service = new SqlTicketService($repository);
$controller = new SqlTicketController($service);

// Récupérer les tickets autorisés pour l'utilisateur
try {
    $tickets = $controller->index();
} catch (RuntimeException $e) {
    http_response_code(403);
    exit('Impossible d’afficher les tickets.');
}

// Protection de l'affichage HTML
function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$user = $_SESSION['user'];

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes tickets - Helpdesk</title>
</head>
<body>

    <h1>Gestion des tickets</h1>

    <p>
        Bienvenue
        <?= escapeHtml($user['firstname']) ?>
        <?= escapeHtml($user['lastname']) ?>
    </p>

    <p>
        <a href="dashboard.php">Retour au tableau de bord</a>
    </p>

    <h2>Liste des tickets</h2>

    <p>
        <a href="create-ticket.php">Créer un nouveau ticket</a>
    </p>

    <?php if (empty($tickets)): ?>

        <p>Vous n'avez aucun ticket pour le moment.</p>

    <?php else: ?>

        <table border="1" cellpadding="8">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Priorité</th>
                    <th>Statut</th>
                    <th>Date de création</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($tickets as $ticket): ?>
                    <tr>
                        <td><?= (int) $ticket['id'] ?></td>

                        <td>
                            <?= escapeHtml($ticket['title']) ?>
                        </td>

                        <td>
                            <?= escapeHtml($ticket['priority']) ?>
                        </td>

                        <td>
                            <?= escapeHtml($ticket['status']) ?>
                        </td>

                        <td>
                            <?= escapeHtml($ticket['created_at']) ?>
                        </td>

                        <td>
                            <a href="edit-ticket.php?id=<?= (int) $ticket['id'] ?>">
                                Modifier
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>

</body>
</html>
```