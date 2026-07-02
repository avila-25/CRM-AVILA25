<?php

use App\Entity\DiplomadoPayment;
use App\Repository\DiplomadoPaymentRepository;
use App\Service\PagolineaClient;
use App\Service\DiplomadoPaymentService;

require __DIR__ . '/../../class/helpers/debug_log.php';
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../bootstrap.php';
log_info('Consultar pago - inicio');

header('Content-Type: application/json; charset=utf-8');

$inscripcionId = (int)($_POST['diplomado_inscripcion_id'] ?? $_POST['inscripcion_id'] ?? 0);
$parcialidad   = isset($_POST['parcialidad']) ? (int)$_POST['parcialidad'] : null;
log_info('Consultar pago - inscripcionId=' . $inscripcionId . ', parcialidad=' . var_export($parcialidad, true));
if ($inscripcionId <= 0) {
    http_response_code(422);
    echo json_encode(['ok'=>false,'message'=>'Errores de validación','errors'=>['inscripcion_id es obligatorio']]);
    exit;
}
if ($parcialidad !== null && ($parcialidad < 1 || $parcialidad > 3)) {
    http_response_code(422);
    echo json_encode(['ok'=>false,'message'=>'Errores de validación','errors'=>['parcialidad debe ser 1..3']]);
    exit;
}

