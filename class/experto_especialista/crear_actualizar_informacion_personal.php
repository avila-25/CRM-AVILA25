<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
  require __DIR__ . '/../helpers/debug_log.php'; // ajusta la ruta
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
$nombre = $_POST["nombre"]; 
$primer_apellido = $_POST["primer_apellido"]; 
$segundo_apellido = $_POST["segundo_apellido"];
$fecha_nac = $_POST["fecha_nac"];
$nacionalidad = $_POST["nacionalidad"];
$horario = $_POST["horario"];
$arr_dias = explode(",", $_POST["diasSeleccionados"]);
$arr_modalidad = explode(",", $_POST["modalidadSeleccionados"]);

if(isset($_FILES['file']['tmp_name'])){
    $nom_tmp_archivo = $_FILES['file']['tmp_name'];                            //Obteniendo nombre temporal del archivo
    $extencion_archivo = $_FILES["file"]["type"];
    $arr_ext_archivo = explode("/", $extencion_archivo);
}else{
    $nom_tmp_archivo = "";
}

$diasSeleccionados = implode(", ", $arr_dias);
$modalidadSeleccionados = implode(", ", $arr_modalidad); 

$actualizar_fotografia = $_POST["actualizar_fotografia"]; 

//$resp[0] = $actualizar_fotografia;
//echo $nombre." - ".$primer_apellido." - ".$segundo_apellido." - ".$fecha_nac." - ".$nacionalidad." - ".$nom_tmp_archivo." - ".$arr_ext_archivo[1]." - ".$horario." - ".$diasSeleccionados." - ".$modalidadSeleccionados;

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

        //Actualiza en la tabla usuarios el nombre y apellidos
        $stmt_4 = $mysqli->prepare("UPDATE usuarios  
                                    SET nombre = ?, ape_paterno = ?, ape_materno = ?
                                    WHERE id_usuario = ?");
        $stmt_4->bind_param('sssi', $nombre, $primer_apellido, $segundo_apellido, $id_user);

        if (!$stmt_4->execute()) {
            throw new Exception("Error al actualizar el usuario.");
        }
        $stmt_4->close();
        //Actualiza en la tabla informacion_personal
        if($actualizar_fotografia == "true"){
            //$row = $result->fetch_assoc();   crm/capacitatic_v2/documentos 
            $targetPath = '../../documentos/fotografias/'.$id_user.'_'.$nombre.'_'.$primer_apellido.'_'.$segundo_apellido.'.'.$arr_ext_archivo[1];         //Generando ruta y nombre del archivo donde se guardará el archivo
            $targetPath_url = '../documentos/fotografias/'.$id_user.'_'.$nombre.'_'.$primer_apellido.'_'.$segundo_apellido.'.'.$arr_ext_archivo[1];         //Generando ruta y nombre del archivo donde se guardará el archivo
            move_uploaded_file($nom_tmp_archivo, $targetPath);                     //Moviendo archivo temporal a directorio de Servidor
            $stmt_2 = $mysqli->prepare("UPDATE informacion_personal  
                                        SET fecha_nac = ?, fotografia = ?, nacionalidad = ?, horario = ?, dias_disponibles = ?, modalidad_cursos = ? 
                                        WHERE fk_id_usuario = ?");
            $stmt_2->bind_param('ssssssi', $fecha_nac, $targetPath_url, $nacionalidad, $horario, $diasSeleccionados, $modalidadSeleccionados, $id_user);

        }else{
            $stmt_2 = $mysqli->prepare("UPDATE informacion_personal  
                                        SET fecha_nac = ?, nacionalidad = ?, horario = ?, dias_disponibles = ?, modalidad_cursos = ? 
                                        WHERE fk_id_usuario = ?");
            $stmt_2->bind_param('sssssi', $fecha_nac, $nacionalidad, $horario, $diasSeleccionados, $modalidadSeleccionados, $id_user); 
        }
    
        if (!$stmt_2->execute()) {
            throw new Exception("Error al actualizar el usuario.");
        }
        $stmt_2->close();

        // Si no hay errores se agrega la informacion 
        $mysqli->commit();
        $resp["estatus"] = true; 
        $resp["mensaje"] = "Se han actualizado los datos exitosamente"; 

    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "Error 1: " . $e->getMessage();
    }

}else{             //Si no existe el registro, entonces se crea en la BD

    $targetPath = '../../documentos/fotografias/'.$id_user.'_'.$nombre.'_'.$primer_apellido.'_'.$segundo_apellido.'.'.$arr_ext_archivo[1];         //Generando ruta y nombre del archivo donde se guardará el archivo
    $targetPath_url = '../documentos/fotografias/'.$id_user.'_'.$nombre.'_'.$primer_apellido.'_'.$segundo_apellido.'.'.$arr_ext_archivo[1];         //Generando ruta y nombre del archivo donde se guardará el archivo
    move_uploaded_file($nom_tmp_archivo, $targetPath);                     //Moviendo archivo temporal a directorio de Servidor
 
    $mysqli->begin_transaction();
    try { 
        $stmt_4 = $mysqli->prepare("UPDATE usuarios  
                                    SET nombre = ?, ape_paterno = ?, ape_materno = ?
                                    WHERE id_usuario = ?");
        $stmt_4->bind_param('sssi', $nombre, $primer_apellido, $segundo_apellido, $id_user);

        if (!$stmt_4->execute()) {
            throw new Exception("Error al actualizar el usuario.");
        } 
        $stmt_4->close(); 

        // Insert en tabla informacion_personal 
        $stmt_3 = $mysqli->prepare("INSERT INTO informacion_personal (fk_id_usuario, fecha_nac, fotografia, nacionalidad, horario, dias_disponibles, modalidad_cursos) VALUES(?,?,?,?,?,?,?)");
        $stmt_3->bind_param('issssss', $id_user, $fecha_nac, $targetPath_url, $nacionalidad, $horario, $diasSeleccionados, $modalidadSeleccionados);

        //$stmt_3 = $mysqli->prepare("INSERT INTO `informacion_personal`(`fk_id_usuario`, `nombre`, `primer_apellido`) VALUES ('1','[value-1]','[value-2]')");
        //$stmt_3->bind_param('ss', $id_user, $nombre);
      
        if (!$stmt_3->execute()) {
            throw new Exception("Error al insertar el usuario."); 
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
        $resp["mensaje"] = "Error 2: " . $e->getMessage();
    }
}


echo json_encode($resp);

?>