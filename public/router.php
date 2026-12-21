<?php

declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = __DIR__ . $path;

if ($path !== '/' && is_file($file)) {
    return false;
}

// php -S fixe SCRIPT_NAME à l'URI lorsque celle-ci contient un point,
// ce qui fausse le calcul du chemin de base pour les routes dynamiques
// comme /media/{name}. On force la valeur attendue en contexte frontal.
$_SERVER['SCRIPT_NAME'] = '/index.php';

require __DIR__ . '/index.php';
