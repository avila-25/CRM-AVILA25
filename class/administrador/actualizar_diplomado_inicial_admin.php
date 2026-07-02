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
$id = $_REQUEST["id_diplomado"];
$nombre = $_REQUEST["nombre"]; 
$clave = $_REQUEST["clave"];  
$modalidad = $_REQUEST["modalidad"];
$programa = $_REQUEST["programa"];
$id_temario = $_REQUEST["id_temario"]; 
$siglas = $_REQUEST["siglas"];
$id_cuota = $_REQUEST["id_cuota"];   
$observaciones = $_REQUEST["observaciones"];

    $mysqli->begin_transaction(); 
    
    try {
        // Actualiza en tabla cuota curso 
        $stmt_4 = $mysqli->prepare("UPDATE diplomado_base  
                                    SET nombre = ?, clave = ?, modalidad = ?, programa = ?, fk_id_diplomado = ?, siglas = ?, fk_id_cuota = ?, observaciones = ?
                                    WHERE id_diplomado_base  = ?");
        $stmt_4->bind_param('ssssssssi', $nombre, $clave, $modalidad, $programa, $id_temario, $siglas, $id_cuota, $observaciones, $id);

        if (!$stmt_4->execute()) {
            throw new Exception("Error al actualizar el diplomado.");
        }
        $stmt_4->close();

        // Si no hay errores se agrega el usuario
        $mysqli->commit();
        $resp["estatus"] = true;
        $resp["mensaje"] = "Diplomado inicial actualizado exitosamente";
    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
    }

echo json_encode($resp);
?>