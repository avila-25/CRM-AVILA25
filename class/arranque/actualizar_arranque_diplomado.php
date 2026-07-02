<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '../conexion.php';
require '../funciones.php';
require '../var_sesion.php';

global $id_user, $nom_user, $rol_user;  
 
//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){
    header("Location: ../../index.php");
    die();
}

global $mysqli;
$resp = []; 

// Datos de la solicitud 
$id = $_REQUEST["id_arranque"];
//$nombre = $_REQUEST["nombre"];
//$clave = $_REQUEST["clave"];
//$nombre_cuota = $_REQUEST["nombre_cuota"];
//$id_cuota = $_REQUES["id_cuota"];
//$id_temario = $_REQUEST["id_temario"];
//$modalidad = $_REQUEST["modalidad"];
//$horas = $_REQUEST["horas"];
//$programa = $_REQUEST["programa"];

//$cuota_particular = $_REQUEST["cuota_particular"];
//$honorario_experto = $_REQUEST["honorario_experto"];
//$cuota_hora = $_REQUEST["cuota_hora"];
//$cuota_grupo = $_REQUEST["cuota_grupo"];

$cupo = $_REQUEST["cupo"];
$fecha_inicio = $_REQUEST["fecha_inicio"];
$fecha_fin = $_REQUEST["fecha_fin"];
$hora_inicio = $_REQUEST["hora_inicio"];
$hora_fin = $_REQUEST["hora_fin"];
$dias_impartir = $_REQUEST["dias_impartir"];
$observaciones = $_REQUEST["observaciones"];
$institucion = $_REQUEST["institucion"];
$institucion = ($institucion == 0) ? null : $institucion;  //Si es 0 (ninguno) se guarda como null en BD

$nombre_coord_1 = $_REQUEST["nombre_coord_1"];
if(empty($nombre_coord_1)){$nombre_coord_1 = NULL;}
$horas_coord_1 = $_REQUEST["horas_coord_1"];
$tipo_coord_1 = $_REQUEST["tipo_coord_1"];
$pago_coord_1 = $_REQUEST["pago_coord_1"];
$fecha_ini_coord_1 = $_REQUEST["fecha_ini_coord_1"];
if(empty($fecha_ini_coord_1)){$fecha_ini_coord_1 = NULL;}
$fecha_fin_coord_1 = $_REQUEST["fecha_fin_coord_1"];
if(empty($fecha_fin_coord_1)){$fecha_fin_coord_1 = NULL;}
$hora_ini_coord_1 = $_REQUEST["hora_ini_coord_1"];
$hora_fin_coord_1 = $_REQUEST["hora_fin_coord_1"];
$dias_coord_1 = $_REQUEST["dias_coord_1"];
$observaciones_coord_1 = $_REQUEST["observaciones_coord_1"];

$nombre_coord_2 = $_REQUEST["nombre_coord_2"];
if(empty($nombre_coord_2)){$nombre_coord_2 = NULL;}
$horas_coord_2 = $_REQUEST["horas_coord_2"];
$tipo_coord_2 = $_REQUEST["tipo_coord_2"];
$pago_coord_2 = $_REQUEST["pago_coord_2"];
$fecha_ini_coord_2 = $_REQUEST["fecha_ini_coord_2"];
if(empty($fecha_ini_coord_2)){$fecha_ini_coord_2 = NULL;}
$fecha_fin_coord_2 = $_REQUEST["fecha_fin_coord_2"];
if(empty($fecha_fin_coord_2)){$fecha_fin_coord_2 = NULL;}
$hora_ini_coord_2 = $_REQUEST["hora_ini_coord_2"];
$hora_fin_coord_2 = $_REQUEST["hora_fin_coord_2"];
$dias_coord_2 = $_REQUEST["dias_coord_2"];
$observaciones_coord_2 = $_REQUEST["observaciones_coord_2"];

$nombre_coord_3 = $_REQUEST["nombre_coord_3"];
if(empty($nombre_coord_3)){$nombre_coord_3 = NULL;}
$horas_coord_3 = $_REQUEST["horas_coord_3"];
$tipo_coord_3 = $_REQUEST["tipo_coord_3"];
$pago_coord_3 = $_REQUEST["pago_coord_3"];
$fecha_ini_coord_3 = $_REQUEST["fecha_ini_coord_3"];
if(empty($fecha_ini_coord_3)){$fecha_ini_coord_3 = NULL;}
$fecha_fin_coord_3 = $_REQUEST["fecha_fin_coord_3"];
if(empty($fecha_fin_coord_3)){$fecha_fin_coord_3 = NULL;}
$hora_ini_coord_3 = $_REQUEST["hora_ini_coord_3"];
$hora_fin_coord_3 = $_REQUEST["hora_fin_coord_3"];
$dias_coord_3 = $_REQUEST["dias_coord_3"];
$observaciones_coord_3 = $_REQUEST["observaciones_coord_3"];

$nombre_coord_4 = $_REQUEST["nombre_coord_4"];
if(empty($nombre_coord_4)){$nombre_coord_4 = NULL;}
$horas_coord_4 = $_REQUEST["horas_coord_4"];
$tipo_coord_4 = $_REQUEST["tipo_coord_4"];
$pago_coord_4 = $_REQUEST["pago_coord_4"];
$fecha_ini_coord_4 = $_REQUEST["fecha_ini_coord_4"];
if(empty($fecha_ini_coord_4)){$fecha_ini_coord_4 = NULL;}
$fecha_fin_coord_4 = $_REQUEST["fecha_fin_coord_4"];
if(empty($fecha_fin_coord_4)){$fecha_fin_coord_4 = NULL;}
$hora_ini_coord_4 = $_REQUEST["hora_ini_coord_4"];
$hora_fin_coord_4 = $_REQUEST["hora_fin_coord_4"];
$dias_coord_4 = $_REQUEST["dias_coord_4"];
$observaciones_coord_4 = $_REQUEST["observaciones_coord_4"];

$nombre_coord_5 = $_REQUEST["nombre_coord_5"];
if(empty($nombre_coord_5)){$nombre_coord_5 = NULL;}
$horas_coord_5 = $_REQUEST["horas_coord_5"];
$tipo_coord_5 = $_REQUEST["tipo_coord_5"];
$pago_coord_5 = $_REQUEST["pago_coord_5"];
$fecha_ini_coord_5 = $_REQUEST["fecha_ini_coord_5"];
if(empty($fecha_ini_coord_5)){$fecha_ini_coord_5 = NULL;}
$fecha_fin_coord_5 = $_REQUEST["fecha_fin_coord_5"];
if(empty($fecha_fin_coord_5)){$fecha_fin_coord_5 = NULL;}
$hora_ini_coord_5 = $_REQUEST["hora_ini_coord_5"];
$hora_fin_coord_5 = $_REQUEST["hora_fin_coord_5"];
$dias_coord_5 = $_REQUEST["dias_coord_5"];
$observaciones_coord_5 = $_REQUEST["observaciones_coord_5"];

//Modulo 1
$cupo_mod_1 = $_REQUEST["cupo_mod_1"];
$fecha_inicio_mod_1 = $_REQUEST["fecha_inicio_mod_1"];
if(empty($fecha_inicio_mod_1)){$fecha_inicio_mod_1 = NULL;}      
$fecha_fin_mod_1 = $_REQUEST["fecha_fin_mod_1"];
if(empty($fecha_fin_mod_1)){$fecha_fin_mod_1 = NULL;}  
$observaciones_mod_1 = $_REQUEST["observaciones_mod_1"];

$nombre_especialista_1_1 = $_REQUEST["nombre_especialista_1_1"];
if(empty($nombre_especialista_1_1)){$nombre_especialista_1_1 = NULL;}
$horas_experto_1_1 = $_REQUEST["horas_experto_1_1"];
if(empty($horas_experto_1_1)){$horas_experto_1_1 = NULL;}
$tipo_experto_1_1 = $_REQUEST["tipo_experto_1_1"];
$pago_experto_1_1 = $_REQUEST["pago_experto_1_1"];
$fecha_ini_exp_1_1 = $_REQUEST["fecha_ini_exp_1_1"];
if(empty($fecha_ini_exp_1_1)){$fecha_ini_exp_1_1 = NULL;}  
$fecha_fin_exp_1_1 = $_REQUEST["fecha_fin_exp_1_1"];
if(empty($fecha_fin_exp_1_1)){$fecha_fin_exp_1_1 = NULL;}  
$hora_ini_exp_1_1 = $_REQUEST["hora_ini_exp_1_1"];
$hora_fin_exp_1_1 = $_REQUEST["hora_fin_exp_1_1"];
$dias_exp_1_1 = $_REQUEST["dias_exp_1_1"];
$observaciones_exp_1_1 = $_REQUEST["observaciones_exp_1_1"];

$nombre_especialista_1_2 = $_REQUEST["nombre_especialista_1_2"];
if(empty($nombre_especialista_1_2)){$nombre_especialista_1_2 = NULL;}
$horas_experto_1_2 = $_REQUEST["horas_experto_1_2"];
if(empty($horas_experto_1_2)){$horas_experto_1_2 = NULL;}
$tipo_experto_1_2 = $_REQUEST["tipo_experto_1_2"];
$pago_experto_1_2 = $_REQUEST["pago_experto_1_2"];
$fecha_ini_exp_1_2 = $_REQUEST["fecha_ini_exp_1_2"];
if(empty($fecha_ini_exp_1_2)){$fecha_ini_exp_1_2 = NULL;}  
$fecha_fin_exp_1_2 = $_REQUEST["fecha_fin_exp_1_2"];
if(empty($fecha_fin_exp_1_2)){$fecha_fin_exp_1_2 = NULL;}
$hora_ini_exp_1_2 = $_REQUEST["hora_ini_exp_1_2"];
$hora_fin_exp_1_2 = $_REQUEST["hora_fin_exp_1_2"];
$dias_exp_1_2 = $_REQUEST["dias_exp_1_2"];
$observaciones_exp_1_2 = $_REQUEST["observaciones_exp_1_2"];

//Modulo 2
$cupo_mod_2 = $_REQUEST["cupo_mod_2"];
$fecha_inicio_mod_2 = $_REQUEST["fecha_inicio_mod_2"];
if(empty($fecha_inicio_mod_2)){$fecha_inicio_mod_2 = NULL;}
$fecha_fin_mod_2 = $_REQUEST["fecha_fin_mod_2"];
if(empty($fecha_fin_mod_2)){$fecha_fin_mod_2 = NULL;}
$observaciones_mod_2 = $_REQUEST["observaciones_mod_2"];

$nombre_especialista_2_1 = $_REQUEST["nombre_especialista_2_1"];
if(empty($nombre_especialista_2_1)){$nombre_especialista_2_1 = NULL;}
$horas_experto_2_1 = $_REQUEST["horas_experto_2_1"];
if(empty($horas_experto_2_1)){$horas_experto_2_1 = NULL;}
$tipo_experto_2_1 = $_REQUEST["tipo_experto_2_1"];
$pago_experto_2_1 = $_REQUEST["pago_experto_2_1"];
$fecha_ini_exp_2_1 = $_REQUEST["fecha_ini_exp_2_1"];
if(empty($fecha_ini_exp_2_1)){$fecha_ini_exp_2_1 = NULL;}
$fecha_fin_exp_2_1 = $_REQUEST["fecha_fin_exp_2_1"];
if(empty($fecha_fin_exp_2_1)){$fecha_fin_exp_2_1 = NULL;}
$hora_ini_exp_2_1 = $_REQUEST["hora_ini_exp_2_1"];
$hora_fin_exp_2_1 = $_REQUEST["hora_fin_exp_2_1"];
$dias_exp_2_1 = $_REQUEST["dias_exp_2_1"];
$observaciones_exp_2_1 = $_REQUEST["observaciones_exp_2_1"];

$nombre_especialista_2_2 = $_REQUEST["nombre_especialista_2_2"];
if(empty($nombre_especialista_2_2)){$nombre_especialista_2_2 = NULL;}
$horas_experto_2_2 = $_REQUEST["horas_experto_2_2"];
if(empty($horas_experto_2_2)){$horas_experto_2_2 = NULL;}
$tipo_experto_2_2 = $_REQUEST["tipo_experto_2_2"];
$pago_experto_2_2 = $_REQUEST["pago_experto_2_2"];
$fecha_ini_exp_2_2 = $_REQUEST["fecha_ini_exp_2_2"];
if(empty($fecha_ini_exp_2_2)){$fecha_ini_exp_2_2 = NULL;}
$fecha_fin_exp_2_2 = $_REQUEST["fecha_fin_exp_2_2"];
if(empty($fecha_fin_exp_2_2)){$fecha_fin_exp_2_2 = NULL;}
$hora_ini_exp_2_2 = $_REQUEST["hora_ini_exp_2_2"];
$hora_fin_exp_2_2 = $_REQUEST["hora_fin_exp_2_2"];
$dias_exp_2_2 = $_REQUEST["dias_exp_2_2"];
$observaciones_exp_2_2 = $_REQUEST["observaciones_exp_2_2"];

//Modulo 3
$cupo_mod_3 = $_REQUEST["cupo_mod_3"];
$fecha_inicio_mod_3 = $_REQUEST["fecha_inicio_mod_3"];
if(empty($fecha_inicio_mod_3)){$fecha_inicio_mod_3 = NULL;}
$fecha_fin_mod_3 = $_REQUEST["fecha_fin_mod_3"];
if(empty($fecha_fin_mod_3)){$fecha_fin_mod_3 = NULL;}
$observaciones_mod_3 = $_REQUEST["observaciones_mod_3"];

$nombre_especialista_3_1 = $_REQUEST["nombre_especialista_3_1"];
if(empty($nombre_especialista_3_1)){$nombre_especialista_3_1 = NULL;}
$horas_experto_3_1 = $_REQUEST["horas_experto_3_1"];
if(empty($horas_experto_3_1)){$horas_experto_3_1 = NULL;}
$tipo_experto_3_1 = $_REQUEST["tipo_experto_3_1"];
$pago_experto_3_1 = $_REQUEST["pago_experto_3_1"];
$fecha_ini_exp_3_1 = $_REQUEST["fecha_ini_exp_3_1"];
if(empty($fecha_ini_exp_3_1)){$fecha_ini_exp_3_1 = NULL;}
$fecha_fin_exp_3_1 = $_REQUEST["fecha_fin_exp_3_1"];
if(empty($fecha_fin_exp_3_1)){$fecha_fin_exp_3_1 = NULL;}
$hora_ini_exp_3_1 = $_REQUEST["hora_ini_exp_3_1"];
$hora_fin_exp_3_1 = $_REQUEST["hora_fin_exp_3_1"];
$dias_exp_3_1 = $_REQUEST["dias_exp_3_1"];
$observaciones_exp_3_1 = $_REQUEST["observaciones_exp_3_1"];

$nombre_especialista_3_2 = $_REQUEST["nombre_especialista_3_2"];
if(empty($nombre_especialista_3_2)){$nombre_especialista_3_2 = NULL;}
$horas_experto_3_2 = $_REQUEST["horas_experto_3_2"];
if(empty($horas_experto_3_2)){$horas_experto_3_2 = NULL;}
$tipo_experto_3_2 = $_REQUEST["tipo_experto_3_2"];
$pago_experto_3_2 = $_REQUEST["pago_experto_3_2"];
$fecha_ini_exp_3_2 = $_REQUEST["fecha_ini_exp_3_2"];
if(empty($fecha_ini_exp_3_2)){$fecha_ini_exp_3_2 = NULL;}
$fecha_fin_exp_3_2 = $_REQUEST["fecha_fin_exp_3_2"];
if(empty($fecha_fin_exp_3_2)){$fecha_fin_exp_3_2 = NULL;}
$hora_ini_exp_3_2 = $_REQUEST["hora_ini_exp_3_2"];
$hora_fin_exp_3_2 = $_REQUEST["hora_fin_exp_3_2"];
$dias_exp_3_2 = $_REQUEST["dias_exp_3_2"];
$observaciones_exp_3_2 = $_REQUEST["observaciones_exp_3_2"];

//Modulo 4
$cupo_mod_4 = $_REQUEST["cupo_mod_4"];
$fecha_inicio_mod_4 = $_REQUEST["fecha_inicio_mod_4"];
if(empty($fecha_inicio_mod_4)){$fecha_inicio_mod_4 = NULL;}
$fecha_fin_mod_4 = $_REQUEST["fecha_fin_mod_4"];
if(empty($fecha_fin_mod_4)){$fecha_fin_mod_4 = NULL;}
$observaciones_mod_4 = $_REQUEST["observaciones_mod_4"];

$nombre_especialista_4_1 = $_REQUEST["nombre_especialista_4_1"];
if(empty($nombre_especialista_4_1)){$nombre_especialista_4_1 = NULL;}
$horas_experto_4_1 = $_REQUEST["horas_experto_4_1"];
if(empty($horas_experto_4_1)){$horas_experto_4_1 = NULL;}
$tipo_experto_4_1 = $_REQUEST["tipo_experto_4_1"];
$pago_experto_4_1 = $_REQUEST["pago_experto_4_1"];
$fecha_ini_exp_4_1 = $_REQUEST["fecha_ini_exp_4_1"];
if(empty($fecha_ini_exp_4_1)){$fecha_ini_exp_4_1 = NULL;}
$fecha_fin_exp_4_1 = $_REQUEST["fecha_fin_exp_4_1"];
if(empty($fecha_fin_exp_4_1)){$fecha_fin_exp_4_1 = NULL;}
$hora_ini_exp_4_1 = $_REQUEST["hora_ini_exp_4_1"];
$hora_fin_exp_4_1 = $_REQUEST["hora_fin_exp_4_1"];
$dias_exp_4_1 = $_REQUEST["dias_exp_4_1"];
$observaciones_exp_4_1 = $_REQUEST["observaciones_exp_4_1"];

$nombre_especialista_4_2 = $_REQUEST["nombre_especialista_4_2"];
if(empty($nombre_especialista_4_2)){$nombre_especialista_4_2 = NULL;}
$horas_experto_4_2 = $_REQUEST["horas_experto_4_2"];
if(empty($horas_experto_4_2)){$horas_experto_4_2 = NULL;}
$tipo_experto_4_2 = $_REQUEST["tipo_experto_4_2"];
$pago_experto_4_2 = $_REQUEST["pago_experto_4_2"];
$fecha_ini_exp_4_2 = $_REQUEST["fecha_ini_exp_4_2"];
if(empty($fecha_ini_exp_4_2)){$fecha_ini_exp_4_2 = NULL;}
$fecha_fin_exp_4_2 = $_REQUEST["fecha_fin_exp_4_2"];
if(empty($fecha_fin_exp_4_2)){$fecha_fin_exp_4_2 = NULL;}
$hora_ini_exp_4_2 = $_REQUEST["hora_ini_exp_4_2"];
$hora_fin_exp_4_2 = $_REQUEST["hora_fin_exp_4_2"];
$dias_exp_4_2 = $_REQUEST["dias_exp_4_2"];
$observaciones_exp_4_2 = $_REQUEST["observaciones_exp_4_2"];

//Modulo 5
$cupo_mod_5 = $_REQUEST["cupo_mod_5"];
$fecha_inicio_mod_5 = $_REQUEST["fecha_inicio_mod_5"];
if(empty($fecha_inicio_mod_5)){$fecha_inicio_mod_5 = NULL;}
$fecha_fin_mod_5 = $_REQUEST["fecha_fin_mod_5"];
if(empty($fecha_fin_mod_5)){$fecha_fin_mod_5 = NULL;}
$observaciones_mod_5 = $_REQUEST["observaciones_mod_5"];

$nombre_especialista_5_1 = $_REQUEST["nombre_especialista_5_1"];
if(empty($nombre_especialista_5_1)){$nombre_especialista_5_1 = NULL;}
$horas_experto_5_1 = $_REQUEST["horas_experto_5_1"];
if(empty($horas_experto_5_1)){$horas_experto_5_1 = NULL;}
$tipo_experto_5_1 = $_REQUEST["tipo_experto_5_1"];
$pago_experto_5_1 = $_REQUEST["pago_experto_5_1"];
$fecha_ini_exp_5_1 = $_REQUEST["fecha_ini_exp_5_1"];
if(empty($fecha_ini_exp_5_1)){$fecha_ini_exp_5_1 = NULL;}
$fecha_fin_exp_5_1 = $_REQUEST["fecha_fin_exp_5_1"];
if(empty($fecha_fin_exp_5_1)){$fecha_fin_exp_5_1 = NULL;}
$hora_ini_exp_5_1 = $_REQUEST["hora_ini_exp_5_1"];
$hora_fin_exp_5_1 = $_REQUEST["hora_fin_exp_5_1"];
$dias_exp_5_1 = $_REQUEST["dias_exp_5_1"];
$observaciones_exp_5_1 = $_REQUEST["observaciones_exp_5_1"];

