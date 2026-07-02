<?php
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);

//Desactiva todos las notificaciones de error de PHP
error_reporting(0);
 
require '../conexion.php';
require '../funciones.php';
require '../var_sesion.php';

global $id_user, $nom_user, $rol_user; 
 
//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){
    header("Location: ../../index.php");
    die(); 
}

header('Content-Type: application/json');
global $mysqli; 
$resp = [];


// Datos diplomado
$nombre = $_REQUEST["nombre"];
$clave = $_REQUEST["clave"];
$nombre_cuota = $_REQUEST["nombre_cuota"];
//$id_cuota = $_REQUEST["id_cuota"];
$id_temario = $_REQUEST["id_temario"]; 
$modalidad = $_REQUEST["modalidad"];
$horas = $_REQUEST["horas"];
$programa = $_REQUEST["programa"];

$cuota_particular = $_REQUEST["cuota_particular"];
$honorario_experto = $_REQUEST["honorario_experto"];
$cuota_hora = $_REQUEST["cuota_hora"];
$cuota_grupo = $_REQUEST["cuota_grupo"];

$cupo = $_REQUEST["cupo"];
$fecha_inicio = $_REQUEST["fecha_inicio"];
$fecha_fin = $_REQUEST["fecha_fin"];
$hora_inicio = $_REQUEST["hora_inicio"];
$hora_fin = $_REQUEST["hora_fin"];
$dias_impartir = $_REQUEST["dias_impartir"];
$observaciones = $_REQUEST["observaciones"];

//Datos coordinadores
$nombre_coord_1 = $_REQUEST["nombre_coord_1"];
$horas_coord_1 = $_REQUEST["horas_coord_1"];
$tipo_coord_1 = $_REQUEST["tipo_coord_1"];
$pago_coord_1 = $_REQUEST["pago_coord_1"];
$fecha_ini_coord_1 = $_REQUEST["fecha_ini_coord_1"];
$fecha_fin_coord_1 = $_REQUEST["fecha_fin_coord_1"];
$hora_ini_coord_1 = $_REQUEST["hora_ini_coord_1"];
$hora_fin_coord_1 = $_REQUEST["hora_fin_coord_1"];
$dias_coord_1 = $_REQUEST["dias_coord_1"];
$observaciones_coord_1 = $_REQUEST["observaciones_coord_1"];

$nombre_coord_2 = $_REQUEST["nombre_coord_2"];
$horas_coord_2 = $_REQUEST["horas_coord_2"];
$tipo_coord_2 = $_REQUEST["tipo_coord_2"];
$pago_coord_2 = $_REQUEST["pago_coord_2"];
$fecha_ini_coord_2 = $_REQUEST["fecha_ini_coord_2"];
$fecha_fin_coord_2 = $_REQUEST["fecha_fin_coord_2"];
$hora_ini_coord_2 = $_REQUEST["hora_ini_coord_2"];
$hora_fin_coord_2 = $_REQUEST["hora_fin_coord_2"];
$dias_coord_2 = $_REQUEST["dias_coord_2"];
$observaciones_coord_2 = $_REQUEST["observaciones_coord_2"];

$nombre_coord_3 = $_REQUEST["nombre_coord_3"];
$horas_coord_3 = $_REQUEST["horas_coord_3"];
$tipo_coord_3 = $_REQUEST["tipo_coord_3"];
$pago_coord_3 = $_REQUEST["pago_coord_3"];
$fecha_ini_coord_3 = $_REQUEST["fecha_ini_coord_3"];
$fecha_fin_coord_3 = $_REQUEST["fecha_fin_coord_3"];
$hora_ini_coord_3 = $_REQUEST["hora_ini_coord_3"];
$hora_fin_coord_3 = $_REQUEST["hora_fin_coord_3"];
$dias_coord_3 = $_REQUEST["dias_coord_3"];
$observaciones_coord_3 = $_REQUEST["observaciones_coord_3"];

$nombre_coord_4 = $_REQUEST["nombre_coord_4"];
$horas_coord_4 = $_REQUEST["horas_coord_4"];
$tipo_coord_4 = $_REQUEST["tipo_coord_4"];
$pago_coord_4 = $_REQUEST["pago_coord_4"];
$fecha_ini_coord_4 = $_REQUEST["fecha_ini_coord_4"];
$fecha_fin_coord_4 = $_REQUEST["fecha_fin_coord_4"];
$hora_ini_coord_4 = $_REQUEST["hora_ini_coord_4"];
$hora_fin_coord_4 = $_REQUEST["hora_fin_coord_4"];
$dias_coord_4 = $_REQUEST["dias_coord_4"];
$observaciones_coord_4 = $_REQUEST["observaciones_coord_4"];

$nombre_coord_5 = $_REQUEST["nombre_coord_5"];
$horas_coord_5 = $_REQUEST["horas_coord_5"];
$tipo_coord_5 = $_REQUEST["tipo_coord_5"];
$pago_coord_5 = $_REQUEST["pago_coord_5"];
$fecha_ini_coord_5 = $_REQUEST["fecha_ini_coord_5"];
$fecha_fin_coord_5 = $_REQUEST["fecha_fin_coord_5"];
$hora_ini_coord_5 = $_REQUEST["hora_ini_coord_5"];
$hora_fin_coord_5 = $_REQUEST["hora_fin_coord_5"];
$dias_coord_5 = $_REQUEST["dias_coord_5"];
$observaciones_coord_5 = $_REQUEST["observaciones_coord_5"];

