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
$grado_estudios = $_POST["grado_estudios"]; 
$estatus_estudios = $_POST["estatus_estudios"];
$escuela = $_POST["escuela"];
$carrera = $_POST["carrera"];
$nom_tmp_file_titulo = $_FILES['file_titulo_profesional']['tmp_name'];                            //Obteniendo nombre temporal del archivo
$nom_tmp_file_cedula = $_FILES['file_cedula_profesional']['tmp_name'];                            //Obteniendo nombre temporal del archivo
$num_cedula = $_POST["num_cedula"];

//Query para buscar registro de informacion del grado academico del usuario en BD 
$stmt = $mysqli->prepare("SELECT id_dato_academico, fk_id_usuario
                          FROM grado_academico_carrera 
                          WHERE fk_id_usuario = ?"); 
$stmt->bind_param("s", $id_user); 
$stmt->execute(); 
$result = $stmt->get_result();
$stmt->close();

if($result->num_rows > 0) {   //Si existe el registro de informacion academica del usuario en BD

    $mysqli->begin_transaction();
    try { 

        $targetPath_titulo = '../../documentos/titulos/'.$id_user.'_titulo_'.$nom_user.'.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
        $targetPath_titulo_url = '../documentos/titulos/'.$id_user.'_titulo_'.$nom_user.'.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
        move_uploaded_file($nom_tmp_file_titulo, $targetPath_titulo);                     //Moviendo archivo temporal a directorio de Servidor

        $targetPath_cedula = '../../documentos/cedulas/'.$id_user.'_cedula_'.$nom_user.'.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
        $targetPath_cedula_url = '../documentos/cedulas/'.$id_user.'_cedula_'.$nom_user.'.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
        move_uploaded_file($nom_tmp_file_cedula, $targetPath_cedula);                     //Moviendo archivo temporal a directorio de Servidor

        $stmt_2 = $mysqli->prepare("UPDATE grado_academico_carrera 
                                    SET grado_estudios = ?, estatus_estudios = ?, escuela = ?, carrera = ?, archivo_titulo = ?, archivo_cedula = ?, numero_cedula = ? 
                                    WHERE fk_id_usuario = ?");
        $stmt_2->bind_param('sssssssi', $grado_estudios, $estatus_estudios, $escuela, $carrera, $targetPath_titulo_url, $targetPath_cedula_url, $num_cedula, $id_user);
        if (!$stmt_2->execute()) {
            throw new Exception("Error al actualizar la sección del Grado Académico y Carrera. Favor de intentarlo más tarde.");
        }
        $stmt_2->close();

                // Si no hay errores se agrega la informacion
                $mysqli->commit();
                $resp["estatus"] = true; 
                $resp["mensaje"] = "Se han actualizado los datos de la sección Grado Académico y Carrera";
    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
    }

}else{             //Si no existe el registro, entonces se crea en la BD
  
    $mysqli->begin_transaction(); 
    try {  
        $targetPath_titulo = '../../documentos/titulos/'.$id_user.'_titulo_'.$nom_user.'.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
        $targetPath_titulo_url = '../documentos/titulos/'.$id_user.'_titulo_'.$nom_user.'.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
        move_uploaded_file($nom_tmp_file_titulo, $targetPath_titulo);                     //Moviendo archivo temporal a directorio de Servidor
        

        $targetPath_cedula = '../../documentos/cedulas/'.$id_user.'_cedula_'.$nom_user.'.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
        $targetPath_cedula_url = '../documentos/cedulas/'.$id_user.'_cedula_'.$nom_user.'.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
        move_uploaded_file($nom_tmp_file_cedula, $targetPath_cedula);                     //Moviendo archivo temporal a directorio de Servidor

        // Insert en tabla informacion_academica 
        $stmt_3 = $mysqli->prepare("INSERT INTO grado_academico_carrera (fk_id_usuario, grado_estudios, estatus_estudios, escuela, carrera, archivo_titulo, archivo_cedula, numero_cedula) VALUES(?,?,?,?,?,?,?,?)");
        $stmt_3->bind_param('isssssss', $id_user, $grado_estudios, $estatus_estudios, $escuela, $carrera, $targetPath_titulo_url, $targetPath_cedula_url, $num_cedula);

        //$stmt_3 = $mysqli->prepare("INSERT INTO `informacion_personal`(`fk_id_usuario`, `nombre`, `primer_apellido`) VALUES ('1','[value-1]','[value-2]')");
        //$stmt_3->bind_param('ss', $id_user, $nombre);
      
        if (!$stmt_3->execute()) {
            throw new Exception("Error al insertar la información de la sección Grado Académico y Carrera.");
        }
             
        $id_registro = $mysqli->insert_id;
        $stmt_3->close();

        // Si no hay errores se agrega la informacion
        $mysqli->commit();
        $resp["estatus"] = true;
        $resp["mensaje"] = "Se han registrado los datos de la sección Grado Académico y Carrera exitosamente";

    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
    }
}

echo json_encode($resp);

?>