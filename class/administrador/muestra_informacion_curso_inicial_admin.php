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

$id = $_REQUEST["id_curso"]; 

$stmt_1 = $mysqli->prepare("SELECT CB.nombre, CB.clave, CB.modalidad, CB.programa, CB.fk_id_curso, CB.siglas, CB.fk_id_cuota, CU.duracion_horas, CC.cuota_particular, CC.honorario_mas_iva_exp_especialista, CC.cuota_hora, CC.cuota_grupo, CB.observaciones 
                            FROM curso_base AS CB 
                            INNER JOIN cursos AS CU ON CU.id_curso = CB.fk_id_curso
                            INNER JOIN cuota_curso AS CC ON CC.id_cuota_curso = CB.fk_id_cuota
                            WHERE CB.id_curso_base = ?");
$stmt_1->bind_param("i", $id); 
if($stmt_1->execute()){ 
    $stmt_1->store_result();  
    $stmt_1->bind_result($nombre, $clave, $modalidad, $programa, $fk_id_curso, $siglas, $fk_id_cuota, $horas, $cuota_particular, $honorario_experto, $cuota_hora, $cuota_grupo, $observaciones);
    $stmt_1->fetch();
    
    $resp["estatus"] = true;
    $resp["nombre"] = $nombre; 
    $resp["clave"] = $clave;  
    $resp["modalidad"] = $modalidad; 
    $resp["programa"] = $programa;
    $resp["fk_id_curso"] = $fk_id_curso;
    $resp["siglas"] = $siglas;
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