/*  
    //Modulo 1 y expertos
    $nom_modulo_1 = ""; $duracion_modulo_1 = ""; $folio_mod_1 = ""; $cupo_mod_1 = ""; $fecha_inicio_mod_1 = "";  $fecha_fin_mod_1 = ""; $observaciones_mod_1 = "";
    $nombre_especialista_1_1 = ""; $horas_experto_1_1 = ""; $tipo_experto_1_1 = ""; $pago_experto_1_1 = ""; $fecha_ini_exp_1_1 = ""; $fecha_fin_exp_1_1 = ""; $hora_ini_exp_1_1 = ""; $hora_fin_exp_1_1 = ""; $dias_exp_1_1 = ""; $observaciones_exp_1_1 = "";
    $nombre_especialista_1_2 = ""; $horas_experto_1_2 = ""; $tipo_experto_1_2 = ""; $pago_experto_1_2 = ""; $fecha_ini_exp_1_2 = ""; $fecha_fin_exp_1_2 = ""; $hora_ini_exp_1_2 = ""; $hora_fin_exp_1_2 = ""; $dias_exp_1_2 = ""; $observaciones_exp_1_2 = "";

    //Modulo 2 y expertos
    $nom_modulo_2 = ""; $duracion_modulo_2 = ""; $folio_mod_2 = ""; $cupo_mod_2 = ""; $fecha_inicio_mod_2 = "";  $fecha_fin_mod_2 = ""; $observaciones_mod_2 = "";
    $nombre_especialista_2_1 = ""; $horas_experto_2_1 = ""; $tipo_experto_2_1 = ""; $pago_experto_2_1 = ""; $fecha_ini_exp_2_1 = ""; $fecha_fin_exp_2_1 = ""; $hora_ini_exp_2_1 = ""; $hora_fin_exp_2_1 = ""; $dias_exp_2_1 = ""; $observaciones_exp_2_1 = "";
    $nombre_especialista_2_2 = ""; $horas_experto_2_2 = ""; $tipo_experto_2_2 = ""; $pago_experto_2_2 = ""; $fecha_ini_exp_2_2 = ""; $fecha_fin_exp_2_2 = ""; $hora_ini_exp_2_2 = ""; $hora_fin_exp_2_2 = ""; $dias_exp_2_2 = ""; $observaciones_exp_2_2 = "";

    //Modulo 3 y expertos
    $nom_modulo_3 = ""; $duracion_modulo_3 = ""; $folio_mod_3 = ""; $cupo_mod_3 = ""; $fecha_inicio_mod_3 = ""; $fecha_fin_mod_3 = ""; $observaciones_mod_3 = "";
    $nombre_especialista_3_1 = ""; $horas_experto_3_1 = ""; $tipo_experto_3_1 = ""; $pago_experto_3_1 = ""; $fecha_ini_exp_3_1 = ""; $fecha_fin_exp_3_1 = ""; $hora_ini_exp_3_1 = ""; $hora_fin_exp_3_1 = ""; $dias_exp_3_1 = ""; $observaciones_exp_3_1 = "";
    $nombre_especialista_3_2 = ""; $horas_experto_3_2 = ""; $tipo_experto_3_2 = ""; $pago_experto_3_2 = ""; $fecha_ini_exp_3_2 = ""; $fecha_fin_exp_3_2 = ""; $hora_ini_exp_3_2 = ""; $hora_fin_exp_3_2 = ""; $dias_exp_3_2 = ""; $observaciones_exp_3_2 = "";

    //Modulo 4 y expertos
    $nom_modulo_4 = ""; $duracion_modulo_4 = ""; $folio_mod_4 = ""; $cupo_mod_4 = ""; $fecha_inicio_mod_4 = "";  $fecha_fin_mod_4 = ""; $observaciones_mod_4 = "";
    $nombre_especialista_4_1 = ""; $horas_experto_4_1 = ""; $tipo_experto_4_1 = ""; $pago_experto_4_1 = ""; $fecha_ini_exp_4_1 = ""; $fecha_fin_exp_4_1 = ""; $hora_ini_exp_4_1 = ""; $hora_fin_exp_4_1 = ""; $dias_exp_4_1 = ""; $observaciones_exp_4_1 = "";
    $nombre_especialista_4_2 = ""; $horas_experto_4_2 = ""; $tipo_experto_4_2 = ""; $pago_experto_4_2 = ""; $fecha_ini_exp_4_2 = ""; $fecha_fin_exp_4_2 = ""; $hora_ini_exp_4_2 = ""; $hora_fin_exp_4_2 = ""; $dias_exp_4_2 = ""; $observaciones_exp_4_2 = "";

    //Modulo 5 y expertos
    $nom_modulo_5 = ""; $duracion_modulo_5 = ""; $folio_mod_5 = ""; $cupo_mod_5 = ""; $fecha_inicio_mod_5 = "";  $fecha_fin_mod_5 = ""; $observaciones_mod_5 = "";
    $nombre_especialista_5_1 = ""; $horas_experto_5_1 = ""; $tipo_experto_5_1 = ""; $pago_experto_5_1 = ""; $fecha_ini_exp_5_1 = ""; $fecha_fin_exp_5_1 = ""; $hora_ini_exp_5_1 = ""; $hora_fin_exp_5_1 = ""; $dias_exp_5_1 = ""; $observaciones_exp_5_1 = "";
    $nombre_especialista_5_2 = ""; $horas_experto_5_2 = ""; $tipo_experto_5_2 = ""; $pago_experto_5_2 = ""; $fecha_ini_exp_5_2 = ""; $fecha_fin_exp_5_2 = ""; $hora_ini_exp_5_2 = ""; $hora_fin_exp_5_2 = ""; $dias_exp_5_2 = ""; $observaciones_exp_5_2 = "";

    //Modulo 6 y expertos
    $nom_modulo_6 = ""; $duracion_modulo_6 = ""; $folio_mod_6 = ""; $cupo_mod_6 = ""; $fecha_inicio_mod_6 = "";  $fecha_fin_mod_6 = ""; $observaciones_mod_6 = "";
    $nombre_especialista_6_1 = ""; $horas_experto_6_1 = ""; $tipo_experto_6_1 = ""; $pago_experto_6_1 = ""; $fecha_ini_exp_6_1 = ""; $fecha_fin_exp_6_1 = ""; $hora_ini_exp_6_1 = ""; $hora_fin_exp_6_1 = ""; $dias_exp_6_1 = ""; $observaciones_exp_6_1 = "";
    $nombre_especialista_6_2 = ""; $horas_experto_6_2 = ""; $tipo_experto_6_2 = ""; $pago_experto_6_2 = ""; $fecha_ini_exp_6_2 = ""; $fecha_fin_exp_6_2 = ""; $hora_ini_exp_6_2 = ""; $hora_fin_exp_6_2 = ""; $dias_exp_6_2 = ""; $observaciones_exp_6_2 = "";

    //Modulo 7 y expertos
    $nom_modulo_7 = ""; $duracion_modulo_7 = ""; $folio_mod_7 = ""; $cupo_mod_7 = ""; $fecha_inicio_mod_7 = "";  $fecha_fin_mod_7 = ""; $observaciones_mod_7 = "";
    $nombre_especialista_7_1 = ""; $horas_experto_7_1 = ""; $tipo_experto_7_1 = ""; $pago_experto_7_1 = ""; $fecha_ini_exp_7_1 = ""; $fecha_fin_exp_7_1 = ""; $hora_ini_exp_7_1 = ""; $hora_fin_exp_7_1 = ""; $dias_exp_7_1 = ""; $observaciones_exp_7_1 = "";
    $nombre_especialista_7_2 = ""; $horas_experto_7_2 = ""; $tipo_experto_7_2 = ""; $pago_experto_7_2 = ""; $fecha_ini_exp_7_2 = ""; $fecha_fin_exp_7_2 = ""; $hora_ini_exp_7_2 = ""; $hora_fin_exp_7_2 = ""; $dias_exp_7_2 = ""; $observaciones_exp_7_2 = "";

    //Modulo 8 y expertos
    $nom_modulo_8 = ""; $duracion_modulo_8 = ""; $folio_mod_8 = ""; $cupo_mod_8 = ""; $fecha_inicio_mod_8 = "";  $fecha_fin_mod_8 = "";$observaciones_mod_8 = "";
    $nombre_especialista_8_1 = ""; $horas_experto_8_1 = ""; $tipo_experto_8_1 = ""; $pago_experto_8_1 = ""; $fecha_ini_exp_8_1 = ""; $fecha_fin_exp_8_1 = ""; $hora_ini_exp_8_1 = ""; $hora_fin_exp_8_1 = ""; $dias_exp_8_1 = ""; $observaciones_exp_8_1 = "";
    $nombre_especialista_8_2 = ""; $horas_experto_8_2 = ""; $tipo_experto_8_2 = ""; $pago_experto_8_2 = ""; $fecha_ini_exp_8_2 = ""; $fecha_fin_exp_8_2 = ""; $hora_ini_exp_8_2 = ""; $hora_fin_exp_8_2 = ""; $dias_exp_8_2 = ""; $observaciones_exp_8_2 = "";

    //Modulo 9 y expertos
    $nom_modulo_9 = ""; $duracion_modulo_9 = ""; $folio_mod_9 = ""; $cupo_mod_9 = ""; $fecha_inicio_mod_9 = ""; $fecha_fin_mod_9 = ""; $observaciones_mod_9 = "";
    $nombre_especialista_9_1 = ""; $horas_experto_9_1 = ""; $tipo_experto_9_1 = ""; $pago_experto_9_1 = ""; $fecha_ini_exp_9_1 = ""; $fecha_fin_exp_9_1 = ""; $hora_ini_exp_9_1 = ""; $hora_fin_exp_9_1 = ""; $dias_exp_9_1 = ""; $observaciones_exp_9_1 = "";
    $nombre_especialista_9_2 = ""; $horas_experto_9_2 = ""; $tipo_experto_9_2 = ""; $pago_experto_9_2 = ""; $fecha_ini_exp_9_2 = ""; $fecha_fin_exp_9_2 = ""; $hora_ini_exp_9_2 = ""; $hora_fin_exp_9_2 = ""; $dias_exp_9_2 = ""; $observaciones_exp_9_2 = "";

    //Modulo 10 y expertos
    $nom_modulo_10 = ""; $duracion_modulo_10 = ""; $folio_mod_10 = ""; $cupo_mod_10 = ""; $fecha_inicio_mod_10 = "";  $fecha_fin_mod_10 = ""; $observaciones_mod_10 = "";
    $nombre_especialista_10_1 = ""; $horas_experto_10_1 = ""; $tipo_experto_10_1 = ""; $pago_experto_10_1 = ""; $fecha_ini_exp_10_1 = ""; $fecha_fin_exp_10_1 = ""; $hora_ini_exp_10_1 = ""; $hora_fin_exp_10_1 = ""; $dias_exp_10_1 = ""; $observaciones_exp_10_1 = "";
    $nombre_especialista_10_2 = ""; $horas_experto_10_2 = ""; $tipo_experto_10_2 = ""; $pago_experto_10_2 = ""; $fecha_ini_exp_10_2 = ""; $fecha_fin_exp_10_2 = ""; $hora_ini_exp_10_2 = ""; $hora_fin_exp_10_2 = ""; $dias_exp_10_2 = ""; $observaciones_exp_10_2 = "";

    //Modulo 11 y expertos
    $nom_modulo_11 = ""; $duracion_modulo_11 = ""; $folio_mod_11 = "";$cupo_mod_11 = ""; $fecha_inicio_mod_11 = "";  $fecha_fin_mod_11 = ""; $observaciones_mod_11 = "";
    $nombre_especialista_11_1 = ""; $horas_experto_11_1 = ""; $tipo_experto_11_1 = ""; $pago_experto_11_1 = ""; $fecha_ini_exp_11_1 = ""; $fecha_fin_exp_11_1 = ""; $hora_ini_exp_11_1 = ""; $hora_fin_exp_11_1 = ""; $dias_exp_11_1 = ""; $observaciones_exp_11_1 = "";
    $nombre_especialista_11_2 = ""; $horas_experto_11_2 = ""; $tipo_experto_11_2 = ""; $pago_experto_11_2 = ""; $fecha_ini_exp_11_2 = ""; $fecha_fin_exp_11_2 = ""; $hora_ini_exp_11_2 = ""; $hora_fin_exp_11_2 = ""; $dias_exp_11_2 = ""; $observaciones_exp_11_2 = "";

    //Modulo 12 y expertos
    $nom_modulo_12 = ""; $duracion_modulo_12 = ""; $folio_mod_12 = ""; $cupo_mod_12 = ""; $fecha_inicio_mod_12 = "";  $fecha_fin_mod_12 = ""; $observaciones_mod_12 = "";
    $nombre_especialista_12_1 = ""; $horas_experto_12_1 = ""; $tipo_experto_12_1 = ""; $pago_experto_12_1 = ""; $fecha_ini_exp_12_1 = ""; $fecha_fin_exp_12_1 = ""; $hora_ini_exp_12_1 = ""; $hora_fin_exp_12_1 = ""; $dias_exp_12_1 = ""; $observaciones_exp_12_1 = "";
    $nombre_especialista_12_2 = ""; $horas_experto_12_2 = ""; $tipo_experto_12_2 = ""; $pago_experto_12_2 = ""; $fecha_ini_exp_12_2 = ""; $fecha_fin_exp_12_2 = ""; $hora_ini_exp_12_2 = ""; $hora_fin_exp_12_2 = ""; $dias_exp_12_2 = ""; $observaciones_exp_12_2 = "";

    //Modulo 13 y expertos
    $nom_modulo_13 = ""; $duracion_modulo_13 = ""; $folio_mod_13 = ""; $cupo_mod_13 = ""; $fecha_inicio_mod_13 = "";  $fecha_fin_mod_13 = ""; $observaciones_mod_13 = "";
    $nombre_especialista_13_1 = ""; $horas_experto_13_1 = ""; $tipo_experto_13_1 = ""; $pago_experto_13_1 = ""; $fecha_ini_exp_13_1 = ""; $fecha_fin_exp_13_1 = ""; $hora_ini_exp_13_1 = ""; $hora_fin_exp_13_1 = ""; $dias_exp_13_1 = ""; $observaciones_exp_13_1 = "";
    $nombre_especialista_13_2 = ""; $horas_experto_13_2 = ""; $tipo_experto_13_2 = ""; $pago_experto_13_2 = ""; $fecha_ini_exp_13_2 = ""; $fecha_fin_exp_13_2 = ""; $hora_ini_exp_13_2 = ""; $hora_fin_exp_13_2 = ""; $dias_exp_13_2 = ""; $observaciones_exp_13_2 = "";

    //Modulo 14 y expertos
    $nom_modulo_14 = ""; $duracion_modulo_14 = ""; $folio_mod_14 = ""; $cupo_mod_14 = ""; $fecha_inicio_mod_14 = "";  $fecha_fin_mod_14 = ""; $observaciones_mod_14 = "";
    $nombre_especialista_14_1 = ""; $horas_experto_14_1 = ""; $tipo_experto_14_1 = ""; $pago_experto_14_1 = ""; $fecha_ini_exp_14_1 = ""; $fecha_fin_exp_14_1 = ""; $hora_ini_exp_14_1 = ""; $hora_fin_exp_14_1 = ""; $dias_exp_14_1 = ""; $observaciones_exp_14_1 = "";
    $nombre_especialista_14_2 = ""; $horas_experto_14_2 = ""; $tipo_experto_14_2 = ""; $pago_experto_14_2 = ""; $fecha_ini_exp_14_2 = ""; $fecha_fin_exp_14_2 = ""; $hora_ini_exp_14_2 = ""; $hora_fin_exp_14_2 = ""; $dias_exp_14_2 = ""; $observaciones_exp_14_2 = "";

    //Modulo 15 y expertos
    $nom_modulo_15 = ""; $duracion_modulo_15 = ""; $folio_mod_15 = ""; $cupo_mod_15 = ""; $fecha_inicio_mod_15 = "";  $fecha_fin_mod_15 = ""; $observaciones_mod_15 = "";
    $nombre_especialista_15_1 = ""; $horas_experto_15_1 = ""; $tipo_experto_15_1 = ""; $pago_experto_15_1 = ""; $fecha_ini_exp_15_1 = ""; $fecha_fin_exp_15_1 = ""; $hora_ini_exp_15_1 = ""; $hora_fin_exp_15_1 = ""; $dias_exp_15_1 = ""; $observaciones_exp_15_1 = "";
    $nombre_especialista_15_2 = ""; $horas_experto_15_2 = ""; $tipo_experto_15_2 = ""; $pago_experto_15_2 = ""; $fecha_ini_exp_15_2 = ""; $fecha_fin_exp_15_2 = ""; $hora_ini_exp_15_2 = ""; $hora_fin_exp_15_2 = ""; $dias_exp_15_2 = ""; $observaciones_exp_15_2 = "";

    //Modulo 16 y expertos
    $nom_modulo_16 = ""; $duracion_modulo_16 = ""; $folio_mod_16 = ""; $cupo_mod_16 = ""; $fecha_inicio_mod_16 = "";  $fecha_fin_mod_16 = ""; $observaciones_mod_16 = "";
    $nombre_especialista_16_1 = ""; $horas_experto_16_1 = ""; $tipo_experto_16_1 = ""; $pago_experto_16_1 = ""; $fecha_ini_exp_16_1 = ""; $fecha_fin_exp_16_1 = ""; $hora_ini_exp_16_1 = ""; $hora_fin_exp_16_1 = ""; $dias_exp_16_1 = ""; $observaciones_exp_16_1 = "";
    $nombre_especialista_16_2 = ""; $horas_experto_16_2 = ""; $tipo_experto_16_2 = ""; $pago_experto_16_2 = ""; $fecha_ini_exp_16_2 = ""; $fecha_fin_exp_16_2 = ""; $hora_ini_exp_16_2 = ""; $hora_fin_exp_16_2 = ""; $dias_exp_16_2 = ""; $observaciones_exp_16_2 = "";

    //Modulo 17 y expertos
    $nom_modulo_17 = ""; $duracion_modulo_17 = ""; $folio_mod_17 = ""; $cupo_mod_17 = ""; $fecha_inicio_mod_17 = "";  $fecha_fin_mod_17 = ""; $observaciones_mod_17 = "";
    $nombre_especialista_17_1 = ""; $horas_experto_17_1 = ""; $tipo_experto_17_1 = ""; $pago_experto_17_1 = ""; $fecha_ini_exp_17_1 = ""; $fecha_fin_exp_17_1 = ""; $hora_ini_exp_17_1 = ""; $hora_fin_exp_17_1 = ""; $dias_exp_17_1 = ""; $observaciones_exp_17_1 = "";
    $nombre_especialista_17_2 = ""; $horas_experto_17_2 = ""; $tipo_experto_17_2 = ""; $pago_experto_17_2 = ""; $fecha_ini_exp_17_2 = ""; $fecha_fin_exp_17_2 = ""; $hora_ini_exp_17_2 = ""; $hora_fin_exp_17_2 = ""; $dias_exp_17_2 = ""; $observaciones_exp_17_2 = "";

    //Modulo 18 y expertos
    $nom_modulo_18 = ""; $duracion_modulo_18 = ""; $folio_mod_18 = ""; $cupo_mod_18 = ""; $fecha_inicio_mod_18 = "";  $fecha_fin_mod_18 = ""; $observaciones_mod_18 = "";
    $nombre_especialista_18_1 = ""; $horas_experto_18_1 = ""; $tipo_experto_18_1 = ""; $pago_experto_18_1 = ""; $fecha_ini_exp_18_1 = ""; $fecha_fin_exp_18_1 = ""; $hora_ini_exp_18_1 = ""; $hora_fin_exp_18_1 = ""; $dias_exp_18_1 = ""; $observaciones_exp_18_1 = "";
    $nombre_especialista_18_2 = ""; $horas_experto_18_2 = ""; $tipo_experto_18_2 = ""; $pago_experto_18_2 = ""; $fecha_ini_exp_18_2 = ""; $fecha_fin_exp_18_2 = ""; $hora_ini_exp_18_2 = ""; $hora_fin_exp_18_2 = ""; $dias_exp_17_2 = ""; $observaciones_exp_18_2 = "";

    //Modulo 19 y expertos
    $nom_modulo_19 = ""; $duracion_modulo_19 = ""; $folio_mod_19 = ""; $cupo_mod_19 = ""; $fecha_inicio_mod_19 = "";  $fecha_fin_mod_19 = ""; $observaciones_mod_19 = "";
    $nombre_especialista_19_1 = ""; $horas_experto_19_1 = ""; $tipo_experto_19_1 = ""; $pago_experto_19_1 = ""; $fecha_ini_exp_19_1 = ""; $fecha_fin_exp_19_1 = ""; $hora_ini_exp_19_1 = ""; $hora_fin_exp_19_1 = ""; $dias_exp_19_1 = ""; $observaciones_exp_19_1 = "";
    $nombre_especialista_19_2 = ""; $horas_experto_19_2 = ""; $tipo_experto_19_2 = ""; $pago_experto_19_2 = ""; $fecha_ini_exp_19_2 = ""; $fecha_fin_exp_19_2 = ""; $hora_ini_exp_19_2 = ""; $hora_fin_exp_19_2 = ""; $dias_exp_19_2 = ""; $observaciones_exp_19_2 = "";

    //Modulo 20 y expertos
    $nom_modulo_20 = ""; $duracion_modulo_20 = ""; $folio_mod_20 = ""; $cupo_mod_20 = ""; $fecha_inicio_mod_20 = "";  $fecha_fin_mod_20 = ""; $observaciones_mod_20 = "";
    $nombre_especialista_20_1 = ""; $horas_experto_20_1 = ""; $tipo_experto_20_1 = ""; $pago_experto_20_1 = ""; $fecha_ini_exp_20_1 = ""; $fecha_fin_exp_20_1 = ""; $hora_ini_exp_20_1 = ""; $hora_fin_exp_20_1 = ""; $dias_exp_20_1 = ""; $observaciones_exp_20_1 = "";
    $nombre_especialista_20_2 = ""; $horas_experto_20_2 = ""; $tipo_experto_20_2 = ""; $pago_experto_20_2 = ""; $fecha_ini_exp_20_2 = ""; $fecha_fin_exp_20_2 = ""; $hora_ini_exp_20_2 = ""; $hora_fin_exp_20_2 = ""; $dias_exp_20_2 = ""; $observaciones_exp_20_2 = "";





    //$modulos = json_decode($_REQUEST['datosModulos'], true);
    $datosModulos = json_decode($_POST['datosModulos'], true);
    $cont_modulo = 1;

    // Recorre los módulos
    foreach ($datosModulos as $modulo) {    //DAtos por modulo
        $cont_exp = 1;

        $nom_modulo_.$cont_modulo = $modulo;   /// OJO, AQUÍ ME QUEDE Y FALTA SOLO RELLEBAR LAS VARIABLES DE LOS MODULOS Y SUS EXPERTOS 


        foreach ($modulo['expertos'] as $experto) {     //Expertos de cada modulo


            $cont_exp = $cont_exp + 1;
        }
        $cont_modulo = $cont_modulo + 1;

    }
*/

    /*
    //Fiuncion pero con esto en el JAVASDCRIPT
    //alert("1-> " + data);
    //let datos = JSON.parse(data);  // Convertimos la respuesta en un objeto
    //alert(datos[0].numMod);
    $modulos = $_REQUEST['datosModulos'];
    echo json_encode($modulos);
    */




    
    
    
    // Procesar los datos (aquí iría tu lógica de guardado en BD, etc.)
    // Ejemplo:
    /*
    foreach($modulos as $modulo) {
        // Insertar módulo en BD y obtener ID
        // Luego procesar expertos asociados a ese módulo
    }
    
    // Respuesta exitosa
    echo json_encode([
        'estatus' => 'success',
        'mensaje' => 'Datos guardados correctamente',
        'modulos_recibidos' => count($modulos)
    ]);
    */
    

