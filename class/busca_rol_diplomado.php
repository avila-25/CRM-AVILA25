<?php
//Busca cada tipo de rol desde la base de datos para la sección DIPLOMADO
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
 
//Desactiva todos las notificaciones de error de PHP
//error_reporting(0);

require '../class/conexion.php';
require '../class/funciones.php';
require '../class/var_sesion.php';

global $id_user;
global $nom_user;
global $rol_user;
global $mysqli;

//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 6 || $rol_user == 7){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die();
}

$rol = array();

if($result_rol = $mysqli->query("SELECT id_rol, nombre_rol FROM rol ORDER BY nombre_rol ASC")){

    while($fila = $result_rol->fetch_assoc()){
        $roles[] = array(
            'id' => $fila["id_rol"],
            'nombre' => $fila["nombre_rol"]
        );
    }
    echo json_encode(array('estado' => 'success', 'roles' => $roles));
} else {
    echo json_encode(array('estado' => 'error', 'mensaje' => 'Failed to fetch roles'));
}

?>