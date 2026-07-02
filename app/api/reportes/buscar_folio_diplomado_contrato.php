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

use App\Entity\InfoContratoDiplomado;
use App\Entity\Consejo;
use App\Entity\ExpertosContratoCurso;
use App\Entity\ArranqueDiplomadoModuloExt;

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

/**
 * Helper: fetch assoc para mysqli_stmt sin depender de mysqlnd
 */
function stmt_fetch_assoc(mysqli_stmt $stmt): ?array {
    $meta = $stmt->result_metadata();
    if (!$meta) return null;

    $row = [];
    $params = [];
    while ($field = $meta->fetch_field()) {
        $row[$field->name] = null;
        $params[] = &$row[$field->name];
    }
    call_user_func_array([$stmt, 'bind_result'], $params);

    return $stmt->fetch() ? $row : null;
}

$folio = $_POST['folio'] ?? '';
if (empty($folio)) {
    echo json_encode(['ok' => false, 'message' => 'Folio no proporcionado']);
    exit;
}

$folioInt = (int)trim((string)$folio);
if ($folioInt <= 0) {
    echo json_encode(['ok' => false, 'message' => 'Folio inválido']);
    exit;
}

/**
 * =========================
 * 0) Intentar por EXTENSIÓN (Doctrine ORM) - RÁPIDO
 * =========================
 */
$modExtRepo = $entityManager->getRepository(ArranqueDiplomadoModuloExt::class);

