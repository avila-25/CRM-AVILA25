<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

setlocale(LC_TIME, 'es_MX.UTF-8');

require __DIR__ . '/../../../class/conexion.php';
require __DIR__ . '/../../../class/funciones.php';
require __DIR__ . '/../../../class/var_sesion.php';

require __DIR__ . '/../../../class/helpers/debug_log.php';
require_once __DIR__ . '/../../../vendor/autoload.php';
require_once __DIR__ . '/../../../bootstrap.php';


use App\Entity\Consejo;
use App\Entity\InfoContratoCurso;

// === NUEVO: diplomado ===
use App\Entity\ExpertosContratoCurso;
use App\Entity\InfoContratoDiplomado;
use App\Entity\ExpertosContratoDiplomado;
use App\Entity\Sede;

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

$consejoId = $_POST['consejo_id'] ?? '';
if (empty($consejoId)) {
    echo json_encode(['ok' => false, 'message' => 'ID de consejo no proporcionado']);
    exit;
}

/**
 * Helper: formatea fecha Y-m-d -> "11 de febrero de 2026"
 */
$formatDateEsMx = function ($fecha) {
    if ($fecha === "null" || $fecha === null || $fecha === '') {
        return $fecha;
    }
    $fechaDt = date_create_from_format('Y-m-d', $fecha);
    if (!$fechaDt) {
        return $fecha;
    }
    if (class_exists('IntlDateFormatter')) {
        $formatter = new IntlDateFormatter(
            'es_MX',
            IntlDateFormatter::LONG,
            IntlDateFormatter::NONE,
            $fechaDt->getTimezone(),
            IntlDateFormatter::GREGORIAN,
            "d 'de' MMMM 'de' y"
        );
        return $formatter->format($fechaDt);
    }
    $meses = [
        1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
        5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
        9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
    ];
    $dia = $fechaDt->format('d');
    $mesNum = (int) $fechaDt->format('n');
    $anio = $fechaDt->format('Y');
    $mes = $meses[$mesNum] ?? $fechaDt->format('F');
    return $dia . ' de ' . $mes . ' de ' . $anio;
};

/**
 * Helper: trae usuario por id (más seguro que concatenar)
 */
function fetchUsuario(mysqli $mysqli, int $idUsuario): ?array {
    $sql = "SELECT * FROM usuarios WHERE id_usuario = ? LIMIT 1";
    $st = $mysqli->prepare($sql);
    if (!$st) return null;
    $st->bind_param("i", $idUsuario);
    $st->execute();
    $res = $st->get_result();
    $row = $res ? $res->fetch_assoc() : null;
    $st->close();
    return $row ?: null;
}

/**
 * Helper: trae arranque_cursos por folio
 */
function fetchArranqueCurso(mysqli $mysqli, string $folio): ?array {
    $sql = "SELECT * FROM arranque_cursos WHERE folio = ? LIMIT 1";
    $st = $mysqli->prepare($sql);
    if (!$st) return null;
    $st->bind_param("s", $folio);
    $st->execute();
    $res = $st->get_result();
    $row = $res ? $res->fetch_assoc() : null;
    $st->close();
    return $row ?: null;
}

/**
 * Helper: resolver un folio en arranque_diplomado:
 * - detecta módulo (0..20)
 * - si módulo >0, trae bloque dinámico del módulo y LEFT JOIN con arranque_diplomado_modulo_ext (hora_inicio/hora_fin)
 * - retorna un array "tipo curso" (para que tu código de abajo funcione igual)
 */
