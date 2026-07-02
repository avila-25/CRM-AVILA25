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
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == ''){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die();
} 

//Obteniendo datos enviados de AJAX(JSON)
$ocupacion_actual = $_POST["ocupacion_actual"]; 

//Query para buscar registro de informacion del grado academico del usuario en BD 
$stmt = $mysqli->prepare("SELECT id_informacion_personal, fk_id_usuario
                          FROM informacion_personal 
                          WHERE fk_id_usuario = ?");
$stmt->bind_param("s", $id_user);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

if($result->num_rows > 0) {   //Si existe el registro del curso extracurricular del usuario en BD

    $mysqli->begin_transaction();
    try {  
        //$row = $result->fetch_assoc();
        $stmt_2 = $mysqli->prepare("UPDATE informacion_personal 
                                    SET ocupacion = ? 
                                    WHERE fk_id_usuario = ?");
        $stmt_2->bind_param('si', $ocupacion_actual, $id_user);
        if (!$stmt_2->execute()) {
            throw new Exception("Error al actualizar la Ocupación Actual de la institución, favor de intentarlo más tarde.");
        }
        $stmt_2->close();

        // Si no hay errores se agrega la informacion
        $mysqli->commit();
        $resp["estatus"] = true; 
        $resp["mensaje"] = "Se han actualizado los datos de la Ocupacion Actual exitosamente";

    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
    } 
 
}else{             //Si no existe el registro, entonces se crea en la BD
    $mysqli->begin_transaction();
    try {  
        // Insert en tabla informacion_personal 
        $stmt_3 = $mysqli->prepare("INSERT INTO informacion_personal (fk_id_usuario, ocupacion) VALUES(?,?)");
        $stmt_3->bind_param('is', $id_user, $ocupacion_actual);

        if (!$stmt_3->execute()) {
            throw new Exception("Error al insertar la Ocupación Actual, favor de intentarlo más tarde (1)");
        }
        $id_registro = $mysqli->insert_id;
        $stmt_3->close();            
        $mysqli->commit();         // Si no hay errores se agrega la informacion

        $resp["estatus"] = true;
        $resp["mensaje"] = "Se han registrado los datos de la Ocupación Aatual exitosamente";
           
            
    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
    }
}

echo json_encode($resp);

?>