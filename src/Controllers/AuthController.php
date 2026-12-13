<?php

namespace App\Controllers;

use App\Services\AuthService;

class AuthController
{
    public function __construct(
        private AuthService $authService
    ) {
    }

    // Connexion
    public function login(string $email, string $password): array
    {
        $user = $this->authService->login($email, $password);

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Régénérer l'identifiant de session après connexion
        session_regenerate_id(true);

        $_SESSION['user'] = $user;

        return $user;
    }

    // Déconnexion
    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    // Vérifier si un utilisateur est connecté
    public function isAuthenticated(): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return isset($_SESSION['user']);
    }
}