/*
$exp_especialista_1 = $_REQUEST["exp_especialista_1"];
$horas_1 = $_REQUEST["horas_1"];
$tipo_experto_1 = $_REQUEST["tipo_experto_1"];
$pago_exp_1 = $_REQUEST["pago_exp_1"];
$fecha_inicio_exp_1 = $_REQUEST["fecha_inicio_exp_1"];
$fecha_fin_exp_1 = $_REQUEST["fecha_fin_exp_1"];
$hora_inicio_exp_1 = $_REQUEST["hora_inicio_exp_1"];
$hora_fin_exp_1 = $_REQUEST["hora_fin_exp_1"];
$dias_impartir_exp_1 = $_REQUEST["dias_impartir_exp_1"];
$observaciones_exp_1 = $_REQUEST["observaciones_exp_1"];

$exp_especialista_2 = $_REQUEST["exp_especialista_2"];
$horas_2 = $_REQUEST["horas_2"];
$tipo_experto_2 = $_REQUEST["tipo_experto_2"];
$pago_exp_2 = $_REQUEST["pago_exp_2"];
$fecha_inicio_exp_2 = $_REQUEST["fecha_inicio_exp_2"];
$fecha_fin_exp_2 = $_REQUEST["fecha_fin_exp_2"];
$hora_inicio_exp_2 = $_REQUEST["hora_inicio_exp_2"];
$hora_fin_exp_2 = $_REQUEST["hora_fin_exp_2"];
$dias_impartir_exp_2 = $_REQUEST["dias_impartir_exp_2"];
$observaciones_exp_2 = $_REQUEST["observaciones_exp_2"];

$exp_especialista_3 = $_REQUEST["exp_especialista_3"];
$horas_3 = $_REQUEST["horas_3"];
$tipo_experto_3 = $_REQUEST["tipo_experto_3"];
$pago_exp_3 = $_REQUEST["pago_exp_3"];
$fecha_inicio_exp_3 = $_REQUEST["fecha_inicio_exp_3"];
$fecha_fin_exp_3 = $_REQUEST["fecha_fin_exp_3"];
$hora_inicio_exp_3 = $_REQUEST["hora_inicio_exp_3"];
$hora_fin_exp_3 = $_REQUEST["hora_fin_exp_3"];
$dias_impartir_exp_3 = $_REQUEST["dias_impartir_exp_3"];
$observaciones_exp_3 = $_REQUEST["observaciones_exp_3"];

$exp_especialista_4 = $_REQUEST["exp_especialista_4"];
$horas_4 = $_REQUEST["horas_4"];
$tipo_experto_4 = $_REQUEST["tipo_experto_4"];
$pago_exp_4 = $_REQUEST["pago_exp_4"];
$fecha_inicio_exp_4 = $_REQUEST["fecha_inicio_exp_4"];
$fecha_fin_exp_4 = $_REQUEST["fecha_fin_exp_4"];
$hora_inicio_exp_4 = $_REQUEST["hora_inicio_exp_4"];
$hora_fin_exp_4 = $_REQUEST["hora_fin_exp_4"];
$dias_impartir_exp_4 = $_REQUEST["dias_impartir_exp_4"]; 
$observaciones_exp_4 = $_REQUEST["observaciones_exp_4"];

$exp_especialista_5 = $_REQUEST["exp_especialista_5"];
$horas_5 = $_REQUEST["horas_5"];
$tipo_experto_5 = $_REQUEST["tipo_experto_5"];
$pago_exp_5 = $_REQUEST["pago_exp_5"];
$fecha_inicio_exp_5 = $_REQUEST["fecha_inicio_exp_5"];
$fecha_fin_exp_5 = $_REQUEST["fecha_fin_exp_5"];
$hora_inicio_exp_5 = $_REQUEST["hora_inicio_exp_5"];
$hora_fin_exp_5 = $_REQUEST["hora_fin_exp_5"];
$dias_impartir_exp_5 = $_REQUEST["dias_impartir_exp_5"];
$observaciones_exp_5 = $_REQUEST["observaciones_exp_5"];


if(empty($exp_especialista_1)){$exp_especialista_1 = NULL;}
if(empty($exp_especialista_2)){$exp_especialista_2 = NULL;}
if(empty($exp_especialista_3)){$exp_especialista_3 = NULL;}
if(empty($exp_especialista_4)){$exp_especialista_4 = NULL;}
if(empty($exp_especialista_5)){$exp_especialista_5 = NULL;}

if(empty($fecha_inicio_exp_1)){$fecha_inicio_exp_1 = '2025-01-01';}
if(empty($fecha_fin_exp_1)){$fecha_fin_exp_1 = '2025-01-01';}
if(empty($fecha_inicio_exp_2)){$fecha_inicio_exp_2 = '2025-01-01';}
if(empty($fecha_fin_exp_2)){$fecha_fin_exp_2 = '2025-01-01';}
if(empty($fecha_inicio_exp_3)){$fecha_inicio_exp_3 = '2025-01-01';}
if(empty($fecha_fin_exp_3)){$fecha_fin_exp_3 = '2025-01-01';}
if(empty($fecha_inicio_exp_4)){$fecha_inicio_exp_4 = '2025-01-01';}
if(empty($fecha_fin_exp_4)){$fecha_fin_exp_4 = '2025-01-01';}
if(empty($fecha_inicio_exp_5)){$fecha_inicio_exp_5 = '2025-01-01';}
if(empty($fecha_fin_exp_5)){$fecha_fin_exp_5 = '2025-01-01';}
*/





