<?php
//Una vez que se ha seleccionado el rol del usuario,  busca el revisor en temarios para la sección CURSO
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

//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 3 || $rol_user == 4 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die();
}

global $mysqli; 

    if($result = $mysqli->query("SELECT US.id_usuario, US.nombre, US.ape_paterno, US.ape_materno
                              FROM usuarios AS US 
                              LEFT JOIN rol_usuarios AS RU ON US.id_usuario = RU.fk_id_usuario
                              WHERE RU.fk_id_rol = 5
                              ORDER BY US.nombre ASC")){
        $expertos = '<option selected disabled value="">Seleccione un experto</option><option value="">Ninguno</option>';
        while($fila = $result->fetch_assoc()) {
            $expertos = $expertos.'<option value="'.$fila["id_usuario"].'" name="'.$fila["nombre"].' '.$fila["ape_paterno"].' '.$fila["ape_materno"].'">'.$fila["nombre"].' '.$fila["ape_paterno"].' '.$fila["ape_materno"].'</option>';
        }
    }else{        //Si la consulta a la BD falla devuelve cero
        $expertos = 0;
    }
    echo json_encode($expertos);
?>