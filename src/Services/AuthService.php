<?php

namespace App\Services;

use App\Repositories\UserRepository;

class AuthService
{
    public function __construct(
        private UserRepository $userRepository
    ) {
    }

    // Connexion d'un utilisateur
    public function login(string $email, string $password): array
    {
        if (trim($email) === '' || $password === '') {
            throw new \InvalidArgumentException(
                "L'adresse e-mail et le mot de passe sont obligatoires."
            );
        }

        $user = $this->userRepository->findByEmail($email);

        if ($user === null || !password_verify($password, $user['password'])) {
            throw new \RuntimeException(
                "Adresse e-mail ou mot de passe incorrect."
            );
        }

        // Ne jamais retourner le mot de passe
        unset($user['password']);

        return $user;
    }
}
