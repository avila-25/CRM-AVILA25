<?php
require_once __DIR__ . '/../../helpers/common.php';

use Mpdf\Mpdf;

$payloadJson = $_POST['payload'] ?? '';
$payload = json_decode($payloadJson, true);
if (!is_array($payload)) {
  http_response_code(400);
  echo "Payload inválido";
  exit;
}

$expertos = $payload['expertos'] ?? [];
$consejoNombre = $payload['consejo_nombre'] ?? '';

// Determinar sede dinámica
$sedesUnicas = array_unique(array_column($expertos, 'sede'));
$sedeDinamica = count($sedesUnicas) === 1 ? $sedesUnicas[0] : 'Cobertura Institucional';

// Si es CU, mostrar DGTIC-CU
if (strtoupper($sedeDinamica) === 'CENTRO CU') {
    $sedeDinamica = 'DGTIC-CU';
}

// --------------- FALTA NUMERO DE EMISION -------------------- 
// =========================
// Paths / logo 
// =========================
$logoPath   = $assetsPath . 'images/logounamnew.jpeg';

// FECHA PARA EL FOOTER DEL PDF 
//Quiero la fecha y hora de mexico cdmx
setlocale(LC_TIME, 'es_MX.UTF-8');
date_default_timezone_set('America/Mexico_City');
$fechaImpresion = date('d/m/Y h:i a'); // fecha actual, formato 26/feb./2025 9:52 a.m.

// Definimos las columnas de la tabla 

$columnasParciales = [
    'Instructor', 'Categoría', 'Sede', 'Nombre del curso', 'Tipo curso', 'Porcentaje', 'Horas', 'Periodo', 'Programa', 'Horario', 'Honorarios', 'Observaciones'
];

// =========================
// Armamos el HTML
// =========================
$html = <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: sans-serif;
            font-size: 10pt;
        }
        .encabezado {
            text-align: center;
            margin-bottom: 10px;
        }
        /* Logo al doble de tamaño (antes 80px) */
        .logo-dgtic {
            width: 560px;
            margin-bottom: 5px;
        }
        .encabezado .linea1 {
            font-size: 9pt;
            font-weight: bold;
        }
        .encabezado .linea2 {
            font-size: 9pt;
        }
        .encabezado .linea3 {
            font-size: 10pt;
            font-weight: bold;
            margin-top: 2px;
        }
        .titulo-lista {
            margin-top: 6px;
            font-size: 11pt;
            font-weight: bold;
            text-decoration: underline;
        }

        .tabla-datos {
            width: 100%;
            border-collapse: collapse;
            font-size: 9pt;
            margin-top: 5px;
        }
        .tabla-datos td {
            padding: 2px 4px;
        }
        .tabla-datos .label {
            font-weight: bold;
            width: 70px;
        }

        .tabla-calificaciones {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            font-size: 7pt;            /* un poco más pequeño para que quepan más columnas */
            table-layout: fixed;       /* fuerza que se reparta el ancho */
        }
        .tabla-calificaciones th,
        .tabla-calificaciones td {
            border: 1px solid #000;
            padding: 2px 2px;
        }
        .tabla-calificaciones th {
            text-align: center;
            font-weight: bold;
            background-color: #f0f0f0;
            font-size: 7pt;           /* encabezados más pequeños */
        }
        .tabla-calificaciones td.num {
            text-align: center;
            width: 20px;
        }
        .tabla-calificaciones td.parcial {
            text-align: center;
            width: 20px;              /* recuadritos angostos para hasta 20 módulos */
        }
        .tabla-calificaciones td.calif,
        .tabla-calificaciones td.ext {
            text-align: center;
            width: 35px;
        }

        .footer {
            margin-top: 10px;
            font-size: 8pt;
        }
        .footer .fecha-impresion {
            text-align: right;
        }
    </style>
</head>
<body>

<div class="encabezado">
    <img src="{$logoPath}" class="logo-dgtic">
    <div class="linea1">DIRECCIÓN GENERAL DE CÓMPUTO Y DE TECNOLOGÍAS DE INFORMACIÓN Y COMUNICACIÓN</div>
    <div class="linea2">{$sedeDinamica}</div> <!-- Sede dinamica, si hay muchas sedes, pintara TODAS LAS SEDES-->
    <div class="linea3">UNIVERSIDAD NACIONAL AUTÓNOMA DE MÉXICO</div>
    <div class="titulo-lista">CONTRATO CONSEJO</div>
    <div class="linea3">{$consejoNombre}</div>
</div>

HTML;

// =========================
// Tabla de Consejo
// =========================
$html .= '<table class="tabla-calificaciones"><thead><tr>';
// Encabezados de la tabla
foreach ($columnasParciales as $col) {
    $html .= '<th>' . htmlspecialchars($col, ENT_QUOTES, 'UTF-8') . '</th>';
}
$html .= '</tr></thead><tbody>';

// Filas para cada experto 
$contador = 1;
foreach ($expertos as $experto) {
    $folio = $experto['folio_grupo'] ?? '-';
    $clave = $experto['clave'] ?? '-';
    $numeroContrato = $experto['numero_contrato'] ?? '-';
    $clave_arranque = $experto['clave_arranque'] ?? '-';
    $curp = $experto['curp'] ?? '-';
    $informacion = "Folio: $folio | Clave: $clave | No. Contrato: $numeroContrato| No. Emisión: $clave_arranque | CURP: $curp";
    $observaciones = $experto['observaciones'] ?? '';
    $honorarios = $experto['honorarios'] ?? '';
    $honorarios = is_numeric($honorarios)
        ? 'Honorarios: $' . number_format(round((float) $honorarios, 0, PHP_ROUND_HALF_UP), 2, '.', ',') . ' MXN'
        : $honorarios;
    $honorarios = $honorarios . ($experto['aditional_text_honorarios'] ?? '');
    $html .= '<tr>';
    $html .= '<td>' . htmlspecialchars($experto['instructor'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars($experto['categoria'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars($experto['sede'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars($experto['nombre_curso'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars($experto['tipo_curso'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars($experto['pago_proporcional'], ENT_QUOTES, 'UTF-8') . '%'. '</td>';
    $html .= '<td>' . htmlspecialchars($experto['horas'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars($experto['periodo'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars($experto['programa'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars($experto['horario'], ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '<td>' . htmlspecialchars($honorarios, ENT_QUOTES, 'UTF-8') . '</td>';
    //Una columna, para observaciones y la informacion extra, llamada Observaciones
    $html .= '<td style="white-space: pre-wrap;">' . htmlspecialchars($informacion, ENT_QUOTES, 'UTF-8') . '<br><strong>Observaciones:</strong><br>' . htmlspecialchars($observaciones, ENT_QUOTES, 'UTF-8') . '</td>';
    $html .= '</tr>';
    $contador++;
}

$html .= '</tbody></table>';

$html .= <<<HTML
<div class="footer">
    <div class="fecha-impresion">Fecha de impresión: {$fechaImpresion}</div>
</div>

</body>
</html>
HTML;

// =========================
// Generar el PDF
// =========================
$mpdf = new Mpdf([
    'mode' => 'utf-8',
    //'format' => 'Letter',  // o 'A4'
    'format' => 'A4-L',
    'margin_top' => 10,
    'margin_bottom' => 10,
    'margin_left' => 10,
    'margin_right' => 10,
]);

$mpdf->SetTitle('ContratoConsejo - ' . $consejoNombre);
$mpdf->WriteHTML($html);
$mpdf->Output('contrato_consejo.pdf', 'I'); // I = mostrar en navegador