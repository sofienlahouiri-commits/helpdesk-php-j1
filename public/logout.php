<?php

require_once __DIR__ . '/../autoload.php';

use App\Controllers\AuthController;
use App\Repositories\UserRepository;
use App\Services\AuthService;

session_start();

// Vérifier que la requête utilise POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Méthode non autorisée.');
}

// Vérifier le jeton CSRF
$token = $_POST['csrf_token'] ?? '';

if (
    !is_string($token) ||
    !hash_equals($_SESSION['csrf_token'] ?? '', $token)
) {
    http_response_code(403);
    exit('Erreur : jeton de sécurité invalide.');
}

$userRepository = new UserRepository();
$authService = new AuthService($userRepository);
$authController = new AuthController($authService);

$authController->logout();

header('Location: login.php');
exit;