$nombre_especialista_5_2 = $_REQUEST["nombre_especialista_5_2"];
if(empty($nombre_especialista_5_2)){$nombre_especialista_5_2 = NULL;}
$horas_experto_5_2 = $_REQUEST["horas_experto_5_2"];
if(empty($horas_experto_5_2)){$horas_experto_5_2 = NULL;}
$tipo_experto_5_2 = $_REQUEST["tipo_experto_5_2"];
$pago_experto_5_2 = $_REQUEST["pago_experto_5_2"];
$fecha_ini_exp_5_2 = $_REQUEST["fecha_ini_exp_5_2"];
if(empty($fecha_ini_exp_5_2)){$fecha_ini_exp_5_2 = NULL;}
$fecha_fin_exp_5_2 = $_REQUEST["fecha_fin_exp_5_2"];
if(empty($fecha_fin_exp_5_2)){$fecha_fin_exp_5_2 = NULL;}
$hora_ini_exp_5_2 = $_REQUEST["hora_ini_exp_5_2"];
$hora_fin_exp_5_2 = $_REQUEST["hora_fin_exp_5_2"];
$dias_exp_5_2 = $_REQUEST["dias_exp_5_2"];
$observaciones_exp_5_2 = $_REQUEST["observaciones_exp_5_2"];

//Modulo 6
$cupo_mod_6 = $_REQUEST["cupo_mod_6"];
$fecha_inicio_mod_6 = $_REQUEST["fecha_inicio_mod_6"];
if(empty($fecha_inicio_mod_6)){$fecha_inicio_mod_6 = NULL;}
$fecha_fin_mod_6 = $_REQUEST["fecha_fin_mod_6"];
if(empty($fecha_fin_mod_6)){$fecha_fin_mod_6 = NULL;}
$observaciones_mod_6 = $_REQUEST["observaciones_mod_6"];

$nombre_especialista_6_1 = $_REQUEST["nombre_especialista_6_1"];
if(empty($nombre_especialista_6_1)){$nombre_especialista_6_1 = NULL;}
$horas_experto_6_1 = $_REQUEST["horas_experto_6_1"];
if(empty($horas_experto_6_1)){$horas_experto_6_1 = NULL;}
$tipo_experto_6_1 = $_REQUEST["tipo_experto_6_1"];
$pago_experto_6_1 = $_REQUEST["pago_experto_6_1"];
$fecha_ini_exp_6_1 = $_REQUEST["fecha_ini_exp_6_1"];
if(empty($fecha_ini_exp_6_1)){$fecha_ini_exp_6_1 = NULL;}
$fecha_fin_exp_6_1 = $_REQUEST["fecha_fin_exp_6_1"];
if(empty($fecha_fin_exp_6_1)){$fecha_fin_exp_6_1 = NULL;}
$hora_ini_exp_6_1 = $_REQUEST["hora_ini_exp_6_1"];
$hora_fin_exp_6_1 = $_REQUEST["hora_fin_exp_6_1"];
$dias_exp_6_1 = $_REQUEST["dias_exp_6_1"];
$observaciones_exp_6_1 = $_REQUEST["observaciones_exp_6_1"];

$nombre_especialista_6_2 = $_REQUEST["nombre_especialista_6_2"];
if(empty($nombre_especialista_6_2)){$nombre_especialista_6_2 = NULL;}
$horas_experto_6_2 = $_REQUEST["horas_experto_6_2"];
if(empty($horas_experto_6_2)){$horas_experto_6_2 = NULL;}
$tipo_experto_6_2 = $_REQUEST["tipo_experto_6_2"];
$pago_experto_6_2 = $_REQUEST["pago_experto_6_2"];
$fecha_ini_exp_6_2 = $_REQUEST["fecha_ini_exp_6_2"];
if(empty($fecha_ini_exp_6_2)){$fecha_ini_exp_6_2 = NULL;}
$fecha_fin_exp_6_2 = $_REQUEST["fecha_fin_exp_6_2"];
if(empty($fecha_fin_exp_6_2)){$fecha_fin_exp_6_2 = NULL;}
$hora_ini_exp_6_2 = $_REQUEST["hora_ini_exp_6_2"];
$hora_fin_exp_6_2 = $_REQUEST["hora_fin_exp_6_2"];
$dias_exp_6_2 = $_REQUEST["dias_exp_6_2"];
$observaciones_exp_6_2 = $_REQUEST["observaciones_exp_6_2"];

//Modulo 7
$cupo_mod_7 = $_REQUEST["cupo_mod_7"];
$fecha_inicio_mod_7 = $_REQUEST["fecha_inicio_mod_7"];
if(empty($fecha_inicio_mod_7)){$fecha_inicio_mod_7 = NULL;}
$fecha_fin_mod_7 = $_REQUEST["fecha_fin_mod_7"];
if(empty($fecha_fin_mod_7)){$fecha_fin_mod_7 = NULL;}
$observaciones_mod_7 = $_REQUEST["observaciones_mod_7"];

$nombre_especialista_7_1 = $_REQUEST["nombre_especialista_7_1"];
if(empty($nombre_especialista_7_1)){$nombre_especialista_7_1 = NULL;}
$horas_experto_7_1 = $_REQUEST["horas_experto_7_1"];
if(empty($horas_experto_7_1)){$horas_experto_7_1 = NULL;}
$tipo_experto_7_1 = $_REQUEST["tipo_experto_7_1"];
$pago_experto_7_1 = $_REQUEST["pago_experto_7_1"];
$fecha_ini_exp_7_1 = $_REQUEST["fecha_ini_exp_7_1"];
if(empty($fecha_ini_exp_7_1)){$fecha_ini_exp_7_1 = NULL;}
$fecha_fin_exp_7_1 = $_REQUEST["fecha_fin_exp_7_1"];
if(empty($fecha_fin_exp_7_1)){$fecha_fin_exp_7_1 = NULL;}
$hora_ini_exp_7_1 = $_REQUEST["hora_ini_exp_7_1"];
$hora_fin_exp_7_1 = $_REQUEST["hora_fin_exp_7_1"];
$dias_exp_7_1 = $_REQUEST["dias_exp_7_1"];
$observaciones_exp_7_1 = $_REQUEST["observaciones_exp_7_1"];

$nombre_especialista_7_2 = $_REQUEST["nombre_especialista_7_2"];
if(empty($nombre_especialista_7_2)){$nombre_especialista_7_2 = NULL;}
$horas_experto_7_2 = $_REQUEST["horas_experto_7_2"];
if(empty($horas_experto_7_2)){$horas_experto_7_2 = NULL;}
$tipo_experto_7_2 = $_REQUEST["tipo_experto_7_2"];
$pago_experto_7_2 = $_REQUEST["pago_experto_7_2"];
$fecha_ini_exp_7_2 = $_REQUEST["fecha_ini_exp_7_2"];
if(empty($fecha_ini_exp_7_2)){$fecha_ini_exp_7_2 = NULL;}
$fecha_fin_exp_7_2 = $_REQUEST["fecha_fin_exp_7_2"];
if(empty($fecha_fin_exp_7_2)){$fecha_fin_exp_7_2 = NULL;}
$hora_ini_exp_7_2 = $_REQUEST["hora_ini_exp_7_2"];
$hora_fin_exp_7_2 = $_REQUEST["hora_fin_exp_7_2"];
$dias_exp_7_2 = $_REQUEST["dias_exp_7_2"];
$observaciones_exp_7_2 = $_REQUEST["observaciones_exp_7_2"];

//Modulo 8
$cupo_mod_8 = $_REQUEST["cupo_mod_8"];
$fecha_inicio_mod_8 = $_REQUEST["fecha_inicio_mod_8"];
if(empty($fecha_inicio_mod_8)){$fecha_inicio_mod_8 = NULL;}
$fecha_fin_mod_8 = $_REQUEST["fecha_fin_mod_8"];
if(empty($fecha_fin_mod_8)){$fecha_fin_mod_8 = NULL;}
$observaciones_mod_8 = $_REQUEST["observaciones_mod_8"];

$nombre_especialista_8_1 = $_REQUEST["nombre_especialista_8_1"];
if(empty($nombre_especialista_8_1)){$nombre_especialista_8_1 = NULL;}
$horas_experto_8_1 = $_REQUEST["horas_experto_8_1"];
if(empty($horas_experto_8_1)){$horas_experto_8_1 = NULL;}
$tipo_experto_8_1 = $_REQUEST["tipo_experto_8_1"];
$pago_experto_8_1 = $_REQUEST["pago_experto_8_1"];
$fecha_ini_exp_8_1 = $_REQUEST["fecha_ini_exp_8_1"];
if(empty($fecha_ini_exp_8_1)){$fecha_ini_exp_8_1 = NULL;}
$fecha_fin_exp_8_1 = $_REQUEST["fecha_fin_exp_8_1"];
if(empty($fecha_fin_exp_8_1)){$fecha_fin_exp_8_1 = NULL;}
$hora_ini_exp_8_1 = $_REQUEST["hora_ini_exp_8_1"];
$hora_fin_exp_8_1 = $_REQUEST["hora_fin_exp_8_1"];
$dias_exp_8_1 = $_REQUEST["dias_exp_8_1"];
$observaciones_exp_8_1 = $_REQUEST["observaciones_exp_8_1"];

$nombre_especialista_8_2 = $_REQUEST["nombre_especialista_8_2"];
if(empty($nombre_especialista_8_2)){$nombre_especialista_8_2 = NULL;}
$horas_experto_8_2 = $_REQUEST["horas_experto_8_2"];
if(empty($horas_experto_8_2)){$horas_experto_8_2 = NULL;}
$tipo_experto_8_2 = $_REQUEST["tipo_experto_8_2"];
$pago_experto_8_2 = $_REQUEST["pago_experto_8_2"];
$fecha_ini_exp_8_2 = $_REQUEST["fecha_ini_exp_8_2"];
if(empty($fecha_ini_exp_8_2)){$fecha_ini_exp_8_2 = NULL;}
$fecha_fin_exp_8_2 = $_REQUEST["fecha_fin_exp_8_2"];
if(empty($fecha_fin_exp_8_2)){$fecha_fin_exp_8_2 = NULL;}
$hora_ini_exp_8_2 = $_REQUEST["hora_ini_exp_8_2"];
$hora_fin_exp_8_2 = $_REQUEST["hora_fin_exp_8_2"];
$dias_exp_8_2 = $_REQUEST["dias_exp_8_2"];
$observaciones_exp_8_2 = $_REQUEST["observaciones_exp_8_2"];

//Modulo 9
$cupo_mod_9 = $_REQUEST["cupo_mod_9"];
$fecha_inicio_mod_9 = $_REQUEST["fecha_inicio_mod_9"];
if(empty($fecha_inicio_mod_9)){$fecha_inicio_mod_9 = NULL;}
$fecha_fin_mod_9 = $_REQUEST["fecha_fin_mod_9"];
if(empty($fecha_fin_mod_9)){$fecha_fin_mod_9 = NULL;}
$observaciones_mod_9 = $_REQUEST["observaciones_mod_9"];

$nombre_especialista_9_1 = $_REQUEST["nombre_especialista_9_1"];
if(empty($nombre_especialista_9_1)){$nombre_especialista_9_1 = NULL;}
$horas_experto_9_1 = $_REQUEST["horas_experto_9_1"];
if(empty($horas_experto_9_1)){$horas_experto_9_1 = NULL;}
$tipo_experto_9_1 = $_REQUEST["tipo_experto_9_1"];
$pago_experto_9_1 = $_REQUEST["pago_experto_9_1"];
$fecha_ini_exp_9_1 = $_REQUEST["fecha_ini_exp_9_1"];
if(empty($fecha_ini_exp_9_1)){$fecha_ini_exp_9_1 = NULL;}
$fecha_fin_exp_9_1 = $_REQUEST["fecha_fin_exp_9_1"];
if(empty($fecha_fin_exp_9_1)){$fecha_fin_exp_9_1 = NULL;}
$hora_ini_exp_9_1 = $_REQUEST["hora_ini_exp_9_1"];
$hora_fin_exp_9_1 = $_REQUEST["hora_fin_exp_9_1"];
$dias_exp_9_1 = $_REQUEST["dias_exp_9_1"];
$observaciones_exp_9_1 = $_REQUEST["observaciones_exp_9_1"];

$nombre_especialista_9_2 = $_REQUEST["nombre_especialista_9_2"];
if(empty($nombre_especialista_9_2)){$nombre_especialista_9_2 = NULL;}
$horas_experto_9_2 = $_REQUEST["horas_experto_9_2"];
if(empty($horas_experto_9_2)){$horas_experto_9_2 = NULL;}
$tipo_experto_9_2 = $_REQUEST["tipo_experto_9_2"];
$pago_experto_9_2 = $_REQUEST["pago_experto_9_2"];
$fecha_ini_exp_9_2 = $_REQUEST["fecha_ini_exp_9_2"];
if(empty($fecha_ini_exp_9_2)){$fecha_ini_exp_9_2 = NULL;}
$fecha_fin_exp_9_2 = $_REQUEST["fecha_fin_exp_9_2"];
if(empty($fecha_fin_exp_9_2)){$fecha_fin_exp_9_2 = NULL;}
$hora_ini_exp_9_2 = $_REQUEST["hora_ini_exp_9_2"];
$hora_fin_exp_9_2 = $_REQUEST["hora_fin_exp_9_2"];
$dias_exp_9_2 = $_REQUEST["dias_exp_9_2"];
$observaciones_exp_9_2 = $_REQUEST["observaciones_exp_9_2"];

//Modulo 10
$cupo_mod_10 = $_REQUEST["cupo_mod_10"];
$fecha_inicio_mod_10 = $_REQUEST["fecha_inicio_mod_10"];
if(empty($fecha_inicio_mod_10)){$fecha_inicio_mod_10 = NULL;}
$fecha_fin_mod_10 = $_REQUEST["fecha_fin_mod_10"];
if(empty($fecha_fin_mod_10)){$fecha_fin_mod_10 = NULL;}
$observaciones_mod_10 = $_REQUEST["observaciones_mod_10"];

$nombre_especialista_10_1 = $_REQUEST["nombre_especialista_10_1"];
if(empty($nombre_especialista_10_1)){$nombre_especialista_10_1 = NULL;}
$horas_experto_10_1 = $_REQUEST["horas_experto_10_1"];
if(empty($horas_experto_10_1)){$horas_experto_10_1 = NULL;}
$tipo_experto_10_1 = $_REQUEST["tipo_experto_10_1"];
$pago_experto_10_1 = $_REQUEST["pago_experto_10_1"];
$fecha_ini_exp_10_1 = $_REQUEST["fecha_ini_exp_10_1"];
if(empty($fecha_ini_exp_10_1)){$fecha_ini_exp_10_1 = NULL;}
$fecha_fin_exp_10_1 = $_REQUEST["fecha_fin_exp_10_1"];
if(empty($fecha_fin_exp_10_1)){$fecha_fin_exp_10_1 = NULL;}
$hora_ini_exp_10_1 = $_REQUEST["hora_ini_exp_10_1"];
$hora_fin_exp_10_1 = $_REQUEST["hora_fin_exp_10_1"];
$dias_exp_10_1 = $_REQUEST["dias_exp_10_1"];
$observaciones_exp_10_1 = $_REQUEST["observaciones_exp_10_1"];

$nombre_especialista_10_2 = $_REQUEST["nombre_especialista_10_2"];
if(empty($nombre_especialista_10_2)){$nombre_especialista_10_2 = NULL;}
$horas_experto_10_2 = $_REQUEST["horas_experto_10_2"];
if(empty($horas_experto_10_2)){$horas_experto_10_2 = NULL;}
$tipo_experto_10_2 = $_REQUEST["tipo_experto_10_2"];
$pago_experto_10_2 = $_REQUEST["pago_experto_10_2"];
$fecha_ini_exp_10_2 = $_REQUEST["fecha_ini_exp_10_2"];
if(empty($fecha_ini_exp_10_2)){$fecha_ini_exp_10_2 = NULL;}
$fecha_fin_exp_10_2 = $_REQUEST["fecha_fin_exp_10_2"];
if(empty($fecha_fin_exp_10_2)){$fecha_fin_exp_10_2 = NULL;}
$hora_ini_exp_10_2 = $_REQUEST["hora_ini_exp_10_2"];
$hora_fin_exp_10_2 = $_REQUEST["hora_fin_exp_10_2"];
$dias_exp_10_2 = $_REQUEST["dias_exp_10_2"];
$observaciones_exp_10_2 = $_REQUEST["observaciones_exp_10_2"];

//Modulo 11
$cupo_mod_11 = $_REQUEST["cupo_mod_11"];
$fecha_inicio_mod_11 = $_REQUEST["fecha_inicio_mod_11"];
if(empty($fecha_inicio_mod_11)){$fecha_inicio_mod_11 = NULL;}
$fecha_fin_mod_11 = $_REQUEST["fecha_fin_mod_11"];
if(empty($fecha_fin_mod_11)){$fecha_fin_mod_11 = NULL;}
$observaciones_mod_11 = $_REQUEST["observaciones_mod_11"];

$nombre_especialista_11_1 = $_REQUEST["nombre_especialista_11_1"];
if(empty($nombre_especialista_11_1)){$nombre_especialista_11_1 = NULL;}
$horas_experto_11_1 = $_REQUEST["horas_experto_11_1"];
if(empty($horas_experto_11_1)){$horas_experto_11_1 = NULL;}
$tipo_experto_11_1 = $_REQUEST["tipo_experto_11_1"];
$pago_experto_11_1 = $_REQUEST["pago_experto_11_1"];
$fecha_ini_exp_11_1 = $_REQUEST["fecha_ini_exp_11_1"];
if(empty($fecha_ini_exp_11_1)){$fecha_ini_exp_11_1 = NULL;}
$fecha_fin_exp_11_1 = $_REQUEST["fecha_fin_exp_11_1"];
if(empty($fecha_fin_exp_11_1)){$fecha_fin_exp_11_1 = NULL;}
$hora_ini_exp_11_1 = $_REQUEST["hora_ini_exp_11_1"];
$hora_fin_exp_11_1 = $_REQUEST["hora_fin_exp_11_1"];
$dias_exp_11_1 = $_REQUEST["dias_exp_11_1"];
$observaciones_exp_11_1 = $_REQUEST["observaciones_exp_11_1"];

$nombre_especialista_11_2 = $_REQUEST["nombre_especialista_11_2"];
if(empty($nombre_especialista_11_2)){$nombre_especialista_11_2 = NULL;}
$horas_experto_11_2 = $_REQUEST["horas_experto_11_2"];
if(empty($horas_experto_11_2)){$horas_experto_11_2 = NULL;}
$tipo_experto_11_2 = $_REQUEST["tipo_experto_11_2"];
$pago_experto_11_2 = $_REQUEST["pago_experto_11_2"];
$fecha_ini_exp_11_2 = $_REQUEST["fecha_ini_exp_11_2"];
if(empty($fecha_ini_exp_11_2)){$fecha_ini_exp_11_2 = NULL;}
$fecha_fin_exp_11_2 = $_REQUEST["fecha_fin_exp_11_2"];
if(empty($fecha_fin_exp_11_2)){$fecha_fin_exp_11_2 = NULL;}
$hora_ini_exp_11_2 = $_REQUEST["hora_ini_exp_11_2"];
$hora_fin_exp_11_2 = $_REQUEST["hora_fin_exp_11_2"];
$dias_exp_11_2 = $_REQUEST["dias_exp_11_2"];
$observaciones_exp_11_2 = $_REQUEST["observaciones_exp_11_2"];

//Modulo 12
$cupo_mod_12 = $_REQUEST["cupo_mod_12"];
$fecha_inicio_mod_12 = $_REQUEST["fecha_inicio_mod_12"];
if(empty($fecha_inicio_mod_12)){$fecha_inicio_mod_12 = NULL;}
$fecha_fin_mod_12 = $_REQUEST["fecha_fin_mod_12"];
if(empty($fecha_fin_mod_12)){$fecha_fin_mod_12 = NULL;}
$observaciones_mod_12 = $_REQUEST["observaciones_mod_12"];

