<?php

ob_start();

require_once __DIR__ . '/../autoload.php';

use App\Database\Database;
use App\Repositories\UserRepository;
use App\Services\AuthService;
use App\Controllers\AuthController;

try {
    $connection = Database::getConnection();

    // Création d'un utilisateur de test avec un mot de passe hashé
    $email = 'auth_' . uniqid() . '@example.com';
    $password = 'Test123456!';

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $connection->prepare(
        "INSERT INTO users (firstname, lastname, email, password, role)
         VALUES ('Test', 'Auth', :email, :password, 'user')"
    );

    $stmt->execute([
        'email' => $email,
        'password' => $hashedPassword
    ]);

    $userId = (int) $connection->lastInsertId();

    // Initialisation des classes
    $userRepository = new UserRepository();
    $authService = new AuthService($userRepository);
    $authController = new AuthController($authService);

    // Test de connexion avec le bon mot de passe
    $user = $authController->login($email, $password);

    echo "1. Connexion réussie : OK\n";

    // Vérification de la session
    if ($authController->isAuthenticated()) {
        echo "2. Session créée : OK\n";
    }

    // Vérification que le mot de passe n'est pas retourné
    if (!isset($user['password'])) {
        echo "3. Mot de passe non exposé : OK\n";
    }

    // Test avec un mauvais mot de passe
    try {
        $authService->login($email, 'MauvaisMotDePasse');

        echo "4. ERREUR : mauvais mot de passe accepté\n";

    } catch (RuntimeException $e) {
        echo "4. Mauvais mot de passe refusé : OK\n";
    }

    // Déconnexion
    $authController->logout();

    echo "5. Déconnexion : OK\n";

    // Nettoyage
    $stmt = $connection->prepare("DELETE FROM users WHERE id = :id");
    $stmt->execute(['id' => $userId]);

    echo "6. Nettoyage : OK\n";

} catch (Throwable $e) {
    echo "ERREUR : " . $e->getMessage() . "\n";
}

ob_end_flush();
