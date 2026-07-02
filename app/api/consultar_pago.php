<?php

use App\Entity\Payment;
use App\Repository\PaymentRepository;
use App\Service\PagolineaClient;
use App\Service\PaymentService;

require __DIR__ . '/../../class/helpers/debug_log.php'; // ajusta ruta
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../bootstrap.php'; // crea $entityManager

header('Content-Type: application/json; charset=utf-8');

// log_info('Consultar pago - inicio');

// Solo GET (puedes permitir POST si lo deseas)
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (!in_array($method, ['GET', 'POST'], true)) {
    http_response_code(405);
    echo json_encode([
        'ok'      => false,
        'message' => 'Método no permitido',
        'errors'  => ['Usa GET o POST.'],
    ]);
    exit;
}

/**
 * Permite:
 * - GET:  consultar_pago.php?pago_id=123
 * - POST: pago_id=123
 */
$pagoId = null;

if ($method === 'GET') {
    $inscripcionId = filter_input(INPUT_GET, 'pago_id', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]);
} else {
    $inscripcionId = filter_input(INPUT_POST, 'pago_id', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]);
}

// Validar inscripcion_id
$inscripcionId = filter_input(INPUT_POST, 'inscripcion_id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]);

if (!$inscripcionId) {
    http_response_code(422);
    echo json_encode([
        'ok'      => false,
        'message' => 'Errores de validación',
        'errors'  => ['inscripcion_id es obligatorio y debe ser un entero mayor a 0.'],
    ]);
    exit;
}

try {
    /** @var PaymentRepository $paymentRepo */
    $paymentRepo = $entityManager->getRepository(App\Entity\Payment::class);

    /** @var Payment[] $payments */
    $payments = $paymentRepo->findByInscripcionId((int)$inscripcionId);

    if (!$payments) {
        http_response_code(404);
        echo json_encode([
            'ok'      => false,
            'message' => 'No hay pagos para esta inscripción',
            'errors'  => ["No se encontraron pagos para inscripcion_id: {$inscripcionId}"],
        ]);
        exit;
    }

    // Armar servicio
    $pagolineaClient = new PagolineaClient($_ENV['PAGOLINEA_URL']);
    $paymentService  = new PaymentService($pagolineaClient, $paymentRepo, $entityManager);

    // 1) Si ya hay alguno pagado, no consultamos WS
    $hayPagado = false;
    foreach ($payments as $p) {
        if (strtolower($p->getEstado()) === 'pagado') {
            $hayPagado = true;
            break;
        }
    }

    $detallePorPago = [];

    // 2) Si no hay pagado, consultamos WS para los que estén "pendiente/nuevo"
    if (!$hayPagado) {
        foreach ($payments as $p) {
            $estado = strtolower($p->getEstado());
            if (in_array($estado, ['nuevo', 'pendiente'], true)) {
                //log_info("Consultar WS pago_id={$p->getId()} tipo={$p->getTipo()} estado={$p->getEstado()}");
                $detallePorPago[$p->getId()] = $paymentService->consultarYActualizarEstado($p);
            }
        }
        // Si tu service NO hace flush internamente, descomenta:
        // $entityManager->flush();
    }

    // 3) Recalcular resumen final
    $resumen = [
        'ficha' => null,
        'linea' => null,
    ];

    $pagadoGlobal = false;
    $estadoGlobal = 'sin_pago';

    foreach ($payments as $p) {
        $item = [
            'pagoId'      => $p->getId(),
            'tipo'        => $p->getTipo(),
            'estado'      => $p->getEstado(),
            'importe'     => $p->getImporte(),
            'moneda'      => $p->getMoneda(),
            'referencia'  => $p->getReferencia(),
            'gateway'     => $p->getGateway(),
            'post_url'    => $p->getPostUrl(),
            'pdf_url_abs' => $p->getPdfUrlAbs(),
        ];

        $tipo = strtolower($p->getTipo());
        if ($tipo === 'ficha' || $tipo === 'linea') {
            $item['url_pago'] = $tipo === 'linea'
                ? rtrim($_ENV['BASE_URL'], '/') . '/class/pagos/pagosLinea.php?pago_id=' . $p->getId()
                : null;
            $resumen[$tipo] = $item;
        }

        if (strtolower($p->getEstado()) === 'pagado') {
            $pagadoGlobal = true;
        }
    }

    if ($pagadoGlobal) {
        $estadoGlobal = 'pagado';
    } else {
        // Si existe alguno pendiente => global pendiente, si no, deja el primero como referencia
        $tienePendiente = false;
        foreach ($payments as $p) {
            if (in_array(strtolower($p->getEstado()), ['nuevo', 'pendiente'], true)) {
                $tienePendiente = true;
                break;
            }
        }
        $estadoGlobal = $tienePendiente ? 'pendiente' : ($payments[0]->getEstado() ?? 'desconocido');
    }

    echo json_encode([
        'ok'            => true,
        'message'       => 'Consulta OK',
        'inscripcionId' => (int)$inscripcionId,
        'pagado'        => $pagadoGlobal,
        'estado'        => $estadoGlobal,
        'pagos'         => $resumen,           // ficha/linea
        'detalle_ws'    => $detallePorPago,    // detalle por pago_id consultado (si aplica)
    ]);
    exit;

} catch (Throwable $e) {
    //log_info('Consultar pago por inscripción - EXCEPTION: ' . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'ok'      => false,
        'message' => 'Error al consultar pagos por inscripción',
        'error'   => $e->getMessage(),
    ]);
    exit;
}