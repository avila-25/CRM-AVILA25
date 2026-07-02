<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1); 
error_reporting(E_ALL);

// Require composer autoload
//require_once '../libs/mpdf/vendor/autoload.php';
require_once __DIR__ . '/../../../vendor/autoload.php';  // Autoload de Composer
use Mpdf\Mpdf;


// Crear instancia mPDF en formato A4 horizontal
$mpdf = new Mpdf(['format' => 'A4-L']);

// Desactiva el salto de página automático (para fondo completo)
$mpdf->SetAutoPageBreak(false);

// Rutas a las imágenes de fondo
$fondo1 = '../img/img_pdf/constancia_frente.png';
$fondo2 = '../img/img_pdf/constancia_atras.png';



// Página 1
$mpdf->AddPage();
$mpdf->SetAutoPageBreak(true, 20); // restablece margen inferior

$html1 = '<style type="text/csc" ">
                body {background: url("../img/img_pdf/constancia_atras.png");background-image-resize:6;margin-top: 0%;margin-left: 0%;}
          </style>';

//Generar tabla
/*
$html1 .= "<br><br><br><br><br><br><br><br><br><br><br><br><br><h2 style='text-align:center;'>Página 1: Tabla sobre fondo</h2>";
$html1 .= "<table border='1' cellpadding='5' cellspacing='0' width='100%'><thead><tr>";
for ($i = 1; $i <= 11; $i++) {
    $html1 .= "<th>Col {$i}</th>";
}
$html1 .= "</tr></thead><tbody>";
for ($r = 1; $r <= 3; $r++) {
    $html1 .= "<tr>";
    for ($i = 1; $i <= 11; $i++) {
        $html1 .= "<td>D" . rand(10, 99) . "</td>";
    } 
    $html1 .= "</tr>";
}
$html1 .= "</tbody></table>";

// Agrega la tabla
$mpdf->WriteHTML($html1);
*/

$html1 .= '<div style="display: flex; justify-content: center; align-items: center; text-align: center;">
            <img src="../img/Escudo-UNAM.png" alt="Descripción de la imagen" style="max-width: 5%; height: auto;">
           </div>';

$html1 .= "<h1 style='text-align: center;'>Página 1: Texto con fondo blanco</h1>";

$html1 .= '<br><br><br><br><br><br><br><br><br><br><table style="border-collapse: collapse; width: 100%; border: 1px solid white;">
                <tr>
                    <th style="border: 1px solid black; padding: 5px; text-align: center; background-color: #416fad; color:white; width: 45px; font-size: 10px;">Instructor</th>
                    <th style="border: 1px solid black; padding: 5px; text-align: center; background-color: #416fad; color:white; width: 20px; font-size: 9px;">Sede</th>
                    <th style="border: 1px solid black; padding: 5px; text-align: center; background-color: #416fad; color:white; width: 60px; font-size: 9px;">Nombre Curso</th>
                    <th style="border: 1px solid black; padding: 5px; text-align: center; background-color: #416fad; color:white; width: 45px; font-size: 9px;">Tipo Curso</th>
                    <th style="border: 1px solid black; padding: 5px; text-align: center; background-color: #416fad; color:white; width: 15px; font-size: 9px;">Hrs</th>
                    <th style="border: 1px solid black; padding: 5px; text-align: center; background-color: #416fad; color:white; width: 15px; font-size: 9px;">Cód</th>
                    <th style="border: 1px solid black; padding: 5px; text-align: center; background-color: #416fad; color:white; width: 45px; font-size: 9px;">Periodo</th>
                    <th style="border: 1px solid black; padding: 5px; text-align: center; background-color: #416fad; color:white; width: 55px; font-size: 9px;">Programa</th>
                    <th style="border: 1px solid black; padding: 5px; text-align: center; background-color: #416fad; color:white; width: 40px; font-size: 9px;">Horario</th> 
                    <th style="border: 1px solid black; padding: 5px; text-align: center; background-color: #416fad; color:white; width: 45px; font-size: 9px;">Honorarios</th>
                    <th style="border: 1px solid black; padding: 5px; text-align: center; background-color: #416fad; color:white; width: 120px; font-size: 9px;">Observaciones</th> 
                </tr>
                <tr>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 45px; font-size: 8px;"><b> Dato_1 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 20px; font-size: 8px;"><b> Dato_2 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 60px; font-size: 8px;"><b> Dato_3 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 45px; font-size: 8px;"><b> Dato_4 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 15px; font-size: 8px;"><b> Dato_5 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 15px; font-size: 8px;"><b> Dato_6 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 45px; font-size: 8px;"><b> Dato_7 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 55px; font-size: 8px;"><b> Dato_8 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 40px; font-size: 8px;"><b> Dato_9 </b></td> 
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 45px; font-size: 8px;"><b> Dato_10 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 120px; font-size: 8px;"><b> Dato_11 </b></td>
                </tr>
                <tr>  
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 45px; font-size: 8px;"><b> Dato_11 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 20px; font-size: 8px;"><b> Dato_12 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 60px; font-size: 8px;"><b> Dato_13 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 45px; font-size: 8px;"><b> Dato_14 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 15px; font-size: 8px;"><b> Dato_15 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 15px; font-size: 8px;"><b> Dato_16 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 45px; font-size: 8px;"><b> Dato_17 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 55px; font-size: 8px;"><b> Dato_18 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 40px; font-size: 8px;"><b> Dato_19 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 45px; font-size: 8px;"><b> Dato_20 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 120px; font-size: 8px;"><b> Dato_21 </b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 45px; font-size: 8px;"><b> Dato_21 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 20px; font-size: 8px;"><b> Dato_22 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 60px; font-size: 8px;"><b> Dato_23 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 45px; font-size: 8px;"><b> Dato_24 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 15px; font-size: 8px;"><b> Dato_25 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 15px; font-size: 8px;"><b> Dato_26 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 45px; font-size: 8px;"><b> Dato_27 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 55px; font-size: 8px;"><b> Dato_28 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 40px; font-size: 8px;"><b> Dato_29 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 45px; font-size: 8px;"><b> Dato_30 </b></td>
                    <td style="border: 1px solid black; padding: 5px; text-align: center; color: black; background-color: #ffffff; width: 120px; font-size: 8px;"><b> Dato_31 </b></td>
                </tr>
                
            </table>';
$mpdf->WriteHTML($html1);



// Página 2
$mpdf->AddPage();
$mpdf->SetAutoPageBreak(false);
//$mpdf->Image($fondo2, 0, 0, 297, 210, 'png', '', true, false); // fondo página 2
$mpdf->SetAutoPageBreak(true, 20);

$html2 = '<style type="text/csc" ">
                body {background: url("../img/img_pdf/constancia_atras.png");background-image-resize:6;margin-top: 0%;margin-left: 0%;}
            </style>';
$html2 .= "<h1 style='text-align: center;'>Página 2: Texto con fondo blanco</h1>";
$html2 .= "<p style='font-size: 14pt; text-align: justify;'>
Este es un ejemplo de texto sobre una imagen de fondo colocada usando el método \$mpdf->Image(). Este método te permite tener control preciso sobre la posición, tamaño y visibilidad del fondo en cada página.
</p>";
$mpdf->WriteHTML($html2);


$mpdf->Output();
?>