<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1); 
error_reporting(E_ALL);

// Require composer autoload
require_once __DIR__ . '/../../../vendor/autoload.php';  // Autoload de Composer
/*
//echo __DIR__ . '/libs/mpdf/vendor/autoload.php';
use Mpdf\Mpdf;

// Create an instance of the class:
$mpdf = new \Mpdf\Mpdf();

// Write some HTML code:
$mpdf->WriteHTML('Hola mundo 3');

// Output a PDF file directly to the browser
$mpdf->Output();
*/


// Crear una instancia de Mpdf
$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'Letter',   //Tamaño de la página (8.5 x 11 pulgadas)
    'tempDir' => '../documentos/reportes/pdf',
]);

// Imagen 1 (Página 1)
$img1 = '../img/img_pdf/hoja_pdf-2-01.png';

// Imagen 2 (Página 2)
$img2 = '../img/img_pdf/hoja_pdf-2-02.png';

// Imagen 3 (Página 3)
$img3 = '../img/img_pdf/hoja_pdf-2-03.png';

// Agregar Página 1 con Imagen 1
$mpdf->AddPage();
$mpdf->Image($img1, 0, 0, 210, 297); // Ajusta el tamaño de la imagen según tus necesidades

// Agregar Página 2 con Imagen 2
$mpdf->AddPage();
$mpdf->Image($img2, 0, 0, 210, 297); // Ajusta el tamaño de la imagen según tus necesidades

// Agregar Página 3 con Imagen 3
$mpdf->AddPage();
$mpdf->Image($img3, 0, 0, 210, 297); // Ajusta el tamaño de la imagen según tus necesidades

// Generar el PDF final
//$mpdf->Output('archivo.pdf', 'D'); // 'D' para descargar el PDF, 'F' para guardarlo en el servidor, 'I' para mostrar en el navegador, etc.


$mpdf->Output();
?>