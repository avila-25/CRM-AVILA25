<?php

require_once __DIR__ . '/../../helpers/common.php';
require_once __DIR__ . '/../../../vendor/autoload.php';

use Mpdf\Mpdf;

//Validacion del payload 
if (!isset($_POST['pdf_payload']) || empty($_POST['pdf_payload'])) {
    die('No se recibieron datos para generar el PDF.');
}

$payload = json_decode($_POST['pdf_payload'], true);

if (!is_array($payload)) {
    die('El payload recibido no es válido.');
}

function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$logoPath        = $assetsPath . 'images/logo_DGTIC_color.png';
$folio           = $payload['folio']            ?? '';
$diplomado       = $payload['nombre_diplomado'] ?? '';
$programa        = $payload['programa']         ?? '';
$instructores    = $payload['instructores']     ?? 'Sin instructores';
$horario         = $payload['horario']          ?? '';
$periodo         = $payload['periodo']          ?? '';
$duracion        = $payload['duracion']         ?? '';
$cupoMaximo      = $payload['cupo_maximo']      ?? '';
$sede            = $payload['sede']             ?? '';
$modulos         = $payload['modulos']          ?? [];
$instructorHtml  = nl2br(e($instructores));

setlocale(LC_TIME, 'es_MX.UTF-8');
date_default_timezone_set('America/Mexico_City');
$fechaImpresion = date('d/m/Y h:i a');

$html = <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 10pt; }
        .encabezado { text-align: center; margin-bottom: 10px; }
        .logo-dgtic { width: 160px; margin-bottom: 5px; }
        .encabezado .linea1 { font-size: 9pt; font-weight: bold; }
        .encabezado .linea2 { font-size: 9pt; }
        .encabezado .linea3 { font-size: 10pt; font-weight: bold; margin-top: 2px; }
        .titulo-lista { margin-top: 6px; font-size: 11pt; font-weight: bold; text-decoration: underline; }
        .tabla-datos { width: 100%; border-collapse: collapse; font-size: 9pt; margin-top: 5px; }
        .tabla-datos td { padding: 2px 4px; vertical-align: top; }
        .tabla-datos .label { font-weight: bold; width: 80px; }
        .titulo-modulo { margin-top: 16px; margin-bottom: 4px; font-size: 10pt; font-weight: bold; }
        .tabla-calificaciones { width: 100%; border-collapse: collapse; margin-top: 4px; font-size: 9pt; }
        .tabla-calificaciones th,
        .tabla-calificaciones td { border: 1px solid #000; padding: 3px 4px; }
        .tabla-calificaciones th { text-align: center; font-weight: bold; background-color: #f0f0f0; }
        .tabla-calificaciones td.num { text-align: center; width: 25px; }
        .tabla-calificaciones td.calif { text-align: center; width: 45px; }
        .footer { margin-top: 10px; font-size: 8pt; }
        .footer .fecha-impresion { text-align: right; }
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
        <td colspan="3">{$diplomado}</td>
        <td class="label">FOLIO:</td>
        <td>{$folio}</td>
    </tr>
    <tr>
        <td class="label">PROGRAMA:</td>
        <td colspan="5">{$programa}</td>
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
        <td>{$duracion}</td>
        <td class="label">CUPO MAX.:</td>
        <td>{$cupoMaximo}</td>
    </tr>
</table>

HTML;

// Módulos y calificaciones
foreach ($modulos as $mod) {
    $numMod      = e($mod['modulo'] ?? '');
    $nombreMod   = e($mod['nombre_modulo'] ?? '');
    $calificaciones = $mod['calificaciones'] ?? [];

    $html .= '<div class="titulo-modulo">Módulo ' . $numMod . ' — ' . $nombreMod . '</div>';
    $html .= '<table class="tabla-calificaciones">';
    $html .= '<thead><tr><th>No.</th><th>Nombre</th><th>CALIF.</th></tr></thead>';
    $html .= '<tbody>';

    $contador = 1;
    foreach ($calificaciones as $alumno) {
        $html .= '<tr>';
        $html .= '<td class="num">' . $contador . '</td>';
        $html .= '<td>' . e($alumno['nombre']) . '</td>';
        $html .= '<td class="calif">' . e($alumno['calificacion']) . '</td>';
        $html .= '</tr>';
        $contador++;
    }

    if(empty($calificaciones)){
        $html .= '<tr><td colspan="3" style="text-align:center;">Sin alumnos.</td></tr>';
    }

    $html .= '</tbody></table>';
}

$html .= '
<div class="footer">
    <div class="fecha-impresion">Fecha de impresión: ' . e($fechaImpresion) . '</div>
</div>
</body>
</html>
';

$mpdf = new Mpdf([
    'mode'          => 'utf-8',
    'format'        => 'Letter',
    'margin_top'    => 10,
    'margin_bottom' => 10,
    'margin_left'   => 10,
    'margin_right'  => 10,
]);

$mpdf->SetTitle('Lista de calificaciones completa - ' . $diplomado);
$mpdf->WriteHTML($html);
$mpdf->Output(
    'lista_calificaciones_diplomado_completo_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', (string)$folio) . '.pdf',
    'I'
);
exit;
?>