$nombre_especialista_12_1 = $_REQUEST["nombre_especialista_12_1"];
if(empty($nombre_especialista_12_1)){$nombre_especialista_12_1 = NULL;}
$horas_experto_12_1 = $_REQUEST["horas_experto_12_1"];
if(empty($horas_experto_12_1)){$horas_experto_12_1 = NULL;}
$tipo_experto_12_1 = $_REQUEST["tipo_experto_12_1"];
$pago_experto_12_1 = $_REQUEST["pago_experto_12_1"];
$fecha_ini_exp_12_1 = $_REQUEST["fecha_ini_exp_12_1"];
if(empty($fecha_ini_exp_12_1)){$fecha_ini_exp_12_1 = NULL;}
$fecha_fin_exp_12_1 = $_REQUEST["fecha_fin_exp_12_1"];
if(empty($fecha_fin_exp_12_1)){$fecha_fin_exp_12_1 = NULL;}
$hora_ini_exp_12_1 = $_REQUEST["hora_ini_exp_12_1"];
$hora_fin_exp_12_1 = $_REQUEST["hora_fin_exp_12_1"];
$dias_exp_12_1 = $_REQUEST["dias_exp_12_1"];
$observaciones_exp_12_1 = $_REQUEST["observaciones_exp_12_1"];

$nombre_especialista_12_2 = $_REQUEST["nombre_especialista_12_2"];
if(empty($nombre_especialista_12_2)){$nombre_especialista_12_2 = NULL;}
$horas_experto_12_2 = $_REQUEST["horas_experto_12_2"];
if(empty($horas_experto_12_2)){$horas_experto_12_2 = NULL;}
$tipo_experto_12_2 = $_REQUEST["tipo_experto_12_2"];
$pago_experto_12_2 = $_REQUEST["pago_experto_12_2"];
$fecha_ini_exp_12_2 = $_REQUEST["fecha_ini_exp_12_2"];
if(empty($fecha_ini_exp_12_2)){$fecha_ini_exp_12_2 = NULL;}
$fecha_fin_exp_12_2 = $_REQUEST["fecha_fin_exp_12_2"];
if(empty($fecha_fin_exp_12_2)){$fecha_fin_exp_12_2 = NULL;}
$hora_ini_exp_12_2 = $_REQUEST["hora_ini_exp_12_2"];
$hora_fin_exp_12_2 = $_REQUEST["hora_fin_exp_12_2"];
$dias_exp_12_2 = $_REQUEST["dias_exp_12_2"];
$observaciones_exp_12_2 = $_REQUEST["observaciones_exp_12_2"];

//Modulo 13
$cupo_mod_13 = $_REQUEST["cupo_mod_13"];
$fecha_inicio_mod_13 = $_REQUEST["fecha_inicio_mod_13"];
if(empty($fecha_inicio_mod_13)){$fecha_inicio_mod_13 = NULL;}
$fecha_fin_mod_13 = $_REQUEST["fecha_fin_mod_13"];
if(empty($fecha_fin_mod_13)){$fecha_fin_mod_13 = NULL;}
$observaciones_mod_13 = $_REQUEST["observaciones_mod_13"];

$nombre_especialista_13_1 = $_REQUEST["nombre_especialista_13_1"];
if(empty($nombre_especialista_13_1)){$nombre_especialista_13_1 = NULL;}
$horas_experto_13_1 = $_REQUEST["horas_experto_13_1"];
if(empty($horas_experto_13_1)){$horas_experto_13_1 = NULL;}
$tipo_experto_13_1 = $_REQUEST["tipo_experto_13_1"];
$pago_experto_13_1 = $_REQUEST["pago_experto_13_1"];
$fecha_ini_exp_13_1 = $_REQUEST["fecha_ini_exp_13_1"];
if(empty($fecha_ini_exp_13_1)){$fecha_ini_exp_13_1 = NULL;}
$fecha_fin_exp_13_1 = $_REQUEST["fecha_fin_exp_13_1"];
if(empty($fecha_fin_exp_13_1)){$fecha_fin_exp_13_1 = NULL;}
$hora_ini_exp_13_1 = $_REQUEST["hora_ini_exp_13_1"];
$hora_fin_exp_13_1 = $_REQUEST["hora_fin_exp_13_1"];
$dias_exp_13_1 = $_REQUEST["dias_exp_13_1"];
$observaciones_exp_13_1 = $_REQUEST["observaciones_exp_13_1"];

$nombre_especialista_13_2 = $_REQUEST["nombre_especialista_13_2"];
if(empty($nombre_especialista_13_2)){$nombre_especialista_13_2 = NULL;}
$horas_experto_13_2 = $_REQUEST["horas_experto_13_2"];
if(empty($horas_experto_13_2)){$horas_experto_13_2 = NULL;}
$tipo_experto_13_2 = $_REQUEST["tipo_experto_13_2"];
$pago_experto_13_2 = $_REQUEST["pago_experto_13_2"];
$fecha_ini_exp_13_2 = $_REQUEST["fecha_ini_exp_13_2"];
if(empty($fecha_ini_exp_13_2)){$fecha_ini_exp_13_2 = NULL;}
$fecha_fin_exp_13_2 = $_REQUEST["fecha_fin_exp_13_2"];
if(empty($fecha_fin_exp_13_2)){$fecha_fin_exp_13_2 = NULL;}
$hora_ini_exp_13_2 = $_REQUEST["hora_ini_exp_13_2"];
$hora_fin_exp_13_2 = $_REQUEST["hora_fin_exp_13_2"];
$dias_exp_13_2 = $_REQUEST["dias_exp_13_2"];
$observaciones_exp_13_2 = $_REQUEST["observaciones_exp_13_2"];

//Modulo 14
$cupo_mod_14 = $_REQUEST["cupo_mod_14"];
$fecha_inicio_mod_14 = $_REQUEST["fecha_inicio_mod_14"];
if(empty($fecha_inicio_mod_14)){$fecha_inicio_mod_14 = NULL;}
$fecha_fin_mod_14 = $_REQUEST["fecha_fin_mod_14"];
if(empty($fecha_fin_mod_14)){$fecha_fin_mod_14 = NULL;}
$observaciones_mod_14 = $_REQUEST["observaciones_mod_14"];

$nombre_especialista_14_1 = $_REQUEST["nombre_especialista_14_1"];
if(empty($nombre_especialista_14_1)){$nombre_especialista_14_1 = NULL;}
$horas_experto_14_1 = $_REQUEST["horas_experto_14_1"];
if(empty($horas_experto_14_1)){$horas_experto_14_1 = NULL;}
$tipo_experto_14_1 = $_REQUEST["tipo_experto_14_1"];
$pago_experto_14_1 = $_REQUEST["pago_experto_14_1"];
$fecha_ini_exp_14_1 = $_REQUEST["fecha_ini_exp_14_1"];
if(empty($fecha_ini_exp_14_1)){$fecha_ini_exp_14_1 = NULL;}
$fecha_fin_exp_14_1 = $_REQUEST["fecha_fin_exp_14_1"];
if(empty($fecha_fin_exp_14_1)){$fecha_fin_exp_14_1 = NULL;}
$hora_ini_exp_14_1 = $_REQUEST["hora_ini_exp_14_1"];
$hora_fin_exp_14_1 = $_REQUEST["hora_fin_exp_14_1"];
$dias_exp_14_1 = $_REQUEST["dias_exp_14_1"];
$observaciones_exp_14_1 = $_REQUEST["observaciones_exp_14_1"];

$nombre_especialista_14_2 = $_REQUEST["nombre_especialista_14_2"];
if(empty($nombre_especialista_14_2)){$nombre_especialista_14_2 = NULL;}
$horas_experto_14_2 = $_REQUEST["horas_experto_14_2"];
if(empty($horas_experto_14_2)){$horas_experto_14_2 = NULL;}
$tipo_experto_14_2 = $_REQUEST["tipo_experto_14_2"];
$pago_experto_14_2 = $_REQUEST["pago_experto_14_2"];
$fecha_ini_exp_14_2 = $_REQUEST["fecha_ini_exp_14_2"];
if(empty($fecha_ini_exp_14_2)){$fecha_ini_exp_14_2 = NULL;}
$fecha_fin_exp_14_2 = $_REQUEST["fecha_fin_exp_14_2"];
if(empty($fecha_fin_exp_14_2)){$fecha_fin_exp_14_2 = NULL;}
$hora_ini_exp_14_2 = $_REQUEST["hora_ini_exp_14_2"];
$hora_fin_exp_14_2 = $_REQUEST["hora_fin_exp_14_2"];
$dias_exp_14_2 = $_REQUEST["dias_exp_14_2"];
$observaciones_exp_14_2 = $_REQUEST["observaciones_exp_14_2"];

//Modulo 15
$cupo_mod_15 = $_REQUEST["cupo_mod_15"];
$fecha_inicio_mod_15 = $_REQUEST["fecha_inicio_mod_15"];
if(empty($fecha_inicio_mod_15)){$fecha_inicio_mod_15 = NULL;}
$fecha_fin_mod_15 = $_REQUEST["fecha_fin_mod_15"];
if(empty($fecha_fin_mod_15)){$fecha_fin_mod_15 = NULL;}
$observaciones_mod_15 = $_REQUEST["observaciones_mod_15"];

$nombre_especialista_15_1 = $_REQUEST["nombre_especialista_15_1"];
if(empty($nombre_especialista_15_1)){$nombre_especialista_15_1 = NULL;}
$horas_experto_15_1 = $_REQUEST["horas_experto_15_1"];
if(empty($horas_experto_15_1)){$horas_experto_15_1 = NULL;}
$tipo_experto_15_1 = $_REQUEST["tipo_experto_15_1"];
$pago_experto_15_1 = $_REQUEST["pago_experto_15_1"];
$fecha_ini_exp_15_1 = $_REQUEST["fecha_ini_exp_15_1"];
if(empty($fecha_ini_exp_15_1)){$fecha_ini_exp_15_1 = NULL;}
$fecha_fin_exp_15_1 = $_REQUEST["fecha_fin_exp_15_1"];
if(empty($fecha_fin_exp_15_1)){$fecha_fin_exp_15_1 = NULL;}
$hora_ini_exp_15_1 = $_REQUEST["hora_ini_exp_15_1"];
$hora_fin_exp_15_1 = $_REQUEST["hora_fin_exp_15_1"];
$dias_exp_15_1 = $_REQUEST["dias_exp_15_1"];
$observaciones_exp_15_1 = $_REQUEST["observaciones_exp_15_1"];

$nombre_especialista_15_2 = $_REQUEST["nombre_especialista_15_2"];
if(empty($nombre_especialista_15_2)){$nombre_especialista_15_2 = NULL;}
$horas_experto_15_2 = $_REQUEST["horas_experto_15_2"];
if(empty($horas_experto_15_2)){$horas_experto_15_2 = NULL;}
$tipo_experto_15_2 = $_REQUEST["tipo_experto_15_2"];
$pago_experto_15_2 = $_REQUEST["pago_experto_15_2"];
$fecha_ini_exp_15_2 = $_REQUEST["fecha_ini_exp_15_2"];
if(empty($fecha_ini_exp_15_2)){$fecha_ini_exp_15_2 = NULL;}
$fecha_fin_exp_15_2 = $_REQUEST["fecha_fin_exp_15_2"];
if(empty($fecha_fin_exp_15_2)){$fecha_fin_exp_15_2 = NULL;}
$hora_ini_exp_15_2 = $_REQUEST["hora_ini_exp_15_2"];
$hora_fin_exp_15_2 = $_REQUEST["hora_fin_exp_15_2"];
$dias_exp_15_2 = $_REQUEST["dias_exp_15_2"];
$observaciones_exp_15_2 = $_REQUEST["observaciones_exp_15_2"];

//Modulo 16
$cupo_mod_16 = $_REQUEST["cupo_mod_16"];
$fecha_inicio_mod_16 = $_REQUEST["fecha_inicio_mod_16"];
if(empty($fecha_inicio_mod_16)){$fecha_inicio_mod_16 = NULL;}
$fecha_fin_mod_16 = $_REQUEST["fecha_fin_mod_16"];
if(empty($fecha_fin_mod_16)){$fecha_fin_mod_16 = NULL;}
$observaciones_mod_16 = $_REQUEST["observaciones_mod_16"];

$nombre_especialista_16_1 = $_REQUEST["nombre_especialista_16_1"];
if(empty($nombre_especialista_16_1)){$nombre_especialista_16_1 = NULL;}
$horas_experto_16_1 = $_REQUEST["horas_experto_16_1"];
if(empty($horas_experto_16_1)){$horas_experto_16_1 = NULL;}
$tipo_experto_16_1 = $_REQUEST["tipo_experto_16_1"];
$pago_experto_16_1 = $_REQUEST["pago_experto_16_1"];
$fecha_ini_exp_16_1 = $_REQUEST["fecha_ini_exp_16_1"];
if(empty($fecha_ini_exp_16_1)){$fecha_ini_exp_16_1 = NULL;}
$fecha_fin_exp_16_1 = $_REQUEST["fecha_fin_exp_16_1"];
if(empty($fecha_fin_exp_16_1)){$fecha_fin_exp_16_1 = NULL;}
$hora_ini_exp_16_1 = $_REQUEST["hora_ini_exp_16_1"];
$hora_fin_exp_16_1 = $_REQUEST["hora_fin_exp_16_1"];
$dias_exp_16_1 = $_REQUEST["dias_exp_16_1"];
$observaciones_exp_16_1 = $_REQUEST["observaciones_exp_16_1"];

$nombre_especialista_16_2 = $_REQUEST["nombre_especialista_16_2"];
if(empty($nombre_especialista_16_2)){$nombre_especialista_16_2 = NULL;}
$horas_experto_16_2 = $_REQUEST["horas_experto_16_2"];
if(empty($horas_experto_16_2)){$horas_experto_16_2 = NULL;}
$tipo_experto_16_2 = $_REQUEST["tipo_experto_16_2"];
$pago_experto_16_2 = $_REQUEST["pago_experto_16_2"];
$fecha_ini_exp_16_2 = $_REQUEST["fecha_ini_exp_16_2"];
if(empty($fecha_ini_exp_16_2)){$fecha_ini_exp_16_2 = NULL;}
$fecha_fin_exp_16_2 = $_REQUEST["fecha_fin_exp_16_2"];
if(empty($fecha_fin_exp_16_2)){$fecha_fin_exp_16_2 = NULL;}
$hora_ini_exp_16_2 = $_REQUEST["hora_ini_exp_16_2"];
$hora_fin_exp_16_2 = $_REQUEST["hora_fin_exp_16_2"];
$dias_exp_16_2 = $_REQUEST["dias_exp_16_2"];
$observaciones_exp_16_2 = $_REQUEST["observaciones_exp_16_2"];

//Modulo 17
$cupo_mod_17 = $_REQUEST["cupo_mod_17"];
$fecha_inicio_mod_17 = $_REQUEST["fecha_inicio_mod_17"];
if(empty($fecha_inicio_mod_17)){$fecha_inicio_mod_17 = NULL;}
$fecha_fin_mod_17 = $_REQUEST["fecha_fin_mod_17"];
if(empty($fecha_fin_mod_17)){$fecha_fin_mod_17 = NULL;}
$observaciones_mod_17 = $_REQUEST["observaciones_mod_17"];

$nombre_especialista_17_1 = $_REQUEST["nombre_especialista_17_1"];
if(empty($nombre_especialista_17_1)){$nombre_especialista_17_1 = NULL;}
$horas_experto_17_1 = $_REQUEST["horas_experto_17_1"];
if(empty($horas_experto_17_1)){$horas_experto_17_1 = NULL;}
$tipo_experto_17_1 = $_REQUEST["tipo_experto_17_1"];
$pago_experto_17_1 = $_REQUEST["pago_experto_17_1"];
$fecha_ini_exp_17_1 = $_REQUEST["fecha_ini_exp_17_1"];
if(empty($fecha_ini_exp_17_1)){$fecha_ini_exp_17_1 = NULL;}
$fecha_fin_exp_17_1 = $_REQUEST["fecha_fin_exp_17_1"];
if(empty($fecha_fin_exp_17_1)){$fecha_fin_exp_17_1 = NULL;}
$hora_ini_exp_17_1 = $_REQUEST["hora_ini_exp_17_1"];
$hora_fin_exp_17_1 = $_REQUEST["hora_fin_exp_17_1"];
$dias_exp_17_1 = $_REQUEST["dias_exp_17_1"];
$observaciones_exp_17_1 = $_REQUEST["observaciones_exp_17_1"];

$nombre_especialista_17_2 = $_REQUEST["nombre_especialista_17_2"];
if(empty($nombre_especialista_17_2)){$nombre_especialista_17_2 = NULL;}
$horas_experto_17_2 = $_REQUEST["horas_experto_17_2"];
if(empty($horas_experto_17_2)){$horas_experto_17_2 = NULL;}
$tipo_experto_17_2 = $_REQUEST["tipo_experto_17_2"];
$pago_experto_17_2 = $_REQUEST["pago_experto_17_2"];
$fecha_ini_exp_17_2 = $_REQUEST["fecha_ini_exp_17_2"];
if(empty($fecha_ini_exp_17_2)){$fecha_ini_exp_17_2 = NULL;}
$fecha_fin_exp_17_2 = $_REQUEST["fecha_fin_exp_17_2"];
if(empty($fecha_fin_exp_17_2)){$fecha_fin_exp_17_2 = NULL;}
$hora_ini_exp_17_2 = $_REQUEST["hora_ini_exp_17_2"];
$hora_fin_exp_17_2 = $_REQUEST["hora_fin_exp_17_2"];
$dias_exp_17_2 = $_REQUEST["dias_exp_17_2"];
$observaciones_exp_17_2 = $_REQUEST["observaciones_exp_17_2"];

//Modulo 18
$cupo_mod_18 = $_REQUEST["cupo_mod_18"];
$fecha_inicio_mod_18 = $_REQUEST["fecha_inicio_mod_18"];
if(empty($fecha_inicio_mod_18)){$fecha_inicio_mod_18 = NULL;}
$fecha_fin_mod_18 = $_REQUEST["fecha_fin_mod_18"];
if(empty($fecha_fin_mod_18)){$fecha_fin_mod_18 = NULL;}
$observaciones_mod_18 = $_REQUEST["observaciones_mod_18"];

$nombre_especialista_18_1 = $_REQUEST["nombre_especialista_18_1"];
if(empty($nombre_especialista_18_1)){$nombre_especialista_18_1 = NULL;}
$horas_experto_18_1 = $_REQUEST["horas_experto_18_1"];
if(empty($horas_experto_18_1)){$horas_experto_18_1 = NULL;}
$tipo_experto_18_1 = $_REQUEST["tipo_experto_18_1"];
$pago_experto_18_1 = $_REQUEST["pago_experto_18_1"];
$fecha_ini_exp_18_1 = $_REQUEST["fecha_ini_exp_18_1"];
if(empty($fecha_ini_exp_18_1)){$fecha_ini_exp_18_1 = NULL;}
$fecha_fin_exp_18_1 = $_REQUEST["fecha_fin_exp_18_1"];
if(empty($fecha_fin_exp_18_1)){$fecha_fin_exp_18_1 = NULL;}
$hora_ini_exp_18_1 = $_REQUEST["hora_ini_exp_18_1"];
$hora_fin_exp_18_1 = $_REQUEST["hora_fin_exp_18_1"];
$dias_exp_18_1 = $_REQUEST["dias_exp_18_1"];
$observaciones_exp_18_1 = $_REQUEST["observaciones_exp_18_1"];

$nombre_especialista_18_2 = $_REQUEST["nombre_especialista_18_2"];
if(empty($nombre_especialista_18_2)){$nombre_especialista_18_2 = NULL;}
$horas_experto_18_2 = $_REQUEST["horas_experto_18_2"];
if(empty($horas_experto_18_2)){$horas_experto_18_2 = NULL;}
$tipo_experto_18_2 = $_REQUEST["tipo_experto_18_2"];
$pago_experto_18_2 = $_REQUEST["pago_experto_18_2"];
$fecha_ini_exp_18_2 = $_REQUEST["fecha_ini_exp_18_2"];
if(empty($fecha_ini_exp_18_2)){$fecha_ini_exp_18_2 = NULL;}
$fecha_fin_exp_18_2 = $_REQUEST["fecha_fin_exp_18_2"];
if(empty($fecha_fin_exp_18_2)){$fecha_fin_exp_18_2 = NULL;}
$hora_ini_exp_18_2 = $_REQUEST["hora_ini_exp_18_2"];
$hora_fin_exp_18_2 = $_REQUEST["hora_fin_exp_18_2"];
$dias_exp_18_2 = $_REQUEST["dias_exp_18_2"];
$observaciones_exp_18_2 = $_REQUEST["observaciones_exp_18_2"];

//Modulo 19
$cupo_mod_19 = $_REQUEST["cupo_mod_19"];
$fecha_inicio_mod_19 = $_REQUEST["fecha_inicio_mod_19"];
if(empty($fecha_inicio_mod_19)){$fecha_inicio_mod_19 = NULL;}
$fecha_fin_mod_19 = $_REQUEST["fecha_fin_mod_19"];
if(empty($fecha_fin_mod_19)){$fecha_fin_mod_19 = NULL;}
$observaciones_mod_19 = $_REQUEST["observaciones_mod_19"];

