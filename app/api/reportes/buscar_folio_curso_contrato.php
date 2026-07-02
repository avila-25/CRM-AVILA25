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

$folio = $_POST['folio'] ?? '';
if (empty($folio)) {
    echo json_encode(['ok' => false, 'message' => 'Folio no proporcionado']);
    exit;
}

// 1) Buscar folio en arranque_cursos (mysqli)
$sql = "SELECT * FROM arranque_cursos WHERE folio = '".$mysqli->real_escape_string($folio)."'";
$result = $mysqli->query($sql);

if (!$result || $result->num_rows <= 0) {
    echo json_encode(['ok' => false, 'message' => 'Folio no encontrado']);
    exit;
}
$curso = $result->fetch_assoc();

// 2) Buscar/crear info_contrato_curso por folio_grupo
/** @var \Doctrine\ORM\EntityRepository $infoContratoCursoRepo */
$infoContratoCursoRepo = $entityManager->getRepository(InfoContratoCurso::class);

/** @var InfoContratoCurso|null $infoContratoCurso */
$infoContratoCurso = $infoContratoCursoRepo->findOneBy(['folioGrupo' => (int)$folio]);

if (!$infoContratoCurso) {
    $infoContratoCurso = new InfoContratoCurso();
    $infoContratoCurso->setFolioGrupo((int)$folio);

    // num_contrato: siguiente, empezando en 100
    $maxContrato = $infoContratoCursoRepo->createQueryBuilder('icc')
        ->select('MAX(icc.numContrato)')
        ->getQuery()
        ->getSingleScalarResult();

    $maxContrato = $maxContrato !== null ? (int)$maxContrato : 0;
    $nextContrato = $maxContrato > 0 ? $maxContrato + 1 : 100;

    $infoContratoCurso->setNumContrato($nextContrato);
    $infoContratoCurso->setStatus('nuevo');

    $entityManager->persist($infoContratoCurso);
    $entityManager->flush();
}

// 3) Cargar registros de expertos_contrato_curso ya existentes (si hay)
$expertosGuardados = []; // key: user_id => ExpertosContratoCurso
foreach ($infoContratoCurso->getExpertos() as $ecc) {
    if ($ecc->getUserId() !== null) {
        $expertosGuardados[(int)$ecc->getUserId()] = $ecc;
    }
}

// 4) Construir payload info_contrato_curso (sin campos removidos)
$curso['info_contrato_curso'] = [
    'id' => $infoContratoCurso->getId(),
    'folio_grupo' => $infoContratoCurso->getFolioGrupo(),
    'num_contrato' => $infoContratoCurso->getNumContrato(),
    'status' => $infoContratoCurso->getStatus(),
];

// 5) Armar expertos (desde arranque_cursos + usuarios) y mezclar datos de expertos_contrato_curso
$expertos = [];
for ($i = 1; $i <= 5; $i++) {

    $fk_experto = $curso['fk_usuario_experto_'.$i] ?? null;
    if (empty($fk_experto)) {
        continue;
    }

    // Buscar datos del usuario
    $sql_experto = "SELECT * FROM usuarios WHERE id_usuario = '".$mysqli->real_escape_string($fk_experto)."'";
    $result_experto = $mysqli->query($sql_experto);

    if (!$result_experto || $result_experto->num_rows <= 0) {
        continue;
    }

    $row_experto = $result_experto->fetch_assoc();
    $nombre_completo = trim(($row_experto['nombre'] ?? '') . ' ' . ($row_experto['ape_paterno'] ?? '') . ' ' . ($row_experto['ape_materno'] ?? ''));

    // Defaults (si no hay registro en expertos_contrato_curso)
    $porcentajeDefault = 5.0;

    // En tu $curso no existe 'porcentaje_expertos' como array DB, entonces mantenemos default o lo que venga de ecc
    $ecc = $expertosGuardados[(int)$fk_experto] ?? null;

    $expertos[$i] = [
        'id' => (int)$fk_experto,
        'nombre' => $nombre_completo,
        'numero' => $i,

        // datos extra de usuarios/arranque
        'categoria' => $row_experto['clasificacion_fiscal'] ?? null,
        'ayudante' => $curso['tipo_experto_'.$i] ?? null,
        'hora_de_inicio' => $curso['hora_inicio_experto_'.$i] ?? null,
        'hora_de_fin' => $curso['hora_fin_experto_'.$i] ?? null,
        'horas_a_impartir' => $curso['horas_experto_'.$i] ?? null,
        'dias_a_impartir' => $curso['dias_impartir_experto_'.$i] ?? null,

        // ahora vienen de expertos_contrato_curso
        'porcentaje' => $ecc ? $ecc->getPorcentaje() : $porcentajeDefault,
        'fecha_envio' => ($ecc && $ecc->getFechaEnvio()) ? $ecc->getFechaEnvio()->format('Y-m-d') : null,
        'observaciones' => $ecc ? $ecc->getObservaciones() : null,
        'consejo_id' => ($ecc && $ecc->getConsejo()) ? $ecc->getConsejo()->getId() : null,
        'user_id' => $ecc ? $ecc->getUserId() : (int)$fk_experto,
        'status' => $ecc ? $ecc->getStatus() : 'nuevo',
    ];
}

$curso['expertos'] = $expertos;

// 6) Consejos vigentes para el select
$consejoRepo = $entityManager->getRepository(Consejo::class);
$consejos = $consejoRepo->findBy(['vigente' => 'si'], ['fechaCreacion' => 'DESC']);

$consejosArray = [];
foreach ($consejos as $c) {
    $consejosArray[] = [
        'id' => $c->getId(),
        'nombre' => $c->getNombre(),
        'fecha_inicio' => $c->getFechaInicio() ? $c->getFechaInicio()->format('Y-m-d') : null,
        'fecha_termino' => $c->getFechaTermino() ? $c->getFechaTermino()->format('Y-m-d') : null,
        'vigente' => $c->getVigente(),
        'observaciones' => $c->getObservaciones(),
    ];
}
$curso['consejos'] = $consejosArray;

echo json_encode(['ok' => true, 'data' => $curso]);
exit;
