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
 


$stmt_1 = $mysqli->prepare("SELECT CONCAT(
        nombre, 
        ' Fechas: ', fecha_inicio, ' - ', fecha_fin, 
        ' Horario: ', hora_inicio, ' - ', hora_fin
    ) AS nombre, id_arranque_diplomado
                            FROM arranque_diplomado
                            WHERE folio = ?"); 
$stmt_1->bind_param("i", $id); 

if($stmt_1->execute()){
    $stmt_1->store_result();  
    $stmt_1->bind_result($nombre, $id_arranque_diplomado);
    $stmt_1->fetch();

    if(!$nombre == NULL){
        $resp["estatus"] = true;
        $resp["nombre"] = $nombre; 
        $resp["id_arranque_diplomado"] = $id_arranque_diplomado;
        $resp["mensaje"] = "Información de arranque curso mostrada exitosamente";
    }else{
        $resp["estatus"] = false;
        $resp["mensaje"] = "El folio no existe en sistema, favor de verificarlo";
    }
    

          
}else{
    $resp["estatus"] = false;
    $resp["mensaje"] = "No fue posible mostrar la información. Presione 'Aceptar' para actualizar la página (1).";
}
$stmt_1->close();

echo json_encode($resp); 


/*
if($result_areas = $mysqli->query("SELECT nombre, folio, id_arranque_curso
                                   FROM arranque_cursos
                                   WHERE id_arranque_curso = $id ")){
                                    
    $areas = '<option value="" selected disabled hidden>Elige una opción</option>'; 
    while($fila = $result_areas->fetch_assoc()){
        $areas = $areas.'<option value="'.$fila["id_arranque_curso"].'" name="'.$fila["nombre"].'">'.$fila["folio"].'</option>';
    }
}else{        //Si la consulta a la BD falla devuelve cero
    $areas = 0;
} 

echo json_encode($areas); 
*/


?>