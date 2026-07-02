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

// Si en tu proyecto no está autoloading bien, puedes mantener requires explícitos:
require_once __DIR__ . '/../../../src/Entity/InfoContratoDiplomado.php';
require_once __DIR__ . '/../../../src/Entity/ExpertosContratoDiplomado.php';
require_once __DIR__ . '/../../../src/Entity/Consejo.php';
require_once __DIR__ . '/../../../src/Entity/ExpertosContratoNumero.php';

use App\Entity\ArranqueDiplomadoModuloExt;
use App\Entity\InfoContratoDiplomado;
use App\Entity\ExpertosContratoDiplomado;
use App\Entity\Consejo;
use App\Entity\ExpertosContratoNumero;

global $id_user;
global $nom_user;
global $rol_user;
global $mysqli;

// ------- Validación de sesión -------
if (
    $id_user == null || $id_user === '' ||
    $nom_user == null || $nom_user === '' ||
    $rol_user == null || $rol_user === '' ||
    in_array((int)$rol_user, [2,3,4,6,7], true)
) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'message' => 'Sesión inválida']);
    exit;
}

// ------- Leer payload (JSON o form-data) -------
$raw = file_get_contents('php://input');
$data = null;

$contentType = $_SERVER['CONTENT_TYPE'] ?? $_SERVER['HTTP_CONTENT_TYPE'] ?? '';

if (stripos($contentType, 'application/json') !== false && $raw) {
    $data = json_decode($raw, true);
} else {
    // Si lo mandas como x-www-form-urlencoded o multipart
    // (si tu front manda "payload" como string JSON, lo soportamos)
    if (isset($_POST['payload'])) {
        $data = json_decode($_POST['payload'], true);
    } else {
        $data = $_POST; // por si llega directo como campos sueltos
    }
}

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Payload inválido']);
    exit;
}

$folio = $data['folio'] ?? ($data['folio_grupo'] ?? '');
$folio = is_string($folio) ? trim($folio) : $folio;

if (empty($folio)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Folio no proporcionado']);
    exit;
}


log_info("Guardando folio/modulo de contrato diplomado");
$modExtRepo = $entityManager->getRepository(ArranqueDiplomadoModuloExt::class);

/** @var ArranqueDiplomadoModuloExt|null $ext */
$ext = $modExtRepo->findOneBy(['folio' => (int)$folio]);

$idArranque = null;
$modulo = null;     // 0..20
$pos = null;        // 1..21 (para que tu output sea consistente)
$columna = null;

$horaInicioExt = null; // string H:i:s
$horaFinExt    = null; // string H:i:s

if ($ext) {
    $idArranque = (int)$ext->getIdArranqueDiplomado();
    $modulo = (int)$ext->getNumeroModulo(); // 0..20
    $pos = $modulo + 1;                     // 1..21
    $columna = "ext.folio";

    $horaInicioExt = $ext->getHoraInicio() ? $ext->getHoraInicio()->format('H:i:s') : null;
    $horaFinExt    = $ext->getHoraFin() ? $ext->getHoraFin()->format('H:i:s') : null;
}



/**
 * =========================
 * 1) Fallback: Detectar dónde hizo match en la tabla monstruo (mysqli) - si no vino de extensión
 * =========================
 */
if ($idArranque === null) {


//if (!$result || $result->num_rows <= 0) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'message' => 'Folio no encontrado']);
    exit;
}

// Validar que el folio exista en arranque_diplomados (misma lógica que el buscar)
$sql = "SELECT * FROM arranque_diplomado WHERE id_arranque_diplomado  = '".$idArranque."'";
$result = $mysqli->query($sql);

$curso = $result->fetch_assoc();

// ------- Doctrine repos -------
$infoRepo = $entityManager->getRepository(InfoContratoDiplomado::class);
$consejoRepo = $entityManager->getRepository(Consejo::class);
$eccRepo = $entityManager->getRepository(ExpertosContratoDiplomado::class);

// ------- Buscar/crear InfoContratoDiplomado -------
/** @var InfoContratoDiplomado|null $info */
$info = $infoRepo->findOneBy(['folioGrupo' => (int)$folio]);

if (!$info) {
    $info = new InfoContratoDiplomado();
    $info->setFolioGrupo((int)$folio);
    // num_contrato: siguiente desde 100
    $maxContrato = $infoRepo->createQueryBuilder('icc')
        ->select('MAX(icc.numContrato)')
        ->getQuery()
        ->getSingleScalarResult();

    $maxContrato = $maxContrato !== null ? (int)$maxContrato : 0;
    $nextContrato = $maxContrato > 0 ? $maxContrato + 1 : 100;

    $info->setNumContrato($nextContrato);
    $info->setStatus('nuevo');

    $entityManager->persist($info);
    $entityManager->flush();
}

// ------- Actualizar status del contrato -------
$infoData = $data['info_contrato_curso'] ?? [];
if (is_array($infoData)) {
    $statusContrato = $infoData['status'] ?? null;
    if (is_string($statusContrato) && trim($statusContrato) !== '') {
        $info->setStatus(trim($statusContrato));
    }
}

// ------- Helpers -------
function parseDateImmutable(?string $ymd): ?\DateTimeImmutable {
    if (!$ymd) return null;
    $ymd = trim($ymd);
    if ($ymd === '') return null;

    // Espera "YYYY-MM-DD"
    $dt = \DateTimeImmutable::createFromFormat('Y-m-d', $ymd);
    return $dt ?: null;
}

