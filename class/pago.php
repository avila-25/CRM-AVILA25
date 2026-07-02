<?php
/**
 * Script de pruebas para el WebService unificado:
 *  - modo=ficha     → genera ficha y devuelve URL del PDF
 *  - modo=linea     → inicia pago en línea y devuelve el form
 *  - modo=consulta  → verifica estado de ficha u orden
 *
 * URL del WS: https://kinich.tic.unam.mx/pagolinea/ws_pago.php
 */

$url  = 'https://kinich.tic.unam.mx/pagolinea/ws_pago.php';

// ===========================================================
// Cambia el modo de prueba: 'ficha', 'linea', 'consulta_referencia' o 'consulta_linea'
// ===========================================================
$modo = 'consulta';

// ===================== DATOS DE PRUEBA =====================

// --- Generar ficha ---
$fichaData = [
    'modo'      => 'ficha',
    'ag_id'     => 1,
    'sede'      => 1,
    'importe'   => 9.00,
    'concepto'  => 'CURSITO DE ALGO',
    'tipo_pago' => 'NI'
];

// --- Pago en línea ---
$lineaData = [
    'modo'     => 'linea',
    'ag_id'    => 1,
    'importe'  => 3.00,
    'nombre'   => 'Rutilio Pérez',
    'email'    => 'rutilio@correo.com',
    'telefono' => '5556228722'
];

// --- Consulta (por referencia de ficha ---
$consultaData = [
    'modo' => 'consulta',
    //'referencia' => '5220125000992XN60246'  //PAGADA
    'id' => 99733
];

// ===========================================================
// Selección de payload según el modo
// ===========================================================
switch ($modo) {
    case 'ficha':    $data = $fichaData; break;
    case 'linea':    $data = $lineaData; break;
    case 'consulta': $data = $consultaData; break;
    default: die('Modo no válido.');
}

// ===========================================================
// Llamada al WS
// ===========================================================
$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => json_encode($data),
    CURLOPT_TIMEOUT        => 30,
]);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$err      = curl_error($ch);
curl_close($ch);

// ===========================================================
// Render según respuesta
// ===========================================================
header('Content-Type: text/html; charset=utf-8');
echo "<small>HTTP: {$httpCode}</small><br>";

if ($response === false) {
    echo "<h3>Error cURL:</h3><pre>" . htmlspecialchars($err) . "</pre>";
    exit;
}

$result = json_decode($response, true);

// ===========================================================
// CONSULTA
// ===========================================================
if ($modo === 'consulta') {
    if (!is_array($result)) {
        echo "<h3>Respuesta no es JSON</h3><pre>" . htmlspecialchars($response) . "</pre>";
        exit;
    }
    if (!($result['ok'] ?? false)) {
        echo "<h3>Error en consulta</h3><pre>" .
             htmlspecialchars($result['mensaje'] ?? $result['error'] ?? 'Error desconocido') .
             "</pre>";
        echo "<pre>" . htmlspecialchars($response) . "</pre>";
        exit;
    }

    echo "<h2>Resultado de consulta</h2>";
    echo "<ul>";
    echo "<li><strong>Tipo:</strong> " . htmlspecialchars($result['tipo'] ?? '-') . "</li>";
    echo "<li><strong>Estado:</strong> " . htmlspecialchars($result['estado'] ?? '-') . "</li>";
    echo "<li><strong>Importe:</strong> " . htmlspecialchars($result['importe'] ?? '-') . "</li>";

    if (($result['tipo'] ?? '') === 'ficha') {
        echo "<li><strong>Referencia:</strong> " . htmlspecialchars($result['referencia'] ?? '-') . "</li>";
    } else {
        echo "<li><strong>Orden ID:</strong> " . htmlspecialchars($result['ordenId'] ?? '-') . "</li>";
        echo "<li><strong>AG ID:</strong> " . htmlspecialchars($result['ag_id'] ?? '-') . "</li>";
    }

    if (!empty($result['fuentes']) && is_array($result['fuentes'])) {
        echo "<li><strong>Fuentes de verificación:</strong> "
            . htmlspecialchars(implode(', ', $result['fuentes'])) . "</li>";
    }

    echo "</ul>";

    // 🔍 Si quieres ver la respuesta completa en JSON:
    echo "<details><summary>Ver JSON completo</summary><pre>" .
         htmlspecialchars(json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) .
         "</pre></details>";

    exit;
}

// ===========================================================
// FICHA
// ===========================================================
if (($result['tipo'] ?? '') === 'ficha') {
    echo "<h2>Ficha de pago generada</h2>";
    echo "<p><strong>Referencia:</strong> " . htmlspecialchars($result['referencia']) . "</p>";

    $pdfUrl = $result['pdf_url_abs'] ?? $result['pdf_url'] ?? '';
    if ($pdfUrl) {
        echo "<p><a href='" . htmlspecialchars($pdfUrl) . "' target='_blank'>📄 Descargar ficha en PDF</a></p>";
    } else {
        echo "<p><em>No llegó URL de PDF.</em></p>";
    }

    exit;
}

// ===========================================================
// PAGO EN LÍNEA
// ===========================================================
if (($result['tipo'] ?? '') === 'linea') {
    echo "<h2>Pago en línea</h2>";
    echo "<p><strong>Su pago ha sido generado con éxito.</strong><br>
          Haga clic en el botón para ir al portal de pagos y completar el pago.</p>";

    $form = $result['form_html'] ?? '';
    echo $form;

    if (($result['send'] ?? '') === 'manual') {
        echo <<<HTML
        <button
            style="padding:10px 16px; border-radius:8px; border:0;
                   background:#0d6efd; color:white; font-weight:600; cursor:pointer"
            onclick="document.getElementById('bankForm').submit()"
        >Ir a BBVA y pagar</button>
        HTML;
    }

    echo "<details><summary>Ver JSON completo</summary><pre>" .
         htmlspecialchars(json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) .
         "</pre></details>";

    exit;
}

// ===========================================================
// Error o respuesta desconocida
// ===========================================================
echo "<h3>Error o tipo desconocido</h3>";
echo "<pre>" . htmlspecialchars($response) . "</pre>";