try {
    log_info('Consultar pago - inicio repositorio tr 3y');
    /** @var DiplomadoPaymentRepository $repo */
    $repo = $entityManager->getRepository(App\Entity\DiplomadoPayment::class);
    log_info('Consultar pago - repositorio obtenido');

    $payments = ($parcialidad !== null)
        ? $repo->findByInscripcionAndParcialidad($inscripcionId, $parcialidad)
        : $repo->findByInscripcionId($inscripcionId);

    log_info('Consultar pago - pagos obtenidos: ' . count($payments));
    // Estructura base (siempre 1..3)
    $resumen = [
        1 => ['ficha'=>null,'linea'=>null,'pagado'=>false],
        2 => ['ficha'=>null,'linea'=>null,'pagado'=>false],
        3 => ['ficha'=>null,'linea'=>null,'pagado'=>false],
    ];
    log_info('Consultar pago - resumen inicial preparado');

    $service = new DiplomadoPaymentService(
        new PagolineaClient($_ENV['PAGOLINEA_URL']),
        $repo,
        $entityManager
    );
    log_info('Consultar pago - servicio de pago creado');
    // Primero: refresca estados de NO pagados (para tener info actual)
    foreach ($payments as $p) {
        if (strtolower($p->getEstado()) !== 'pagado') {
            try {
                $service->consultarYActualizarEstado($p);
            } catch (Throwable $e) {
                // si falla la consulta externa, no tronamos toda la respuesta
                log_info('Consultar pago - error al consultar y actualizar estado: ' . $e->getMessage());
            }
        }
    }
    log_info('Consultar pago - estados actualizados');
    // Vuelve a leer (por si se actualizó)
    $payments = ($parcialidad !== null)
        ? $repo->findByInscripcionAndParcialidad($inscripcionId, $parcialidad)
        : $repo->findByInscripcionId($inscripcionId);

    foreach ($payments as $p) {
        $parc = (int)$p->getParcialidad();
        $tipo = strtolower($p->getTipo()); // ficha|linea

        $item = [
            'id'     => $p->getId(),
            'tipo'   => $p->getTipo(),
            'estado' => $p->getEstado(),
            'importe'=> $p->getImporte(),
            'pdf'    => $p->getPdfUrlAbs(),
            'postUrl'=> $p->getPostUrl(),
        ];

        if ($tipo === 'linea') {
            $item['url_pago'] = rtrim($_ENV['BASE_URL'], '/') . '/class/pagos/pagosLineaDiplomado.php?pago_id=' . $p->getId();
        }

        // Si hay varios registros mismo tipo, nos quedamos con el más nuevo (id mayor)
        $actual = $resumen[$parc][$tipo];
        if (!$actual || ($item['id'] > ($actual['id'] ?? 0))) {
            $resumen[$parc][$tipo] = $item;
        }

        if (strtolower($p->getEstado()) === 'pagado') {
            $resumen[$parc]['pagado'] = true;
        }
    }

    $pagadoPorParcialidad = [
        1 => (bool)$resumen[1]['pagado'],
        2 => (bool)$resumen[2]['pagado'],
        3 => (bool)$resumen[3]['pagado'],
    ];

    // ✅ total recibido desde el front (ya lo mandas: amount)
    $totalRecibido = isset($_POST['amount']) ? (float)$_POST['amount'] : 0.0;

    // ✅ montos del front (pueden venir en 0 si aún no se pintó el UI)
    $p1 = isset($_POST['p1']) ? (float)$_POST['p1'] : 0.0;
    $p2 = isset($_POST['p2']) ? (float)$_POST['p2'] : 0.0;
    $p3 = isset($_POST['p3']) ? (float)$_POST['p3'] : 0.0;

    $sumFront = $p1 + $p2 + $p3;

    // ✅ parcialidad usada (por UI o por existencia de pago en BD)
    $parcialidadesUsadas = [
        1 => ($p1 > 0) || (bool)($resumen[1]['ficha'] || $resumen[1]['linea']),
        2 => ($p2 > 0) || (bool)($resumen[2]['ficha'] || $resumen[2]['linea']),
        3 => ($p3 > 0) || (bool)($resumen[3]['ficha'] || $resumen[3]['linea']),
    ];

    // ✅ SUMA: si el front no trae plan (todo 0), usa BD (resumen)
    $sumImportes = 0.0;

    if ($sumFront > 0.0001) {
        // usamos lo capturado en pantalla
        $sumImportes = $sumFront;
    } else {
        // fallback: usamos importes del resumen (BD)
        foreach ([1,2,3] as $p) {
            if (!$parcialidadesUsadas[$p]) continue;

            $ficha = $resumen[$p]['ficha'];
            $linea = $resumen[$p]['linea'];

            if (!$ficha && !$linea) continue;

            // Si hay ambos, preferimos el que esté PAGADO; si ambos pagado, tomamos el mayor importe
            $cand = [];

            if ($ficha) $cand[] = $ficha;
            if ($linea) $cand[] = $linea;

            // orden: primero pagado, luego mayor importe
            usort($cand, function($a, $b){
                $ap = (strtolower($a['estado'] ?? '') === 'pagado') ? 1 : 0;
                $bp = (strtolower($b['estado'] ?? '') === 'pagado') ? 1 : 0;
                if ($ap !== $bp) return $bp <=> $ap;

                $ai = (float)($a['importe'] ?? 0);
                $bi = (float)($b['importe'] ?? 0);
                return $bi <=> $ai;
            });

            $sumImportes += (float)($cand[0]['importe'] ?? 0);
        }
    }

    // ✅ todas pagadas SOLO las usadas
    $alMenosUnaUsada = false;
    $todasPagadasEnUsadas = true;

    foreach ([1,2,3] as $p) {
        if (!$parcialidadesUsadas[$p]) continue;
        $alMenosUnaUsada = true;

        if (empty($pagadoPorParcialidad[$p])) {
            $todasPagadasEnUsadas = false;
            break;
        }
    }

    // ✅ la suma debe cuadrar contra el total (tolerancia 1 centavo)
    $sumaOk = false;
    if ($totalRecibido > 0 && $alMenosUnaUsada) {
        $sumaOk = abs($sumImportes - $totalRecibido) <= 0.01;
    }

    // ✅ pagado_total FINAL (sin exigir 3 parcialidades)
    $pagadoTotal = ($alMenosUnaUsada && $todasPagadasEnUsadas && $sumaOk);

    if ($pagadoTotal) {
        // idempotente: solo cambia si estaba No/NULL
        marcarInscripcionDiplomadoComoPagada($entityManager, $inscripcionId);
    }

    //$pagadoTotal = ($pagadoPorParcialidad[1] && $pagadoPorParcialidad[2] && $pagadoPorParcialidad[3]);

    echo json_encode([
        'ok' => true,
        'inscripcion_id' => $inscripcionId,
        'pagado_total' => $pagadoTotal,
        'pagado_por_parcialidad' => $pagadoPorParcialidad,
        'resumen' => $resumen,
        'total_recibido' => $totalRecibido,
        'sum_importes' => $sumImportes,
        'sum_front' => $sumFront,
        'parcialidades_usadas' => $parcialidadesUsadas,
        'suma_ok' => $sumaOk,
        'todas_pagadas_en_usadas' => $todasPagadasEnUsadas,
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok'=>false,'message'=>'Error al consultar','error'=>$e->getMessage()]);
    exit;
}


function marcarInscripcionDiplomadoComoPagada($entityManager, int $inscripcionId): void
{
    $conn = $entityManager->getConnection();

    $sql = "
        UPDATE inscripciones_diplomados
        SET pagado = 'Si'
        WHERE id_inscripciones_diplomados = :id
          AND (pagado IS NULL OR pagado = 'No')
    ";

    $conn->executeStatement($sql, ['id' => $inscripcionId]);
}