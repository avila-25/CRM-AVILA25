<?php

use App\Entity\DiplomadoPayment;
use App\Repository\DiplomadoPaymentRepository;

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../bootstrap.php';       // Bootstrap que crea $entityManager */

// 1) Leer pago_id de la URL
$pagoId = isset($_GET['pago_id']) ? (int)$_GET['pago_id'] : 0;

if ($pagoId <= 0) {
    http_response_code(400);
    echo "pago_id inválido.";
    exit;
}

/** @var DiplomadoPaymentRepository $paymentRepo */
$paymentRepo = $entityManager->getRepository(DiplomadoPayment::class);

echo json_encode($pagoId);
/** @var DiplomadoPaymentRepository|null $payment */
$payment = $paymentRepo->find($pagoId);

/* var_dump([
  'id' => $payment->getId(),
  'tipo' => $payment->getTipo(),
  'estado' => $payment->getEstado(),
  'ordenLocal' => $payment->getOrdenLocal(),
  'wsResponse' => $payment->getWsResponse(),
]);
exit; */

// 2) Validar tipo de pago
if ($payment->getTipo() !== 'linea') {
    http_response_code(400);
    echo "El pago indicado no es de tipo 'línea'.";
    exit;
}

// 3) Validar que NO esté pagado
$estado = strtolower($payment->getEstado());
if (in_array($estado, ['pagado', 'liquidado', 'aprobado'], true)) {
    // Aquí puedes mostrar una página más bonita informando que ya está pagado
    http_response_code(200);
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Pago ya realizado</title>
    </head>
    <body>
        <h1>Este pago ya fue registrado como pagado.</h1>
        <p>No es necesario que vuelvas a realizar el pago.</p>
    </body>
    </html>
    <?php
    exit;
}

// 4) Obtener el form_html de la PRIMERA respuesta del WS (modo=linea)
$response = $payment->getWsResponse();
/* var_dump([
    'wsResponse' => $response,
]);
exit; */
$formHtml = $response['form_html'] ?? null;
//echo json_encode($response);

/* if (!$formHtml) {
    // Si alguna vez usas 'consulta' y sobreescribes ws_response_json,
    // aquí podrías ya no tener el form_html. En ese caso habría que
    // guardarlo en un campo aparte al momento de crear el pago.
    http_response_code(500);
    echo "No se encontró el formulario de pago (form_html) en la respuesta guardada.";
    exit;
} */
if (!$formHtml) {
    http_response_code(500);
    echo "No se encontró el formulario de pago (form_html) en la respuesta guardada.<br><br>";
    echo "<pre>" . htmlspecialchars(json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8') . "</pre>";
    exit;
}

// 5) Mostrar una página que inserta el formulario y lo auto-envía
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Redirigiendo al portal de pagos...</title>
</head>
<body>
    <h1>Redirigiendo al portal de pagos...</h1>
    <p>Por favor espera, en unos segundos serás enviado al portal para completar tu pago.</p>

    <?php
        // IMPORTANTE: imprimimos el formulario tal cual vino del WS:
        echo $formHtml;
    ?>

    <script>
        // Intentar enviar el formulario automáticamente
        (function () {
            var form = document.getElementById('bankForm');
            if (form) {
                form.submit();
            } else {
                console.error('No se encontró el formulario bankForm.');
            }
        })();
    </script>

    <noscript>
        <p>
            Tu navegador tiene JavaScript desactivado.  
            Por favor haz clic en el siguiente botón para ir al portal de pagos:
        </p>
        <button onclick="document.getElementById('bankForm').submit();">
            Ir a pagar
        </button>
    </noscript>
</body>
</html>
