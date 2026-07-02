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
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                      //Direccionando a index
    die();
}

$id = $_REQUEST["id_arranque"];  

$stmt_1 = $mysqli->prepare("SELECT AC.nombre, AC.fk_id_curso, AC.clave_curso, AC.nombre_cuota, CU.nombre AS temario, AC.clave_arranque, AC.folio, AC.modalidad, AC.duracion_horas, AC.programa, AC.porcentaje_cuota_particular, AC.honorario_experto, AC.cuota_hora, AC.cuota_grupo, AC.cupo, AC.fecha_inicio, AC.fecha_fin, AC.hora_inicio, AC.hora_fin, AC.dias_impartir, AC.observaciones, AC.fk_usuario_experto_1, AC.horas_experto_1, AC.tipo_experto_1, AC.pago_experto_1, AC.fecha_inicio_experto_1, AC.fecha_fin_experto_1, AC.hora_inicio_experto_1, AC.hora_fin_experto_1, AC.dias_impartir_experto_1, AC.observaciones_experto_1, AC.fk_usuario_experto_2, AC.horas_experto_2, AC.tipo_experto_2, AC.pago_experto_2, AC.fecha_inicio_experto_2, AC.fecha_fin_experto_2, AC.hora_inicio_experto_2, AC.hora_fin_experto_2, AC.dias_impartir_experto_2, AC.observaciones_experto_2, AC.fk_usuario_experto_3, AC.horas_experto_3, AC.tipo_experto_3, AC.pago_experto_3, AC.fecha_inicio_experto_3, AC.fecha_fin_experto_3, AC.hora_inicio_experto_3, AC.hora_fin_experto_3, AC.dias_impartir_experto_3, AC.observaciones_experto_3, AC.fk_usuario_experto_4, AC.horas_experto_4, AC.tipo_experto_4, AC.pago_experto_4, AC.fecha_inicio_experto_4, AC.fecha_fin_experto_4, AC.hora_inicio_experto_4, AC.hora_fin_experto_4, AC.dias_impartir_experto_4, AC.observaciones_experto_4, AC.fk_usuario_experto_5, AC.horas_experto_5, AC.tipo_experto_5, AC.pago_experto_5, AC.fecha_inicio_experto_5, AC.fecha_fin_experto_5, AC.hora_inicio_experto_5, AC.hora_fin_experto_5, AC.dias_impartir_experto_5, AC.observaciones_experto_5, AC.institucion_id
                            FROM arranque_cursos AS AC
                            INNER JOIN cursos AS CU ON CU.id_curso = AC.fk_id_curso
                            WHERE AC.id_arranque_curso = ?");
$stmt_1->bind_param("i", $id); 
if($stmt_1->execute()){ 
    $stmt_1->store_result();  
    $stmt_1->bind_result($nombre, $fk_id_curso, $clave_curso, $nombre_cuota, $temario, $clave_arranque, $folio, $modalidad, $duracion_horas, $programa, $porcentaje_cuota_particular, $honorario_experto, $cuota_hora, $cuota_grupo, $cupo, $fecha_inicio, $fecha_fin, $hora_inicio, $hora_fin, $dias_impartir, $observaciones, $fk_usuario_experto_1, $horas_experto_1, $tipo_experto_1, $pago_experto_1, $fecha_inicio_experto_1, $fecha_fin_experto_1, $hora_inicio_experto_1, $hora_fin_experto_1, $dias_impartir_experto_1, $observaciones_experto_1, $fk_usuario_experto_2, $horas_experto_2, $tipo_experto_2, $pago_experto_2, $fecha_inicio_experto_2, $fecha_fin_experto_2, $hora_inicio_experto_2, $hora_fin_experto_2, $dias_impartir_experto_2, $observaciones_experto_2, $fk_usuario_experto_3, $horas_experto_3, $tipo_experto_3, $pago_experto_3, $fecha_inicio_experto_3, $fecha_fin_experto_3, $hora_inicio_experto_3, $hora_fin_experto_3, $dias_impartir_experto_3, $observaciones_experto_3, $fk_usuario_experto_4, $horas_experto_4, $tipo_experto_4, $pago_experto_4, $fecha_inicio_experto_4, $fecha_fin_experto_4, $hora_inicio_experto_4, $hora_fin_experto_4, $dias_impartir_experto_4, $observaciones_experto_4, $fk_usuario_experto_5, $horas_experto_5, $tipo_experto_5, $pago_experto_5, $fecha_inicio_experto_5, $fecha_fin_experto_5, $hora_inicio_experto_5, $hora_fin_experto_5, $dias_impartir_experto_5, $observaciones_experto_5, $institucion_id);
    $stmt_1->fetch();
    
    $resp["estatus"] = true;
    $resp["fk_id_curso"] = $fk_id_curso;
    $resp["nombre"] = $nombre;
    $resp["clave_curso"] = $clave_curso;
    $resp["nombre_cuota"] = $nombre_cuota;
    $resp["temario"] = $temario;
    $resp["clave_arranque"] = $clave_arranque;
    $resp["folio"] = $folio;
    $resp["modalidad"] = $modalidad;
    $resp["duracion_horas"] = $duracion_horas;
    $resp["programa"] = $programa;
    $resp["porcentaje_cuota_particular"] = $porcentaje_cuota_particular;
    $resp["honorario_experto"] = $honorario_experto;
    $resp["cuota_hora"] = $cuota_hora;
    $resp["cuota_grupo"] = $cuota_grupo;
    $resp["cupo"] = $cupo;
    $resp["fecha_inicio"] = $fecha_inicio;
    $resp["fecha_fin"] = $fecha_fin;
    $resp["hora_inicio"] = $hora_inicio;
    $resp["hora_fin"] = $hora_fin;
    $resp["dias_impartir"] = $dias_impartir;
    $resp["observaciones"] = $observaciones;

    $resp["fk_usuario_experto_1"] = $fk_usuario_experto_1;
    $resp["horas_experto_1"] = $horas_experto_1;
    $resp["tipo_experto_1"] = $tipo_experto_1;
    $resp["pago_experto_1"] = $pago_experto_1;
    $resp["fecha_inicio_experto_1"] = $fecha_inicio_experto_1;
    $resp["fecha_fin_experto_1"] = $fecha_fin_experto_1;
    $resp["hora_inicio_experto_1"] = $hora_inicio_experto_1;
    $resp["hora_fin_experto_1"] = $hora_fin_experto_1;
    $resp["dias_impartir_experto_1"] = $dias_impartir_experto_1;
    $resp["observaciones_experto_1"] = $observaciones_experto_1;

    $resp["fk_usuario_experto_2"] = $fk_usuario_experto_2;
    $resp["horas_experto_2"] = $horas_experto_2;
    $resp["tipo_experto_2"] = $tipo_experto_2;
    $resp["pago_experto_2"] = $pago_experto_2;
    $resp["fecha_inicio_experto_2"] = $fecha_inicio_experto_2;
    $resp["fecha_fin_experto_2"] = $fecha_fin_experto_2;
    $resp["hora_inicio_experto_2"] = $hora_inicio_experto_2;
    $resp["hora_fin_experto_2"] = $hora_fin_experto_2;
    $resp["dias_impartir_experto_2"] = $dias_impartir_experto_2;
    $resp["observaciones_experto_2"] = $observaciones_experto_2;

    $resp["fk_usuario_experto_3"] = $fk_usuario_experto_3;
    $resp["horas_experto_3"] = $horas_experto_3;
    $resp["tipo_experto_3"] = $tipo_experto_3;
    $resp["pago_experto_3"] = $pago_experto_3;
    $resp["fecha_inicio_experto_3"] = $fecha_inicio_experto_3;
    $resp["fecha_fin_experto_3"] = $fecha_fin_experto_3;
    $resp["hora_inicio_experto_3"] = $hora_inicio_experto_3;
    $resp["hora_fin_experto_3"] = $hora_fin_experto_3;
    $resp["dias_impartir_experto_3"] = $dias_impartir_experto_3;
    $resp["observaciones_experto_3"] = $observaciones_experto_3;

    $resp["fk_usuario_experto_4"] = $fk_usuario_experto_4;
    $resp["horas_experto_4"] = $horas_experto_4;
    $resp["tipo_experto_4"] = $tipo_experto_4;
    $resp["pago_experto_4"] = $pago_experto_4;
    $resp["fecha_inicio_experto_4"] = $fecha_inicio_experto_4;
    $resp["fecha_fin_experto_4"] = $fecha_fin_experto_4;
    $resp["hora_inicio_experto_4"] = $hora_inicio_experto_4;
    $resp["hora_fin_experto_4"] = $hora_fin_experto_4;
    $resp["dias_impartir_experto_4"] = $dias_impartir_experto_4;
    $resp["observaciones_experto_4"] = $observaciones_experto_4;

    $resp["fk_usuario_experto_5"] = $fk_usuario_experto_5;
    $resp["horas_experto_5"] = $horas_experto_5;
    $resp["tipo_experto_5"] = $tipo_experto_5;
    $resp["pago_experto_5"] = $pago_experto_5;
    $resp["fecha_inicio_experto_5"] = $fecha_inicio_experto_5;
    $resp["fecha_fin_experto_5"] = $fecha_fin_experto_5;
    $resp["hora_inicio_experto_5"] = $hora_inicio_experto_5;
    $resp["hora_fin_experto_5"] = $hora_fin_experto_5;
    $resp["dias_impartir_experto_5"] = $dias_impartir_experto_5;
    $resp["observaciones_experto_5"] = $observaciones_experto_5;
    $resp["institucion_id"] = $institucion_id;

    $resp["mensaje"] = "Información de arranque curso mostrada exitosamente";
          
}else{
    $resp["estatus"] = false;
    $resp["mensaje"] = "No fue posible mostrar la información. Presione 'Aceptar' para actualizar la página (1).";
}
$stmt_1->close();

echo json_encode($resp); 

?>