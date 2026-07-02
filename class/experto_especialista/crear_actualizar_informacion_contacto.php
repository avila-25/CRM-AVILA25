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
$calle = $_POST["calle"]; 
$num_exterior = $_POST["num_exterior"];
$num_interior = $_POST["num_interior"];
$colonia = $_POST["colonia"];
$municipio = $_POST["municipio"];
$cod_postal = $_POST["cod_postal"];
$estado = $_POST["estado"];
$tel_principal = $_POST["tel_principal"];
$tel_recados = $_POST["tel_recados"];
$correo_personal = $_POST["correo_personal"];
$correo_cursos = $_POST["correo_cursos"];

//Query para buscar registro de informacion personal del usuario en BD 
$stmt = $mysqli->prepare("SELECT id_informacion_personal, fk_id_usuario
                          FROM informacion_personal 
                          WHERE fk_id_usuario = ?"); 
$stmt->bind_param("s", $id_user);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

if($result->num_rows > 0) {   //Si existe el registro de informacion personal del usuario en BD

    $mysqli->begin_transaction();
    try { 

        $stmt_4 = $mysqli->prepare("UPDATE usuarios  
                                    SET correo = ?
                                    WHERE id_usuario = ?");
        $stmt_4->bind_param('si', $correo_personal, $id_user);

        if (!$stmt_4->execute()) {
            throw new Exception("Error al actualizar el usuario.");
        }
        $stmt_4->close();

        $stmt_2 = $mysqli->prepare("UPDATE informacion_personal 
                                    SET calle = ?, num_exterior = ?, num_interior = ?, colonia = ?, delegacion = ?, codigo_postal = ?, estado = ?, telefono_principal = ?, telefono_recados = ?, correo_cursos = ?
                                    WHERE fk_id_usuario = ?");
        $stmt_2->bind_param('ssssssssssi', $calle, $num_exterior, $num_interior, $colonia, $municipio, $cod_postal, $estado, $tel_principal, $tel_recados, $correo_cursos, $id_user);
        if (!$stmt_2->execute()) {
            throw new Exception("Error al actualizar la información (3).");
        }
        $stmt_2->close();

        // Si no hay errores se agrega la informacion
        $mysqli->commit();
        $resp["estatus"] = true; 
        $resp["mensaje"] = "Se han actualizado los datos exitosamente";
    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
    }

}else{             //Si no existe el registro, entonces se crea en la BD
 
    $mysqli->begin_transaction();
    try {  

        $stmt_4 = $mysqli->prepare("UPDATE usuarios   
                                    SET correo = ?
                                    WHERE id_usuario = ?");
        $stmt_4->bind_param('si', $correo_personal, $id_user);

        if (!$stmt_4->execute()) {
            throw new Exception("Error al actualizar el usuario.");
        }
        $stmt_4->close();


        // Insert en tabla informacion_personal 
        $stmt_3 = $mysqli->prepare("INSERT INTO informacion_personal (fk_id_usuario, calle, num_exterior, num_interior, colonia, delegacion, codigo_postal, estado, telefono_principal, telefono_recados, correo_principal, correo_cursos) VALUES(?,?,?,?,?,?,?,?,?,?,?)");
        $stmt_3->bind_param('isssssissss', $id_user, $calle, $num_exterior, $num_interior, $colonia, $municipio, $cod_postal, $estado, $tel_principal, $tel_recados, $correo_cursos);

        //$stmt_3 = $mysqli->prepare("INSERT INTO `informacion_personal`(`fk_id_usuario`, `nombre`, `primer_apellido`) VALUES ('1','[value-1]','[value-2]')");
        //$stmt_3->bind_param('ss', $id_user, $nombre);
      
        if (!$stmt_3->execute()) {
            throw new Exception("Error al insertar la información (1).");
        }
             
        $id_registro = $mysqli->insert_id;
        $stmt_3->close();

        // Si no hay errores se agrega la informacion
        $mysqli->commit();
        $resp["estatus"] = true;
        $resp["mensaje"] = "Se han registrado los datos exitosamente";

    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
    }
}

echo json_encode($resp);

?>