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
 
$id = $_REQUEST["id_diplomado"];   

$stmt_1 = $mysqli->prepare("SELECT DB.nombre, DB.clave, DB.modalidad, DB.programa, DB.fk_id_diplomado, DB.siglas, DB.fk_id_cuota, DI.duracion_horas, CD.cuota_particular, CD.honorario_mas_iva_exp_especialista, CD.cuota_hora, CD.cuota_grupo, DB.observaciones
                            FROM diplomado_base AS DB
                            INNER JOIN diplomados AS DI ON DI.id_diplomado = DB.fk_id_diplomado
                            INNER JOIN cuota_diplomado AS CD ON CD.id_cuota_diplomado = DB.fk_id_cuota
                            WHERE id_diplomado_base = ?"); 
$stmt_1->bind_param("i", $id); 
if($stmt_1->execute()){
    $stmt_1->store_result();  
    $stmt_1->bind_result($nombre, $clave, $modalidad, $programa, $fk_id_diplomado, $siglas, $fk_id_cuota, $horas, $cuota_particular, $honorario_experto, $cuota_hora, $cuota_grupo, $observaciones); 
    $stmt_1->fetch();
    
    $resp["estatus"] = true;
    $resp["nombre"] = $nombre; 
    $resp["clave"] = $clave; 
    $resp["modalidad"] = $modalidad; 
    $resp["programa"] = $programa;
    $resp["fk_id_diplomado"] = $fk_id_diplomado;
    $resp["fk_id_cuota"] = $fk_id_cuota;
    $resp["horas"] = $horas; 

    $resp["cuota_particular"] = $cuota_particular;
    $resp["honorario_experto"] = $honorario_experto;
    $resp["cuota_hora"] = $cuota_hora;
    $resp["cuota_grupo"] = $cuota_grupo;

    $resp["observaciones"] = $observaciones;

    $resp["mensaje"] = "Información de curso inicial mostrada exitosamente";
          
}else{
    $resp["estatus"] = false;
    $resp["mensaje"] = "No fue posible mostrar la información. Presione 'Aceptar' para actualizar la página (1).";
}
$stmt_1->close();

echo json_encode($resp); 

?>