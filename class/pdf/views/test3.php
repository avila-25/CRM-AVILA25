<?php
require_once __DIR__ . '/../../helpers/common.php';

use Mpdf\Mpdf;
// =========================
// 1. Paths / logo
// =========================
// $assetsPath = __DIR__ . '/assets/'; // ajusta a tu ruta real
$logoPath   = $assetsPath . 'images/logo_DGTIC_color.png';

// =========================
// 2. Datos del encabezado
// =========================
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
// 3. Definimos columnas intermedias
//    (puedes cambiar nombres/cantidad)
// =========================
$columnasParciales = [
    'Mód. 1',
    'Mód. 2',
    'Mód. 3',
    'Mód. 4',
];

// =========================
// 4. Lista de alumnos
//    - 'parciales' => arreglo con las calificaciones por módulo / examen
//    - 'global'    => calificación final
//    Si quieres que haya recuadros vacíos para llenarlos a mano,
//    simplemente deja algunos elementos de 'parciales' como ''.
// =========================
$alumnos = [
    [
        'nombre'    => 'Corona Pérez Andrés',
        'parciales' => [9.8, 10, 10, 9.9],
        'global'    => 9.9,
        'ext'       => '',
    ],
    [
        'nombre'    => 'Hermida Salas Antonio',
        'parciales' => [10, 10, 10, 10],
        'global'    => 10,
        'ext'       => '',
    ],
    [
        'nombre'    => 'Hipólito Carranza Magdalena Mariana',
        'parciales' => [9.5, 9.8, 9.9, ''], // último vacío para llenarlo a mano
        'global'    => 9.8,
        'ext'       => '',
    ],
    [
        'nombre'    => 'Meléndez Segura Ana Fabiola',
        'parciales' => [9.8, 9.8, 9.9, 9.8],
        'global'    => 9.8,
        'ext'       => '',
    ],
];

// =========================
// 5. Armamos el HTML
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
            width: 80px;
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
        .tabla-calificaciones td.parcial {
            text-align: center;
            width: 35px; /* recuadritos */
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

HTML;

// =========================
// 6. Tabla de calificaciones con columnas intermedias
// =========================
$html .= '<table class="tabla-calificaciones"><thead><tr>';
$html .= '<th>No.</th>';
$html .= '<th>Nombre</th>';

// encabezados de módulos / exámenes
foreach ($columnasParciales as $col) {
    $html .= '<th>' . htmlspecialchars($col, ENT_QUOTES, 'UTF-8') . '</th>';
}

$html .= '<th>CALIF. GLOBAL</th>';
$html .= '<th>Ext.</th>';
$html .= '</tr></thead><tbody>';

// filas de alumnos
$contador = 1;
foreach ($alumnos as $alumno) {
    $html .= '<tr>';
    $html .= '<td class="num">' . $contador . '</td>';
    $html .= '<td>' . htmlspecialchars($alumno['nombre'], ENT_QUOTES, 'UTF-8') . '</td>';

    // recuadros de parciales
    foreach ($columnasParciales as $index => $col) {
        $valor = $alumno['parciales'][$index] ?? '';
        $html .= '<td class="parcial">' . htmlspecialchars($valor, ENT_QUOTES, 'UTF-8') . '</td>';
    }

    // global (si no viene, cae en '' para escribir a mano)
    $global = $alumno['global'] ?? ($alumno['calificacion'] ?? '');
    $html .= '<td class="calif">' . htmlspecialchars($global, ENT_QUOTES, 'UTF-8') . '</td>';

    // extensión
    $ext = $alumno['ext'] ?? '';
    $html .= '<td class="ext">' . htmlspecialchars($ext, ENT_QUOTES, 'UTF-8') . '</td>';

    $html .= '</tr>';
    $contador++;
}

$html .= '</tbody></table>';

// footer
$html .= <<<HTML
<div class="footer">
    <div class="fecha-impresion">Fecha de impresión: {$fechaImpresion}</div>
</div>

</body>
</html>
HTML;

// =========================
// 7. Generar el PDF
// =========================
$mpdf = new Mpdf([
    'mode' => 'utf-8',
    'format' => 'Letter',  // o 'A4'
    'margin_top' => 10,
    'margin_bottom' => 10,
    'margin_left' => 10,
    'margin_right' => 10,
]);

$mpdf->SetTitle('Lista de calificaciones - ' . $curso);
$mpdf->WriteHTML($html);
$mpdf->Output('lista_calificaciones.pdf', 'I'); // I = mostrar en navegador