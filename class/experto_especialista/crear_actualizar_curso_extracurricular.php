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
$nom_curso_extra = $_POST["nom_curso_extra"]; 
$anio_curso = $_POST["anio_curso"];
$tipo_curso = $_POST["tipo_curso"];
$contador = $_POST["contador"];  
$id_curso_extra = $_POST["id_curso_extra"];
$file_nom_tmp = $_FILES['doc_curso_'.$contador]['tmp_name'];                            //Obteniendo nombre temporal del archivo

//Query para buscar registro del curso extracurricular del usuario en BD 
$stmt = $mysqli->prepare("SELECT id_curso_extracurricular, fk_id_usuario
                          FROM curso_extracurricular 
                          WHERE fk_id_usuario = ? AND id_curso_extracurricular = ?"); 
$stmt->bind_param("ss", $id_user, $id_curso_extra);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

if($result->num_rows > 0) {   //Si existe el registro del curso extracurricular del usuario en BD

    $mysqli->begin_transaction();
    try {  

        $row = $result->fetch_assoc();
        
        $targetPath = '../../documentos/cursos_extracurricular/'.$id_user.'_'.$row["id_curso_extracurricular"].'_curso_extra_'.$nom_user.'.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
        $targetPath_url = '../documentos/cursos_extracurricular/'.$id_user.'_'.$row["id_curso_extracurricular"].'_curso_extra_'.$nom_user.'.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
        move_uploaded_file($file_nom_tmp, $targetPath);                     //Moviendo archivo temporal a directorio de Servidor

        $stmt_2 = $mysqli->prepare("UPDATE curso_extracurricular 
                                    SET nombre_curso = ?, anio = ?, tipo_curso = ?, archivo_curso = ?
                                    WHERE fk_id_usuario = ? AND id_curso_extracurricular = ?");
        $stmt_2->bind_param('ssssii', $nom_curso_extra, $anio_curso, $tipo_curso, $targetPath_url, $id_user, $id_curso_extra);
        if (!$stmt_2->execute()) {
            throw new Exception("Error al actualizar el Curso Extracurricular llamado ".$nom_curso_extra." con Id=".$id_curso_extra.". Favor de intentarlo más tarde.");
        }
        $stmt_2->close();

                // Si no hay errores se agrega la informacion
                $mysqli->commit();
                $resp["estatus"] = true;  
                $resp["mensaje"] = "Se han actualizado los datos de Curso Extracurricular ".$nom_curso_extra;
                $resp["id_curso_extra"] = $id_curso_extra;
    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
        $resp["id_curso_extra"] = $id_curso_extra;
    } 

}else{             //Si no existe el registro, entonces se crea en la BD
 
    $mysqli->begin_transaction();
    try {  

        // Insert en tabla curso_curricular un registro 
        $stmt_3 = $mysqli->prepare("INSERT INTO curso_extracurricular (fk_id_usuario, nombre_curso, anio, tipo_curso) VALUES(?,?,?,?)");
        $stmt_3->bind_param('isss', $id_user, $nom_curso_extra, $anio_curso, $tipo_curso);

        if (!$stmt_3->execute()) {
            throw new Exception("Error al insertar la información del Curso Extracurricular ".$nom_curso_extra.".");
        }
        $id_registro = $mysqli->insert_id;
        $stmt_3->close();            
        $mysqli->commit();
            
            $mysqli->begin_transaction();
            try {  
 
                $targetPath = '../../documentos/cursos_extracurricular/'.$id_user.'_'.$id_registro.'_curso_extra_'.$nom_user.'.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
                $targetPath_url = '../documentos/cursos_extracurricular/'.$id_user.'_'.$id_registro.'_curso_extra_'.$nom_user.'.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
                move_uploaded_file($file_nom_tmp, $targetPath);                     //Moviendo archivo temporal a directorio de Servidor
                
                $stmt_4 = $mysqli->prepare("UPDATE curso_extracurricular 
                                            SET archivo_curso = ?
                                            WHERE fk_id_usuario = ? AND id_curso_extracurricular = ? ");
                $stmt_4->bind_param('sii', $targetPath_url, $id_user, $id_registro);
                if (!$stmt_4->execute()) {
                    throw new Exception("Error al actualizar el archivo del Curso Extracurricular ".$nom_curso_extra.". Favor de intentarlo más tarde.");
                }
                $stmt_4->close();


                // Si no hay errores se agrega la informacion
                $mysqli->commit();
                $resp["estatus"] = true;
                $resp["mensaje"] = "Se han registrado los datos del Curso Extracurricular ".$nom_curso_extra;
                $resp["id_curso_extra"] = $id_registro;
            } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
                $mysqli->rollback();
                $resp["estatus"] = false;
                $resp["step"] = 2;  
                $resp["mensaje"] = "error: " . $e->getMessage();
                $resp["id_curso_extra"] = $id_registro;
            }
            
    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
        $resp["id_curso_extra"] = 0;
    }
}

echo json_encode($resp);

?>