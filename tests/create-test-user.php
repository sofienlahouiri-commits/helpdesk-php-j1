<?php

require_once __DIR__ . '/../autoload.php';

use App\Database\Database;

$pdo = Database::getConnection();

$email = 'demo@helpdesk.fr';
$password = password_hash('Test123456!', PASSWORD_DEFAULT);

$sql = "INSERT INTO users (firstname, lastname, email, password, role)
        VALUES (:firstname, :lastname, :email, :password, :role)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    'firstname' => 'Utilisateur',
    'lastname' => 'Test',
    'email' => $email,
    'password' => $password,
    'role' => 'user'
]);

echo "Utilisateur de test créé avec succès.";