if(empty($exp_especialista_1)){$exp_especialista_1 = NULL;}
if(empty($exp_especialista_2)){$exp_especialista_2 = NULL;}
if(empty($exp_especialista_3)){$exp_especialista_3 = NULL;}
if(empty($exp_especialista_4)){$exp_especialista_4 = NULL;}
if(empty($exp_especialista_5)){$exp_especialista_5 = NULL;}

if(empty($fecha_inicio_exp_1)){$fecha_inicio_exp_1 = '2025-01-01';}
if(empty($fecha_fin_exp_1)){$fecha_fin_exp_1 = '2025-01-01';}
if(empty($fecha_inicio_exp_2)){$fecha_inicio_exp_2 = '2025-01-01';}
if(empty($fecha_fin_exp_2)){$fecha_fin_exp_2 = '2025-01-01';}
if(empty($fecha_inicio_exp_3)){$fecha_inicio_exp_3 = '2025-01-01';}
if(empty($fecha_fin_exp_3)){$fecha_fin_exp_3 = '2025-01-01';}
if(empty($fecha_inicio_exp_4)){$fecha_inicio_exp_4 = '2025-01-01';}
if(empty($fecha_fin_exp_4)){$fecha_fin_exp_4 = '2025-01-01';}
if(empty($fecha_inicio_exp_5)){$fecha_inicio_exp_5 = '2025-01-01';}
if(empty($fecha_fin_exp_5)){$fecha_fin_exp_5 = '2025-01-01';}


