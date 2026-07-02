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

$stmt_1 = $mysqli->prepare("SELECT M.id_modulo, M.nombre, M.duracion_horas
                            FROM diplomado_base AS DB 
                            INNER JOIN diplomados AS DI ON DI.id_diplomado = DB.fk_id_diplomado 
                            INNER JOIN modulos AS M ON M.fk_id_diplomado = DI.id_diplomado 
                            WHERE DB.id_diplomado_base = ? AND DB.fk_id_diplomado = M.fk_id_diplomado;"); 
$stmt_1->bind_param("i", $id);  

if($stmt_1->execute()){
    $stmt_1->store_result();  
    $stmt_1->bind_result($id_mod, $nombre, $horas, ); 
    
    /* 
    $stmt_1->fetch();  
    
    $resp["estatus"] = true;
    $resp["nombre"] = $nombre;  
    $resp["horas"] = $horas; 
    
    //$resp["modalidad"] = $modalidad; 
    //$resp["programa"] = $programa;
    //$resp["fk_id_diplomado"] = $fk_id_diplomado;
    //$resp["fk_id_cuota"] = $fk_id_cuota;
    //$resp["horas"] = $horas; 

    //$resp["cuota_particular"] = $cuota_particular;
    //$resp["honorario_experto"] = $honorario_experto;
    //$resp["cuota_hora"] = $cuota_hora;
    //$resp["cuota_grupo"] = $cuota_grupo;

    //$resp["observaciones"] = $observaciones;
    $resp["mensaje"] = "Información de curso inicial mostrada exitosamente";
    */

    $modulos = array(); // Array para almacenar todos los módulos
    
    while($stmt_1->fetch()){
        $modulos[] = array(
            "id" => $id_mod,
            "nombre" => $nombre,
            "horas" => $horas
        );
    }
    $resp["estatus"] = true;
    $resp["modulos"] = $modulos;     // Enviamos todos los módulos
    $resp["mensaje"] = "Información de módulos mostrada exitosamente";
          
}else{
    $resp["estatus"] = false;
    $resp["mensaje"] = "No fue posible mostrar la información. Presione 'Aceptar' para actualizar la página (1).";
}
$stmt_1->close();

echo json_encode($resp); 

?>