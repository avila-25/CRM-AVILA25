<?php
require_once __DIR__ . '/../../helpers/common.php';
require_once __DIR__ . '/../../../vendor/autoload.php';

use Mpdf\Mpdf;

// =========================
// Validar payload
// =========================
if (!isset($_POST['pdf_payload']) || empty($_POST['pdf_payload'])) {
    die('No se recibieron datos para generar el PDF.');
}

$payload = json_decode($_POST['pdf_payload'], true);

if (!is_array($payload)) {
    die('El payload recibido no es válido.');
}

// =========================
// Helpers
// =========================
function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// =========================
// Datos del encabezado
// =========================
$logoPath = $assetsPath . 'images/logo_DGTIC_color.png';

$folio           = $payload['folio'] ?? '';
$curso           = $payload['nombre_diplomado'] ?? '';
$programa        = $payload['programa'] ?? '';
$instructor      = $payload['instructores'] ?? '';
$horario         = $payload['horario'] ?? '';
$periodo         = $payload['periodo'] ?? '';
$duracion        = $payload['duracion'] ?? '';
$cupoMaximo      = $payload['cupo_maximo'] ?? '';
$modulo          = $payload['nombre_modulo'] ?? '';
$sede            = $payload['sede'] ?? '';


setlocale(LC_TIME, 'es_MX.UTF-8');
date_default_timezone_set('America/Mexico_City');
$fechaImpresion = date('d/m/Y h:i a'); // fecha actual, formato 26/feb./2025 9:52 a.m.

// =========================
// Lista de alumnos
// =========================
$alumnos = [];

if (isset($payload['calificaciones']) && is_array($payload['calificaciones'])) {
    foreach ($payload['calificaciones'] as $item) {
        $alumnos[] = [
            'nombre'       => $item['nombre'] ?? '',
            'calificacion' => $item['calificacion'] ?? '',
        ];
    }
}

//Procesar los saltos de linea para los instructores 
$instructorHtml = nl2br(e($instructor));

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
        .logo-dgtic {
            width: 160px;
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
            vertical-align: top;
        }
        .tabla-datos .label {
            font-weight: bold;
            width: 80px;
        }

        .tabla-calificaciones {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            font-size: 9pt;
        }
        .tabla-calificaciones th,
        .tabla-calificaciones td {
            border: 1px solid #000;
            padding: 3px 4px;
        }
        .tabla-calificaciones th {
            text-align: center;
            font-weight: bold;
            background-color: #f0f0f0;
        }
        .tabla-calificaciones td.num {
            text-align: center;
            width: 25px;
        }
        .tabla-calificaciones td.calif,
        .tabla-calificaciones td.ext {
            text-align: center;
            width: 45px;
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
    <div class="linea2">{$sede}</div>
    <div class="linea3">UNIVERSIDAD NACIONAL AUTÓNOMA DE MÉXICO</div>
    <div class="titulo-lista">LISTA CON CALIFICACIONES</div>
</div>

<table class="tabla-datos">
    <tr>
        <td class="label">DIPLOMADO:</td>
        <td colspan="3">{$curso}</td>
        <td class="label">FOLIO:</td>
        <td>{$folio}</td>
    </tr>
    <tr>
        <td class="label">PROGRAMA:</td>
        <td colspan="3">{$programa}</td>
        <td class="label">MODULO:</td>
        <td>{$modulo}</td>
    </tr>
    <tr>
        <td class="label">INSTRUCTOR:</td>
        <td colspan="5">{$instructorHtml}</td>
    </tr>
    <tr>
        <td class="label">HORARIO:</td>
        <td>{$horario}</td>
        <td class="label">PERIODO:</td>
        <td>{$periodo}</td>
        <td class="label">SEDE:</td>
        <td>{$sede}</td>
    </tr>
    <tr>
        <td class="label">DURACIÓN:</td>
        <td>{$duracion}(hrs)</td>
        <td class="label">CUPO MAX.:</td>
        <td>{$cupoMaximo}</td>
    </tr>
</table>

<table class="tabla-calificaciones">
    <thead>
        <tr>
            <th>No.</th>
            <th>Nombre</th>
            <th>CALIF.</th>
        </tr>
    </thead>
    <tbody>
HTML;

// =========================
// Agregamos las filas
// =========================
$contador = 1;

foreach ($alumnos as $alumno) {
    $html .= '
        <tr>
            <td class="num">' . $contador . '</td>
            <td>' . e($alumno['nombre']) . '</td>
            <td class="calif">' . e($alumno['calificacion']) . '</td>
        </tr>
    ';
    $contador++;
}

if (empty($alumnos)) {
    $html .= '
        <tr>
            <td colspan="4" style="text-align:center;">No hay alumnos para mostrar.</td>
        </tr>
    ';
}

$html .= '
    </tbody>
</table>

<div class="footer">
    <div class="fecha-impresion">Fecha de impresión: ' . e($fechaImpresion) . '</div>
</div>

</body>
</html>
';

// =========================
// Generar el PDF
// =========================
$mpdf = new Mpdf([
    'mode' => 'utf-8',
    'format' => 'Letter',
    'margin_top' => 10,
    'margin_bottom' => 10,
    'margin_left' => 10,
    'margin_right' => 10,
]);

$mpdf->SetTitle('Lista de calificaciones - ' . $curso);
$mpdf->WriteHTML($html);
$mpdf->Output('lista_calificaciones_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', (string)$folio) . '.pdf', 'I');
exit;

/* Cambios, en el html que arma el pdf
Sede dinamica: 
Antes estaba hardcodeada <div class="linea2">DGTIC-CU</div> ahora accede a la data extraida del json {sede}
*/


?>