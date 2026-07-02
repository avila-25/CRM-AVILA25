<?php

use App\Entity\Payment;
use App\Repository\PaymentRepository;

require __DIR__ . '/../bootstrap_doctrine.php';

// Leer pago_id de la URL
$pagoId = isset($_GET['pago_id']) ? (int)$_GET['pago_id'] : 0;

if ($pagoId <= 0) {
    http_response_code(400);
    echo "pago_id inválido";
    exit;
}

/** @var PaymentRepository $paymentRepo */
$paymentRepo = $entityManager->getRepository(Payment::class);

/** @var Payment|null $payment */
$payment = $paymentRepo->find($pagoId);

if (!$payment) {
    http_response_code(404);
    echo "Pago no encontrado";
    exit;
}

if ($payment->getTipo() !== 'linea') {
    http_response_code(400);
    echo "El pago indicado no es de tipo línea.";
    exit;
}

// Obtener la respuesta del WS (de la primera vez que llamaste modo=linea)
$response = $payment->getWsResponse();
$formHtml = $response['form_html'] ?? null;

if (!$formHtml) {
    http_response_code(500);
    echo "No se encontró el formulario de pago (form_html) en la respuesta.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Redirigiendo al portal de pagos...</title>
</head>
<body>
    <h1>Redirigiendo al portal de pagos...</h1>
    <p>Por favor espera, en unos segundos serás enviado al banco para completar tu pago.</p>

    <?php
        // Imprimimos el formulario tal cual vino del WS
        echo $formHtml;
    ?>

    <script>
        // Enviamos el formulario automáticamente
        document.getElementById('bankForm').submit();
    </script>
</body>
</html>