function fetchNombreCompletoUsuario(mysqli $mysqli, int $userId): ?string {
    $sql = "SELECT nombre, ape_paterno, ape_materno FROM usuarios WHERE id_usuario = '".$mysqli->real_escape_string((string)$userId)."' LIMIT 1";
    $res = $mysqli->query($sql);
    if (!$res || $res->num_rows <= 0) return null;

    $u = $res->fetch_assoc();
    $nombre = trim(($u['nombre'] ?? '') . ' ' . ($u['ape_paterno'] ?? '') . ' ' . ($u['ape_materno'] ?? ''));
    return $nombre !== '' ? $nombre : null;
}

// ------- Upsert expertos -------
$expertos = $data['expertos'] ?? [];
if (!is_array($expertos)) $expertos = [];

$actualizados = [];
$errores = [];

foreach ($expertos as $idx => $e) {
    if (!is_array($e)) continue;

    $userId = $e['user_id'] ?? null;
    if ($userId === null || $userId === '' || !is_numeric($userId)) {
        $errores[] = "Experto[$idx]: user_id inválido";
        continue;
    }
    $userId = (int)$userId;

    // Buscar existente por (info, userId)
    /** @var ExpertosContratoDiplomado|null $ecc */
    $ecc = $eccRepo->findOneBy([
        'infoContratoDiplomado' => $info,
        'userId' => $userId,
    ]);

    $isNew = false;
    if (!$ecc) {
        log_info("Creando nuevo experto para user_id $userId");
        $isNew = true;

        // 1) Crear registro en tabla numero (todo null) para que genere ID
        $num = new ExpertosContratoNumero();
        $entityManager->persist($num);
        $entityManager->flush(); // <- necesario para tener $num->getId()

        $ecc = new ExpertosContratoDiplomado();
        $ecc->setInfoContratoDiplomado($info);
        $ecc->setUserId($userId);

        // nombre_experto (lo tomamos de usuarios)
        $nombre = fetchNombreCompletoUsuario($mysqli, $userId) ?? ('Usuario #' . $userId);
        $ecc->setNombreExperto($nombre);
        $ecc->setNumeroContrato($num->getId());

        // default status
        $ecc->setStatus('nuevo');

        $ecc->setContratoNumero($num); 

        $entityManager->persist($ecc);
        // Si NO tienes cascade persist en la relación, también persiste el folio:

    } else {
        log_info("Actualizando experto existente (id {$ecc->getId()}) para user_id $userId");
        if ($ecc->getContratoNumero() === null) {
            log_info("El experto existente no tiene contratoNumero, creando uno nuevo");
            $folioNumero = new ExpertosContratoNumero();
            $ecc->setContratoNumero($folioNumero);

            $entityManager->persist($folioNumero);
            $entityManager->flush(); 
            $ecc->setNumeroContrato($folioNumero->getId());
            log_info("ContratoNumero creado y asignado al experto existente (id {$ecc->getId()})");
        }
        // si quieres refrescar nombre siempre (opcional)
        // $nombre = fetchNombreCompletoUsuario($mysqli, $userId);
        // if ($nombre) $ecc->setNombreExperto($nombre);
    }

    // porcentaje
    if (isset($e['porcentaje']) && $e['porcentaje'] !== '' && is_numeric($e['porcentaje'])) {
        $ecc->setPorcentaje((float)$e['porcentaje']);
    }

    // status
    if (isset($e['status']) && is_string($e['status']) && trim($e['status']) !== '') {
        $ecc->setStatus(trim($e['status']));
    }

    // fecha_envio
    if (array_key_exists('fecha_envio', $e)) {
        $ecc->setFechaEnvio(parseDateImmutable(is_string($e['fecha_envio']) ? $e['fecha_envio'] : null));
    }

    // observaciones
    if (array_key_exists('observaciones', $e)) {
        $obs = is_string($e['observaciones']) ? trim($e['observaciones']) : null;
        $ecc->setObservaciones($obs !== '' ? $obs : null);
    }

    // consejo_id (FK nullable)
    if (array_key_exists('consejo_id', $e)) {
        $consejoId = $e['consejo_id'];
        if ($consejoId === null || $consejoId === '' || !is_numeric($consejoId)) {
            $ecc->setConsejo(null);
        } else {
            /** @var Consejo|null $consejo */
            $consejo = $consejoRepo->find((int)$consejoId);
            $ecc->setConsejo($consejo); // si no existe, queda null
        }
    }

    $actualizados[] = [
        'user_id' => $userId,
        'id' => $ecc->getId(), // puede ser null si aún no flush
        'new' => $isNew,
    ];
}

try {
    $entityManager->flush();
} catch (\Throwable $ex) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'message' => 'Error al guardar',
        'error' => $ex->getMessage(),
    ]);
    exit;
}

// Releer ids ya guardados
$actualizadosFinal = [];
foreach ($info->getExpertos() as $ecc) {
    $actualizadosFinal[] = [
        'id' => $ecc->getId(),
        'user_id' => $ecc->getUserId(),
        'status' => $ecc->getStatus(),
        'porcentaje' => $ecc->getPorcentaje(),
        'fecha_envio' => $ecc->getFechaEnvio() ? $ecc->getFechaEnvio()->format('Y-m-d') : null,
        'consejo_id' => $ecc->getConsejo() ? $ecc->getConsejo()->getId() : null,
    ];
}

echo json_encode([
    'ok' => true,
    'message' => 'Guardado correctamente',
    'info_contrato_curso' => [
        'id' => $info->getId(),
        'folio_grupo' => $info->getFolioGrupo(),
        'num_contrato' => $info->getNumContrato(),
        'status' => $info->getStatus(),
    ],
    'expertos' => $actualizadosFinal,
    'warnings' => $errores,
]);

exit;