function fetchArranqueDiplomadoModulo(mysqli $mysqli, int $folioInt): ?array {

    // 1) Detectar dónde hizo match: folio o folio_modulo_n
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

    $st = $mysqli->prepare($sqlPos);
    if (!$st) return null;
    $st->bind_param("ii", $folioInt, $folioInt);
    $st->execute();
    $st->bind_result($idArranque, $pos);

    if (!$st->fetch() || (int)$pos === 0) {
        $st->close();
        return null;
    }
    $st->close();

    $pos = (int)$pos;       // 1..21
    $modulo = $pos - 1;     // 0..20

    // Si fue el folio general (modulo 0), devolvemos datos generales (sin módulo)
    if ($modulo === 0) {
        $sqlGeneral = "
            SELECT
              id_arranque_diplomado,
              nombre,
              clave_diplomado,
              clave_arranque,
              folio,
              programa,
              fecha_inicio,
              fecha_fin,
              hora_inicio,
              hora_fin,
              estatus,
              sede_id
            FROM arranque_diplomado
            WHERE id_arranque_diplomado = ?
            LIMIT 1
        ";
        $sg = $mysqli->prepare($sqlGeneral);
        if (!$sg) return null;
        $sg->bind_param("i", $idArranque);
        $sg->execute();
        $res = $sg->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $sg->close();

        if (!$row) return null;

        // Lo normalizo para que se parezca al "curso" de abajo
        $row['tipo_fuente'] = 'diplomado_general';
        return $row;
    }

    // módulo dinámico
    $n = $modulo;
    if ($n < 1 || $n > 20) return null;

    $moduleCols = [
        "a.nombre_modulo_$n AS nombre",
        "a.horas_modulo_$n AS duracion_horas",
        "a.folio_modulo_$n AS folio",
        "a.cupo_modulo_$n AS cupo",
        "a.fecha_inicio_modulo_$n AS fecha_inicio",
        "a.fecha_fin_modulo_$n AS fecha_fin",
        "a.observaciones_modulo_$n AS observaciones",
        "$n AS numero",
        "a.honorario_experto AS cuota_hora",
        "a.clave_arranque",
        "a.sede_id",

        // Expertos del módulo (en diplomado normalmente son 2)
        "a.fk_experto_1_modulo_$n AS fk_usuario_experto_1",
        "a.horas_experto_1_modulo_$n AS horas_experto_1",
        "a.hora_inicio_experto_1_modulo_$n AS hora_inicio_experto_1",
        "a.hora_fin_experto_1_modulo_$n AS hora_fin_experto_1",
        "a.dias_experto_1_modulo_$n AS dias_impartir_experto_1",
        "a.fecha_inicio_experto_1_modulo_$n AS fecha_inicio_experto_1",
        "a.fecha_fin_experto_1_modulo_$n AS fecha_fin_experto_1",

        "a.fk_experto_2_modulo_$n AS fk_usuario_experto_2",
        "a.horas_experto_2_modulo_$n AS horas_experto_2",
        "a.hora_inicio_experto_2_modulo_$n AS hora_inicio_experto_2",
        "a.hora_fin_experto_2_modulo_$n AS hora_fin_experto_2",
        "a.dias_experto_2_modulo_$n AS dias_impartir_experto_2",
        "a.fecha_inicio_experto_2_modulo_$n AS fecha_inicio_experto_2",
        "a.fecha_fin_experto_2_modulo_$n AS fecha_fin_experto_2",
    ];

    // OJO: aquí usamos la tabla extensión (si existe) para horas del módulo
    $sqlModulo = "
        SELECT
          a.id_arranque_diplomado,
          a.clave_diplomado,
          a.clave_arranque,
          a.programa,
          a.estatus,
          $n AS numerodos,
          " . implode(",\n          ", $moduleCols) . ",
          e.hora_inicio AS hora_inicio_modulo,
          e.hora_fin AS hora_fin_modulo
        FROM arranque_diplomado a
        LEFT JOIN arranque_diplomado_modulo_ext e
          ON e.id_arranque_diplomado = a.id_arranque_diplomado
         AND e.numero_modulo = ?
        WHERE a.id_arranque_diplomado = ?
        LIMIT 1
    ";

    $sm = $mysqli->prepare($sqlModulo);
    if (!$sm) return null;

    $sm->bind_param("ii", $n, $idArranque);
    $sm->execute();
    $res2 = $sm->get_result();  
    $row2 = $res2 ? $res2->fetch_assoc() : null;
    $sm->close();

    if (!$row2) return null;

    // Normalizo para que parezca arranque_cursos
    $row2['tipo_fuente'] = 'diplomado_modulo';
    $row2['hora_inicio'] = $row2['hora_inicio_modulo'] ?? null;
    $row2['hora_fin']    = $row2['hora_fin_modulo'] ?? null;
    
    return $row2;
}

