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
$nombre_curso = $_REQUEST["nombre_curso"];
$id_curso = $_REQUEST["id_curso"];
	
//Preparando Query para eliminar el curso en BD
$stmt = $mysqli->prepare("DELETE FROM curso_extracurricular WHERE fk_id_usuario = ? AND id_curso_extracurricular = ?");
$stmt->bind_param('ii', $id_user, $id_curso);

if ($stmt->execute()){              //Ejecutando Query y validando sea correcto su ejecucion
    $stmt->close();
    $resp["estatus"] = true; 
    $resp["mensaje"] = "El curso extracurricular '".$nombre_curso."' fue borrado exitosamente.";
} else {                            //Hubo algun problema con la ejecucion del Query
    $stmt->close();
    $resp["estatus"] = false; 
    $resp["mensaje"] = "Error al intentar borrar el Curso Extracurricular llamado '".$nombre_curso."', favor de intentarlo más tarde.";
}

echo json_encode($resp); 

?>