//$resp["mensaje"] = "Arranque del Diplomado creado exitosamente";


    //$clave_arranque = numClaveArranque($nombre, $clave);            //Generando clave de arranque
    //$num_folio = numFolios();                                      //Generando folio

    $clave_arranque = 20;
    $num_folio = 30;
    
    $mysqli->begin_transaction();
 
    try { 
        // Insert en tabla BD 
        $stmt_3 = $mysqli->prepare("INSERT INTO arranque_diplomados (nombre, clave_diplomado, nombre_cuota, fk_id_diplomado, clave_arranque, folio, modalidad, duracion_horas, programa, porcentaje_cuota_particular, honorario_experto, cuota_hora, cuota_grupo, cupo, fecha_inicio, fecha_fin, hora_inicio, hora_fin, dias_impartir, observaciones, 
                                                                 fk_usuario_coordinador_1, horas_coordinador_1, tipo_coordinador_1, pago_coordinador_1, fecha_inicio_coordinador_1, fecha_fin_coordinador_1, hora_inicio_coordinador_1, hora_fin_coordinador_1, dias_impartir_coordinador_1, observaciones_coordinador_1, 
                                                                 fk_usuario_coordinador_2, horas_coordinador_2, tipo_coordinador_2, pago_coordinador_2, fecha_inicio_coordinador_2, fecha_fin_coordinador_2, hora_inicio_coordinador_2, hora_fin_coordinador_2, dias_impartir_coordinador_2, observaciones_coordinador_2,
                                                                 fk_usuario_coordinador_3, horas_coordinador_3, tipo_coordinador_3, pago_coordinador_3, fecha_inicio_coordinador_3, fecha_fin_coordinador_3, hora_inicio_coordinador_3, hora_fin_coordinador_3, dias_impartir_coordinador_3, observaciones_coordinador_3,
                                                                 fk_usuario_coordinador_4, horas_coordinador_4, tipo_coordinador_4, pago_coordinador_4, fecha_inicio_coordinador_4, fecha_fin_coordinador_4, hora_inicio_coordinador_4, hora_fin_coordinador_4, dias_impartir_coordinador_4, observaciones_coordinador_4,
                                                                 fk_usuario_coordinador_5, horas_coordinador_5, tipo_coordinador_5, pago_coordinador_5, fecha_inicio_coordinador_5, fecha_fin_coordinador_5, hora_inicio_coordinador_5, hora_fin_coordinador_5, dias_impartir_coordinador_5, observaciones_coordinador_5)
                                    VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,)");
        if (!$stmt_3) {
            $mysqli->rollback();
            $resp["estatus"] = false;
            $resp["mensaje"] = "Error en la preparación de la consulta: " . $mysqli->error;
            //die("Error en la preparación de la consulta: " . $mysqli->error);
        }


        $stmt_3->bind_param('ssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssss', $nombre, $clave, $nombre_cuota, $id_temario, $clave_arranque, $num_folio, $modalidad, $horas, $programa, $cuota_particular, $honorario_experto, $cuota_hora, $cuota_grupo, $cupo, $fecha_inicio, $fecha_fin, $hora_inicio, $hora_fin, $dias_impartir, $observaciones,
                                                              $exp_especialista_1, $horas_1, $tipo_experto_1, $pago_exp_1, $fecha_inicio_exp_1, $fecha_fin_exp_1, $hora_inicio_exp_1, $hora_fin_exp_1, $dias_impartir_exp_1, $observaciones_exp_1,
                                                              $exp_especialista_2, $horas_2, $tipo_experto_2, $pago_exp_2, $fecha_inicio_exp_2, $fecha_fin_exp_2, $hora_inicio_exp_2, $hora_fin_exp_2, $dias_impartir_exp_2, $observaciones_exp_2, 
                                                              $exp_especialista_3, $horas_3, $tipo_experto_3, $pago_exp_3, $fecha_inicio_exp_3, $fecha_fin_exp_3, $hora_inicio_exp_3, $hora_fin_exp_3, $dias_impartir_exp_3, $observaciones_exp_3, 
                                                              $exp_especialista_4, $horas_4, $tipo_experto_4, $pago_exp_4, $fecha_inicio_exp_4, $fecha_fin_exp_4, $hora_inicio_exp_4, $hora_fin_exp_4, $dias_impartir_exp_4, $observaciones_exp_4, 
                                                              $exp_especialista_5, $horas_5, $tipo_experto_5, $pago_exp_5, $fecha_inicio_exp_5, $fecha_fin_exp_5, $hora_inicio_exp_5, $hora_fin_exp_5, $dias_impartir_exp_5, $observaciones_exp_5,
                                                              $id_user);
        
        if (!$stmt_3->execute()) {
            $mysqli->rollback();
            $resp["estatus"] = false;
            $resp["mensaje"] = "Error al ejecutar la sentencia: " . $stmt_3->error;
            //throw new Exception("Error al ejecutar la sentencia: " . $stmt_3->error);
        }

        $id_arranque = $mysqli->insert_id;
        $stmt_3->close();

        if(insertarFolio($id_arranque)){
            $mysqli->commit();
            $resp["estatus"] = true;
            $resp["mensaje"] = "Arranque del Diplomado creado exitosamente";
        }


    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: 4 " . $e->getMessage();
    }