/**
 * =========================
 * PARTE 1: CURSOS (TU CÓDIGO ORIGINAL)
 * =========================
 */

// Buscar expertos asociados al consejo (CURSOS)
/** @var \Doctrine\ORM\EntityRepository $expertosRepo */
$expertosRepo = $entityManager->getRepository(ExpertosContratoCurso::class);

$expertosCursos = $expertosRepo->createQueryBuilder('e')
    ->where('e.consejo = :consejoId')
    ->andWhere('e.status NOT IN (:statuses)')
    ->setParameter('consejoId', $consejoId)
    ->setParameter('statuses', ['aprovado', 'cancelado'])
    ->getQuery()
    ->getResult();

$expertosDataCursos = array_map(function(ExpertosContratoCurso $experto) use ($mysqli, $formatDateEsMx, $entityManager) {

    $horas_experto = null;
    $dias_a_impartir = null;
    $frcha_inicio = null;
    $frcha_fin = null;
    $periodo = null;
    $horario_inicio = null;
    $horario_fin = null;
    $horario = null;

    $clave = null;

    $data = [];

    $infoContratoCurso = $experto->getInfoContratoCurso();
    $grupo = $infoContratoCurso ? $infoContratoCurso->getFolioGrupo() : null;

    if ($grupo) {
        $curso = fetchArranqueCurso($mysqli, (string)$grupo);
        if ($curso) {
            $data['curso'] = $curso;
        }
    }

    $fk_experto = (int)$experto->getUserId();
    $user = fetchUsuario($mysqli, $fk_experto);

    // Buscar el indice del experto en arranque_cursos
    if (!empty($data['curso'])) {
        for ($i = 1; $i <= 5; $i++) {
            if (isset($data['curso']["fk_usuario_experto_$i"]) && (int)$data['curso']["fk_usuario_experto_$i"] === $fk_experto) {

                $horas_experto = $data['curso']["horas_experto_$i"] ?? null;
                $dias_a_impartir = $data['curso']["dias_impartir_experto_$i"] ?? null;
                $frcha_inicio = $data['curso']["fecha_inicio_experto_$i"] ?? null;
                $frcha_fin = $data['curso']["fecha_fin_experto_$i"] ?? null;
                $horario_inicio = $data['curso']["hora_inicio_experto_$i"] ?? null;
                $horario_fin = $data['curso']["hora_fin_experto_$i"] ?? null;
                $clave = $data['curso']["clave_curso"] ?? null;
                
                // imprimir todo el curso en log
                //log_info("Curso completo: " . json_encode($data['curso']));
                //log_info("Horario experto $i: $horario_inicio - $horario_fin");
                if (!empty($frcha_inicio)) $frcha_inicio = $formatDateEsMx($frcha_inicio);
                if (!empty($frcha_fin)) $frcha_fin = $formatDateEsMx($frcha_fin);
                //log_info("direcot horio experto $i: $data[cursos][hora_inicio_experto_$i] - $data[cursos][hora_fin_experto_$i]");

                $periodo = ($frcha_inicio ?? '-') . ' al ' . ($frcha_fin ?? '-') . ' ' . ($dias_a_impartir ?? '-') . ' días';
                //log_info("Experto ID {$experto->getId()} - Periodo calculado: $periodo");
                $horario = trim(($horario_inicio ?? '') . ' - ' . ($horario_fin ?? ''));
                /* log_info("Experto ID {$experto->getId()} - Horario calculado: $horario");
                log_info("Experto ID {$experto->getId()} - Horario original: " . ($data['curso']["hora_inicio_experto_$i"] ?? 'null') . ' - ' . ($data['curso']["hora_fin_experto_$i"] ?? 'null'));
                log_info("periodo original: " . $periodo ); */
                break;
            }
        }
    }

    $cursoRow = $data['curso'] ?? [];
    $tipoExperto = $user['clasificacion_fiscal'] ?? null;
    $pagoPorHora = $cursoRow['honorario_experto'] ?? null;
    $sedeIdArarnque = $cursoRow['sede_id'] ?? "";

    $honorarios = $pagoPorHora * (int)$horas_experto;
    $hoonrarios_antes_porcentaje = $honorarios;
    //log_info("honorarios antes  Honorarios: $honorarios");
    $honorarios = $honorarios * (int)$experto->getPorcentaje() / 100;
    $honorarios_despues_porcentaje = $honorarios;
    //log_info("honorarios despues de porcentaje: Honorarios: $honorarios");
    //DEBUG HONORAROOS
    $aditionalTextHonorarios = "";

    $sede = $entityManager->getRepository(Sede::class)->find($sedeIdArarnque);
    log_info("Sede ID en arranque: $sedeIdArarnque, Nombre sede: " . ($sede ? $sede->getNombre() : 'null'));

    

    if($tipoExperto != 'PA3' && $tipoExperto != 'PA03') {
        // Agregar 16% de IVA para expertos que no son PA3
        $honorarios = $honorarios * 1.16;
        $aditionalTextHonorarios = " (incluye 16% de IVA)";
    }
    $honorarios = is_numeric($honorarios) ? round($honorarios, 0, PHP_ROUND_HALF_UP) : $honorarios;
    
    $honorarios_finales = $honorarios;

    $datosHonorarios = [
        'pago_por_hora' => $pagoPorHora,
        'horas_experto' => $horas_experto,
        'porcentaje' => $experto->getPorcentaje(),
        'honorarios_calculados' => $honorarios,
        'honorarios_antes_porcentaje' => $hoonrarios_antes_porcentaje,
        'honorarios_despues_porcentaje' => $honorarios_despues_porcentaje,
        'honorarios_finales' => $honorarios_finales,
        'aditional_text' => $aditionalTextHonorarios,
    ];
    //log_info("Experto ID {$experto->getId()} - Pago por hora: $pagoPorHora, Horas: $horas_experto, Porcentaje: {$experto->getPorcentaje()}%, Honorarios antes de IVA: $honorarios, Tipo experto: $tipoExperto, Honorarios finales: $honorarios");
    

    return [
        'id' => $experto->getId(),
        'numero_contrato' => $experto->getNumeroContrato(), // temporal, luego lo cambias por el número real del contrato
        'nombre_experto' => $experto->getNombreExperto(),
        'datos_honorarios' => $datosHonorarios, // para debug, puedes eliminar después
        'categoria' => $user ? ($user['clasificacion_fiscal'] ?? null) : null,
        'curp' => $user ? ($user['curp'] ?? null) : null,
        'sede' => $sede ? ['id' => $sede->getId(), 'nombre' => $sede->getNombre()] : null,
 'arr' =>  $cursoRow,
        'nombre_curso' => $cursoRow['nombre'] ?? null,
        'tipo' => 'curso',

        'porcentaje' => $experto->getPorcentaje(),
        'horas' => $horas_experto ?? '-',
        'periodo' => $periodo ?? '-',
        'programa' => $cursoRow['programa'] ?? null,

        'horario' => $horario ?: '--',
        'honorarios' => $honorarios ?? '--',
        'observaciones' => $experto->getObservaciones(),
        'status' => $experto->getStatus(),
        'clave' => $clave,
        'clave_arranque' => $cursoRow['clave_arranque'] ?? null,

        'info_contrato_curso' => $infoContratoCurso ? [
            'id' => $infoContratoCurso->getId(),
            'folio_grupo' => $infoContratoCurso->getFolioGrupo(),
            'num_contrato' => $experto->getNumeroContrato(),
            'status' => $infoContratoCurso->getStatus(),
        ] : null,
    ];

}, $expertosCursos);


