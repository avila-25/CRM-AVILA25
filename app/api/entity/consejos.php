<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../../../class/conexion.php';
require __DIR__ . '/../../../class/funciones.php';
require __DIR__ . '/../../../class/var_sesion.php';

require __DIR__ . '/../../../class/helpers/debug_log.php';
require_once __DIR__ . '/../../../vendor/autoload.php';
require_once __DIR__ . '/../../../bootstrap.php';

use App\Entity\InfoContratoCurso;
use App\Entity\Consejo;
use App\Entity\ExpertosContratoCurso;

global $id_user;
global $nom_user;
global $rol_user;
global $mysqli;

if (
    $id_user == null || $id_user === '' ||
    $nom_user == null || $nom_user === '' ||
    $rol_user == null || $rol_user === '' ||
    in_array((int)$rol_user, [2,3,4,6,7], true)
) {
    header("Location: ../index.php");
    die();
}

// Obtener todos los consejos activos para el dropdown
/** @var \Doctrine\ORM\EntityRepository $consejoRepo */
$consejoRepo = $entityManager->getRepository(Consejo::class);
$consejosActivos = $consejoRepo->findBy(['vigente' => 'Si'], ['nombre' => 'ASC']);
$consejosData = array_map(function(Consejo $consejo) {
    return [
        'id_consejo' => $consejo->getId(),
        'nombre' => $consejo->getNombre(),
    ];
}, $consejosActivos);
echo json_encode(['ok' => true, 'data' => $consejosData]);