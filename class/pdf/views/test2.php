<?php
require_once __DIR__ . '/../../helpers/common.php';

use Mpdf\Mpdf;

// =========================
// Datos del encabezado
// =========================
$logoPath   = $assetsPath . 'images/logo_DGTIC_color.png';
$folio       = '171324';
$curso       = 'Administración de proyectos con PROJECT';
$programa    = 'Actualización en TIC';
$instructor  = 'Lic. Malinalxóchitl Arias Vera';
$horario     = '18:00 - 20:00 L - V';
$periodo     = '10 al 21 de febrero del 2025';
$duracion    = '20 hrs.';
$cupoMaximo  = '6';
$grupo       = '101107 - 02';
$sede        = 'CU';
$aula        = 'CU';
$fechaImpresion = '26/feb./2025 9:52 a.m.'; // o date('d/m/Y H:i')

// =========================
// Lista de alumnos
// =========================
$alumnos = [
    ['nombre' => 'Corona Pérez Andrés',                     'calificacion' => 9.9, 'ext' => ''],
    ['nombre' => 'Hermida Salas Antonio',                   'calificacion' => 10,  'ext' => ''],
    ['nombre' => 'Hipólito Carranza Magdalena Mariana',     'calificacion' => 9.8, 'ext' => ''],
    ['nombre' => 'Meléndez Segura Ana Fabiola',             'calificacion' => 9.8, 'ext' => ''],
    ['nombre' => 'Núñez Reyes Álvaro Adrián',               'calificacion' => 9.6, 'ext' => ''],
    ['nombre' => 'Román Mendoza Belén Telmaceli',           'calificacion' => 9.8, 'ext' => ''],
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
        }
        .tabla-datos .label {
            font-weight: bold;
            width: 70px;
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
    <div class="linea2">DGTIC-CU</div>
    <div class="linea3">UNIVERSIDAD NACIONAL AUTÓNOMA DE MÉXICO</div>
    <div class="titulo-lista">LISTA CON CALIFICACIONES</div>
</div>

<table class="tabla-datos">
    <tr>
        <td class="label">CURSO:</td>
        <td colspan="3">{$curso}</td>
        <td class="label">FOLIO:</td>
        <td>{$folio}</td>
    </tr>
    <tr>
        <td class="label">PROGRAMA:</td>
        <td colspan="3">{$programa}</td>
        <td class="label">GRUPO:</td>
        <td>{$grupo}</td>
    </tr>
    <tr>
        <td class="label">INSTRUCTOR:</td>
        <td colspan="5">{$instructor}</td>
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
        <td class="label">AULA:</td>
        <td>{$aula}</td>
    </tr>
</table>

<table class="tabla-calificaciones">
    <thead>
        <tr>
            <th>No.</th>
            <th>Nombre</th>
            <th>CALIF.</th>
            <th>Ext.</th>
        </tr>
    </thead>
    <tbody>
HTML;

// Agregamos las filas de los alumnos
$contador = 1;
foreach ($alumnos as $alumno) {
    $html .= '
        <tr>
            <td class="num">' . $contador . '</td>
            <td>' . htmlspecialchars($alumno['nombre']) . '</td>
            <td class="calif">' . htmlspecialchars($alumno['calificacion']) . '</td>
            <td class="ext">' . htmlspecialchars($alumno['ext']) . '</td>
        </tr>
    ';
    $contador++;
}

$html .= '
    </tbody>
</table>

<div class="footer">
    <div class="fecha-impresion">Fecha de impresión: ' . htmlspecialchars($fechaImpresion) . '</div>
</div>

</body>
</html>
';
// =========================
// =========================
// Generar el PDF
// =========================
$mpdf = new Mpdf([
    'mode' => 'utf-8',
    'format' => 'Letter',  // o 'A4', según uses
    'margin_top' => 10,
    'margin_bottom' => 10,
    'margin_left' => 10,
    'margin_right' => 10,
]);

$mpdf->SetTitle('Lista de calificaciones - ' . $curso);
$mpdf->WriteHTML($html);
$mpdf->Output('lista_calificaciones.pdf', 'I'); // I = ver en navegador, D = forzar descarga
?>