<?php
//require_once __DIR__ . '/../../../vendor/autoload.php';  // Autoload de Composer
require_once __DIR__ . '/../../helpers/common.php';  // Ajusta la ruta según tu estructura de carpetas

use Mpdf\Mpdf;

// =========================
// 1. Datos de ejemplo
// =========================
$empresaNombre = 'Mi Empresa S.A. de C.V.';
$reporteTitulo = 'Reporte de Ventas Mensual';
$reporteSubtitulo = 'Enero 2025';
$fechaGeneracion = date('d/m/Y H:i');

$rows = [
    ['producto' => 'Producto A', 'categoria' => 'Categoría 1', 'cantidad' => 10, 'precio' => 120.50],
    ['producto' => 'Producto B', 'categoria' => 'Categoría 2', 'cantidad' => 5,  'precio' => 75.00],
    ['producto' => 'Producto C', 'categoria' => 'Categoría 1', 'cantidad' => 2,  'precio' => 550.00],
];

// Calculamos total
$totalGeneral = 0;
foreach ($rows as $row) {
    $totalGeneral += $row['cantidad'] * $row['precio'];
}

// =========================
// 2. Preparamos las filas de la tabla
// =========================
$rowsHtml = '';
foreach ($rows as $index => $row) {
    $importe = $row['cantidad'] * $row['precio'];

    // Alternar clase para filas pares/impares
    $claseFila = ($index % 2 === 0) ? 'fila-par' : 'fila-impar';

    $rowsHtml .= '
        <tr class="' . $claseFila . '">
            <td>' . ($index + 1) . '</td>
            <td>' . htmlspecialchars($row['producto']) . '</td>
            <td>' . htmlspecialchars($row['categoria']) . '</td>
            <td style="text-align:right;">' . number_format($row['cantidad'], 0) . '</td>
            <td style="text-align:right;">$' . number_format($row['precio'], 2) . '</td>
            <td style="text-align:right;">$' . number_format($importe, 2) . '</td>
        </tr>
    ';
}

// =========================
// 3. Creamos el HTML del reporte
// =========================
// $logoPath = __DIR__ . '/../img/logo.jpg'; // Ajusta la ruta a tu logo
//$logoPath = $assetsPath . 'images/logo_unam_w.png'; // Usando la variable de ruta de assets
$logoPath = $assetsPath . 'images/logo_DGTIC_color.png'; // Usando la variable de ruta de assets

$html = <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: sans-serif;
            font-size: 11pt;
        }
        .header {
            border-bottom: 1px solid #ccc;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header-table {
            width: 100%;
        }
        .header-logo {
            width: 80px;
        }
        .empresa-nombre {
            font-size: 16pt;
            font-weight: bold;
        }
        .reporte-titulo {
            font-size: 14pt;
            font-weight: bold;
            margin-top: 5px;
        }
        .reporte-subtitulo {
            font-size: 11pt;
            color: #555;
        }
        .info-reporte {
            font-size: 9pt;
            color: #555;
        }

        .tabla-contenido {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .tabla-contenido th, .tabla-contenido td {
            border: 1px solid #ccc;
            padding: 6px 4px;
        }
        .tabla-contenido th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        .fila-par {
            background-color: #ffffff;
        }
        .fila-impar {
            background-color: #f9f9f9;
        }

        .total-row td {
            font-weight: bold;
            border-top: 2px solid #000;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            font-size: 9pt;
            color: #777;
            text-align: center;
        }

        .resumen {
            margin-top: 15px;
            font-size: 10pt;
        }
    </style>
</head>
<body>

<div class="header">
    <table class="header-table">
        <tr>
            <td style="width: 100px;">
                <img src="$logoPath" class="header-logo">
            </td>
            <td style="text-align: right;">
                <div class="empresa-nombre">$empresaNombre</div>
                <div class="reporte-titulo">$reporteTitulo</div>
                <div class="reporte-subtitulo">$reporteSubtitulo</div>
                <div class="info-reporte">Generado: $fechaGeneracion</div>
            </td>
        </tr>
    </table>
</div>

<table class="tabla-contenido">
    <thead>
        <tr>
            <th>#</th>
            <th>Producto</th>
            <th>Categoría</th>
            <th>Cantidad</th>
            <th>Precio unitario</th>
            <th>Importe</th>
        </tr>
    </thead>
    <tbody>
        $rowsHtml
        <tr class="total-row">
            <td colspan="5" style="text-align:right;">TOTAL GENERAL</td>
            <td style="text-align:right;">\$${totalGeneralFormatted}</td>
        </tr>
    </tbody>
</table>

<div class="resumen">
    <strong>Resumen:</strong><br>
    Se listan <strong>HTML_PLACEHOLDER_REGISTROS</strong> registros. Puedes agregar aquí notas, comentarios o leyendas del reporte.
</div>

<div class="footer">
    Página {PAGENO} de {nbpg}
</div>

</body>
</html>
HTML;

// Reemplazos de variables que necesitan formateo extra:
$totalGeneralFormatted = number_format($totalGeneral, 2);
$html = str_replace('\$${totalGeneralFormatted}', '$' . $totalGeneralFormatted, $html);
$html = str_replace('HTML_PLACEHOLDER_REGISTROS', count($rows), $html);

// =========================
// 4. Generamos el PDF con mPDF
// =========================
$mpdf = new Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'margin_top' => 15,
    'margin_bottom' => 20,
    'margin_left' => 10,
    'margin_right' => 10,
]);

$mpdf->SetTitle($reporteTitulo);

// Importante: habilitar usar rutas de archivos locales si hace falta
$mpdf->showImageErrors = true;

$mpdf->WriteHTML($html);
$mpdf->Output('reporte.pdf', 'I'); // I = lo muestra en el navegador
