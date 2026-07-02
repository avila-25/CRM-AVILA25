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
$institucion = $_POST["institucion"]; 
$periodo = $_POST["periodo"];
$cargo = $_POST["cargo"];
$actividades_principales = $_POST["actividades_principales"];
$contador = $_POST["contador"];  
$id_div_exp_prof = $_POST["id_div_exp_prof"]; 

//Query para buscar registro de informacion del grado academico del usuario en BD 
$stmt = $mysqli->prepare("SELECT id_experiencia, fk_id_usuario 
                          FROM experiencia_profesional 
                          WHERE fk_id_usuario = ? AND id_experiencia = ?"); 
$stmt->bind_param("ss", $id_user, $id_div_exp_prof);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

if($result->num_rows > 0) {   //Si existe el registro del curso extracurricular del usuario en BD

    $mysqli->begin_transaction();
    try {  
 
        //$row = $result->fetch_assoc();

        $stmt_2 = $mysqli->prepare("UPDATE experiencia_profesional 
                                    SET institucion = ?, periodo = ?, cargo = ?, actividad_principal = ? 
                                    WHERE fk_id_usuario = ? AND id_experiencia = ?");
        $stmt_2->bind_param('ssssii', $institucion, $periodo, $cargo, $actividades_principales, $id_user, $id_div_exp_prof);
        if (!$stmt_2->execute()) {
            throw new Exception("Error al actualizar el seccion de Experiencia Profesional de la institución ".$institucion." con Id=".$id_div_exp_prof.". Favor de intentarlo más tarde.");
        }
        $stmt_2->close();

        // Si no hay errores se agrega la informacion
        $mysqli->commit();
        $resp["estatus"] = true; 
        $resp["mensaje"] = "Se han actualizado los datos de la Experiencia Profesional con nombre de institución -> ".$institucion;
        $resp["id_experiencia_profesional"] = $id_div_exp_prof;
    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage(); 
        $resp["id_experiencia_profesional"] = $id_div_exp_prof;
    } 
 
}else{             //Si no existe el registro, entonces se crea en la BD
 
    $mysqli->begin_transaction();
    try {  

        // Insert en tabla certificado un registro 
        $stmt_3 = $mysqli->prepare("INSERT INTO experiencia_profesional (fk_id_usuario, institucion, periodo, cargo, actividad_principal) VALUES(?,?,?,?,?)");
        $stmt_3->bind_param('issss', $id_user, $institucion, $periodo, $cargo, $actividades_principales);

        if (!$stmt_3->execute()) {
            throw new Exception("Error al insertar la información de la Experiencia Profesional con nombre de institución '.$institucion.'.");
        }
        $id_registro = $mysqli->insert_id;
        $stmt_3->close();            
        $mysqli->commit();         // Si no hay errores se agrega la informacion

        $resp["estatus"] = true;
        $resp["mensaje"] = "Se han registrado los datos de la Experiencia Profesional con nombre de institución '.$institucion.'";
        $resp["id_experiencia_profesional"] = $id_registro;
           
            
    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
        $resp["id_experiencia_profesional"] = 0;
    }
}

echo json_encode($resp);

?>