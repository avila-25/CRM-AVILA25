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
$area_tematica = $_POST["area_tematica"]; 
$curso_diplomado = $_POST["curso_diplomado"];
$version = $_POST["version"];
$nivel = $_POST["nivel"];
$array_so = explode(",", $_POST["array_so"]);
$SO_seleccionados = implode(", ", $array_so);

$contador = $_POST["contador"];  
$id_tema = $_POST["id_tema"]; 

//echo $area_tematica." - ". $curso_diplomado  ." - ". $version  ." - ". $nivel  ." - ". $SO_seleccionados  ." - ".  $id_tema;


//Query para buscar registro de informacion del grado academico del usuario en BD 
$stmt = $mysqli->prepare("SELECT id_tema, fk_id_usuario 
                          FROM temas_impartir  
                          WHERE fk_id_usuario = ? AND id_tema = ?"); 
$stmt->bind_param("ss", $id_user, $id_tema);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

if($result->num_rows > 0) {   //Si existe el registro del curso extracurricular del usuario en BD

    $mysqli->begin_transaction();
    try {  

        //$row = $result->fetch_assoc();
        
        $stmt_2 = $mysqli->prepare("UPDATE temas_impartir 
                                    SET area_tematica = ?, curso_diplomado = ?, version_tema = ?, nivel = ?, sistema_operativo = ? 
                                    WHERE fk_id_usuario = ? AND id_tema = ?");
        $stmt_2->bind_param('sssssii', $area_tematica, $curso_diplomado, $version, $nivel, $SO_seleccionados, $id_user, $id_tema);
        if (!$stmt_2->execute()) {
            throw new Exception("Error al actualizar el Tema a Impartir llamado ".$curso_diplomado." con Id=".$id_tema.". Favor de intentarlo más tarde.");
        }
        $stmt_2->close();

        // Si no hay errores se agrega la informacion
        $mysqli->commit();
        $resp["estatus"] = true; 
        $resp["mensaje"] = "Se han actualizado los datos del Tema a Impartir -> ".$curso_diplomado;
        $resp["id_registro"] = $id_tema;
    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
        $resp["id_registro"] = $id_tema;
    } 
 
}else{             //Si no existe el registro, entonces se crea en la BD
 
    $mysqli->begin_transaction();
    try {  

        // Insert en tabla certificado un registro 
        $stmt_3 = $mysqli->prepare("INSERT INTO temas_impartir (fk_id_usuario, area_tematica, curso_diplomado, version_tema, nivel, sistema_operativo) VALUES(?,?,?,?,?,?)");
        $stmt_3->bind_param('isssss', $id_user, $area_tematica, $curso_diplomado, $version, $nivel, $SO_seleccionados);

        if (!$stmt_3->execute()) {
            throw new Exception("Error al insertar la información del Tema a Impartir '.$curso_diplomado.'.");
        }
        $id_registro = $mysqli->insert_id;
        $stmt_3->close();            
        $mysqli->commit();         // Si no hay errores se agrega la informacion

        $resp["estatus"] = true;
        $resp["mensaje"] = "Se han registrado los datos del Tema a Impartir '.$curso_diplomado.'";
        $resp["id_registro"] = $id_registro;
           
            
    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
        $resp["id_registro"] = 0;
    }
}

echo json_encode($resp);


?>