/** @var ArranqueDiplomadoModuloExt|null $ext */
$ext = $modExtRepo->findOneBy(['folio' => $folioInt]);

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

    $sqlPos = "
    SELECT
      id_arranque_diplomado,
      FIELD(
        ?,
        folio,
        CAST(TRIM(folio_modulo_1)  AS UNSIGNED),
        CAST(TRIM(folio_modulo_2)  AS UNSIGNED),
        CAST(TRIM(folio_modulo_3)  AS UNSIGNED),
        CAST(TRIM(folio_modulo_4)  AS UNSIGNED),
        CAST(TRIM(folio_modulo_5)  AS UNSIGNED),
        CAST(TRIM(folio_modulo_6)  AS UNSIGNED),
        CAST(TRIM(folio_modulo_7)  AS UNSIGNED),
        CAST(TRIM(folio_modulo_8)  AS UNSIGNED),
        CAST(TRIM(folio_modulo_9)  AS UNSIGNED),
        CAST(TRIM(folio_modulo_10) AS UNSIGNED),
        CAST(TRIM(folio_modulo_11) AS UNSIGNED),
        CAST(TRIM(folio_modulo_12) AS UNSIGNED),
        CAST(TRIM(folio_modulo_13) AS UNSIGNED),
        CAST(TRIM(folio_modulo_14) AS UNSIGNED),
        CAST(TRIM(folio_modulo_15) AS UNSIGNED),
        CAST(TRIM(folio_modulo_16) AS UNSIGNED),
        CAST(TRIM(folio_modulo_17) AS UNSIGNED),
        CAST(TRIM(folio_modulo_18) AS UNSIGNED),
        CAST(TRIM(folio_modulo_19) AS UNSIGNED),
        CAST(TRIM(folio_modulo_20) AS UNSIGNED)
      ) AS pos
    FROM arranque_diplomado
    WHERE ? IN (
      folio,
      CAST(TRIM(folio_modulo_1)  AS UNSIGNED),
      CAST(TRIM(folio_modulo_2)  AS UNSIGNED),
      CAST(TRIM(folio_modulo_3)  AS UNSIGNED),
      CAST(TRIM(folio_modulo_4)  AS UNSIGNED),
      CAST(TRIM(folio_modulo_5)  AS UNSIGNED),
      CAST(TRIM(folio_modulo_6)  AS UNSIGNED),
      CAST(TRIM(folio_modulo_7)  AS UNSIGNED),
      CAST(TRIM(folio_modulo_8)  AS UNSIGNED),
      CAST(TRIM(folio_modulo_9)  AS UNSIGNED),
      CAST(TRIM(folio_modulo_10) AS UNSIGNED),
      CAST(TRIM(folio_modulo_11) AS UNSIGNED),
      CAST(TRIM(folio_modulo_12) AS UNSIGNED),
      CAST(TRIM(folio_modulo_13) AS UNSIGNED),
      CAST(TRIM(folio_modulo_14) AS UNSIGNED),
      CAST(TRIM(folio_modulo_15) AS UNSIGNED),
      CAST(TRIM(folio_modulo_16) AS UNSIGNED),
      CAST(TRIM(folio_modulo_17) AS UNSIGNED),
      CAST(TRIM(folio_modulo_18) AS UNSIGNED),
      CAST(TRIM(folio_modulo_19) AS UNSIGNED),
      CAST(TRIM(folio_modulo_20) AS UNSIGNED)
    )
    LIMIT 1
    ";

    $stmt = $mysqli->prepare($sqlPos);
    if (!$stmt) die("Prepare error: " . $mysqli->error);

    $stmt->bind_param("ii", $folioInt, $folioInt);
    $stmt->execute();
    $stmt->bind_result($idArranqueTmp, $posTmp);

    if (!$stmt->fetch() || (int)$posTmp === 0) {
        $stmt->close();
        echo json_encode(["ok" => false, "msg" => "No se encontró el folio en folio ni en folio_modulo_1..20 (ni en extensión)"]);
        exit;
    }
    $stmt->close();

    $idArranque = (int)$idArranqueTmp;
    $pos = (int)$posTmp;            // 1..21
    $modulo = $pos - 1;             // 0..20
    $columna = ($modulo === 0) ? "folio" : "folio_modulo_$modulo";

    // (OPCIONAL recomendado) cachear en extensión para que la próxima sea rápida
    if ($modulo >= 1) {
        $ya = $modExtRepo->findOneBy([
            'idArranqueDiplomado' => $idArranque,
            'numeroModulo' => $modulo,
        ]);

        if (!$ya) {
            $nuevo = new ArranqueDiplomadoModuloExt();
            $nuevo->setIdArranqueDiplomado($idArranque);
            $nuevo->setNumeroModulo($modulo);
            $nuevo->setFolio($folioInt);
            // hora_inicio/hora_fin quedan null hasta que las guardes en la UI
            $entityManager->persist($nuevo);
            $entityManager->flush();
        }
    }
}

/**
 * =========================
 * 2) Si match fue folio (modulo=0): devolver datos generales (y también LEFT JOIN extensión si tienes numero_modulo=0)
 * =========================
 */
if ((int)$modulo === 0) {

    $sqlGeneral = "
    SELECT
      a.id_arranque_diplomado,
      a.nombre,
      a.clave_diplomado,
      a.folio,
      a.fecha_inicio,
      a.fecha_fin,
      a.hora_inicio,
      a.hora_fin,
      a.estatus,
      e.folio AS folio_ext,
      e.hora_inicio AS hora_inicio_ext,
      e.hora_fin AS hora_fin_ext
    FROM arranque_diplomado a
    LEFT JOIN arranque_diplomado_modulo_ext e
      ON e.id_arranque_diplomado = a.id_arranque_diplomado
     AND e.numero_modulo = 0
    WHERE a.id_arranque_diplomado = ?
    LIMIT 1";

    $st = $mysqli->prepare($sqlGeneral);
    if (!$st) die("Prepare error general: " . $mysqli->error);

    $st->bind_param("i", $idArranque);
    $st->execute();

    // robusto (sin mysqlnd)
    $row = stmt_fetch_assoc($st);
    $st->close();

    echo json_encode([
        "ok" => true,
        "tipo" => "diplomado",
        "columna_encontrada" => $columna,
        "pos" => $pos,
        "modulo" => $modulo,
        "data" => $row
    ]);
    exit;
}

