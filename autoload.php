<?php

spl_autoload_register(function ($class) {

    // Namespace principal
    $prefix = 'App\\';

    // Dossier source
    $baseDir = __DIR__ . '/src/';

    // Vérifier le namespace
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    // Récupérer le chemin de la classe
    $relativeClass = substr($class, strlen($prefix));

    // Construire le chemin du fichier
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    // Charger le fichier s'il existe
    if (file_exists($file)) {
        require_once $file;
    }
});