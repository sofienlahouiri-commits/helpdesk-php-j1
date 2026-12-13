<?php

require_once __DIR__ . '/../autoload.php';

use App\Repositories\UserRepository;
use App\Services\AuthService;
use App\Controllers\AuthController;

session_start();

// Générer un jeton CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Autoriser uniquement GET et POST
if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'POST'], true)) {
    http_response_code(405);
    exit('Méthode non autorisée.');
}

$error = '';

$userRepository = new UserRepository();
$authService = new AuthService($userRepository);
$authController = new AuthController($authService);

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Vérification CSRF
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_token'] ?? '', $token)
    ) {
        http_response_code(403);
        exit('Erreur : jeton de sécurité invalide.');
    }

    try {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $authController->login($email, $password);

        header('Location: dashboard.php');
        exit;

    } catch (InvalidArgumentException | RuntimeException $e) {
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Connexion - Helpdesk</title>

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

    <div class="container min-vh-100 d-flex justify-content-center align-items-center">

        <div class="card shadow-sm border-0" style="max-width: 450px; width: 100%;">

            <div class="card-body p-4">

                <h1 class="text-center mb-2">Helpdesk</h1>

                <p class="text-center text-muted mb-4">
                    Connectez-vous à votre espace
                </p>

                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="login.php">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Adresse e-mail
                        </label>

                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            placeholder="exemple@email.com"
                            required
                        >
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">
                            Mot de passe
                        </label>

                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Votre mot de passe"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Se connecter
                    </button>

                </form>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
