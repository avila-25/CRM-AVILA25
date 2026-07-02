<?php
declare(strict_types=1);

// bootstrap.php
use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\ORMSetup;
use Doctrine\ORM\EntityManager;

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/confg/config.php';

// Ruta a tus entidades
$paths = [__DIR__ . '/src/Entity'];
$isDevMode = true; // false en producción

// Configuración del metadata (Attributes - PHP 8+)
$config = ORMSetup::createAttributeMetadataConfiguration($paths, $isDevMode);

// Parámetros de conexión — ajústalos a tu XAMPP/MySQL
$dbParams = [
    'driver'   => 'pdo_mysql',
    //'host'     => 'localhost',
    'host'     => env('DB_HOST'),
    'port'     => 3306,
    'user'     => env('DB_USER'),
    'password' => env('DB_PASS'),
    'dbname'   => env('DB_NAME'),
    'charset'  => 'utf8mb4',
];

// Crear conexión y EntityManager (forma recomendada en 3.x)
$connection = DriverManager::getConnection($dbParams, $config);
$entityManager = new EntityManager($connection, $config);

// (opcional) helper global
function getEntityManager(): \Doctrine\ORM\EntityManager
{
    global $entityManager;
    return $entityManager;
}