/**
 * =========================
 * 3) Traer el bloque del módulo encontrado (dinámico) + horas de extensión (LEFT JOIN)
 * =========================
 */
$n = (int)$modulo;
if ($n < 1 || $n > 20) die("Módulo inválido");

/** columnas del “bloque módulo N” (todo lo referente al módulo + expertos 1 y 2) */
$moduleCols = [
    "nombre_modulo_$n AS nombre_modulo",
    "horas_modulo_$n AS horas_modulo",
    "folio_modulo_$n AS folio_modulo",
    "cupo_modulo_$n AS cupo_modulo",
    "fecha_inicio_modulo_$n AS fecha_inicio_modulo",
    "fecha_fin_modulo_$n AS fecha_fin_modulo",
    "observaciones_modulo_$n AS observaciones_modulo",

    "fk_experto_1_modulo_$n AS fk_experto_1",
    "horas_experto_1_modulo_$n AS horas_experto_1",
    "tipo_experto_1_modulo_$n AS tipo_experto_1",
    "pago_experto_1_modulo_$n AS pago_experto_1",
    "fecha_inicio_experto_1_modulo_$n AS fecha_inicio_experto_1",
    "fecha_fin_experto_1_modulo_$n AS fecha_fin_experto_1",
    "hora_inicio_experto_1_modulo_$n AS hora_inicio_experto_1",
    "hora_fin_experto_1_modulo_$n AS hora_fin_experto_1",
    "dias_experto_1_modulo_$n AS dias_experto_1",
    "observaciones_experto_1_modulo_$n AS observaciones_experto_1",

    "fk_experto_2_modulo_$n AS fk_experto_2",
    "horas_experto_2_modulo_$n AS horas_experto_2",
    "tipo_experto_2_modulo_$n AS tipo_experto_2",
    "pago_experto_2_modulo_$n AS pago_experto_2",
    "fecha_inicio_experto_2_modulo_$n AS fecha_inicio_experto_2",
    "fecha_fin_experto_2_modulo_$n AS fecha_fin_experto_2",
    "hora_inicio_experto_2_modulo_$n AS hora_inicio_experto_2",
    "hora_fin_experto_2_modulo_$n AS hora_fin_experto_2",
    "dias_experto_2_modulo_$n AS dias_experto_2",
    "observaciones_experto_2_modulo_$n AS observaciones_experto_2",
];

$moduleColsWithAlias = array_map(fn($c) => "a.$c", $moduleCols);

$sqlModulo = "
SELECT
  a.id_arranque_diplomado,
  a.nombre,
  a.clave_diplomado,
  a.nombre_cuota,
  a.cuota_hora,
  a.honorario_experto,
  a.estatus,
  " . implode(",\n  ", $moduleColsWithAlias) . ",
  e.folio AS folio_ext,
  e.hora_inicio AS hora_inicio_modulo_ext,
  e.hora_fin AS hora_fin_modulo_ext
FROM arranque_diplomado a
LEFT JOIN arranque_diplomado_modulo_ext e
  ON e.id_arranque_diplomado = a.id_arranque_diplomado
 AND e.numero_modulo = ?
WHERE a.id_arranque_diplomado = ?
LIMIT 1
";

$st2 = $mysqli->prepare($sqlModulo);
if (!$st2) die("Prepare error (modulo): " . $mysqli->error);

$st2->bind_param("ii", $n, $idArranque);
$st2->execute();

$row2 = stmt_fetch_assoc($st2);
$st2->close();

if (!$row2) {
    echo json_encode(["ok" => false, "msg" => "No se pudo cargar el módulo"]);
    exit;
}

/**
 * Inyectar horas del módulo desde extensión:
 * - prioridad: lo que venga del JOIN
 * - fallback: si veníamos por Doctrine (ext) y ya traíamos horas en $horaInicioExt/$horaFinExt
 */
