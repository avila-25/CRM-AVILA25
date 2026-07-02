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

    $targetPath_rfc = '../../documentos/rfc/'.$id_user.'_rfc.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
    $targetPath_rfc_url = '../documentos/rfc/'.$id_user.'_rfc.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
    move_uploaded_file($nom_tmp_archivo_rfc, $targetPath_rfc);                     //Moviendo archivo temporal a directorio de Servidor

    $targetPath_curp = '../../documentos/curp/'.$id_user.'_curp.pdf';  
    $targetPath_curp_url = '../documentos/curp/'.$id_user.'_curp.pdf';       
    move_uploaded_file($nom_tmp_archivo_curp, $targetPath_curp);                     

    $targetPath_ine = '../../documentos/ine/'.$id_user.'_ine.pdf'; 
    $targetPath_ine_url = '../documentos/ine/'.$id_user.'_ine.pdf';        
    move_uploaded_file($nom_tmp_archivo_ine, $targetPath_ine);                     

    $targetPath_proveedor_unam = '../../documentos/proveedor_unam/'.$id_user.'_prov_unam.pdf'; 
    $targetPath_proveedor_unam_url = '../documentos/proveedor_unam/'.$id_user.'_prov_unam.pdf';        
    move_uploaded_file($nom_tmp_archivo_prov_unam, $targetPath_proveedor_unam);                     

    $targetPath_contratacion = '../../documentos/tipo_contratacion/'.$id_user.'_tipo_contratacion.pdf';   
    $targetPath_contratacion_url = '../documentos/tipo_contratacion/'.$id_user.'_tipo_contratacion.pdf';      
    move_uploaded_file($nom_tmp_archivo_contratacion, $targetPath_contratacion);  

    $mysqli->begin_transaction();
    try { 
        //ACtualiza el CURP en tabla usuarios
        $stmt_4 = $mysqli->prepare("UPDATE usuarios  
                                    SET curp = ?
                                    WHERE id_usuario = ?");
        $stmt_4->bind_param('si', $curp, $id_user);

        if (!$stmt_4->execute()) {
            throw new Exception("Error al actualizar el usuario.");
        }
        $stmt_4->close();

        $stmt_2 = $mysqli->prepare("UPDATE informacion_pagos 
                                    SET rfc = ?, archivo_rfc = ?, archivo_curp = ?, ine = ?, archivo_ine = ?, proveedor_unam = ?, archivo_proveedor_unam = ?, tipo_contratacion = ?, archivo_tipo_contratacion = ? 
                                    WHERE fk_id_usuario = ?");
        $stmt_2->bind_param('sssssssssi', $rfc, $targetPath_rfc_url, $targetPath_curp_url, $ine, $targetPath_ine_url, $prov_unam, $targetPath_proveedor_unam_url, $contratacion, $targetPath_contratacion_url, $id_user);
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

    $targetPath_rfc = '../../documentos/rfc/'.$id_user.'_rfc.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
    $targetPath_rfc_url = '../documentos/rfc/'.$id_user.'_rfc.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
    move_uploaded_file($nom_tmp_archivo_rfc, $targetPath_rfc);                     //Moviendo archivo temporal a directorio de Servidor

    $targetPath_curp = '../../documentos/curp/'.$id_user.'_curp.pdf';  
    $targetPath_curp_url = '../documentos/curp/'.$id_user.'_curp.pdf';       
    move_uploaded_file($nom_tmp_archivo_curp, $targetPath_curp);                     

    $targetPath_ine = '../../documentos/ine/'.$id_user.'_ine.pdf'; 
    $targetPath_ine_url = '../documentos/ine/'.$id_user.'_ine.pdf';        
    move_uploaded_file($nom_tmp_archivo_ine, $targetPath_ine);                     

    $targetPath_proveedor_unam = '../../documentos/proveedor_unam/'.$id_user.'_prov_unam.pdf'; 
    $targetPath_proveedor_unam_url = '../documentos/proveedor_unam/'.$id_user.'_prov_unam.pdf';        
    move_uploaded_file($nom_tmp_archivo_prov_unam, $targetPath_proveedor_unam);                     

    $targetPath_contratacion = '../../documentos/tipo_contratacion/'.$id_user.'_tipo_contratacion.pdf';   
    $targetPath_contratacion_url = '../documentos/tipo_contratacion/'.$id_user.'_tipo_contratacion.pdf';      
    move_uploaded_file($nom_tmp_archivo_contratacion, $targetPath_contratacion);                  
 
    $mysqli->begin_transaction();
    try { 

        //ACtualiza el CURP en tabla usuarios
        $stmt_4 = $mysqli->prepare("UPDATE usuarios  
                                    SET curp = ?
                                    WHERE id_usuario = ?");
        $stmt_4->bind_param('si', $curp, $id_user);

        if (!$stmt_4->execute()) {
            throw new Exception("Error al actualizar el usuario.");
        }
        $stmt_4->close();

 
        // Insert en tabla informacion_pagos 
        $stmt_3 = $mysqli->prepare("INSERT INTO informacion_pagos (fk_id_usuario, rfc, archivo_rfc, archivo_curp, ine, archivo_ine, proveedor_unam, archivo_proveedor_unam, tipo_contratacion, archivo_tipo_contratacion) VALUES(?,?,?,?,?,?,?,?,?,?)");
        $stmt_3->bind_param('isssssssss', $id_user, $rfc, $targetPath_rfc_url, $targetPath_curp_url, $ine, $targetPath_ine_url, $prov_unam, $targetPath_proveedor_unam_url, $contratacion, $targetPath_contratacion_url);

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