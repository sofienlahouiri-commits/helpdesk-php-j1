<?php

session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// Autoriser uniquement les requêtes GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    exit('Méthode non autorisée.');
}

$user = $_SESSION['user'];

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tableau de bord - Helpdesk</title>

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

    <!-- Barre de navigation -->
    <nav class="navbar navbar-dark bg-primary shadow-sm">
        <div class="container">
            <span class="navbar-brand mb-0 h1">
                Helpdesk
            </span>

            <span class="text-white">
                Espace utilisateur
            </span>
        </div>
    </nav>

    <main class="container py-5">

        <div class="card shadow-sm border-0 mx-auto" style="max-width: 700px;">

            <div class="card-body p-4">

                <h1 class="mb-2">
                    Tableau de bord
                </h1>

                <p class="text-muted mb-4">
                    Bienvenue dans votre espace personnel.
                </p>

                <div class="alert alert-success">
                    Bonjour
                    <strong>
                        <?= htmlspecialchars(
                            $user['firstname'] . ' ' . $user['lastname'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </strong>, vous êtes connecté.
                </div>

                <h2 class="h5 mb-3">
                    Informations de votre compte
                </h2>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Adresse e-mail
                    </label>

                    <p class="form-control bg-light">
                        <?= htmlspecialchars(
                            $user['email'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </p>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">
                        Rôle
                    </label>

                    <p>
                        <span class="badge bg-primary">
                            <?= htmlspecialchars(
                                $user['role'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </span>
                    </p>
                </div>

                <hr>

                <form method="POST" action="logout.php">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars(
                            $_SESSION['csrf_token'] ?? '',
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                    >

                    <button type="submit" class="btn btn-danger">
                        Se déconnecter
                    </button>

                </form>

            </div>

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