$nombre_especialista_19_1 = $_REQUEST["nombre_especialista_19_1"];
if(empty($nombre_especialista_19_1)){$nombre_especialista_19_1 = NULL;}
$horas_experto_19_1 = $_REQUEST["horas_experto_19_1"];
if(empty($horas_experto_19_1)){$horas_experto_19_1 = NULL;}
$tipo_experto_19_1 = $_REQUEST["tipo_experto_19_1"];
$pago_experto_19_1 = $_REQUEST["pago_experto_19_1"];
$fecha_ini_exp_19_1 = $_REQUEST["fecha_ini_exp_19_1"];
if(empty($fecha_ini_exp_19_1)){$fecha_ini_exp_19_1 = NULL;}
$fecha_fin_exp_19_1 = $_REQUEST["fecha_fin_exp_19_1"];
if(empty($fecha_fin_exp_19_1)){$fecha_fin_exp_19_1 = NULL;}
$hora_ini_exp_19_1 = $_REQUEST["hora_ini_exp_19_1"];
$hora_fin_exp_19_1 = $_REQUEST["hora_fin_exp_19_1"];
$dias_exp_19_1 = $_REQUEST["dias_exp_19_1"];
$observaciones_exp_19_1 = $_REQUEST["observaciones_exp_19_1"];

$nombre_especialista_19_2 = $_REQUEST["nombre_especialista_19_2"];
if(empty($nombre_especialista_19_2)){$nombre_especialista_19_2 = NULL;}
$horas_experto_19_2 = $_REQUEST["horas_experto_19_2"];
if(empty($horas_experto_19_2)){$horas_experto_19_2 = NULL;}
$tipo_experto_19_2 = $_REQUEST["tipo_experto_19_2"];
$pago_experto_19_2 = $_REQUEST["pago_experto_19_2"];
$fecha_ini_exp_19_2 = $_REQUEST["fecha_ini_exp_19_2"];
if(empty($fecha_ini_exp_19_2)){$fecha_ini_exp_19_2 = NULL;}
$fecha_fin_exp_19_2 = $_REQUEST["fecha_fin_exp_19_2"];
if(empty($fecha_fin_exp_19_2)){$fecha_fin_exp_19_2 = NULL;}
$hora_ini_exp_19_2 = $_REQUEST["hora_ini_exp_19_2"];
$hora_fin_exp_19_2 = $_REQUEST["hora_fin_exp_19_2"];
$dias_exp_19_2 = $_REQUEST["dias_exp_19_2"];
$observaciones_exp_19_2 = $_REQUEST["observaciones_exp_19_2"];
 
//Modulo 20
$cupo_mod_20 = $_REQUEST["cupo_mod_20"];
$fecha_inicio_mod_20 = $_REQUEST["fecha_inicio_mod_20"];
if(empty($fecha_inicio_mod_20)){$fecha_inicio_mod_20 = NULL;}
$fecha_fin_mod_20 = $_REQUEST["fecha_fin_mod_20"];
if(empty($fecha_fin_mod_20)){$fecha_fin_mod_20 = NULL;}
$observaciones_mod_20 = $_REQUEST["observaciones_mod_20"];

$nombre_especialista_20_1 = $_REQUEST["nombre_especialista_20_1"];
if(empty($nombre_especialista_20_1)){$nombre_especialista_20_1 = NULL;}
$horas_experto_20_1 = $_REQUEST["horas_experto_20_1"];
if(empty($horas_experto_20_1)){$horas_experto_20_1 = NULL;}
$tipo_experto_20_1 = $_REQUEST["tipo_experto_20_1"];
$pago_experto_20_1 = $_REQUEST["pago_experto_20_1"];
$fecha_ini_exp_20_1 = $_REQUEST["fecha_ini_exp_20_1"];
if(empty($fecha_ini_exp_20_1)){$fecha_ini_exp_20_1 = NULL;}
$fecha_fin_exp_20_1 = $_REQUEST["fecha_fin_exp_20_1"];
if(empty($fecha_fin_exp_20_1)){$fecha_fin_exp_20_1 = NULL;}
$hora_ini_exp_20_1 = $_REQUEST["hora_ini_exp_20_1"];
$hora_fin_exp_20_1 = $_REQUEST["hora_fin_exp_20_1"];
$dias_exp_20_1 = $_REQUEST["dias_exp_20_1"];
$observaciones_exp_20_1 = $_REQUEST["observaciones_exp_20_1"];

$nombre_especialista_20_2 = $_REQUEST["nombre_especialista_20_2"];
if(empty($nombre_especialista_20_2)){$nombre_especialista_20_2 = NULL;}
$horas_experto_20_2 = $_REQUEST["horas_experto_20_2"];
if(empty($horas_experto_20_2)){$horas_experto_20_2 = NULL;}
$tipo_experto_20_2 = $_REQUEST["tipo_experto_20_2"]; 
$pago_experto_20_2 = $_REQUEST["pago_experto_20_2"];
$fecha_ini_exp_20_2 = $_REQUEST["fecha_ini_exp_20_2"];
if(empty($fecha_ini_exp_20_2)){$fecha_ini_exp_20_2 = NULL;}
$fecha_fin_exp_20_2 = $_REQUEST["fecha_fin_exp_20_2"];
if(empty($fecha_fin_exp_20_2)){$fecha_fin_exp_20_2 = NULL;}
$hora_ini_exp_20_2 = $_REQUEST["hora_ini_exp_20_2"];
$hora_fin_exp_20_2 = $_REQUEST["hora_fin_exp_20_2"];
$dias_exp_20_2 = $_REQUEST["dias_exp_20_2"];
$observaciones_exp_20_2 = $_REQUEST["observaciones_exp_20_2"];

// Coord 1
if (empty($hora_ini_coord_1)) { $hora_ini_coord_1 = "00:00:00"; }
if (empty($hora_fin_coord_1)) { $hora_fin_coord_1 = "00:00:00"; }

// Coord 2
if (empty($hora_ini_coord_2)) { $hora_ini_coord_2 = "00:00:00"; }
if (empty($hora_fin_coord_2)) { $hora_fin_coord_2 = "00:00:00"; }

// Coord 3
if (empty($hora_ini_coord_3)) { $hora_ini_coord_3 = "00:00:00"; }
if (empty($hora_fin_coord_3)) { $hora_fin_coord_3 = "00:00:00"; }

// Coord 4
if (empty($hora_ini_coord_4)) { $hora_ini_coord_4 = "00:00:00"; }
if (empty($hora_fin_coord_4)) { $hora_fin_coord_4 = "00:00:00"; }

// Coord 5
if (empty($hora_ini_coord_5)) { $hora_ini_coord_5 = "00:00:00"; }
if (empty($hora_fin_coord_5)) { $hora_fin_coord_5 = "00:00:00"; }

// Módulo 1, experto 1
if (empty($hora_ini_exp_1_1)) { $hora_ini_exp_1_1 = "00:00:00"; }
if (empty($hora_fin_exp_1_1)) { $hora_fin_exp_1_1 = "00:00:00"; }

// Módulo 1, experto 2
if (empty($hora_ini_exp_1_2)) { $hora_ini_exp_1_2 = "00:00:00"; }
if (empty($hora_fin_exp_1_2)) { $hora_fin_exp_1_2 = "00:00:00"; }

// Módulo 2, experto 1
if (empty($hora_ini_exp_2_1)) { $hora_ini_exp_2_1 = "00:00:00"; }
if (empty($hora_fin_exp_2_1)) { $hora_fin_exp_2_1 = "00:00:00"; }

// Módulo 2, experto 2
if (empty($hora_ini_exp_2_2)) { $hora_ini_exp_2_2 = "00:00:00"; }
if (empty($hora_fin_exp_2_2)) { $hora_fin_exp_2_2 = "00:00:00"; }

// Módulo 3, experto 1
if (empty($hora_ini_exp_3_1)) { $hora_ini_exp_3_1 = "00:00:00"; }
if (empty($hora_fin_exp_3_1)) { $hora_fin_exp_3_1 = "00:00:00"; }

// Módulo 3, experto 2
if (empty($hora_ini_exp_3_2)) { $hora_ini_exp_3_2 = "00:00:00"; }
if (empty($hora_fin_exp_3_2)) { $hora_fin_exp_3_2 = "00:00:00"; }

// Módulo 4, experto 1
if (empty($hora_ini_exp_4_1)) { $hora_ini_exp_4_1 = "00:00:00"; }
if (empty($hora_fin_exp_4_1)) { $hora_fin_exp_4_1 = "00:00:00"; }

// Módulo 4, experto 2
if (empty($hora_ini_exp_4_2)) { $hora_ini_exp_4_2 = "00:00:00"; }
if (empty($hora_fin_exp_4_2)) { $hora_fin_exp_4_2 = "00:00:00"; }

// Módulo 5, experto 1
if (empty($hora_ini_exp_5_1)) { $hora_ini_exp_5_1 = "00:00:00"; }
if (empty($hora_fin_exp_5_1)) { $hora_fin_exp_5_1 = "00:00:00"; }

// Módulo 5, experto 2
if (empty($hora_ini_exp_5_2)) { $hora_ini_exp_5_2 = "00:00:00"; }
if (empty($hora_fin_exp_5_2)) { $hora_fin_exp_5_2 = "00:00:00"; }

// Módulo 6, experto 1
if (empty($hora_ini_exp_6_1)) { $hora_ini_exp_6_1 = "00:00:00"; }
if (empty($hora_fin_exp_6_1)) { $hora_fin_exp_6_1 = "00:00:00"; }

// Módulo 6, experto 2
if (empty($hora_ini_exp_6_2)) { $hora_ini_exp_6_2 = "00:00:00"; }
if (empty($hora_fin_exp_6_2)) { $hora_fin_exp_6_2 = "00:00:00"; }

// Módulo 7, experto 1
if (empty($hora_ini_exp_7_1)) { $hora_ini_exp_7_1 = "00:00:00"; }
if (empty($hora_fin_exp_7_1)) { $hora_fin_exp_7_1 = "00:00:00"; }

// Módulo 7, experto 2
if (empty($hora_ini_exp_7_2)) { $hora_ini_exp_7_2 = "00:00:00"; }
if (empty($hora_fin_exp_7_2)) { $hora_fin_exp_7_2 = "00:00:00"; }

// Módulo 8, experto 1
if (empty($hora_ini_exp_8_1)) { $hora_ini_exp_8_1 = "00:00:00"; }
if (empty($hora_fin_exp_8_1)) { $hora_fin_exp_8_1 = "00:00:00"; }

// Módulo 8, experto 2
if (empty($hora_ini_exp_8_2)) { $hora_ini_exp_8_2 = "00:00:00"; }
if (empty($hora_fin_exp_8_2)) { $hora_fin_exp_8_2 = "00:00:00"; }

// Módulo 9, experto 1
if (empty($hora_ini_exp_9_1)) { $hora_ini_exp_9_1 = "00:00:00"; }
if (empty($hora_fin_exp_9_1)) { $hora_fin_exp_9_1 = "00:00:00"; }

// Módulo 9, experto 2
if (empty($hora_ini_exp_9_2)) { $hora_ini_exp_9_2 = "00:00:00"; }
if (empty($hora_fin_exp_9_2)) { $hora_fin_exp_9_2 = "00:00:00"; }

// Módulo 10, experto 1
if (empty($hora_ini_exp_10_1)) { $hora_ini_exp_10_1 = "00:00:00"; }
if (empty($hora_fin_exp_10_1)) { $hora_fin_exp_10_1 = "00:00:00"; }

// Módulo 10, experto 2
if (empty($hora_ini_exp_10_2)) { $hora_ini_exp_10_2 = "00:00:00"; }
if (empty($hora_fin_exp_10_2)) { $hora_fin_exp_10_2 = "00:00:00"; }

// Módulo 11, experto 1
if (empty($hora_ini_exp_11_1)) { $hora_ini_exp_11_1 = "00:00:00"; }
if (empty($hora_fin_exp_11_1)) { $hora_fin_exp_11_1 = "00:00:00"; }

// Módulo 11, experto 2
if (empty($hora_ini_exp_11_2)) { $hora_ini_exp_11_2 = "00:00:00"; }
if (empty($hora_fin_exp_11_2)) { $hora_fin_exp_11_2 = "00:00:00"; }

// Módulo 12, experto 1
if (empty($hora_ini_exp_12_1)) { $hora_ini_exp_12_1 = "00:00:00"; }
if (empty($hora_fin_exp_12_1)) { $hora_fin_exp_12_1 = "00:00:00"; }

// Módulo 12, experto 2
if (empty($hora_ini_exp_12_2)) { $hora_ini_exp_12_2 = "00:00:00"; }
if (empty($hora_fin_exp_12_2)) { $hora_fin_exp_12_2 = "00:00:00"; }

// Módulo 13, experto 1
if (empty($hora_ini_exp_13_1)) { $hora_ini_exp_13_1 = "00:00:00"; }
if (empty($hora_fin_exp_13_1)) { $hora_fin_exp_13_1 = "00:00:00"; }

// Módulo 13, experto 2
if (empty($hora_ini_exp_13_2)) { $hora_ini_exp_13_2 = "00:00:00"; }
if (empty($hora_fin_exp_13_2)) { $hora_fin_exp_13_2 = "00:00:00"; }

// Módulo 14, experto 1
if (empty($hora_ini_exp_14_1)) { $hora_ini_exp_14_1 = "00:00:00"; }
if (empty($hora_fin_exp_14_1)) { $hora_fin_exp_14_1 = "00:00:00"; }

// Módulo 14, experto 2
if (empty($hora_ini_exp_14_2)) { $hora_ini_exp_14_2 = "00:00:00"; }
if (empty($hora_fin_exp_14_2)) { $hora_fin_exp_14_2 = "00:00:00"; }

// Módulo 15, experto 1
if (empty($hora_ini_exp_15_1)) { $hora_ini_exp_15_1 = "00:00:00"; }
if (empty($hora_fin_exp_15_1)) { $hora_fin_exp_15_1 = "00:00:00"; }

// Módulo 15, experto 2
if (empty($hora_ini_exp_15_2)) { $hora_ini_exp_15_2 = "00:00:00"; }
if (empty($hora_fin_exp_15_2)) { $hora_fin_exp_15_2 = "00:00:00"; }

// Módulo 16, experto 1
if (empty($hora_ini_exp_16_1)) { $hora_ini_exp_16_1 = "00:00:00"; }
if (empty($hora_fin_exp_16_1)) { $hora_fin_exp_16_1 = "00:00:00"; }

// Módulo 16, experto 2
if (empty($hora_ini_exp_16_2)) { $hora_ini_exp_16_2 = "00:00:00"; }
if (empty($hora_fin_exp_16_2)) { $hora_fin_exp_16_2 = "00:00:00"; }

// Módulo 17, experto 1
if (empty($hora_ini_exp_17_1)) { $hora_ini_exp_17_1 = "00:00:00"; }
if (empty($hora_fin_exp_17_1)) { $hora_fin_exp_17_1 = "00:00:00"; }

// Módulo 17, experto 2
if (empty($hora_ini_exp_17_2)) { $hora_ini_exp_17_2 = "00:00:00"; }
if (empty($hora_fin_exp_17_2)) { $hora_fin_exp_17_2 = "00:00:00"; }

// Módulo 18, experto 1
if (empty($hora_ini_exp_18_1)) { $hora_ini_exp_18_1 = "00:00:00"; }
if (empty($hora_fin_exp_18_1)) { $hora_fin_exp_18_1 = "00:00:00"; }

// Módulo 18, experto 2
if (empty($hora_ini_exp_18_2)) { $hora_ini_exp_18_2 = "00:00:00"; }
if (empty($hora_fin_exp_18_2)) { $hora_fin_exp_18_2 = "00:00:00"; }

// Módulo 19, experto 1
if (empty($hora_ini_exp_19_1)) { $hora_ini_exp_19_1 = "00:00:00"; }
if (empty($hora_fin_exp_19_1)) { $hora_fin_exp_19_1 = "00:00:00"; }

// Módulo 19, experto 2
if (empty($hora_ini_exp_19_2)) { $hora_ini_exp_19_2 = "00:00:00"; }
if (empty($hora_fin_exp_19_2)) { $hora_fin_exp_19_2 = "00:00:00"; }

// Módulo 20, experto 1
if (empty($hora_ini_exp_20_1)) { $hora_ini_exp_20_1 = "00:00:00"; }
if (empty($hora_fin_exp_20_1)) { $hora_fin_exp_20_1 = "00:00:00"; }