/*
    function numClaveArranque($nombre, $clave){  
        global $mysqli;

        try { 
            $sql = "SELECT count(id_arranque_diplomado AS total FROM arranque_diplomado WHERE nombre = '".$nombre."' AND clave_diplomado = '".$clave."'";
            $result = $mysqli->query($sql);

            // Verificar resultado
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $clave_arranque = $row["total"] + 1; // Incrementar el valor
                return $clave_arranque;
            } else {
                return false;
            }
        } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
            $mysqli->rollback();
            $resp["estatus"] = false;
            $resp["mensaje"] = "error: 5 " . $e->getMessage();
            return false;
        }

        $mysqli->close();
    }

    function numFolios(){
        global $mysqli;

        try { 
            $sql = "SELECT COUNT(id_folio) AS total FROM folios_arranque";
            $result = $mysqli->query($sql);

            // Verificar resultado
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $total = $row["total"] + 1; // Incrementar el valor
                return $total;
            } else { 
                return false;
            }
        } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
            $mysqli->rollback();
            $resp["estatus"] = false;
            $resp["mensaje"] = "error: 6 " . $e->getMessage();
            return false;
        }

        $mysqli->close();
    }

    function insertarFolio($id_arranque){
        global $mysqli;

        try { 

            $stmt_4 = $mysqli->prepare("INSERT INTO folios_arranque(fk_id_arranque_curso_diplomado) VALUES (?)");
            $stmt_4->bind_param('i', $id_arranque);
            
            if (!$stmt_4->execute()) {
                throw new Exception("Error al insertar el folio en la tabla 'folio_arranque'.");
            }
            $usuario_id = $mysqli->insert_id;
            $stmt_4->close();
            return true;

        } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
            $mysqli->rollback();
            $resp["estatus"] = false;
            $resp["mensaje"] = "error: 7 " . $e->getMessage();
            return false;
        }
        $mysqli->close();
    }
*/

echo json_encode($resp);

?>