<?php
// cli-config.php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/bootstrap.php';

use Doctrine\Migrations\Configuration\Migration\PhpFile;
use Doctrine\Migrations\DependencyFactory;
use Doctrine\Migrations\Configuration\EntityManager\ExistingEntityManager;

$config = new PhpFile(__DIR__ . '/migrations.php');

// $entityManager viene de bootstrap.php
return DependencyFactory::fromEntityManager(
    $config,
    new ExistingEntityManager($entityManager)
);
