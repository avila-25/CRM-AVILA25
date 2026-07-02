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
$nom_certificado = $_POST["nom_certificado"]; 
$anio_certificado = $_POST["anio_certificado"];
$contador = $_POST["contador"];  
$id_certificacion = $_POST["id_certificacion"];
$file_nom_tmp = $_FILES['doc_certificado_'.$contador]['tmp_name'];                            //Obteniendo nombre temporal del archivo

//Query para buscar registro de informacion del grado academico del usuario en BD 
$stmt = $mysqli->prepare("SELECT id_certificacion, fk_id_usuario 
                          FROM certificaciones 
                          WHERE fk_id_usuario = ? AND id_certificacion = ?"); 
$stmt->bind_param("ss", $id_user, $id_certificacion);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

if($result->num_rows > 0) {   //Si existe el registro del curso extracurricular del usuario en BD

    $mysqli->begin_transaction();
    try {  

        $row = $result->fetch_assoc();
        
        $targetPath = '../../documentos/certificaciones/'.$id_user.'_'.$row["id_certificacion"].'_certificacion_'.$nom_user.'.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
        $targetPath_url = '../documentos/certificaciones/'.$id_user.'_'.$row["id_certificacion"].'_certificacion_'.$nom_user.'.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
        move_uploaded_file($file_nom_tmp, $targetPath);                     //Moviendo archivo temporal a directorio de Servidor

        $stmt_2 = $mysqli->prepare("UPDATE certificaciones 
                                    SET nombre_certificado = ?, anio = ?, archivo_certificado = ?
                                    WHERE fk_id_usuario = ? AND id_certificacion = ?");
        $stmt_2->bind_param('sisii', $nom_certificado, $anio_certificado, $targetPath_url, $id_user, $id_certificacion); 
        if (!$stmt_2->execute()) {
            throw new Exception("Error al actualizar la Certificación llamada ".$nom_certificado." con Id=".$id_certificacion.". Favor de intentarlo más tarde.");
        }
        $stmt_2->close();

        // Si no hay errores se agrega la informacion
        $mysqli->commit();
        $resp["estatus"] = true; 
        $resp["mensaje"] = "Se han actualizado los datos de la Certificación -> ".$nom_certificado;
        $resp["id_certificacion"] = $id_certificacion;

    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
        $resp["id_certificacion"] = $id_certificacion;
    } 

}else{             //Si no existe el registro, entonces se crea en la BD
 
    $mysqli->begin_transaction();
    try {  

        // Insert en tabla certificado un registro 
        $stmt_3 = $mysqli->prepare("INSERT INTO certificaciones (fk_id_usuario, nombre_certificado, anio, archivo_certificado) VALUES(?,?,?,?)");
        $stmt_3->bind_param('isss', $id_user, $nom_certificado, $anio_certificado, $targetPath);

        if (!$stmt_3->execute()) {
            throw new Exception("Error al insertar la información del Certificado '.$nom_certificado.'.");
        }
        $id_registro = $mysqli->insert_id;
        $stmt_3->close();            
        $mysqli->commit();
            
            $mysqli->begin_transaction();
            try {  

                $targetPath = '../../documentos/certificaciones/'.$id_user.'_'.$id_registro.'_certificacion_'.$nom_user.'.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
                $targetPath_url = '../documentos/certificaciones/'.$id_user.'_'.$id_registro.'_certificacion_'.$nom_user.'.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
                move_uploaded_file($file_nom_tmp, $targetPath);                     //Moviendo archivo temporal a directorio de Servidor
                
                $stmt_4 = $mysqli->prepare("UPDATE certificaciones 
                                            SET archivo_certificado = ?
                                            WHERE fk_id_usuario = ? AND id_certificacion = ? ");
                $stmt_4->bind_param('sii', $targetPath_url, $id_user, $id_registro);
                if (!$stmt_4->execute()) {
                    throw new Exception("Error al actualizar el archivo del Certificado '.$nom_certificado.'. Favor de intentarlo más tarde.");
                }
                $stmt_4->close();
 
                // Si no hay errores se agrega la informacion
                $mysqli->commit();
                $resp["estatus"] = true;
                $resp["mensaje"] = "Se han registrado los datos del Certificado '.$nom_certificado.'";
                $resp["id_certificacion"] = $id_registro;
            } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
                $mysqli->rollback();
                $resp["estatus"] = false;
                $resp["mensaje"] = "error: " . $e->getMessage();
                $resp["id_certificacion"] = $id_registro;
            }
            
    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
        $resp["id_certificacion"] = 0;
    }
}

echo json_encode($resp);

?>