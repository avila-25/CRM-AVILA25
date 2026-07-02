<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '../conexion.php';
require '../funciones.php';
require '../var_sesion.php';

global $id_user, $nom_user, $rol_user; 
 
//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){
    header("Location: ../../index.php");
    die();
}

global $mysqli;
$resp = []; 

// Datos de la solicitud 
$id_cuota = $_REQUEST["id_cuota"];
$nom_cuota = $_REQUEST["nom_cuota"]; 
$modalidad = $_REQUEST["modalidad"]; 
$nivel_diplomado = $_REQUEST["nivel_diplomado"]; 
$horas = $_REQUEST["horas"];   
$cuota_particular = $_REQUEST["cuota_particular"];

$honorario_exp_especialista = $_REQUEST["honorario_exp_especialista"];
$gasto_admin = $_REQUEST["gasto_admin"];

$gasto_computo = $_REQUEST["gasto_computo"];
$rec_min_grupo = $_REQUEST["rec_min_grupo"];
$rec_total_grupo = $_REQUEST["rec_total_grupo"];
$cuota_hora = $_REQUEST["cuota_hora"];
$cuota_grupo = $_REQUEST["cuota_grupo"];

$comentarios = $_REQUEST["comentarios"];

    $mysqli->begin_transaction(); 
    
    try {
        // Actualiza en tabla cuota curso 
        $stmt_4 = $mysqli->prepare("UPDATE cuota_diplomado 
                                    SET nombre = ?, modalidad = ?, nivel_diplomado = ?, horas = ?, cuota_particular = ?, honorario_mas_iva_exp_especialista = ?, gasto_administrativo = ?, recurso_informatico = ?, rec_minima_grupo = ?, rec_total_grupo = ?, cuota_hora = ?, cuota_grupo = ?, comentarios = ?
                                    WHERE id_cuota_diplomado = ?");
        $stmt_4->bind_param('sssssssssssssi', $nom_cuota, $modalidad, $nivel_diplomado, $horas, $cuota_particular, $honorario_exp_especialista, $gasto_admin, $gasto_computo, $rec_min_grupo, $rec_total_grupo, $cuota_hora, $cuota_grupo, $comentarios, $id_cuota);

        if (!$stmt_4->execute()) {
            throw new Exception("Error al actualizar la cuota.");
        }
        $stmt_4->close();

        // Si no hay errores se agrega el usuario
        $mysqli->commit();
        $resp["estatus"] = true;
        $resp["mensaje"] = "Cuota-Diplomado actualizado exitosamente";
    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
    }

echo json_encode($resp);
?>