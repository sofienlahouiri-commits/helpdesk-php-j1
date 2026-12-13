
<?php

// Générer un jeton de sécurité
$sessionToken = bin2hex(random_bytes(32));

// Simuler un faux jeton envoyé par un formulaire
$fakeToken = 'faux-token';

// Tester le faux jeton
if (!hash_equals($sessionToken, $fakeToken)) {
    echo "1. CSRF : faux jeton refusé : OK\n";
} else {
    echo "1. ERREUR : faux jeton accepté\n";
}

// Tester le jeton valide
$validToken = $sessionToken;

if (hash_equals($sessionToken, $validToken)) {
    echo "2. CSRF : jeton valide accepté : OK\n";
} else {
    echo "2. ERREUR : jeton valide refusé\n";
}
