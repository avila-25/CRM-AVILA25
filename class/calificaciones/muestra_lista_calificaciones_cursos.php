<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
 
//Desactiva todos las notificaciones de error de PHP
//error_reporting(0);

require '../../class/conexion.php';
require '../../class/funciones.php'; 
require '../../class/var_sesion.php';

global $id_user; 
global $nom_user;   
global $rol_user;
global $mysqli; 

$resp = [];

$id = $_REQUEST["id"];

//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die(); 
}   


// Ejecutamos la consulta SQL
if ($result_areas = $mysqli->query("SELECT ac.folio, p.nombre, p.apellido_paterno, p.apellido_materno, p.id_participante, ic.calificacion 
                                     FROM arranque_cursos ac, participantes p, inscripciones_curso ic
                                     WHERE p.id_participante = ic.fk_id_participante
                                     AND ac.folio = ic.folio
                                     AND ic.pagado = 'Si'
                                     AND ac.estatus = 'abierto'
                                     AND (ic.temporal = 'ninguno' or ic.temporal = 'alta')
                                     AND ac.folio = $id")) {

    // Iniciamos la tabla con la cabecera fija
    $tabla_calificaciones = '
        <table border="1" style="width:100%; border-collapse: collapse;">
            <thead style="position: sticky; top: 0; background-color: #f1f1f1;">
                <tr>
                    <th style="display:none;">Folio</th>
                    <th>Nombre</th>
                    <th>Calificación</th>
                </tr>
            </thead>
            <tbody>';

    // Contador para alternar el color de las filas
    $contador = 0;

    // Iteramos sobre los resultados de la consulta y llenamos la tabla con los datos
    while ($fila = $result_areas->fetch_assoc()) {
        // Alternamos el color de fondo de las filas
        $rowColor = $contador % 2 == 0 ? 'background-color: #ffffff;' : 'background-color: #f2f2f2;';

        // Insertamos el input con el id dinámico basado en id_participante
        $tabla_calificaciones .= '
            <tr style="' . $rowColor . '">
                 <td style="display:none;">' . $fila["folio"] . '</td>
                <td>' . $fila["nombre"] . ' ' . $fila["apellido_paterno"] . ' ' . $fila["apellido_materno"] . '</td>
                <td>
                    <input type="text" id="calificacion_' . $fila["id_participante"] . '" value="' . $fila["calificacion"] . '" class="calificacion-input">
                </td>
            </tr>';
        $contador++;
    }

    // Cerramos las etiquetas de la tabla
    $tabla_calificaciones .= '</tbody></table>';

    // Asignamos la tabla a la respuesta JSON
    $resp = array('status' => 'success', 'data' => $tabla_calificaciones);

} else {
    // Si la consulta a la base de datos falla, asignamos un valor por defecto
    $resp = array('status' => 'error', 'message' => 'No se encontraron resultados.');
}

// Cerramos el resultado de la consulta
$result_areas->close();

// Enviamos la respuesta como JSON
echo json_encode($resp);


?>


