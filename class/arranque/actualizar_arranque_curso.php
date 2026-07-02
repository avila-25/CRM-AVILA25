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
$institucion = $_REQUEST["institucion"];
$institucion = ($institucion == 0) ? null : $institucion;  //Si es 0 (ninguno) se guarda como null en BD

if(empty($exp_especialista_1)){$exp_especialista_1 = NULL;}
if(empty($exp_especialista_2)){$exp_especialista_2 = NULL;}
if(empty($exp_especialista_3)){$exp_especialista_3 = NULL;}
if(empty($exp_especialista_4)){$exp_especialista_4 = NULL;}
if(empty($exp_especialista_5)){$exp_especialista_5 = NULL;}

if(empty($fecha_inicio_exp_1)){$fecha_inicio_exp_1 = NULL;} 
if(empty($fecha_fin_exp_1)){$fecha_fin_exp_1 = NULL;}
if(empty($fecha_inicio_exp_2)){$fecha_inicio_exp_2 = NULL;}
if(empty($fecha_fin_exp_2)){$fecha_fin_exp_2 = NULL;}
if(empty($fecha_inicio_exp_3)){$fecha_inicio_exp_3 = NULL;}
if(empty($fecha_fin_exp_3)){$fecha_fin_exp_3 = NULL;}
if(empty($fecha_inicio_exp_4)){$fecha_inicio_exp_4 = NULL;}
if(empty($fecha_fin_exp_4)){$fecha_fin_exp_4 = NULL;}
if(empty($fecha_inicio_exp_5)){$fecha_inicio_exp_5 = NULL;}
if(empty($fecha_fin_exp_5)){$fecha_fin_exp_5 = NULL;}


if (empty($hora_inicio_exp_1)) { $hora_inicio_exp_1 = "00:00:00"; }
if (empty($hora_fin_exp_1))    { $hora_fin_exp_1 = "00:00:00"; }

if (empty($hora_inicio_exp_2)) { $hora_inicio_exp_2 = "00:00:00"; }
if (empty($hora_fin_exp_2))    { $hora_fin_exp_2 = "00:00:00"; }

if (empty($hora_inicio_exp_3)) { $hora_inicio_exp_3 = "00:00:00"; }
if (empty($hora_fin_exp_3))    { $hora_fin_exp_3 = "00:00:00"; }

if (empty($hora_inicio_exp_4)) { $hora_inicio_exp_4 = "00:00:00"; }
if (empty($hora_fin_exp_4))    { $hora_fin_exp_4 = "00:00:00"; }

if (empty($hora_inicio_exp_5)) { $hora_inicio_exp_5 = "00:00:00"; }
if (empty($hora_fin_exp_5))    { $hora_fin_exp_5 = "00:00:00"; }


    $mysqli->begin_transaction(); 
    
    try {
        // Actualiza en tabla cuota curso 
        $stmt_4 = $mysqli->prepare("UPDATE arranque_cursos
                                    SET cupo = ?, fecha_inicio = ?, fecha_fin = ?, hora_inicio = ?, hora_fin = ?, dias_impartir = ?, observaciones = ?,
                                        fk_usuario_experto_1 = ?, horas_experto_1 = ?, tipo_experto_1 = ?, pago_experto_1 = ?, fecha_inicio_experto_1 = ?, fecha_fin_experto_1 = ?, hora_inicio_experto_1 = ?, hora_fin_experto_1 = ?, dias_impartir_experto_1 = ?, observaciones_experto_1 = ?,
                                        fk_usuario_experto_2 = ?, horas_experto_2 = ?, tipo_experto_2 = ?, pago_experto_2 = ?, fecha_inicio_experto_2 = ?, fecha_fin_experto_2 = ?, hora_inicio_experto_2 = ?, hora_fin_experto_2 = ?, dias_impartir_experto_2 = ?, observaciones_experto_2 = ?,
                                        fk_usuario_experto_3 = ?, horas_experto_3 = ?, tipo_experto_3 = ?, pago_experto_3 = ?, fecha_inicio_experto_3 = ?, fecha_fin_experto_3 = ?, hora_inicio_experto_3 = ?, hora_fin_experto_3 = ?, dias_impartir_experto_3 = ?, observaciones_experto_3 = ?,
                                        fk_usuario_experto_4 = ?, horas_experto_4 = ?, tipo_experto_4 = ?, pago_experto_4 = ?, fecha_inicio_experto_4 = ?, fecha_fin_experto_4 = ?, hora_inicio_experto_4 = ?, hora_fin_experto_4 = ?, dias_impartir_experto_4 = ?, observaciones_experto_4 = ?,
                                        fk_usuario_experto_5 = ?, horas_experto_5 = ?, tipo_experto_5 = ?, pago_experto_5 = ?, fecha_inicio_experto_5 = ?, fecha_fin_experto_5 = ?, hora_inicio_experto_5 = ?, hora_fin_experto_5 = ?, dias_impartir_experto_5 = ?, observaciones_experto_5 = ?, institucion_id = ?
                                    WHERE id_arranque_curso  = ?");
        $stmt_4->bind_param('sssssssssssssssssssssssssssssssssssssssssssssssssssssssssii', $cupo, $fecha_inicio, $fecha_fin, $hora_inicio, $hora_fin, $dias_impartir, $observaciones,
                                      $exp_especialista_1, $horas_1, $tipo_experto_1, $pago_exp_1, $fecha_inicio_exp_1, $fecha_fin_exp_1, $hora_inicio_exp_1, $hora_fin_exp_1, $dias_impartir_exp_1, $observaciones_exp_1,
                                      $exp_especialista_2, $horas_2, $tipo_experto_2, $pago_exp_2, $fecha_inicio_exp_2, $fecha_fin_exp_2, $hora_inicio_exp_2, $hora_fin_exp_2, $dias_impartir_exp_2, $observaciones_exp_2,
                                      $exp_especialista_3, $horas_3, $tipo_experto_3, $pago_exp_3, $fecha_inicio_exp_3, $fecha_fin_exp_3, $hora_inicio_exp_3, $hora_fin_exp_3, $dias_impartir_exp_3, $observaciones_exp_3,
                                      $exp_especialista_4, $horas_4, $tipo_experto_4, $pago_exp_4, $fecha_inicio_exp_4, $fecha_fin_exp_4, $hora_inicio_exp_4, $hora_fin_exp_4, $dias_impartir_exp_4, $observaciones_exp_4,
                                      $exp_especialista_5, $horas_5, $tipo_experto_5, $pago_exp_5, $fecha_inicio_exp_5, $fecha_fin_exp_5, $hora_inicio_exp_5, $hora_fin_exp_5, $dias_impartir_exp_5, $observaciones_exp_5, $institucion, $id);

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
        $resp["mensaje"] = "error: " . $e->getMessage();
    }

echo json_encode($resp);
?>