/**
 * =========================
 * PARTE 2: DIPLOMADOS (NUEVO)
 * =========================
 */

/** @var \Doctrine\ORM\EntityRepository $expertosRepoDip */
$expertosRepoDip = $entityManager->getRepository(ExpertosContratoDiplomado::class);

$expertosDiplomados = $expertosRepoDip->createQueryBuilder('e')
    ->where('e.consejo = :consejoId')
    ->andWhere('e.status NOT IN (:statuses)')
    ->setParameter('consejoId', $consejoId)
    ->setParameter('statuses', ['aprovado', 'cancelado'])
    ->getQuery()
    ->getResult();

$expertosDataDiplomados = array_map(function(ExpertosContratoDiplomado $experto) use ($mysqli, $formatDateEsMx, $entityManager) {

    $horas_experto = null;
    $dias_a_impartir = null;
    $frcha_inicio = null;
    $frcha_fin = null;
    $periodo = null;
    $horario_inicio = null;
    $horario_fin = null;
    $horario = null;
    $indiceNumero = null;
    $clave = null;

    $data = [];

    $infoContrato = $experto->getInfoContratoDiplomado(); // asumo esta relación
    $grupo = $infoContrato ? $infoContrato->getFolioGrupo() : null;
    

    //$moduloExperto = $infoContrato ? $infoContrato->getModulo() : null; // asumo que puedes identificar el módulo también
    //$moduloExperto = 1;

    if ($grupo) {
        // En diplomado el folio_grupo suele ser el folio del módulo
        $dipl = fetchArranqueDiplomadoModulo($mysqli, (int)$grupo);
        if ($dipl) {
            $data['curso'] = $dipl; // lo dejo como 'curso' para reusar el armado
        }
    }

    $fk_experto = (int)$experto->getUserId();
    $user = fetchUsuario($mysqli, $fk_experto);

    // Buscar índice del experto en el bloque del diplomado
    if (!empty($data['curso'])) {
        $moduloExperto = $data['curso']['numero'] ?? null; // el módulo ya viene identificado en el fetchArranqueDiplomadoModulo
        // diplomado trae 2 expertos normalmente, pero dejo 5 por si tu tabla difiere
        for ($i = 1; $i <= 5; $i++) {
            if (isset($data['curso']["fk_usuario_experto_$i"]) && (int)$data['curso']["fk_usuario_experto_$i"] === $fk_experto) {

                $horas_experto = $data['curso']["horas_experto_$i"] ?? null;
                $dias_a_impartir = $data['curso']["dias_impartir_experto_$i"] ?? null;
                $frcha_inicio = $data['curso']["fecha_inicio_experto_$i"] ?? null;
                $frcha_fin = $data['curso']["fecha_fin_experto_$i"] ?? null;
                $campoHoraInicio = "hora_inicio_experto_{$i}";
                $campoHoraFin = "hora_fin_experto_{$i}";
                $horario_inicio = $data['curso'][$campoHoraInicio] ?? null;
                $horario_fin = $data['curso'][$campoHoraFin] ?? null;
                log_info("Curso diplomado completo: " . json_encode($data['curso']));
                log_info("Horas experto $i: $horas_experto");
                $indiceNumero = $data['curso']['numerodos'] ?? null; // módulo del diplomado (1..20)
                if (!empty($frcha_inicio)) $frcha_inicio = $formatDateEsMx($frcha_inicio);
                if (!empty($frcha_fin)) $frcha_fin = $formatDateEsMx($frcha_fin);
                $clave = $data['curso']["clave_diplomado"] ?? null;

                $periodo = ($frcha_inicio ?? '-') . ' al ' . ($frcha_fin ?? '-') . ' ' . ($dias_a_impartir ?? '-') . ' días';
                break;
            }
        }
    }

    $cursoRow = $data['curso'] ?? [];

    $nombreDipl = $cursoRow['nombre'] ?? ($cursoRow['nombre_modulo'] ?? null);

    // horario basado en extensión si existe
    $horario = trim(($horario_inicio ?? '') . ' - ' . ($horario_fin ?? ''));
    /* $currentHorario = trim(($cursoRow['hora_inicio'] ?? '') . ' - ' . ($cursoRow['hora_fin'] ?? ''));
    $horario = $currentHorario !== '-' ? $currentHorario : null; */
    $tipoExperto = $user['clasificacion_fiscal'] ?? null;
    $pagoPorHora = $cursoRow['cuota_hora'] ?? null;

    $honorarios = $pagoPorHora * (int)$horas_experto;
    //log_info("honorarios antes  Honorarios: $honorarios");
    $hoonrarios_antes_porcentaje = $honorarios;
    $honorarios = $honorarios * (int)$experto->getPorcentaje() / 100;
    $honorarios_despues_porcentaje = $honorarios;
    //log_info("honorarios despues de porcentaje: Honorarios: $honorarios");
    //DEBUG HONORAROOS
    $aditionalTextHonorarios = "";
    
    $sedeIdArarnque = $cursoRow['sede_id'] ?? "";
    $sede = $entityManager->getRepository(Sede::class)->find($sedeIdArarnque);
    

    if($tipoExperto != 'PA3' && $tipoExperto != 'PA03') {
        // Agregar 16% de IVA para expertos que no son PA3
        $honorarios = $honorarios * 1.16;
        $aditionalTextHonorarios = " (incluye 16% de IVA)";
    }
    $honorarios = is_numeric($honorarios) ? round($honorarios, 0, PHP_ROUND_HALF_UP) : $honorarios; //Redondeando cantidades 
    $honorarios_finales = $honorarios;

    $datosHonorarios = [
        'pago_por_hora' => $pagoPorHora,
        'horas_experto' => $horas_experto,
        'porcentaje' => $experto->getPorcentaje(),
        'honorarios_calculados' => $honorarios,
        'honorarios_antes_porcentaje' => $hoonrarios_antes_porcentaje,
        'honorarios_despues_porcentaje' => $honorarios_despues_porcentaje,
        'honorarios_finales' => $honorarios_finales,
        'aditional_text' => $aditionalTextHonorarios,
    ];

    //log_info("Experto ID {$experto->getId()} - Pago por hora: $pagoPorHora, Horas: $horas_experto, Porcentaje: {$experto->getPorcentaje()}%, Honorarios antes de IVA: $honorarios, Tipo experto: $tipoExperto, Honorarios finales: $honorarios");
    return [
        'id' => $experto->getId(),
        'arr' =>  $cursoRow,
        'numero_contrato' => $experto->getNumeroContrato(), // temporal, luego lo cambias por el número real del contrato
        'nombre_experto' => $experto->getNombreExperto(),
        'datos_honorarios' => $datosHonorarios, // para debug, puedes eliminar después
        'categoria' => $user ? ($user['clasificacion_fiscal'] ?? null) : null,
        'curp' => $user ? ($user['curp'] ?? null) : null,
        'sede' => $sede ? ['id' => $sede->getId(), 'nombre' => $sede->getNombre()] : null,

        'nombre_curso' => $nombreDipl,
        'tipo' => 'diplomado',
        'numero_modulo' => $indiceNumero,

        'porcentaje' => $experto->getPorcentaje(),
        'horas' => $horas_experto ?? '-',
        'periodo' => $periodo ?? '-',
        'programa' => $cursoRow['programa'] ?? null,

        'horario' => $horario ?: '--',
        'honorarios' => $honorarios ?? '--',
        'observaciones' => $experto->getObservaciones(),
        'status' => $experto->getStatus(),
        'clave' => $clave,
        'clave_arranque' => $cursoRow['clave_arranque'] ?? null,

        'info_contrato_curso' => $infoContrato ? [
            'id' => $infoContrato->getId(),
            'folio_grupo' => $infoContrato->getFolioGrupo(),
            'num_contrato' => $experto->getNumeroContrato(),
            'status' => $infoContrato->getStatus(),
        ] : null,
    ];

}, $expertosDiplomados);


/**
 * =========================
 * CONCATENAR ABAJO: cursos + diplomados
 * =========================
 */
$expertosData = array_merge($expertosDataCursos, $expertosDataDiplomados);

// Debug temporal: descomenta la siguiente línea para ver el array en la respuesta
// var_dump($expertosData); exit;

echo json_encode(['ok' => true, 'data' => $expertosData]);
exit;
