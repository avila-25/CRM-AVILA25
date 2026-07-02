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


// =========================
// 1. Paths / logo
// =========================
$logoPath   = $assetsPath . 'images/logounamnew.jpeg';

// Datos de creacion del pdf 

/* -> Variable importante */$curso       = 'Administración de proyectos con PROJECT';
/* -> Variable importante */$programa    = 'Actualización en TIC';
/* -> Variable importante */$instructor  = 'Lic. Malinalxóchitl Arias Vera';

/* VARIABLES COMENTADAS, NO SE USAN EN LA CREACION DEL PDF  
$folio       = '171324';
$horario     = '18:00 - 20:00 L - V';
$periodo     = '10 al 21 de febrero del 2025';
$duracion    = '20 hrs.';
$cupoMaximo  = '6';
$grupo       = '101107 - 02';
$sede        = 'CU';
$aula        = 'CU'; */

//$fechaImpresion = '26/feb./2025 9:52 a.m.'; // o date('d/m/Y H:i')
//Quiero la fecha y hora de mexico cdmx
setlocale(LC_TIME, 'es_MX.UTF-8');
date_default_timezone_set('America/Mexico_City');
$fechaImpresion = date('d/m/Y h:i a'); // fecha actual, formato 26/feb./2025 9:52 a.m.

$columnasParciales = [
    'Instructor', 'Categoría', 'Sede', 'Nombre del curso', 'Tipo curso', 'Porcentaje', 'Horas', 'Periodo', 'Programa', 'Horario', 'Honorarios', 'Observaciones'
];

// =========================
// 3. Definimos columnas intermedias (hasta 20 módulos)
//    Si quieres menos, solo cambia el límite del for.
// =========================
/* $columnasParciales = [];
for ($i = 1; $i <= 20; $i++) {           // <- AQUÍ definimos hasta 20 módulos
    $columnasParciales[] = "Mód. $i";
} */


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
            font-size: 8pt;            /* un poco más pequeño para que quepan más columnas */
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
    <div class="linea2">{$sedeDinamica}</div> <!-- Sede dinamica, si es de todas pintara TODAS LAS SEDES-->
    <div class="linea3">UNIVERSIDAD NACIONAL AUTÓNOMA DE MÉXICO</div>
    <div class="titulo-lista">CONTRATO CONSEJO</div>
    <div class="linea3">{$consejoNombre}</div>
</div>
<!-- Tabla inservible, borrar 
<table class="tabla-datos">
    <!-- <tr>
        <td class="label">CURSO:</td>
        <td colspan="3">{$curso}</td>
        <td class="label">FOLIO:</td>
        <td>{$folio}</td>
    </tr> -->
    <!-- <tr>
        <td class="label">PROGRAMA:</td>
        <td colspan="3">{$programa}</td> -->
        <!-- <td class="label">GRUPO:</td>
        <td>{$grupo}</td> -->
    <!-- </tr> -->
    <!-- <tr>
        <td class="label">INSTRUCTOR:</td>
        <td colspan="5">{$instructor}</td>
    </tr> -->
    <!-- <tr>
        <td class="label">HORARIO:</td>
        <td>{$horario}</td>
        <td class="label">PERIODO:</td>
        <td>{$periodo}</td>
        <td class="label">SEDE:</td>
        <td>{$sede}</td>
    </tr> -->
    <!-- <tr>
        <td class="label">DURACIÓN:</td>
        <td>{$duracion}</td>
        <td class="label">CUPO MAX.:</td>
        <td>{$cupoMaximo}</td>
        <td class="label">AULA:</td>
        <td>{$aula}</td>
    </tr> 
</table> -->

HTML;

// =========================
// 6. Tabla de calificaciones con hasta 20 columnas de módulo
// =========================
$html .= '<table class="tabla-calificaciones"><thead><tr>';
/* $html .= '<th>No.</th>';
$html .= '<th>Nombre</th>'; */

// encabezados de módulos / exámenes
foreach ($columnasParciales as $col) {
    $html .= '<th>' . htmlspecialchars($col, ENT_QUOTES, 'UTF-8') . '</th>';
}

/* $html .= '<th>CALIF. GLOBAL</th>';
$html .= '<th>Ext.</th>'; */
$html .= '</tr></thead><tbody>';

// filas de expertos
$contador = 1;
foreach ($expertos as $experto) {
    $folio = $experto['folio_grupo'] ?? '-';
    $clave = $experto['clave'] ?? '-';
    $numeroContrato = $experto['numero_contrato'] ?? '-';
    $informacion = "Folio: $folio | Clave: $clave | Contrato: $numeroContrato";
    $observaciones = $experto['observaciones'] ?? '';
    $honorarios = $experto['honorarios'] ?? '';
    $honorarios = is_numeric($honorarios)
        ? 'Honorarios: $' . number_format(round((float) $honorarios, 0, PHP_ROUND_HALF_UP), 2, '.', ',') . ' MXN'
        : $honorarios;
    $honorarios = $honorarios . ($experto['aditional_text_honorarios'] ?? '');
    $html .= '<tr>';
    /* $html .= '<td class="num">' . $contador . '</td>'; */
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
    

    // recuadros de parciales (hasta 20)
    /* foreach ($columnasParciales as $index => $col) {
        $valor = $experto['parciales'][$index] ?? ''; // si no hay valor, queda recuadro vacío
        $html .= '<td class="parcial">' . htmlspecialchars($valor, ENT_QUOTES, 'UTF-8') . '</td>';
    } */

    /* // global (si no viene, queda blanco)
    $global = $experto['global'] ?? ($experto['calificacion'] ?? '');
    $html .= '<td class="calif">' . htmlspecialchars($global, ENT_QUOTES, 'UTF-8') . '</td>';

    // extensión
    $ext = $experto['ext'] ?? '';
    $html .= '<td class="ext">' . htmlspecialchars($ext, ENT_QUOTES, 'UTF-8') . '</td>'; */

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
// 7. Generar el PDF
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

$mpdf->SetTitle('ContratoConsejo - ' . $curso);
$mpdf->WriteHTML($html);
$mpdf->Output('contrato_consejo.pdf', 'I'); // I = mostrar en navegador