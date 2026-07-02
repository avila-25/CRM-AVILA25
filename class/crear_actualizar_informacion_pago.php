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
$rfc = $_POST["rfc"]; 
$curp = $_POST["curp"];  
$ine = $_POST["ine"];
$prov_unam = $_POST["prov_unam"];
$contratacion = $_POST["contratacion"];

/*
$archivo_1 = $_FILES['rfc']['name'];
$archivo_2 = $_FILES['curp']['name'];
$archivo_3 = $_FILES['ine']['name']; 
$archivo_4 = $_FILES['prov_unam']['name'];
$archivo_5 = $_FILES['archivo_contratacion']['name']; 

echo $rfc." - ".$curp." - ".$ine." - ".$prov_unam." - ".$contratacion." ARCHIVOS -> ".$archivo_1." - ".$archivo_2." - ".$archivo_3." - ".$archivo_4." - ".$archivo_5;

$nom_tmp_archivo = $_FILES['file']['tmp_name'];                            //Obteniendo nombre temporal del archivo
$extencion_archivo = $_FILES["file"]["type"];

$arr_ext_archivo = explode("/", $extencion_archivo);
$diasSeleccionados = implode(", ", $arr_dias);
$modalidadSeleccionados = implode(", ", $arr_modalidad);

//echo $nombre." - ".$primer_apellido." - ".$segundo_apellido." - ".$fecha_nac." - ".$nacionalidad." - ".$nom_tmp_archivo." - ".$arr_ext_archivo[1]." - ".$horario." - ".$diasSeleccionados." - ".$modalidadSeleccionados;
*/

//Query para buscar registro de informacion personal del usuario en BD 
$stmt = $mysqli->prepare("SELECT id_pago, fk_id_usuario
                          FROM informacion_pagos
                          WHERE fk_id_usuario = ?"); 
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

if($result->num_rows > 0) {   //Si existe el registro de informacion pago del usuario en BD

    $row = $result->fetch_assoc();

    //echo $row["id_pago"]." - ".$row["fk_id_usuario"];

    $nom_tmp_archivo_rfc = $_FILES['rfc']['tmp_name'];
    $nom_tmp_archivo_curp = $_FILES['curp']['tmp_name'];
    $nom_tmp_archivo_ine = $_FILES['ine']['tmp_name']; 
    $nom_tmp_archivo_prov_unam = $_FILES['prov_unam']['tmp_name'];
    $nom_tmp_archivo_contratacion = $_FILES['archivo_contratacion']['tmp_name']; 

    $targetPath_rfc = '../crm/documentos/rfc/'.$id_user.'_rfc.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
    move_uploaded_file($nom_tmp_archivo_rfc, $targetPath_rfc);                     //Moviendo archivo temporal a directorio de Servidor

    $targetPath_curp = '../crm/documentos/curp/'.$id_user.'_curp.pdf';         
    move_uploaded_file($nom_tmp_archivo_curp, $targetPath_curp);                     

    $targetPath_ine = '../crm/documentos/ine/'.$id_user.'_ine.pdf';         
    move_uploaded_file($nom_tmp_archivo_ine, $targetPath_ine);                     

    $targetPath_proveedor_unam = '../crm/documentos/proveedor_unam/'.$id_user.'_prov_unam.pdf';         
    move_uploaded_file($nom_tmp_archivo_prov_unam, $targetPath_proveedor_unam);                     

    $targetPath_contratacion = '../crm/documentos/tipo_contratacion/'.$id_user.'_tipo_contratacion.pdf';         
    move_uploaded_file($nom_tmp_archivo_contratacion, $targetPath_contratacion);  

    $mysqli->begin_transaction();
    try { 

        $stmt_2 = $mysqli->prepare("UPDATE informacion_pagos 
                                    SET rfc = ?, archivo_rfc = ?, curp = ?, archivo_curp = ?, ine = ?, archivo_ine = ?, proveedor_unam = ?, archivo_proveedor_unam = ?, tipo_contratacion = ?, archivo_tipo_contratacion = ? 
                                    WHERE fk_id_usuario = ?");
        $stmt_2->bind_param('ssssssssssi', $rfc, $targetPath_rfc, $curp, $targetPath_curp, $ine, $targetPath_ine, $prov_unam, $targetPath_proveedor_unam, $contratacion, $targetPath_contratacion, $id_user);
        if (!$stmt_2->execute()) {
            throw new Exception("Error al actualizar el la información.");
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

    $nom_tmp_archivo_rfc = $_FILES['rfc']['tmp_name'];
    $nom_tmp_archivo_curp = $_FILES['curp']['tmp_name'];
    $nom_tmp_archivo_ine = $_FILES['ine']['tmp_name']; 
    $nom_tmp_archivo_prov_unam = $_FILES['prov_unam']['tmp_name'];
    $nom_tmp_archivo_contratacion = $_FILES['archivo_contratacion']['tmp_name']; 

    $targetPath_rfc = '../crm/documentos/rfc/'.$id_user.'_rfc.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
    move_uploaded_file($nom_tmp_archivo_rfc, $targetPath_rfc);                     //Moviendo archivo temporal a directorio de Servidor

    $targetPath_curp = '../crm/documentos/curp/'.$id_user.'_curp.pdf';         
    move_uploaded_file($nom_tmp_archivo_curp, $targetPath_curp);                     

    $targetPath_ine = '../crm/documentos/ine/'.$id_user.'_ine.pdf';          
    move_uploaded_file($nom_tmp_archivo_ine, $targetPath_ine);                     

    $targetPath_proveedor_unam = '../crm/documentos/proveedor_unam/'.$id_user.'_prov_unam.pdf';         
    move_uploaded_file($nom_tmp_archivo_prov_unam, $targetPath_proveedor_unam);                     

    $targetPath_contratacion = '../crm/documentos/tipo_contratacion/'.$id_user.'_tipo_contratacion.pdf';         
    move_uploaded_file($nom_tmp_archivo_contratacion, $targetPath_contratacion);                     
 
    $mysqli->begin_transaction();
    try { 
        // Insert en tabla informacion_personal 
        $stmt_3 = $mysqli->prepare("INSERT INTO informacion_pagos (fk_id_usuario, rfc, archivo_rfc, curp, archivo_curp, ine, archivo_ine, proveedor_unam, archivo_proveedor_unam, tipo_contratacion, archivo_tipo_contratacion) VALUES(?,?,?,?,?,?,?,?,?,?,?)");
        $stmt_3->bind_param('issssssssss', $id_user, $rfc, $targetPath_rfc, $curp, $targetPath_curp, $ine, $targetPath_ine, $prov_unam, $targetPath_proveedor_unam, $contratacion, $targetPath_contratacion);

        //$stmt_3 = $mysqli->prepare("INSERT INTO `informacion_personal`(`fk_id_usuario`, `nombre`, `primer_apellido`) VALUES ('1','[value-1]','[value-2]')");
        //$stmt_3->bind_param('ss', $id_user, $nombre);
      
        if (!$stmt_3->execute()) {
            throw new Exception("Error al insertar la información del pago.");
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