<?php
require __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;

// Cargar el archivo .env
$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

// Ahora puedes acceder a las variables
function env($key, $default = null) {
    return $_ENV[$key] ?? $default;
}
