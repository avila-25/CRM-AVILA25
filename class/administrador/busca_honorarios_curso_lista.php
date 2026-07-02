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

$niveles = "";
 
//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die();
}

if($result_nivel = $mysqli->query("SELECT id_honorario_curso_diplomado, nombre, honorario_hora FROM honorarios_curso ORDER BY nombre ASC")){ 
    $niveles = '<option value="" selected disabled hidden>Elige una opción</option>';
    while($fila = $result_nivel->fetch_assoc()){
        $niveles = $niveles.'<option value="'.$fila["nombre"].'" name="'.$fila["honorario_hora"].'">'.$fila["nombre"].'</option>';
    }
}else{        //Si la consulta a la BD falla devuelve cero
    $niveles = 0;
}

echo json_encode($niveles);
?>