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

//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == ''){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die();
}
 
//Obteniendo datos enviados de jquery(JSON)
$nombre_institucion = $_REQUEST["nombre_institucion"]; 
$id_exp_prof = $_REQUEST["id_exp_prof"];
	
//Preparando Query para eliminar la certificacion en BD
$stmt = $mysqli->prepare("DELETE FROM experiencia_profesional WHERE fk_id_usuario = ? AND id_experiencia = ?");
$stmt->bind_param('ii', $id_user, $id_exp_prof);

if ($stmt->execute()){              //Ejecutando Query y validando sea correcto su ejecucion
    $stmt->close();
    $resp["estatus"] = true; 
    $resp["mensaje"] = "La experiencia profesional de la institución '".$nombre_institucion."' fue borrado exitosamente.";
} else {                            //Hubo algun problema con la ejecucion del Query
    $stmt->close();
    $resp["estatus"] = false; 
    $resp["mensaje"] = "Error al intentar borrar la experiencia profesional de la institución '".$nombre_institucion."', favor de intentarlo más tarde.";
}

echo json_encode($resp); 

?>