// Módulo 20, experto 2
if (empty($hora_ini_exp_20_2)) { $hora_ini_exp_20_2 = "00:00:00"; }
if (empty($hora_fin_exp_20_2)) { $hora_fin_exp_20_2 = "00:00:00"; }


    $mysqli->begin_transaction(); 
    
    try {
        /*
        // Actualiza en tabla cuota curso 
        $stmt_4 = $mysqli->prepare("UPDATE arranque_diplomado
                                    SET cupo = ?, fecha_inicio = ?, fecha_fin = ?, hora_inicio = ?, hora_fin = ?, dias_impartir = ?, observaciones = ?,
                                        fk_usuario_coordinador_1 = ?, horas_coordinador_1 = ?, tipo_coordinador_1 = ?, pago_coordinador_1 = ?, fecha_inicio_coordinador_1 = ?, fecha_fin_coordinador_1 = ?, hora_inicio_coordinador_1 = ?, hora_fin_coordinador_1 = ?, dias_impartir_coordinador_1 = ?, observaciones_coordinador_1 = ?,
                                        fk_usuario_coordinador_2 = ?, horas_coordinador_2 = ?, tipo_coordinador_2 = ?, pago_coordinador_2 = ?, fecha_inicio_coordinador_2 = ?, fecha_fin_coordinador_2 = ?, hora_inicio_coordinador_2 = ?, hora_fin_coordinador_2 = ?, dias_impartir_coordinador_2 = ?, observaciones_coordinador_2 =?,
                                        fk_usuario_coordinador_3 = ?, horas_coordinador_3 = ?, tipo_coordinador_3 = ?, pago_coordinador_3 = ?, fecha_inicio_coordinador_3 = ?, fecha_fin_coordinador_3 = ?, hora_inicio_coordinador_3 = ?, hora_fin_coordinador_3 = ?, dias_impartir_coordinador_3 = ?, observaciones_coordinador_3 = ?,
                                        fk_usuario_coordinador_4 = ?, horas_coordinador_4 = ?, tipo_coordinador_4 = ?, pago_coordinador_4 = ?, fecha_inicio_coordinador_4 = ?, fecha_fin_coordinador_4 = ?, hora_inicio_coordinador_4 = ?, hora_fin_coordinador_4 = ?, dias_impartir_coordinador_4 = ?, observaciones_coordinador_4 = ?,
                                        fk_usuario_coordinador_5 = ?, horas_coordinador_5 = ?, tipo_coordinador_5 = ?, pago_coordinador_5 = ?, fecha_inicio_coordinador_5 = ?, fecha_fin_coordinador_5 = ?, hora_inicio_coordinador_5 = ?, hora_fin_coordinador_5 = ?, dias_impartir_coordinador_5 = ?, observaciones_coordinador_5 = ?,
                                        nombre_modulo_1 = ?, horas_modulo_1 = ?, folio_modulo_1 = ?, cupo_modulo_1 = ?, fecha_inicio_modulo_1 = ?, fecha_fin_modulo_1 = ?, observaciones_modulo_1 = ?,
                                        fk_experto_1_modulo_1 = ?, horas_experto_1_modulo_1 = ?, tipo_experto_1_modulo_1 = ?, pago_experto_1_modulo_1 = ?, fecha_inicio_experto_1_modulo_1 = ?, fecha_fin_experto_1_modulo_1 = ?, hora_inicio_experto_1_modulo_1 = ?, hora_fin_experto_1_modulo_1 = ?, dias_experto_1_modulo_1 = ?, observaciones_experto_1_modulo_1 = ?,
                                        fk_experto_2_modulo_1 = ?, horas_experto_2_modulo_1 = ?, tipo_experto_2_modulo_1 = ?, pago_experto_2_modulo_1 = ?, fecha_inicio_experto_2_modulo_1 = ?, fecha_fin_experto_2_modulo_1 = ?, hora_inicio_experto_2_modulo_1 = ?, hora_fin_experto_2_modulo_1 = ?, dias_experto_2_modulo_1 = ?, observaciones_experto_2_modulo_1 = ?,
                                        nombre_modulo_2 = ?, horas_modulo_2 = ?, folio_modulo_2 = ?, cupo_modulo_2 = ?, fecha_inicio_modulo_2 = ?, fecha_fin_modulo_2 = ?, observaciones_modulo_2 = ?,
                                        fk_experto_1_modulo_2 = ?, horas_experto_1_modulo_2 = ?, tipo_experto_1_modulo_2 = ?, pago_experto_1_modulo_2 = ?, fecha_inicio_experto_1_modulo_2 = ?, fecha_fin_experto_1_modulo_2 = ?, hora_inicio_experto_1_modulo_2 = ?, hora_fin_experto_1_modulo_2 = ?, dias_experto_1_modulo_2 = ?, observaciones_experto_1_modulo_2 = ?,
                                        fk_experto_2_modulo_2 = ?, horas_experto_2_modulo_2 = ?, tipo_experto_2_modulo_2 = ?, pago_experto_2_modulo_2 = ?, fecha_inicio_experto_2_modulo_2 = ?, fecha_fin_experto_2_modulo_2 = ?, hora_inicio_experto_2_modulo_2 = ?, hora_fin_experto_2_modulo_2 = ?, dias_experto_2_modulo_2 = ?, observaciones_experto_2_modulo_2 = ?,
                                        nombre_modulo_3 = ?, horas_modulo_3 = ?, folio_modulo_3 = ?, cupo_modulo_3 = ?, fecha_inicio_modulo_3 = ?, fecha_fin_modulo_3 = ?, observaciones_modulo_3 = ?,
                                        fk_experto_1_modulo_3  = ?, horas_experto_1_modulo_3 = ?, tipo_experto_1_modulo_3 = ?, pago_experto_1_modulo_3 = ?, fecha_inicio_experto_1_modulo_3 = ?, fecha_fin_experto_1_modulo_3 = ?, hora_inicio_experto_1_modulo_3 = ?, hora_fin_experto_1_modulo_3 = ?, dias_experto_1_modulo_3 = ?, observaciones_experto_1_modulo_3 = ?,
                                        fk_experto_2_modulo_3 = ?, horas_experto_2_modulo_3 = ?, tipo_experto_2_modulo_3 = ?, pago_experto_2_modulo_3 = ?, fecha_inicio_experto_2_modulo_3 = ?, fecha_fin_experto_2_modulo_3 = ?, hora_inicio_experto_2_modulo_3 = ?, hora_fin_experto_2_modulo_3 = ?, dias_experto_2_modulo_3 = ?, observaciones_experto_2_modulo_3 = ?,
                                        nombre_modulo_4 = ?, horas_modulo_4 = ?, folio_modulo_4 = ?, cupo_modulo_4 = ?, fecha_inicio_modulo_4 = ?, fecha_fin_modulo_4 = ?, observaciones_modulo_4 = ?,
                                        fk_experto_1_modulo_4 = ?, horas_experto_1_modulo_4 = ?, tipo_experto_1_modulo_4 = ?, pago_experto_1_modulo_4 = ?, fecha_inicio_experto_1_modulo_4 = ?, fecha_fin_experto_1_modulo_4 = ?, hora_inicio_experto_1_modulo_4 = ?, hora_fin_experto_1_modulo_4 = ?, dias_experto_1_modulo_4 = ?, observaciones_experto_1_modulo_4 = ?,
                                        fk_experto_2_modulo_4 = ?, horas_experto_2_modulo_4 = ?, tipo_experto_2_modulo_4 = ?, pago_experto_2_modulo_4 = ?, fecha_inicio_experto_2_modulo_4 = ?, fecha_fin_experto_2_modulo_4 = ?, hora_inicio_experto_2_modulo_4 = ?, hora_fin_experto_2_modulo_4 = ?, dias_experto_2_modulo_4 = ?, observaciones_experto_2_modulo_4 = ?,
                                        nombre_modulo_5 = ?, horas_modulo_5 = ?, folio_modulo_5 = ?, cupo_modulo_5 = ?, fecha_inicio_modulo_5 = ?, fecha_fin_modulo_5 = ?, observaciones_modulo_5 = ?,
                                        fk_experto_1_modulo_5 = ?, horas_experto_1_modulo_5 = ?, tipo_experto_1_modulo_5 = ?, pago_experto_1_modulo_5 = ?, fecha_inicio_experto_1_modulo_5 = ?, fecha_fin_experto_1_modulo_5 = ?, hora_inicio_experto_1_modulo_5 = ?, hora_fin_experto_1_modulo_5 = ?, dias_experto_1_modulo_5 = ?, observaciones_experto_1_modulo_5 = ?,
                                        fk_experto_2_modulo_5 = ?, horas_experto_2_modulo_5 = ?, tipo_experto_2_modulo_5 = ?, pago_experto_2_modulo_5 = ?, fecha_inicio_experto_2_modulo_5 = ?, fecha_fin_experto_2_modulo_5 = ?, hora_inicio_experto_2_modulo_5 = ?, hora_fin_experto_2_modulo_5 = ?, dias_experto_2_modulo_5 = ?, observaciones_experto_2_modulo_5 = ?,
                                        nombre_modulo_6 = ?, horas_modulo_6 = ?, folio_modulo_6 = ?, cupo_modulo_6 = ?, fecha_inicio_modulo_6 = ?, fecha_fin_modulo_6 = ?, observaciones_modulo_6 = ?,
                                        fk_experto_1_modulo_6 = ?, horas_experto_1_modulo_6 = ?, tipo_experto_1_modulo_6 = ?, pago_experto_1_modulo_6 = ?, fecha_inicio_experto_1_modulo_6 = ?, fecha_fin_experto_1_modulo_6 = ?, hora_inicio_experto_1_modulo_6 = ?, hora_fin_experto_1_modulo_6 = ?, dias_experto_1_modulo_6 = ?, observaciones_experto_1_modulo_6 = ?,
                                        fk_experto_2_modulo_6 = ?, horas_experto_2_modulo_6 = ?, tipo_experto_2_modulo_6 = ?, pago_experto_2_modulo_6 = ?, fecha_inicio_experto_2_modulo_6 = ?, fecha_fin_experto_2_modulo_6 = ?, hora_inicio_experto_2_modulo_6 = ?, hora_fin_experto_2_modulo_6 = ?, dias_experto_2_modulo_6 = ?, observaciones_experto_2_modulo_6 = ?,
                                        nombre_modulo_7 = ?, horas_modulo_7 = ?, folio_modulo_7 = ?, cupo_modulo_7 = ?, fecha_inicio_modulo_7 = ?, fecha_fin_modulo_7 = ?, observaciones_modulo_7 = ?,
                                        fk_experto_1_modulo_7 = ?, horas_experto_1_modulo_7 = ?, tipo_experto_1_modulo_7 = ?, pago_experto_1_modulo_7 = ?, fecha_inicio_experto_1_modulo_7 = ?, fecha_fin_experto_1_modulo_7 = ?, hora_inicio_experto_1_modulo_7 = ?, hora_fin_experto_1_modulo_7 = ?, dias_experto_1_modulo_7 = ?, observaciones_experto_1_modulo_7 = ?,
                                        fk_experto_2_modulo_7 = ?, horas_experto_2_modulo_7 = ?, tipo_experto_2_modulo_7 = ?, pago_experto_2_modulo_7 = ?, fecha_inicio_experto_2_modulo_7 = ?, fecha_fin_experto_2_modulo_7 = ?, hora_inicio_experto_2_modulo_7 = ?, hora_fin_experto_2_modulo_7 = ?, dias_experto_2_modulo_7 = ?, observaciones_experto_2_modulo_7 = ?,
                                        nombre_modulo_8 = ?, horas_modulo_8 = ?, folio_modulo_8 = ?, cupo_modulo_8 = ?, fecha_inicio_modulo_8 = ?, fecha_fin_modulo_8 = ?, observaciones_modulo_8 = ?,
                                        fk_experto_1_modulo_8  = ?, horas_experto_1_modulo_8 = ?, tipo_experto_1_modulo_8 = ?, pago_experto_1_modulo_8 = ?, fecha_inicio_experto_1_modulo_8 = ?, fecha_fin_experto_1_modulo_8 = ?, hora_inicio_experto_1_modulo_8 = ?, hora_fin_experto_1_modulo_8 = ?, dias_experto_1_modulo_8 = ?, observaciones_experto_1_modulo_8 = ?,
                                        fk_experto_2_modulo_8 = ?, horas_experto_2_modulo_8 = ?, tipo_experto_2_modulo_8 = ?, pago_experto_2_modulo_8 = ?, fecha_inicio_experto_2_modulo_8 = ?, fecha_fin_experto_2_modulo_8 = ?, hora_inicio_experto_2_modulo_8 = ?, hora_fin_experto_2_modulo_8 = ?, dias_experto_2_modulo_8 = ?, observaciones_experto_2_modulo_8 = ?,
                                        nombre_modulo_9 = ?, horas_modulo_9 = ?, folio_modulo_9 = ?, cupo_modulo_9 = ?, fecha_inicio_modulo_9 = ?, fecha_fin_modulo_9 = ?, observaciones_modulo_9 = ?,
                                        fk_experto_1_modulo_9 = ?, horas_experto_1_modulo_9 = ?, tipo_experto_1_modulo_9 = ?, pago_experto_1_modulo_9 = ?, fecha_inicio_experto_1_modulo_9 = ?, fecha_fin_experto_1_modulo_9 = ?, hora_inicio_experto_1_modulo_9 = ?, hora_fin_experto_1_modulo_9 = ?, dias_experto_1_modulo_9 = ?, observaciones_experto_1_modulo_9 = ?,
                                        fk_experto_2_modulo_9 = ?, horas_experto_2_modulo_9 = ?, tipo_experto_2_modulo_9 = ?, pago_experto_2_modulo_9 = ?, fecha_inicio_experto_2_modulo_9 = ?, fecha_fin_experto_2_modulo_9 = ?, hora_inicio_experto_2_modulo_9 = ?, hora_fin_experto_2_modulo_9 = ?, dias_experto_2_modulo_9 = ?, observaciones_experto_2_modulo_9 = ?,
                                        nombre_modulo_10 = ?, horas_modulo_10 = ?, folio_modulo_10 = ?, cupo_modulo_10 = ?, fecha_inicio_modulo_10 = ?, fecha_fin_modulo_10 = ?, observaciones_modulo_10 = ?,
                                        fk_experto_1_modulo_10 = ?, horas_experto_1_modulo_10 = ?, tipo_experto_1_modulo_10 = ?, pago_experto_1_modulo_10 = ?, fecha_inicio_experto_1_modulo_10 = ?, fecha_fin_experto_1_modulo_10 = ?, hora_inicio_experto_1_modulo_10 = ?, hora_fin_experto_1_modulo_10 = ?, dias_experto_1_modulo_10 = ?, observaciones_experto_1_modulo_10 = ?,
                                        fk_experto_2_modulo_10 = ?, horas_experto_2_modulo_10 = ?, tipo_experto_2_modulo_10 = ?, pago_experto_2_modulo_10 = ?, fecha_inicio_experto_2_modulo_10 = ?, fecha_fin_experto_2_modulo_10 = ?, hora_inicio_experto_2_modulo_10 = ?, hora_fin_experto_2_modulo_10 = ?, dias_experto_2_modulo_10 = ?, observaciones_experto_2_modulo_10 = ?,
                                        nombre_modulo_11 = ?, horas_modulo_11 = ?, folio_modulo_11 = ?, cupo_modulo_11 = ?, fecha_inicio_modulo_11 = ?, fecha_fin_modulo_11 = ?, observaciones_modulo_11 = ?,
                                        fk_experto_1_modulo_11 = ?, horas_experto_1_modulo_11 = ?, tipo_experto_1_modulo_11 = ?, pago_experto_1_modulo_11 = ?, fecha_inicio_experto_1_modulo_11 = ?, fecha_fin_experto_1_modulo_11 = ?, hora_inicio_experto_1_modulo_11 = ?, hora_fin_experto_1_modulo_11 = ?, dias_experto_1_modulo_11 = ?, observaciones_experto_1_modulo_11 = ?,
                                        fk_experto_2_modulo_11 = ?, horas_experto_2_modulo_11 = ?, tipo_experto_2_modulo_11 = ?, pago_experto_2_modulo_11 = ?, fecha_inicio_experto_2_modulo_11 = ?, fecha_fin_experto_2_modulo_11 = ?, hora_inicio_experto_2_modulo_11 = ?, hora_fin_experto_2_modulo_11 = ?, dias_experto_2_modulo_11 = ?, observaciones_experto_2_modulo_11 = ?,
                                        nombre_modulo_12 = ?, horas_modulo_12 = ?, folio_modulo_12 = ?, cupo_modulo_12 = ?, fecha_inicio_modulo_12 = ?, fecha_fin_modulo_12 = ?, observaciones_modulo_12 = ?,
                                        fk_experto_1_modulo_12 = ?, horas_experto_1_modulo_12 = ?, tipo_experto_1_modulo_12 = ?, pago_experto_1_modulo_12 = ?, fecha_inicio_experto_1_modulo_12 = ?, fecha_fin_experto_1_modulo_12 = ?, hora_inicio_experto_1_modulo_12 = ?, hora_fin_experto_1_modulo_12 = ?, dias_experto_1_modulo_12 = ?, observaciones_experto_1_modulo_12 = ?,
                                        fk_experto_2_modulo_12 = ?, horas_experto_2_modulo_12 = ?, tipo_experto_2_modulo_12 = ?, pago_experto_2_modulo_12 = ?, fecha_inicio_experto_2_modulo_12 = ?, fecha_fin_experto_2_modulo_12 = ?, hora_inicio_experto_2_modulo_12 = ?, hora_fin_experto_2_modulo_12 = ?, dias_experto_2_modulo_12 = ?, observaciones_experto_2_modulo_12 = ?,
                                        nombre_modulo_13 = ?, horas_modulo_13 = ?, folio_modulo_1 = ?, cupo_modulo_13 = ?, fecha_inicio_modulo_13 = ?, fecha_fin_modulo_13 = ?, observaciones_modulo_13 = ?, 
                                        fk_experto_1_modulo_13 = ?, horas_experto_1_modulo_13 = ?, tipo_experto_1_modulo_13 = ?, pago_experto_1_modulo_13 = ?, fecha_inicio_experto_1_modulo_13 = ?, fecha_fin_experto_1_modulo_13 = ?, hora_inicio_experto_1_modulo_13 = ?, hora_fin_experto_1_modulo_13 = ?, dias_experto_1_modulo_13 = ?, observaciones_experto_1_modulo_13 = ?,
                                        fk_experto_2_modulo_13 = ?, horas_experto_2_modulo_13 = ?, tipo_experto_2_modulo_13 = ?, pago_experto_2_modulo_13 = ?, fecha_inicio_experto_2_modulo_13 = ?, fecha_fin_experto_2_modulo_13 = ?, hora_inicio_experto_2_modulo_13 = ?, hora_fin_experto_2_modulo_13 = ?, dias_experto_2_modulo_13 = ?, observaciones_experto_2_modulo_13 = ?,
                                        nombre_modulo_14 = ?, horas_modulo_14 = ?, folio_modulo_14 = ?, cupo_modulo_14 = ?, fecha_inicio_modulo_14 = ?, fecha_fin_modulo_14 = ?, observaciones_modulo_14 = ?,
                                        fk_experto_1_modulo_14 = ?, horas_experto_1_modulo_14 = ?, tipo_experto_1_modulo_14 = ?, pago_experto_1_modulo_14 = ?, fecha_inicio_experto_1_modulo_14 = ?, fecha_fin_experto_1_modulo_14 = ?, hora_inicio_experto_1_modulo_14 = ?, hora_fin_experto_1_modulo_14 = ?, dias_experto_1_modulo_14 = ?, observaciones_experto_1_modulo_14 = ?,
                                        fk_experto_2_modulo_14 = ?, horas_experto_2_modulo_14 = ?, tipo_experto_2_modulo_14 = ?, pago_experto_2_modulo_14 = ?, fecha_inicio_experto_2_modulo_14 = ?, fecha_fin_experto_2_modulo_14 = ?, hora_inicio_experto_2_modulo_14 = ?, hora_fin_experto_2_modulo_14 = ?, dias_experto_2_modulo_14 = ?, observaciones_experto_2_modulo_14 = ?,
                                        nombre_modulo_15 = ?, horas_modulo_15 = ?, folio_modulo_15 = ?, cupo_modulo_15 = ?, fecha_inicio_modulo_15 = ?, fecha_fin_modulo_15 = ?, observaciones_modulo_15 = ?,
                                        fk_experto_1_modulo_15 = ?, horas_experto_1_modulo_15 = ?, tipo_experto_1_modulo_15 = ?, pago_experto_1_modulo_15 = ?, fecha_inicio_experto_1_modulo_15 = ?, fecha_fin_experto_1_modulo_15 = ?, hora_inicio_experto_1_modulo_15 = ?, hora_fin_experto_1_modulo_15 = ?, dias_experto_1_modulo_15 = ?, observaciones_experto_1_modulo_15 = ?,
                                        fk_experto_2_modulo_15 = ?, horas_experto_2_modulo_15 = ?, tipo_experto_2_modulo_15 = ?, pago_experto_2_modulo_15 = ?, fecha_inicio_experto_2_modulo_15 = ?, fecha_fin_experto_2_modulo_15 = ?, hora_inicio_experto_2_modulo_15 = ?, hora_fin_experto_2_modulo_15 = ?, dias_experto_2_modulo_15 = ?, observaciones_experto_2_modulo_15 = ?,
                                        nombre_modulo_16 = ?, horas_modulo_16 = ?, folio_modulo_16 = ?, cupo_modulo_16 = ?, fecha_inicio_modulo_16 = ?, fecha_fin_modulo_16 = ?, observaciones_modulo_16 = ?,
                                        fk_experto_1_modulo_16 = ?, horas_experto_1_modulo_16 = ?, tipo_experto_1_modulo_16 = ?, pago_experto_1_modulo_16 = ?, fecha_inicio_experto_1_modulo_16 = ?, fecha_fin_experto_1_modulo_16 = ?, hora_inicio_experto_1_modulo_16 = ?, hora_fin_experto_1_modulo_16 = ?, dias_experto_1_modulo_16 = ?, observaciones_experto_1_modulo_16 = ?,
                                        fk_experto_2_modulo_16 = ?, horas_experto_2_modulo_16 = ?, tipo_experto_2_modulo_16 = ?, pago_experto_2_modulo_16 = ?, fecha_inicio_experto_2_modulo_16 = ?, fecha_fin_experto_2_modulo_16 = ?, hora_inicio_experto_2_modulo_16 = ?, hora_fin_experto_2_modulo_16 = ?, dias_experto_2_modulo_16 = ?, observaciones_experto_2_modulo_16 = ?,
                                        nombre_modulo_17 = ?, horas_modulo_17 = ?, folio_modulo_17 = ?, cupo_modulo_17 = ?, fecha_inicio_modulo_17 = ?, fecha_fin_modulo_17 = ?, observaciones_modulo_17 = ?,
                                        fk_experto_1_modulo_17 = ?, horas_experto_1_modulo_17 = ?, tipo_experto_1_modulo_17 = ?, pago_experto_1_modulo_17 = ?, fecha_inicio_experto_1_modulo_17 = ?, fecha_fin_experto_1_modulo_17 = ?, hora_inicio_experto_1_modulo_17 = ?, hora_fin_experto_1_modulo_17 = ?, dias_experto_1_modulo_17 = ?, observaciones_experto_1_modulo_17 = ?,
                                        fk_experto_2_modulo_17 = ?, horas_experto_2_modulo_17 = ?, tipo_experto_2_modulo_17 = ?, pago_experto_2_modulo_17 = ?, fecha_inicio_experto_2_modulo_17 = ?, fecha_fin_experto_2_modulo_17 = ?, hora_inicio_experto_2_modulo_17 = ?, hora_fin_experto_2_modulo_17 = ?, dias_experto_2_modulo_17 = ?, observaciones_experto_2_modulo_17 = ?,
                                        nombre_modulo_18 = ?, horas_modulo_18 = ?, folio_modulo_18 = ?, cupo_modulo_18 = ?, fecha_inicio_modulo_18 = ?, fecha_fin_modulo_18 = ?, observaciones_modulo_18 = ?,
                                        fk_experto_1_modulo_18 = ?, horas_experto_1_modulo_18 = ?, tipo_experto_1_modulo_18 = ?, pago_experto_1_modulo_18 = ?, fecha_inicio_experto_1_modulo_18 = ?, fecha_fin_experto_1_modulo_18 = ?, hora_inicio_experto_1_modulo_18 = ?, hora_fin_experto_1_modulo_18 = ?, dias_experto_1_modulo_18 = ?, observaciones_experto_1_modulo_18 = ?,
                                        fk_experto_2_modulo_18 = ?, horas_experto_2_modulo_18 = ?, tipo_experto_2_modulo_18 = ?, pago_experto_2_modulo_18 = ?, fecha_inicio_experto_2_modulo_18 = ?, fecha_fin_experto_2_modulo_18 = ?, hora_inicio_experto_2_modulo_18 = ?, hora_fin_experto_2_modulo_18 = ?, dias_experto_2_modulo_18 = ?, observaciones_experto_2_modulo_18 = ?,
                                        nombre_modulo_19 = ?, horas_modulo_19 = ?, folio_modulo_19 = ?, cupo_modulo_19 = ?, fecha_inicio_modulo_19 = ?, fecha_fin_modulo_19 = ?, observaciones_modulo_19 = ?,
                                        fk_experto_1_modulo_19 = ?, horas_experto_1_modulo_19 = ?, tipo_experto_1_modulo_19 = ?, pago_experto_1_modulo_19 = ?, fecha_inicio_experto_1_modulo_19 = ?, fecha_fin_experto_1_modulo_19 = ?, hora_inicio_experto_1_modulo_19 = ?, hora_fin_experto_1_modulo_19 = ?, dias_experto_1_modulo_19 = ?, observaciones_experto_1_modulo_19 = ?,
                                        fk_experto_2_modulo_19 = ?, horas_experto_2_modulo_19 = ?, tipo_experto_2_modulo_19 = ?, pago_experto_2_modulo_19 = ?, fecha_inicio_experto_2_modulo_19 = ?, fecha_fin_experto_2_modulo_19 = ?, hora_inicio_experto_2_modulo_19 = ?, hora_fin_experto_2_modulo_19 = ?, dias_experto_2_modulo_19 = ?, observaciones_experto_2_modulo_19 = ?,
                                        nombre_modulo_20 = ?, horas_modulo_20 = ?, folio_modulo_20 = ?, cupo_modulo_20 = ?, fecha_inicio_modulo_20 = ?, fecha_fin_modulo_20 = ?, observaciones_modulo_20 = ?,
                                        fk_experto_1_modulo_20 = ?, horas_experto_1_modulo_20 = ?, tipo_experto_1_modulo_20 = ?, pago_experto_1_modulo_20 = ?, fecha_inicio_experto_1_modulo_20 = ?, fecha_fin_experto_1_modulo_20 = ?, hora_inicio_experto_1_modulo_20 = ?, hora_fin_experto_1_modulo_20 = ?, dias_experto_1_modulo_20 = ?, observaciones_experto_1_modulo_20 = ?,
                                        fk_experto_2_modulo_20 = ?, horas_experto_2_modulo_20 = ?, tipo_experto_2_modulo_20 = ?, pago_experto_2_modulo_20 = ?, fecha_inicio_experto_2_modulo_20 = ?, fecha_fin_experto_2_modulo_20 = ?, hora_inicio_experto_2_modulo_20 = ?, hora_fin_experto_2_modulo_20 = ?, dias_experto_2_modulo_20 = ?, observaciones_experto_2_modulo_20 = ?,                 
                                    WHERE id_arranque_diplomado  = ?");
        $stmt_4->bind_param('sssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssi', $cupo, $fecha_inicio, $fecha_fin, $hora_inicio, $hora_fin, $dias_impartir, $observaciones, 
                                        $nombre_coord_1, $horas_coord_1, $tipo_coord_1, $pago_coord_1, $fecha_ini_coord_1, $fecha_fin_coord_1, $hora_ini_coord_1, $hora_fin_coord_1, $dias_coord_1, $observaciones_coord_1,
                                        $nombre_coord_2, $horas_coord_2, $tipo_coord_2, $pago_coord_2, $fecha_ini_coord_2, $fecha_fin_coord_2, $hora_ini_coord_2, $hora_fin_coord_2, $dias_coord_2, $observaciones_coord_2, 
                                        $nombre_coord_3, $horas_coord_3, $tipo_coord_3, $pago_coord_3, $fecha_ini_coord_3, $fecha_fin_coord_3, $hora_ini_coord_3, $hora_fin_coord_3, $dias_coord_3, $observaciones_coord_3, 
                                        $nombre_coord_4, $horas_coord_4, $tipo_coord_4, $pago_coord_4, $fecha_ini_coord_4, $fecha_fin_coord_4, $hora_ini_coord_4, $hora_fin_coord_4, $dias_coord_4, $observaciones_coord_4, 
                                        $nombre_coord_5, $horas_coord_5, $tipo_coord_5, $pago_coord_5, $fecha_ini_coord_5, $fecha_fin_coord_5, $hora_ini_coord_5, $hora_fin_coord_5, $dias_coord_5, $observaciones_coord_5,
                                        $cupo_mod_1, $fecha_inicio_mod_1, $fecha_fin_mod_1, $observaciones_mod_1, $nombre_especialista_1_1, $horas_experto_1_1, $tipo_experto_1_1, $pago_experto_1_1, $fecha_ini_exp_1_1, $fecha_fin_exp_1_1, $hora_ini_exp_1_1, $hora_fin_exp_1_1, $dias_exp_1_1, $observaciones_exp_1_1, $nombre_especialista_1_2, $horas_experto_1_2, $tipo_experto_1_2, $pago_experto_1_2, $fecha_ini_exp_1_2, $fecha_fin_exp_1_2, $hora_ini_exp_1_2, $hora_fin_exp_1_2, $dias_exp_1_2, $observaciones_exp_1_2,
                                        $cupo_mod_2, $fecha_inicio_mod_2, $fecha_fin_mod_2, $observaciones_mod_2, $nombre_especialista_2_1, $horas_experto_2_1, $tipo_experto_2_1, $pago_experto_2_1, $fecha_ini_exp_2_1, $fecha_fin_exp_2_1, $hora_ini_exp_2_1, $hora_fin_exp_2_1, $dias_exp_2_1, $observaciones_exp_2_1, $nombre_especialista_2_2, $horas_experto_2_2, $tipo_experto_2_2, $pago_experto_2_2, $fecha_ini_exp_2_2, $fecha_fin_exp_2_2, $hora_ini_exp_2_2, $hora_fin_exp_2_2, $dias_exp_2_2, $observaciones_exp_2_2,
                                        $cupo_mod_3, $fecha_inicio_mod_3, $fecha_fin_mod_3, $observaciones_mod_3, $nombre_especialista_3_1, $horas_experto_3_1, $tipo_experto_3_1, $pago_experto_3_1, $fecha_ini_exp_3_1, $fecha_fin_exp_3_1, $hora_ini_exp_3_1, $hora_fin_exp_3_1, $dias_exp_3_1, $observaciones_exp_3_1, $nombre_especialista_3_2, $horas_experto_3_2, $tipo_experto_3_2, $pago_experto_3_2, $fecha_ini_exp_3_2, $fecha_fin_exp_3_2, $hora_ini_exp_3_2, $hora_fin_exp_3_2, $dias_exp_3_2, $observaciones_exp_3_2,
                                        $cupo_mod_4, $fecha_inicio_mod_4, $fecha_fin_mod_4, $observaciones_mod_4, $nombre_especialista_4_1, $horas_experto_4_1, $tipo_experto_4_1, $pago_experto_4_1, $fecha_ini_exp_4_1, $fecha_fin_exp_4_1, $hora_ini_exp_4_1, $hora_fin_exp_4_1, $dias_exp_4_1, $observaciones_exp_4_1, $nombre_especialista_4_2, $horas_experto_4_2, $tipo_experto_4_2, $pago_experto_4_2, $fecha_ini_exp_4_2, $fecha_fin_exp_4_2, $hora_ini_exp_4_2, $hora_fin_exp_4_2, $dias_exp_4_2, $observaciones_exp_4_2,
                                        $cupo_mod_5, $fecha_inicio_mod_5, $fecha_fin_mod_5, $observaciones_mod_5, $nombre_especialista_5_1, $horas_experto_5_1, $tipo_experto_5_1, $pago_experto_5_1, $fecha_ini_exp_5_1, $fecha_fin_exp_5_1, $hora_ini_exp_5_1, $hora_fin_exp_5_1, $dias_exp_5_1, $observaciones_exp_5_1, $nombre_especialista_5_2, $horas_experto_5_2, $tipo_experto_5_2, $pago_experto_5_2, $fecha_ini_exp_5_2, $fecha_fin_exp_5_2, $hora_ini_exp_5_2, $hora_fin_exp_5_2, $dias_exp_5_2, $observaciones_exp_5_2,
                                        $cupo_mod_6, $fecha_inicio_mod_6, $fecha_fin_mod_6, $observaciones_mod_6, $nombre_especialista_6_1, $horas_experto_6_1, $tipo_experto_6_1, $pago_experto_6_1, $fecha_ini_exp_6_1, $fecha_fin_exp_6_1, $hora_ini_exp_6_1, $hora_fin_exp_6_1, $dias_exp_6_1, $observaciones_exp_6_1, $nombre_especialista_6_2, $horas_experto_6_2, $tipo_experto_6_2, $pago_experto_6_2, $fecha_ini_exp_6_2, $fecha_fin_exp_6_2, $hora_ini_exp_6_2, $hora_fin_exp_6_2, $dias_exp_6_2, $observaciones_exp_6_2,
                                        $cupo_mod_7, $fecha_inicio_mod_7, $fecha_fin_mod_7, $observaciones_mod_7, $nombre_especialista_7_1, $horas_experto_7_1, $tipo_experto_7_1, $pago_experto_7_1, $fecha_ini_exp_7_1, $fecha_fin_exp_7_1, $hora_ini_exp_7_1, $hora_fin_exp_7_1, $dias_exp_7_1, $observaciones_exp_7_1, $nombre_especialista_7_2, $horas_experto_7_2, $tipo_experto_7_2, $pago_experto_7_2, $fecha_ini_exp_7_2, $fecha_fin_exp_7_2, $hora_ini_exp_7_2, $hora_fin_exp_7_2, $dias_exp_7_2, $observaciones_exp_7_2,
                                        $cupo_mod_8, $fecha_inicio_mod_8, $fecha_fin_mod_8, $observaciones_mod_8, $nombre_especialista_8_1, $horas_experto_8_1, $tipo_experto_8_1, $pago_experto_8_1, $fecha_ini_exp_8_1, $fecha_fin_exp_8_1, $hora_ini_exp_8_1, $hora_fin_exp_8_1, $dias_exp_8_1, $observaciones_exp_8_1, $nombre_especialista_8_2, $horas_experto_8_2, $tipo_experto_8_2, $pago_experto_8_2, $fecha_ini_exp_8_2, $fecha_fin_exp_8_2, $hora_ini_exp_8_2, $hora_fin_exp_8_2, $dias_exp_8_2, $observaciones_exp_8_2,
                                        $cupo_mod_9, $fecha_inicio_mod_9, $fecha_fin_mod_9, $observaciones_mod_9, $nombre_especialista_9_1, $horas_experto_9_1, $tipo_experto_9_1, $pago_experto_9_1, $fecha_ini_exp_9_1, $fecha_fin_exp_9_1, $hora_ini_exp_9_1, $hora_fin_exp_9_1, $dias_exp_9_1, $observaciones_exp_9_1, $nombre_especialista_9_2, $horas_experto_9_2, $tipo_experto_9_2, $pago_experto_9_2, $fecha_ini_exp_9_2, $fecha_fin_exp_9_2, $hora_ini_exp_9_2, $hora_fin_exp_9_2, $dias_exp_9_2, $observaciones_exp_9_2,
                                        $cupo_mod_10, $fecha_inicio_mod_10, $fecha_fin_mod_10, $observaciones_mod_10, $nombre_especialista_10_1, $horas_experto_10_1, $tipo_experto_10_1, $pago_experto_10_1, $fecha_ini_exp_10_1, $fecha_fin_exp_10_1, $hora_ini_exp_10_1, $hora_fin_exp_10_1, $dias_exp_10_1, $observaciones_exp_10_1, $nombre_especialista_10_2, $horas_experto_10_2, $tipo_experto_10_2, $pago_experto_10_2, $fecha_ini_exp_10_2, $fecha_fin_exp_10_2, $hora_ini_exp_10_2, $hora_fin_exp_10_2, $dias_exp_10_2, $observaciones_exp_10_2,
                                        $cupo_mod_11, $fecha_inicio_mod_11, $fecha_fin_mod_11, $observaciones_mod_11, $nombre_especialista_11_1, $horas_experto_11_1, $tipo_experto_11_1, $pago_experto_11_1, $fecha_ini_exp_11_1, $fecha_fin_exp_11_1, $hora_ini_exp_11_1, $hora_fin_exp_11_1, $dias_exp_11_1, $observaciones_exp_11_1, $nombre_especialista_11_2, $horas_experto_11_2, $tipo_experto_11_2, $pago_experto_11_2, $fecha_ini_exp_11_2, $fecha_fin_exp_11_2, $hora_ini_exp_11_2, $hora_fin_exp_11_2, $dias_exp_11_2, $observaciones_exp_11_2,
                                        $cupo_mod_12, $fecha_inicio_mod_12, $fecha_fin_mod_12, $observaciones_mod_12, $nombre_especialista_12_1, $horas_experto_12_1, $tipo_experto_12_1, $pago_experto_12_1, $fecha_ini_exp_12_1, $fecha_fin_exp_12_1, $hora_ini_exp_12_1, $hora_fin_exp_12_1, $dias_exp_12_1, $observaciones_exp_12_1, $nombre_especialista_12_2, $horas_experto_12_2, $tipo_experto_12_2, $pago_experto_12_2, $fecha_ini_exp_12_2, $fecha_fin_exp_12_2, $hora_ini_exp_12_2, $hora_fin_exp_12_2, $dias_exp_12_2, $observaciones_exp_12_2,
                                        $cupo_mod_13, $fecha_inicio_mod_13, $fecha_fin_mod_13, $observaciones_mod_13, $nombre_especialista_13_1, $horas_experto_13_1, $tipo_experto_13_1, $pago_experto_13_1, $fecha_ini_exp_13_1, $fecha_fin_exp_13_1, $hora_ini_exp_13_1, $hora_fin_exp_13_1, $dias_exp_13_1, $observaciones_exp_13_1, $nombre_especialista_13_2, $horas_experto_13_2, $tipo_experto_13_2, $pago_experto_13_2, $fecha_ini_exp_13_2, $fecha_fin_exp_13_2, $hora_ini_exp_13_2, $hora_fin_exp_13_2, $dias_exp_13_2, $observaciones_exp_13_2,
                                        $cupo_mod_14, $fecha_inicio_mod_14, $fecha_fin_mod_14, $observaciones_mod_14, $nombre_especialista_14_1, $horas_experto_14_1, $tipo_experto_14_1, $pago_experto_14_1, $fecha_ini_exp_14_1, $fecha_fin_exp_14_1, $hora_ini_exp_14_1, $hora_fin_exp_14_1, $dias_exp_14_1, $observaciones_exp_14_1, $nombre_especialista_14_2, $horas_experto_14_2, $tipo_experto_14_2, $pago_experto_14_2, $fecha_ini_exp_14_2, $fecha_fin_exp_14_2, $hora_ini_exp_14_2, $hora_fin_exp_14_2, $dias_exp_14_2, $observaciones_exp_14_2,
                                        $cupo_mod_15, $fecha_inicio_mod_15, $fecha_fin_mod_15, $observaciones_mod_15, $nombre_especialista_15_1, $horas_experto_15_1, $tipo_experto_15_1, $pago_experto_15_1, $fecha_ini_exp_15_1, $fecha_fin_exp_15_1, $hora_ini_exp_15_1, $hora_fin_exp_15_1, $dias_exp_15_1, $observaciones_exp_15_1, $nombre_especialista_15_2, $horas_experto_15_2, $tipo_experto_15_2, $pago_experto_15_2, $fecha_ini_exp_15_2, $fecha_fin_exp_15_2, $hora_ini_exp_15_2, $hora_fin_exp_15_2, $dias_exp_15_2, $observaciones_exp_15_2,
                                        $cupo_mod_16, $fecha_inicio_mod_16, $fecha_fin_mod_16, $observaciones_mod_16, $nombre_especialista_16_1, $horas_experto_16_1, $tipo_experto_16_1, $pago_experto_16_1, $fecha_ini_exp_16_1, $fecha_fin_exp_16_1, $hora_ini_exp_16_1, $hora_fin_exp_16_1, $dias_exp_16_1, $observaciones_exp_16_1, $nombre_especialista_16_2, $horas_experto_16_2, $tipo_experto_16_2, $pago_experto_16_2, $fecha_ini_exp_16_2, $fecha_fin_exp_16_2, $hora_ini_exp_16_2, $hora_fin_exp_16_2, $dias_exp_16_2, $observaciones_exp_16_2,
                                        $cupo_mod_17, $fecha_inicio_mod_17, $fecha_fin_mod_17, $observaciones_mod_17, $nombre_especialista_17_1, $horas_experto_17_1, $tipo_experto_17_1, $pago_experto_17_1, $fecha_ini_exp_17_1, $fecha_fin_exp_17_1, $hora_ini_exp_17_1, $hora_fin_exp_17_1, $dias_exp_17_1, $observaciones_exp_17_1, $nombre_especialista_17_2, $horas_experto_17_2, $tipo_experto_17_2, $pago_experto_17_2, $fecha_ini_exp_17_2, $fecha_fin_exp_17_2, $hora_ini_exp_17_2, $hora_fin_exp_17_2, $dias_exp_17_2, $observaciones_exp_17_2,
                                        $cupo_mod_18, $fecha_inicio_mod_18, $fecha_fin_mod_18, $observaciones_mod_18, $nombre_especialista_18_1, $horas_experto_18_1, $tipo_experto_18_1, $pago_experto_18_1, $fecha_ini_exp_18_1, $fecha_fin_exp_18_1, $hora_ini_exp_18_1, $hora_fin_exp_18_1, $dias_exp_18_1, $observaciones_exp_18_1, $nombre_especialista_18_2, $horas_experto_18_2, $tipo_experto_18_2, $pago_experto_18_2, $fecha_ini_exp_18_2, $fecha_fin_exp_18_2, $hora_ini_exp_18_2, $hora_fin_exp_18_2, $dias_exp_18_2, $observaciones_exp_18_2,
                                        $cupo_mod_19, $fecha_inicio_mod_19, $fecha_fin_mod_19, $observaciones_mod_19, $nombre_especialista_19_1, $horas_experto_19_1, $tipo_experto_19_1, $pago_experto_19_1, $fecha_ini_exp_19_1, $fecha_fin_exp_19_1, $hora_ini_exp_19_1, $hora_fin_exp_19_1, $dias_exp_19_1, $observaciones_exp_19_1, $nombre_especialista_19_2, $horas_experto_19_2, $tipo_experto_19_2, $pago_experto_19_2, $fecha_ini_exp_19_2, $fecha_fin_exp_19_2, $hora_ini_exp_19_2, $hora_fin_exp_19_2, $dias_exp_19_2, $observaciones_exp_19_2,
                                        $cupo_mod_20, $fecha_inicio_mod_20, $fecha_fin_mod_20, $observaciones_mod_20, $nombre_especialista_20_1, $horas_experto_20_1, $tipo_experto_20_1, $pago_experto_20_1, $fecha_ini_exp_20_1, $fecha_fin_exp_20_1, $hora_ini_exp_20_1, $hora_fin_exp_20_1, $dias_exp_20_1, $observaciones_exp_20_1, $nombre_especialista_20_2, $horas_experto_20_2, $tipo_experto_20_2, $pago_experto_20_2, $fecha_ini_exp_20_2, $fecha_fin_exp_20_2, $hora_ini_exp_20_2, $hora_fin_exp_20_2, $dias_exp_20_2, $observaciones_exp_20_2,
                                      $id);
        */ 
        
        // Actualiza en tabla cuota curso 
        $stmt_4 = $mysqli->prepare("UPDATE arranque_diplomado
                                    SET institucion_id = ?, cupo = ?, fecha_inicio = ?, fecha_fin = ?, hora_inicio = ?, hora_fin = ?, dias_impartir = ?, observaciones = ?,
                                        fk_usuario_coordinador_1 = ?, horas_coordinador_1 = ?, tipo_coordinador_1 = ?, pago_coordinador_1 = ?, fecha_inicio_coordinador_1 = ?, fecha_fin_coordinador_1 = ?, hora_inicio_coordinador_1 = ?, hora_fin_coordinador_1 = ?, dias_impartir_coordinador_1 = ?, observaciones_coordinador_1 = ?,
                                        fk_usuario_coordinador_2 = ?, horas_coordinador_2 = ?, tipo_coordinador_2 = ?, pago_coordinador_2 = ?, fecha_inicio_coordinador_2 = ?, fecha_fin_coordinador_2 = ?, hora_inicio_coordinador_2 = ?, hora_fin_coordinador_2 = ?, dias_impartir_coordinador_2 = ?, observaciones_coordinador_2 =?,
                                        fk_usuario_coordinador_3 = ?, horas_coordinador_3 = ?, tipo_coordinador_3 = ?, pago_coordinador_3 = ?, fecha_inicio_coordinador_3 = ?, fecha_fin_coordinador_3 = ?, hora_inicio_coordinador_3 = ?, hora_fin_coordinador_3 = ?, dias_impartir_coordinador_3 = ?, observaciones_coordinador_3 = ?,
                                        fk_usuario_coordinador_4 = ?, horas_coordinador_4 = ?, tipo_coordinador_4 = ?, pago_coordinador_4 = ?, fecha_inicio_coordinador_4 = ?, fecha_fin_coordinador_4 = ?, hora_inicio_coordinador_4 = ?, hora_fin_coordinador_4 = ?, dias_impartir_coordinador_4 = ?, observaciones_coordinador_4 = ?,
                                        fk_usuario_coordinador_5 = ?, horas_coordinador_5 = ?, tipo_coordinador_5 = ?, pago_coordinador_5 = ?, fecha_inicio_coordinador_5 = ?, fecha_fin_coordinador_5 = ?, hora_inicio_coordinador_5 = ?, hora_fin_coordinador_5 = ?, dias_impartir_coordinador_5 = ?, observaciones_coordinador_5 = ?,
                                        cupo_modulo_1 = ?, fecha_inicio_modulo_1 = ?, fecha_fin_modulo_1 = ?, observaciones_modulo_1 = ?,
                                        fk_experto_1_modulo_1 = ?, horas_experto_1_modulo_1 = ?, tipo_experto_1_modulo_1 = ?, pago_experto_1_modulo_1 = ?, fecha_inicio_experto_1_modulo_1 = ?, fecha_fin_experto_1_modulo_1 = ?, hora_inicio_experto_1_modulo_1 = ?, hora_fin_experto_1_modulo_1 = ?, dias_experto_1_modulo_1 = ?, observaciones_experto_1_modulo_1 = ?,
                                        fk_experto_2_modulo_1 = ?, horas_experto_2_modulo_1 = ?, tipo_experto_2_modulo_1 = ?, pago_experto_2_modulo_1 = ?, fecha_inicio_experto_2_modulo_1 = ?, fecha_fin_experto_2_modulo_1 = ?, hora_inicio_experto_2_modulo_1 = ?, hora_fin_experto_2_modulo_1 = ?, dias_experto_2_modulo_1 = ?, observaciones_experto_2_modulo_1 = ?,
                                        cupo_modulo_2 = ?, fecha_inicio_modulo_2 = ?, fecha_fin_modulo_2 = ?, observaciones_modulo_2 = ?,
                                        fk_experto_1_modulo_2 = ?, horas_experto_1_modulo_2 = ?, tipo_experto_1_modulo_2 = ?, pago_experto_1_modulo_2 = ?, fecha_inicio_experto_1_modulo_2 = ?, fecha_fin_experto_1_modulo_2 = ?, hora_inicio_experto_1_modulo_2 = ?, hora_fin_experto_1_modulo_2 = ?, dias_experto_1_modulo_2 = ?, observaciones_experto_1_modulo_2 = ?,
                                        fk_experto_2_modulo_2 = ?, horas_experto_2_modulo_2 = ?, tipo_experto_2_modulo_2 = ?, pago_experto_2_modulo_2 = ?, fecha_inicio_experto_2_modulo_2 = ?, fecha_fin_experto_2_modulo_2 = ?, hora_inicio_experto_2_modulo_2 = ?, hora_fin_experto_2_modulo_2 = ?, dias_experto_2_modulo_2 = ?, observaciones_experto_2_modulo_2 = ?,
                                        cupo_modulo_3 = ?, fecha_inicio_modulo_3 = ?, fecha_fin_modulo_3 = ?, observaciones_modulo_3 = ?,
                                        fk_experto_1_modulo_3  = ?, horas_experto_1_modulo_3 = ?, tipo_experto_1_modulo_3 = ?, pago_experto_1_modulo_3 = ?, fecha_inicio_experto_1_modulo_3 = ?, fecha_fin_experto_1_modulo_3 = ?, hora_inicio_experto_1_modulo_3 = ?, hora_fin_experto_1_modulo_3 = ?, dias_experto_1_modulo_3 = ?, observaciones_experto_1_modulo_3 = ?,
                                        fk_experto_2_modulo_3 = ?, horas_experto_2_modulo_3 = ?, tipo_experto_2_modulo_3 = ?, pago_experto_2_modulo_3 = ?, fecha_inicio_experto_2_modulo_3 = ?, fecha_fin_experto_2_modulo_3 = ?, hora_inicio_experto_2_modulo_3 = ?, hora_fin_experto_2_modulo_3 = ?, dias_experto_2_modulo_3 = ?, observaciones_experto_2_modulo_3 = ?,
                                        cupo_modulo_4 = ?, fecha_inicio_modulo_4 = ?, fecha_fin_modulo_4 = ?, observaciones_modulo_4 = ?,
                                        fk_experto_1_modulo_4 = ?, horas_experto_1_modulo_4 = ?, tipo_experto_1_modulo_4 = ?, pago_experto_1_modulo_4 = ?, fecha_inicio_experto_1_modulo_4 = ?, fecha_fin_experto_1_modulo_4 = ?, hora_inicio_experto_1_modulo_4 = ?, hora_fin_experto_1_modulo_4 = ?, dias_experto_1_modulo_4 = ?, observaciones_experto_1_modulo_4 = ?,
                                        fk_experto_2_modulo_4 = ?, horas_experto_2_modulo_4 = ?, tipo_experto_2_modulo_4 = ?, pago_experto_2_modulo_4 = ?, fecha_inicio_experto_2_modulo_4 = ?, fecha_fin_experto_2_modulo_4 = ?, hora_inicio_experto_2_modulo_4 = ?, hora_fin_experto_2_modulo_4 = ?, dias_experto_2_modulo_4 = ?, observaciones_experto_2_modulo_4 = ?,
                                        cupo_modulo_5 = ?, fecha_inicio_modulo_5 = ?, fecha_fin_modulo_5 = ?, observaciones_modulo_5 = ?,
                                        fk_experto_1_modulo_5 = ?, horas_experto_1_modulo_5 = ?, tipo_experto_1_modulo_5 = ?, pago_experto_1_modulo_5 = ?, fecha_inicio_experto_1_modulo_5 = ?, fecha_fin_experto_1_modulo_5 = ?, hora_inicio_experto_1_modulo_5 = ?, hora_fin_experto_1_modulo_5 = ?, dias_experto_1_modulo_5 = ?, observaciones_experto_1_modulo_5 = ?,
                                        fk_experto_2_modulo_5 = ?, horas_experto_2_modulo_5 = ?, tipo_experto_2_modulo_5 = ?, pago_experto_2_modulo_5 = ?, fecha_inicio_experto_2_modulo_5 = ?, fecha_fin_experto_2_modulo_5 = ?, hora_inicio_experto_2_modulo_5 = ?, hora_fin_experto_2_modulo_5 = ?, dias_experto_2_modulo_5 = ?, observaciones_experto_2_modulo_5 = ?,
                                        cupo_modulo_6 = ?, fecha_inicio_modulo_6 = ?, fecha_fin_modulo_6 = ?, observaciones_modulo_6 = ?,
                                        fk_experto_1_modulo_6 = ?, horas_experto_1_modulo_6 = ?, tipo_experto_1_modulo_6 = ?, pago_experto_1_modulo_6 = ?, fecha_inicio_experto_1_modulo_6 = ?, fecha_fin_experto_1_modulo_6 = ?, hora_inicio_experto_1_modulo_6 = ?, hora_fin_experto_1_modulo_6 = ?, dias_experto_1_modulo_6 = ?, observaciones_experto_1_modulo_6 = ?,
                                        fk_experto_2_modulo_6 = ?, horas_experto_2_modulo_6 = ?, tipo_experto_2_modulo_6 = ?, pago_experto_2_modulo_6 = ?, fecha_inicio_experto_2_modulo_6 = ?, fecha_fin_experto_2_modulo_6 = ?, hora_inicio_experto_2_modulo_6 = ?, hora_fin_experto_2_modulo_6 = ?, dias_experto_2_modulo_6 = ?, observaciones_experto_2_modulo_6 = ?,
                                        cupo_modulo_7 = ?, fecha_inicio_modulo_7 = ?, fecha_fin_modulo_7 = ?, observaciones_modulo_7 = ?,
                                        fk_experto_1_modulo_7 = ?, horas_experto_1_modulo_7 = ?, tipo_experto_1_modulo_7 = ?, pago_experto_1_modulo_7 = ?, fecha_inicio_experto_1_modulo_7 = ?, fecha_fin_experto_1_modulo_7 = ?, hora_inicio_experto_1_modulo_7 = ?, hora_fin_experto_1_modulo_7 = ?, dias_experto_1_modulo_7 = ?, observaciones_experto_1_modulo_7 = ?,
                                        fk_experto_2_modulo_7 = ?, horas_experto_2_modulo_7 = ?, tipo_experto_2_modulo_7 = ?, pago_experto_2_modulo_7 = ?, fecha_inicio_experto_2_modulo_7 = ?, fecha_fin_experto_2_modulo_7 = ?, hora_inicio_experto_2_modulo_7 = ?, hora_fin_experto_2_modulo_7 = ?, dias_experto_2_modulo_7 = ?, observaciones_experto_2_modulo_7 = ?,
                                        cupo_modulo_8 = ?, fecha_inicio_modulo_8 = ?, fecha_fin_modulo_8 = ?, observaciones_modulo_8 = ?,
                                        fk_experto_1_modulo_8  = ?, horas_experto_1_modulo_8 = ?, tipo_experto_1_modulo_8 = ?, pago_experto_1_modulo_8 = ?, fecha_inicio_experto_1_modulo_8 = ?, fecha_fin_experto_1_modulo_8 = ?, hora_inicio_experto_1_modulo_8 = ?, hora_fin_experto_1_modulo_8 = ?, dias_experto_1_modulo_8 = ?, observaciones_experto_1_modulo_8 = ?,
                                        fk_experto_2_modulo_8 = ?, horas_experto_2_modulo_8 = ?, tipo_experto_2_modulo_8 = ?, pago_experto_2_modulo_8 = ?, fecha_inicio_experto_2_modulo_8 = ?, fecha_fin_experto_2_modulo_8 = ?, hora_inicio_experto_2_modulo_8 = ?, hora_fin_experto_2_modulo_8 = ?, dias_experto_2_modulo_8 = ?, observaciones_experto_2_modulo_8 = ?,
                                        cupo_modulo_9 = ?, fecha_inicio_modulo_9 = ?, fecha_fin_modulo_9 = ?, observaciones_modulo_9 = ?,
                                        fk_experto_1_modulo_9 = ?, horas_experto_1_modulo_9 = ?, tipo_experto_1_modulo_9 = ?, pago_experto_1_modulo_9 = ?, fecha_inicio_experto_1_modulo_9 = ?, fecha_fin_experto_1_modulo_9 = ?, hora_inicio_experto_1_modulo_9 = ?, hora_fin_experto_1_modulo_9 = ?, dias_experto_1_modulo_9 = ?, observaciones_experto_1_modulo_9 = ?,
                                        fk_experto_2_modulo_9 = ?, horas_experto_2_modulo_9 = ?, tipo_experto_2_modulo_9 = ?, pago_experto_2_modulo_9 = ?, fecha_inicio_experto_2_modulo_9 = ?, fecha_fin_experto_2_modulo_9 = ?, hora_inicio_experto_2_modulo_9 = ?, hora_fin_experto_2_modulo_9 = ?, dias_experto_2_modulo_9 = ?, observaciones_experto_2_modulo_9 = ?,
                                        cupo_modulo_10 = ?, fecha_inicio_modulo_10 = ?, fecha_fin_modulo_10 = ?, observaciones_modulo_10 = ?,
                                        fk_experto_1_modulo_10 = ?, horas_experto_1_modulo_10 = ?, tipo_experto_1_modulo_10 = ?, pago_experto_1_modulo_10 = ?, fecha_inicio_experto_1_modulo_10 = ?, fecha_fin_experto_1_modulo_10 = ?, hora_inicio_experto_1_modulo_10 = ?, hora_fin_experto_1_modulo_10 = ?, dias_experto_1_modulo_10 = ?, observaciones_experto_1_modulo_10 = ?,
                                        fk_experto_2_modulo_10 = ?, horas_experto_2_modulo_10 = ?, tipo_experto_2_modulo_10 = ?, pago_experto_2_modulo_10 = ?, fecha_inicio_experto_2_modulo_10 = ?, fecha_fin_experto_2_modulo_10 = ?, hora_inicio_experto_2_modulo_10 = ?, hora_fin_experto_2_modulo_10 = ?, dias_experto_2_modulo_10 = ?, observaciones_experto_2_modulo_10 = ?,
                                        cupo_modulo_11 = ?, fecha_inicio_modulo_11 = ?, fecha_fin_modulo_11 = ?, observaciones_modulo_11 = ?,
                                        fk_experto_1_modulo_11 = ?, horas_experto_1_modulo_11 = ?, tipo_experto_1_modulo_11 = ?, pago_experto_1_modulo_11 = ?, fecha_inicio_experto_1_modulo_11 = ?, fecha_fin_experto_1_modulo_11 = ?, hora_inicio_experto_1_modulo_11 = ?, hora_fin_experto_1_modulo_11 = ?, dias_experto_1_modulo_11 = ?, observaciones_experto_1_modulo_11 = ?,
                                        fk_experto_2_modulo_11 = ?, horas_experto_2_modulo_11 = ?, tipo_experto_2_modulo_11 = ?, pago_experto_2_modulo_11 = ?, fecha_inicio_experto_2_modulo_11 = ?, fecha_fin_experto_2_modulo_11 = ?, hora_inicio_experto_2_modulo_11 = ?, hora_fin_experto_2_modulo_11 = ?, dias_experto_2_modulo_11 = ?, observaciones_experto_2_modulo_11 = ?,
                                        cupo_modulo_12 = ?, fecha_inicio_modulo_12 = ?, fecha_fin_modulo_12 = ?, observaciones_modulo_12 = ?,
                                        fk_experto_1_modulo_12 = ?, horas_experto_1_modulo_12 = ?, tipo_experto_1_modulo_12 = ?, pago_experto_1_modulo_12 = ?, fecha_inicio_experto_1_modulo_12 = ?, fecha_fin_experto_1_modulo_12 = ?, hora_inicio_experto_1_modulo_12 = ?, hora_fin_experto_1_modulo_12 = ?, dias_experto_1_modulo_12 = ?, observaciones_experto_1_modulo_12 = ?,
                                        fk_experto_2_modulo_12 = ?, horas_experto_2_modulo_12 = ?, tipo_experto_2_modulo_12 = ?, pago_experto_2_modulo_12 = ?, fecha_inicio_experto_2_modulo_12 = ?, fecha_fin_experto_2_modulo_12 = ?, hora_inicio_experto_2_modulo_12 = ?, hora_fin_experto_2_modulo_12 = ?, dias_experto_2_modulo_12 = ?, observaciones_experto_2_modulo_12 = ?,
                                        cupo_modulo_13 = ?, fecha_inicio_modulo_13 = ?, fecha_fin_modulo_13 = ?, observaciones_modulo_13 = ?, 
                                        fk_experto_1_modulo_13 = ?, horas_experto_1_modulo_13 = ?, tipo_experto_1_modulo_13 = ?, pago_experto_1_modulo_13 = ?, fecha_inicio_experto_1_modulo_13 = ?, fecha_fin_experto_1_modulo_13 = ?, hora_inicio_experto_1_modulo_13 = ?, hora_fin_experto_1_modulo_13 = ?, dias_experto_1_modulo_13 = ?, observaciones_experto_1_modulo_13 = ?,
                                        fk_experto_2_modulo_13 = ?, horas_experto_2_modulo_13 = ?, tipo_experto_2_modulo_13 = ?, pago_experto_2_modulo_13 = ?, fecha_inicio_experto_2_modulo_13 = ?, fecha_fin_experto_2_modulo_13 = ?, hora_inicio_experto_2_modulo_13 = ?, hora_fin_experto_2_modulo_13 = ?, dias_experto_2_modulo_13 = ?, observaciones_experto_2_modulo_13 = ?,
                                        cupo_modulo_14 = ?, fecha_inicio_modulo_14 = ?, fecha_fin_modulo_14 = ?, observaciones_modulo_14 = ?,
                                        fk_experto_1_modulo_14 = ?, horas_experto_1_modulo_14 = ?, tipo_experto_1_modulo_14 = ?, pago_experto_1_modulo_14 = ?, fecha_inicio_experto_1_modulo_14 = ?, fecha_fin_experto_1_modulo_14 = ?, hora_inicio_experto_1_modulo_14 = ?, hora_fin_experto_1_modulo_14 = ?, dias_experto_1_modulo_14 = ?, observaciones_experto_1_modulo_14 = ?,
                                        fk_experto_2_modulo_14 = ?, horas_experto_2_modulo_14 = ?, tipo_experto_2_modulo_14 = ?, pago_experto_2_modulo_14 = ?, fecha_inicio_experto_2_modulo_14 = ?, fecha_fin_experto_2_modulo_14 = ?, hora_inicio_experto_2_modulo_14 = ?, hora_fin_experto_2_modulo_14 = ?, dias_experto_2_modulo_14 = ?, observaciones_experto_2_modulo_14 = ?,
                                        cupo_modulo_15 = ?, fecha_inicio_modulo_15 = ?, fecha_fin_modulo_15 = ?, observaciones_modulo_15 = ?,
                                        fk_experto_1_modulo_15 = ?, horas_experto_1_modulo_15 = ?, tipo_experto_1_modulo_15 = ?, pago_experto_1_modulo_15 = ?, fecha_inicio_experto_1_modulo_15 = ?, fecha_fin_experto_1_modulo_15 = ?, hora_inicio_experto_1_modulo_15 = ?, hora_fin_experto_1_modulo_15 = ?, dias_experto_1_modulo_15 = ?, observaciones_experto_1_modulo_15 = ?,
                                        fk_experto_2_modulo_15 = ?, horas_experto_2_modulo_15 = ?, tipo_experto_2_modulo_15 = ?, pago_experto_2_modulo_15 = ?, fecha_inicio_experto_2_modulo_15 = ?, fecha_fin_experto_2_modulo_15 = ?, hora_inicio_experto_2_modulo_15 = ?, hora_fin_experto_2_modulo_15 = ?, dias_experto_2_modulo_15 = ?, observaciones_experto_2_modulo_15 = ?,
                                        cupo_modulo_16 = ?, fecha_inicio_modulo_16 = ?, fecha_fin_modulo_16 = ?, observaciones_modulo_16 = ?,
                                        fk_experto_1_modulo_16 = ?, horas_experto_1_modulo_16 = ?, tipo_experto_1_modulo_16 = ?, pago_experto_1_modulo_16 = ?, fecha_inicio_experto_1_modulo_16 = ?, fecha_fin_experto_1_modulo_16 = ?, hora_inicio_experto_1_modulo_16 = ?, hora_fin_experto_1_modulo_16 = ?, dias_experto_1_modulo_16 = ?, observaciones_experto_1_modulo_16 = ?,
                                        fk_experto_2_modulo_16 = ?, horas_experto_2_modulo_16 = ?, tipo_experto_2_modulo_16 = ?, pago_experto_2_modulo_16 = ?, fecha_inicio_experto_2_modulo_16 = ?, fecha_fin_experto_2_modulo_16 = ?, hora_inicio_experto_2_modulo_16 = ?, hora_fin_experto_2_modulo_16 = ?, dias_experto_2_modulo_16 = ?, observaciones_experto_2_modulo_16 = ?,
                                        cupo_modulo_17 = ?, fecha_inicio_modulo_17 = ?, fecha_fin_modulo_17 = ?, observaciones_modulo_17 = ?,
                                        fk_experto_1_modulo_17 = ?, horas_experto_1_modulo_17 = ?, tipo_experto_1_modulo_17 = ?, pago_experto_1_modulo_17 = ?, fecha_inicio_experto_1_modulo_17 = ?, fecha_fin_experto_1_modulo_17 = ?, hora_inicio_experto_1_modulo_17 = ?, hora_fin_experto_1_modulo_17 = ?, dias_experto_1_modulo_17 = ?, observaciones_experto_1_modulo_17 = ?,
                                        fk_experto_2_modulo_17 = ?, horas_experto_2_modulo_17 = ?, tipo_experto_2_modulo_17 = ?, pago_experto_2_modulo_17 = ?, fecha_inicio_experto_2_modulo_17 = ?, fecha_fin_experto_2_modulo_17 = ?, hora_inicio_experto_2_modulo_17 = ?, hora_fin_experto_2_modulo_17 = ?, dias_experto_2_modulo_17 = ?, observaciones_experto_2_modulo_17 = ?,
                                        cupo_modulo_18 = ?, fecha_inicio_modulo_18 = ?, fecha_fin_modulo_18 = ?, observaciones_modulo_18 = ?,
                                        fk_experto_1_modulo_18 = ?, horas_experto_1_modulo_18 = ?, tipo_experto_1_modulo_18 = ?, pago_experto_1_modulo_18 = ?, fecha_inicio_experto_1_modulo_18 = ?, fecha_fin_experto_1_modulo_18 = ?, hora_inicio_experto_1_modulo_18 = ?, hora_fin_experto_1_modulo_18 = ?, dias_experto_1_modulo_18 = ?, observaciones_experto_1_modulo_18 = ?,
                                        fk_experto_2_modulo_18 = ?, horas_experto_2_modulo_18 = ?, tipo_experto_2_modulo_18 = ?, pago_experto_2_modulo_18 = ?, fecha_inicio_experto_2_modulo_18 = ?, fecha_fin_experto_2_modulo_18 = ?, hora_inicio_experto_2_modulo_18 = ?, hora_fin_experto_2_modulo_18 = ?, dias_experto_2_modulo_18 = ?, observaciones_experto_2_modulo_18 = ?,
                                        cupo_modulo_19 = ?, fecha_inicio_modulo_19 = ?, fecha_fin_modulo_19 = ?, observaciones_modulo_19 = ?,
                                        fk_experto_1_modulo_19 = ?, horas_experto_1_modulo_19 = ?, tipo_experto_1_modulo_19 = ?, pago_experto_1_modulo_19 = ?, fecha_inicio_experto_1_modulo_19 = ?, fecha_fin_experto_1_modulo_19 = ?, hora_inicio_experto_1_modulo_19 = ?, hora_fin_experto_1_modulo_19 = ?, dias_experto_1_modulo_19 = ?, observaciones_experto_1_modulo_19 = ?,
                                        fk_experto_2_modulo_19 = ?, horas_experto_2_modulo_19 = ?, tipo_experto_2_modulo_19 = ?, pago_experto_2_modulo_19 = ?, fecha_inicio_experto_2_modulo_19 = ?, fecha_fin_experto_2_modulo_19 = ?, hora_inicio_experto_2_modulo_19 = ?, hora_fin_experto_2_modulo_19 = ?, dias_experto_2_modulo_19 = ?, observaciones_experto_2_modulo_19 = ?,
                                        cupo_modulo_20 = ?, fecha_inicio_modulo_20 = ?, fecha_fin_modulo_20 = ?, observaciones_modulo_20 = ?,
                                        fk_experto_1_modulo_20 = ?, horas_experto_1_modulo_20 = ?, tipo_experto_1_modulo_20 = ?, pago_experto_1_modulo_20 = ?, fecha_inicio_experto_1_modulo_20 = ?, fecha_fin_experto_1_modulo_20 = ?, hora_inicio_experto_1_modulo_20 = ?, hora_fin_experto_1_modulo_20 = ?, dias_experto_1_modulo_20 = ?, observaciones_experto_1_modulo_20 = ?,
                                        fk_experto_2_modulo_20 = ?, horas_experto_2_modulo_20 = ?, tipo_experto_2_modulo_20 = ?, pago_experto_2_modulo_20 = ?, fecha_inicio_experto_2_modulo_20 = ?, fecha_fin_experto_2_modulo_20 = ?, hora_inicio_experto_2_modulo_20 = ?, hora_fin_experto_2_modulo_20 = ?, dias_experto_2_modulo_20 = ?, observaciones_experto_2_modulo_20 = ?
                                    WHERE id_arranque_diplomado  = ?");
        $stmt_4->bind_param('isssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssi', $institucion, $cupo, $fecha_inicio, $fecha_fin, $hora_inicio, $hora_fin, $dias_impartir, $observaciones, 
                                                  $nombre_coord_1, $horas_coord_1, $tipo_coord_1, $pago_coord_1, $fecha_ini_coord_1, $fecha_fin_coord_1, $hora_ini_coord_1, $hora_fin_coord_1, $dias_coord_1, $observaciones_coord_1,
                                                  $nombre_coord_2, $horas_coord_2, $tipo_coord_2, $pago_coord_2, $fecha_ini_coord_2, $fecha_fin_coord_2, $hora_ini_coord_2, $hora_fin_coord_2, $dias_coord_2, $observaciones_coord_2, 
                                                  $nombre_coord_3, $horas_coord_3, $tipo_coord_3, $pago_coord_3, $fecha_ini_coord_3, $fecha_fin_coord_3, $hora_ini_coord_3, $hora_fin_coord_3, $dias_coord_3, $observaciones_coord_3, 
                                                  $nombre_coord_4, $horas_coord_4, $tipo_coord_4, $pago_coord_4, $fecha_ini_coord_4, $fecha_fin_coord_4, $hora_ini_coord_4, $hora_fin_coord_4, $dias_coord_4, $observaciones_coord_4, 
                                                  $nombre_coord_5, $horas_coord_5, $tipo_coord_5, $pago_coord_5, $fecha_ini_coord_5, $fecha_fin_coord_5, $hora_ini_coord_5, $hora_fin_coord_5, $dias_coord_5, $observaciones_coord_5,
                                                  $cupo_mod_1, $fecha_inicio_mod_1, $fecha_fin_mod_1, $observaciones_mod_1, $nombre_especialista_1_1, $horas_experto_1_1, $tipo_experto_1_1, $pago_experto_1_1, $fecha_ini_exp_1_1, $fecha_fin_exp_1_1, $hora_ini_exp_1_1, $hora_fin_exp_1_1, $dias_exp_1_1, $observaciones_exp_1_1, $nombre_especialista_1_2, $horas_experto_1_2, $tipo_experto_1_2, $pago_experto_1_2, $fecha_ini_exp_1_2, $fecha_fin_exp_1_2, $hora_ini_exp_1_2, $hora_fin_exp_1_2, $dias_exp_1_2, $observaciones_exp_1_2,
                                                  $cupo_mod_2, $fecha_inicio_mod_2, $fecha_fin_mod_2, $observaciones_mod_2, $nombre_especialista_2_1, $horas_experto_2_1, $tipo_experto_2_1, $pago_experto_2_1, $fecha_ini_exp_2_1, $fecha_fin_exp_2_1, $hora_ini_exp_2_1, $hora_fin_exp_2_1, $dias_exp_2_1, $observaciones_exp_2_1, $nombre_especialista_2_2, $horas_experto_2_2, $tipo_experto_2_2, $pago_experto_2_2, $fecha_ini_exp_2_2, $fecha_fin_exp_2_2, $hora_ini_exp_2_2, $hora_fin_exp_2_2, $dias_exp_2_2, $observaciones_exp_2_2,
                                                  $cupo_mod_3, $fecha_inicio_mod_3, $fecha_fin_mod_3, $observaciones_mod_3, $nombre_especialista_3_1, $horas_experto_3_1, $tipo_experto_3_1, $pago_experto_3_1, $fecha_ini_exp_3_1, $fecha_fin_exp_3_1, $hora_ini_exp_3_1, $hora_fin_exp_3_1, $dias_exp_3_1, $observaciones_exp_3_1, $nombre_especialista_3_2, $horas_experto_3_2, $tipo_experto_3_2, $pago_experto_3_2, $fecha_ini_exp_3_2, $fecha_fin_exp_3_2, $hora_ini_exp_3_2, $hora_fin_exp_3_2, $dias_exp_3_2, $observaciones_exp_3_2, 
                                                  $cupo_mod_4, $fecha_inicio_mod_4, $fecha_fin_mod_4, $observaciones_mod_4, $nombre_especialista_4_1, $horas_experto_4_1, $tipo_experto_4_1, $pago_experto_4_1, $fecha_ini_exp_4_1, $fecha_fin_exp_4_1, $hora_ini_exp_4_1, $hora_fin_exp_4_1, $dias_exp_4_1, $observaciones_exp_4_1, $nombre_especialista_4_2, $horas_experto_4_2, $tipo_experto_4_2, $pago_experto_4_2, $fecha_ini_exp_4_2, $fecha_fin_exp_4_2, $hora_ini_exp_4_2, $hora_fin_exp_4_2, $dias_exp_4_2, $observaciones_exp_4_2,
                                                  $cupo_mod_5, $fecha_inicio_mod_5, $fecha_fin_mod_5, $observaciones_mod_5, $nombre_especialista_5_1, $horas_experto_5_1, $tipo_experto_5_1, $pago_experto_5_1, $fecha_ini_exp_5_1, $fecha_fin_exp_5_1, $hora_ini_exp_5_1, $hora_fin_exp_5_1, $dias_exp_5_1, $observaciones_exp_5_1, $nombre_especialista_5_2, $horas_experto_5_2, $tipo_experto_5_2, $pago_experto_5_2, $fecha_ini_exp_5_2, $fecha_fin_exp_5_2, $hora_ini_exp_5_2, $hora_fin_exp_5_2, $dias_exp_5_2, $observaciones_exp_5_2,
                                                  $cupo_mod_6, $fecha_inicio_mod_6, $fecha_fin_mod_6, $observaciones_mod_6, $nombre_especialista_6_1, $horas_experto_6_1, $tipo_experto_6_1, $pago_experto_6_1, $fecha_ini_exp_6_1, $fecha_fin_exp_6_1, $hora_ini_exp_6_1, $hora_fin_exp_6_1, $dias_exp_6_1, $observaciones_exp_6_1, $nombre_especialista_6_2, $horas_experto_6_2, $tipo_experto_6_2, $pago_experto_6_2, $fecha_ini_exp_6_2, $fecha_fin_exp_6_2, $hora_ini_exp_6_2, $hora_fin_exp_6_2, $dias_exp_6_2, $observaciones_exp_6_2,
                                                  $cupo_mod_7, $fecha_inicio_mod_7, $fecha_fin_mod_7, $observaciones_mod_7, $nombre_especialista_7_1, $horas_experto_7_1, $tipo_experto_7_1, $pago_experto_7_1, $fecha_ini_exp_7_1, $fecha_fin_exp_7_1, $hora_ini_exp_7_1, $hora_fin_exp_7_1, $dias_exp_7_1, $observaciones_exp_7_1, $nombre_especialista_7_2, $horas_experto_7_2, $tipo_experto_7_2, $pago_experto_7_2, $fecha_ini_exp_7_2, $fecha_fin_exp_7_2, $hora_ini_exp_7_2, $hora_fin_exp_7_2, $dias_exp_7_2, $observaciones_exp_7_2,
                                                  $cupo_mod_8, $fecha_inicio_mod_8, $fecha_fin_mod_8, $observaciones_mod_8, $nombre_especialista_8_1, $horas_experto_8_1, $tipo_experto_8_1, $pago_experto_8_1, $fecha_ini_exp_8_1, $fecha_fin_exp_8_1, $hora_ini_exp_8_1, $hora_fin_exp_8_1, $dias_exp_8_1, $observaciones_exp_8_1, $nombre_especialista_8_2, $horas_experto_8_2, $tipo_experto_8_2, $pago_experto_8_2, $fecha_ini_exp_8_2, $fecha_fin_exp_8_2, $hora_ini_exp_8_2, $hora_fin_exp_8_2, $dias_exp_8_2, $observaciones_exp_8_2,
                                                  $cupo_mod_9, $fecha_inicio_mod_9, $fecha_fin_mod_9, $observaciones_mod_9, $nombre_especialista_9_1, $horas_experto_9_1, $tipo_experto_9_1, $pago_experto_9_1, $fecha_ini_exp_9_1, $fecha_fin_exp_9_1, $hora_ini_exp_9_1, $hora_fin_exp_9_1, $dias_exp_9_1, $observaciones_exp_9_1, $nombre_especialista_9_2, $horas_experto_9_2, $tipo_experto_9_2, $pago_experto_9_2, $fecha_ini_exp_9_2, $fecha_fin_exp_9_2, $hora_ini_exp_9_2, $hora_fin_exp_9_2, $dias_exp_9_2, $observaciones_exp_9_2,
                                                  $cupo_mod_10, $fecha_inicio_mod_10, $fecha_fin_mod_10, $observaciones_mod_10, $nombre_especialista_10_1, $horas_experto_10_1, $tipo_experto_10_1, $pago_experto_10_1, $fecha_ini_exp_10_1, $fecha_fin_exp_10_1, $hora_ini_exp_10_1, $hora_fin_exp_10_1, $dias_exp_10_1, $observaciones_exp_10_1, $nombre_especialista_10_2, $horas_experto_10_2, $tipo_experto_10_2, $pago_experto_10_2, $fecha_ini_exp_10_2, $fecha_fin_exp_10_2, $hora_ini_exp_10_2, $hora_fin_exp_10_2, $dias_exp_10_2, $observaciones_exp_10_2,
                                                  $cupo_mod_11, $fecha_inicio_mod_11, $fecha_fin_mod_11, $observaciones_mod_11, $nombre_especialista_11_1, $horas_experto_11_1, $tipo_experto_11_1, $pago_experto_11_1, $fecha_ini_exp_11_1, $fecha_fin_exp_11_1, $hora_ini_exp_11_1, $hora_fin_exp_11_1, $dias_exp_11_1, $observaciones_exp_11_1, $nombre_especialista_11_2, $horas_experto_11_2, $tipo_experto_11_2, $pago_experto_11_2, $fecha_ini_exp_11_2, $fecha_fin_exp_11_2, $hora_ini_exp_11_2, $hora_fin_exp_11_2, $dias_exp_11_2, $observaciones_exp_11_2,
                                                  $cupo_mod_12, $fecha_inicio_mod_12, $fecha_fin_mod_12, $observaciones_mod_12, $nombre_especialista_12_1, $horas_experto_12_1, $tipo_experto_12_1, $pago_experto_12_1, $fecha_ini_exp_12_1, $fecha_fin_exp_12_1, $hora_ini_exp_12_1, $hora_fin_exp_12_1, $dias_exp_12_1, $observaciones_exp_12_1, $nombre_especialista_12_2, $horas_experto_12_2, $tipo_experto_12_2, $pago_experto_12_2, $fecha_ini_exp_12_2, $fecha_fin_exp_12_2, $hora_ini_exp_12_2, $hora_fin_exp_12_2, $dias_exp_12_2, $observaciones_exp_12_2,
                                                  $cupo_mod_13, $fecha_inicio_mod_13, $fecha_fin_mod_13, $observaciones_mod_13, $nombre_especialista_13_1, $horas_experto_13_1, $tipo_experto_13_1, $pago_experto_13_1, $fecha_ini_exp_13_1, $fecha_fin_exp_13_1, $hora_ini_exp_13_1, $hora_fin_exp_13_1, $dias_exp_13_1, $observaciones_exp_13_1, $nombre_especialista_13_2, $horas_experto_13_2, $tipo_experto_13_2, $pago_experto_13_2, $fecha_ini_exp_13_2, $fecha_fin_exp_13_2, $hora_ini_exp_13_2, $hora_fin_exp_13_2, $dias_exp_13_2, $observaciones_exp_13_2,
                                                  $cupo_mod_14, $fecha_inicio_mod_14, $fecha_fin_mod_14, $observaciones_mod_14, $nombre_especialista_14_1, $horas_experto_14_1, $tipo_experto_14_1, $pago_experto_14_1, $fecha_ini_exp_14_1, $fecha_fin_exp_14_1, $hora_ini_exp_14_1, $hora_fin_exp_14_1, $dias_exp_14_1, $observaciones_exp_14_1, $nombre_especialista_14_2, $horas_experto_14_2, $tipo_experto_14_2, $pago_experto_14_2, $fecha_ini_exp_14_2, $fecha_fin_exp_14_2, $hora_ini_exp_14_2, $hora_fin_exp_14_2, $dias_exp_14_2, $observaciones_exp_14_2,
                                                  $cupo_mod_15, $fecha_inicio_mod_15, $fecha_fin_mod_15, $observaciones_mod_15, $nombre_especialista_15_1, $horas_experto_15_1, $tipo_experto_15_1, $pago_experto_15_1, $fecha_ini_exp_15_1, $fecha_fin_exp_15_1, $hora_ini_exp_15_1, $hora_fin_exp_15_1, $dias_exp_15_1, $observaciones_exp_15_1, $nombre_especialista_15_2, $horas_experto_15_2, $tipo_experto_15_2, $pago_experto_15_2, $fecha_ini_exp_15_2, $fecha_fin_exp_15_2, $hora_ini_exp_15_2, $hora_fin_exp_15_2, $dias_exp_15_2, $observaciones_exp_15_2,
                                                  $cupo_mod_16, $fecha_inicio_mod_16, $fecha_fin_mod_16, $observaciones_mod_16, $nombre_especialista_16_1, $horas_experto_16_1, $tipo_experto_16_1, $pago_experto_16_1, $fecha_ini_exp_16_1, $fecha_fin_exp_16_1, $hora_ini_exp_16_1, $hora_fin_exp_16_1, $dias_exp_16_1, $observaciones_exp_16_1, $nombre_especialista_16_2, $horas_experto_16_2, $tipo_experto_16_2, $pago_experto_16_2, $fecha_ini_exp_16_2, $fecha_fin_exp_16_2, $hora_ini_exp_16_2, $hora_fin_exp_16_2, $dias_exp_16_2, $observaciones_exp_16_2,
                                                  $cupo_mod_17, $fecha_inicio_mod_17, $fecha_fin_mod_17, $observaciones_mod_17, $nombre_especialista_17_1, $horas_experto_17_1, $tipo_experto_17_1, $pago_experto_17_1, $fecha_ini_exp_17_1, $fecha_fin_exp_17_1, $hora_ini_exp_17_1, $hora_fin_exp_17_1, $dias_exp_17_1, $observaciones_exp_17_1, $nombre_especialista_17_2, $horas_experto_17_2, $tipo_experto_17_2, $pago_experto_17_2, $fecha_ini_exp_17_2, $fecha_fin_exp_17_2, $hora_ini_exp_17_2, $hora_fin_exp_17_2, $dias_exp_17_2, $observaciones_exp_17_2,
                                                  $cupo_mod_18, $fecha_inicio_mod_18, $fecha_fin_mod_18, $observaciones_mod_18, $nombre_especialista_18_1, $horas_experto_18_1, $tipo_experto_18_1, $pago_experto_18_1, $fecha_ini_exp_18_1, $fecha_fin_exp_18_1, $hora_ini_exp_18_1, $hora_fin_exp_18_1, $dias_exp_18_1, $observaciones_exp_18_1, $nombre_especialista_18_2, $horas_experto_18_2, $tipo_experto_18_2, $pago_experto_18_2, $fecha_ini_exp_18_2, $fecha_fin_exp_18_2, $hora_ini_exp_18_2, $hora_fin_exp_18_2, $dias_exp_18_2, $observaciones_exp_18_2,
                                                  $cupo_mod_19, $fecha_inicio_mod_19, $fecha_fin_mod_19, $observaciones_mod_19, $nombre_especialista_19_1, $horas_experto_19_1, $tipo_experto_19_1, $pago_experto_19_1, $fecha_ini_exp_19_1, $fecha_fin_exp_19_1, $hora_ini_exp_19_1, $hora_fin_exp_19_1, $dias_exp_19_1, $observaciones_exp_19_1, $nombre_especialista_19_2, $horas_experto_19_2, $tipo_experto_19_2, $pago_experto_19_2, $fecha_ini_exp_19_2, $fecha_fin_exp_19_2, $hora_ini_exp_19_2, $hora_fin_exp_19_2, $dias_exp_19_2, $observaciones_exp_19_2,
                                                  $cupo_mod_20, $fecha_inicio_mod_20, $fecha_fin_mod_20, $observaciones_mod_20, $nombre_especialista_20_1, $horas_experto_20_1, $tipo_experto_20_1, $pago_experto_20_1, $fecha_ini_exp_20_1, $fecha_fin_exp_20_1, $hora_ini_exp_20_1, $hora_fin_exp_20_1, $dias_exp_20_1, $observaciones_exp_20_1, $nombre_especialista_20_2, $horas_experto_20_2, $tipo_experto_20_2, $pago_experto_20_2, $fecha_ini_exp_20_2, $fecha_fin_exp_20_2, $hora_ini_exp_20_2, $hora_fin_exp_20_2, $dias_exp_20_2, $observaciones_exp_20_2,
                                                $id);

        if (!$stmt_4->execute()) {
            throw new Exception("Error al actualizar el arranque -> ".$stmt_4->error);
        }
        $stmt_4->close();

        // Si no hay errores se agrega el usuario
        $mysqli->commit();
        $resp["estatus"] = true;
        $resp["mensaje"] = "Arranque actualizado exitosamente";
        
    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = " 3 - Error: " . $e->getMessage();
        
    }

echo json_encode($resp);



?>