$row2['hora_inicio_modulo'] = $row2['hora_inicio_modulo_ext'] ?? $horaInicioExt;
$row2['hora_fin_modulo']    = $row2['hora_fin_modulo_ext'] ?? $horaFinExt;

// si tu UI espera "hora_inicio/hora_fin" como campos principales del curso/diplomado:
$row2['hora_inicio'] = $row2['hora_inicio_modulo'];
$row2['hora_fin']    = $row2['hora_fin_modulo'];

/**
 * ====== TU CÓDIGO ORIGINAL A PARTIR DE AQUÍ (casi igual) ======
 */

// Debug mapping (como lo tenías)
$row2['duracion_horas'] = $row2['horas_modulo'] ?? null; // para debug, eliminar después
$row2['fecha_inicio'] = $row2['fecha_inicio_modulo'] ?? null; // para debug, eliminar después
$row2['fecha_fin'] = $row2['fecha_fin_modulo'] ?? null; // para debug, eliminar después

$curso = $row2;
$curso['nombre_cuota'] = $curso['nombre_cuota'] ?? null; // ejemplo de mapeo adicional

// 2) Buscar/crear info_contrato_diplomado por folio_grupo
/** @var \Doctrine\ORM\EntityRepository $infoContratoDiplomadoRepo */
$infoContratoDiplomadoRepo = $entityManager->getRepository(InfoContratoDiplomado::class);

/** @var InfoContratoDiplomado|null $infoContratoCurso */
$infoContratoCurso = $infoContratoDiplomadoRepo->findOneBy(['folioGrupo' => $folioInt]);

if (!$infoContratoCurso) {
    $infoContratoCurso = new InfoContratoDiplomado();
    $infoContratoCurso->setFolioGrupo($folioInt);

    // num_contrato: siguiente, empezando en 100
    $maxContrato = $infoContratoDiplomadoRepo->createQueryBuilder('icc')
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

// 4) Construir payload info_contrato_curso
$curso['info_contrato_curso'] = [
    'id' => $infoContratoCurso->getId(),
    'folio_grupo' => $infoContratoCurso->getFolioGrupo(),
    'num_contrato' => $infoContratoCurso->getNumContrato(),
    'status' => $infoContratoCurso->getStatus(),
];

// 5) Armar expertos (desde arranque + usuarios) y mezclar datos de expertos_contrato_curso
$expertos = [];
for ($i = 1; $i <= 5; $i++) {

    $fk_experto = $curso['fk_experto_'.$i] ?? null;
    if (empty($fk_experto)) {
        continue;
    }

    // Buscar datos del usuario
    $sql_experto = "SELECT * FROM usuarios WHERE id_usuario = '".$mysqli->real_escape_string((string)$fk_experto)."'";
    $result_experto = $mysqli->query($sql_experto);

    if (!$result_experto || $result_experto->num_rows <= 0) {
        continue;
    }

    $row_experto = $result_experto->fetch_assoc();
    $nombre_completo = trim(($row_experto['nombre'] ?? '') . ' ' . ($row_experto['ape_paterno'] ?? '') . ' ' . ($row_experto['ape_materno'] ?? ''));

    // Defaults
    $porcentajeDefault = 100.0;

    $ecc = $expertosGuardados[(int)$fk_experto] ?? null;

    $expertos[$i] = [
        'id' => (int)$fk_experto,
        'nombre' => $nombre_completo,
        'numero' => $i,

        'categoria' => $row_experto['clasificacion_fiscal'] ?? null,
        'ayudante' => $curso['tipo_experto_'.$i] ?? null,
        'hora_de_inicio' => $curso['hora_inicio_experto_'.$i] ?? null,
        'hora_de_fin' => $curso['hora_fin_experto_'.$i] ?? null,
        'horas_a_impartir' => $curso['horas_experto_'.$i] ?? null,
        'dias_a_impartir' => $curso['dias_experto_'.$i] ?? null,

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
