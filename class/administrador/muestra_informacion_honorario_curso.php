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
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                      //Direccionando a index
    die();
}

$id = $_REQUEST["id_cuota"];

$stmt_1 = $mysqli->prepare("SELECT nombre, modalidad, tipo_experto, categoria, honorario_hora, codigo_tarifa, comentarios
                                  FROM honorarios_curso  
                                  WHERE id_honorario_curso_diplomado = ?");
$stmt_1->bind_param("i", $id); 
if($stmt_1->execute()){
    $stmt_1->store_result();  
    $stmt_1->bind_result($nombre, $modalidad, $tipo_experto, $categoria, $hon_hora_curso, $codigo_tarifa, $comentarios);
    $stmt_1->fetch();
    
    $resp["estatus"] = true;
    $resp["nombre"] = $nombre;
    $resp["modalidad"] = $modalidad;
    $resp["tipo_experto"] = $tipo_experto;
    $resp["categoria"] = $categoria;
    $resp["hon_hora_curso"] = $hon_hora_curso;
    $resp["codigo_tarifa"] = $codigo_tarifa;
    $resp["comentarios"] = $comentarios;
    $resp["mensaje"] = "Información de Honorarios mostrada exitosamente"; 
          
}else{
    $resp["estatus"] = false;
    $resp["mensaje"] = "No fue posible mostrar la información. Presione 'Aceptar' para actualizar la página (1).";
}
$stmt_1->close();
echo json_encode($resp);

?>