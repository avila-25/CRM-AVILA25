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

$id_user_ajax = $_REQUEST['id_usuario'];
 
$id_usuario = $id_user;

// Validar si la solicitud AJAX contiene un id_usuario definido y válido
if (isset($_REQUEST['id_usuario']) && !empty($_REQUEST['id_usuario'])) {        
    $id_usuario = $_REQUEST['id_usuario'];
} 

$stmt = $mysqli->prepare("SELECT id_dato_academico, grado_estudios, estatus_estudios, escuela, carrera, archivo_titulo, archivo_cedula, numero_cedula
                                  FROM grado_academico_carrera
                                  WHERE fk_id_usuario = ?"); 
$stmt->bind_param("i", $id_usuario);
if($stmt->execute()){
    $stmt->store_result(); 
    $stmt->bind_result($id, $grado_estudios, $estatus_estudios, $escuela, $carrera, $archivo_titulo, $archivo_cedula, $numero_cedula);
    $stmt->fetch();
    $resp["estatus"] = true;
    $resp["grado_estudios"] = $grado_estudios;
    $resp["estatus_estudios"] = $estatus_estudios;
    $resp["escuela"] = $escuela;
    $resp["carrera"] = $carrera;
    $resp["archivo_titulo"] = $archivo_titulo;
    $resp["archivo_cedula"] = $archivo_cedula;
    $resp["numero_cedula"] = $numero_cedula;
    $resp["mensaje"] = "Información de Grado Académico y Carrera mostrada exitosamente";
 
}else{
    $resp["estatus"] = false;
    $resp["mensaje"] = "No fue posible mostrar la información de Grado Académico y Carrera. Presione 'Aceptar' para actualizar la página (1)."; 
}

$stmt->close(); 
echo json_encode($resp);

?>