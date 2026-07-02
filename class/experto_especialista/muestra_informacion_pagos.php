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
 
$id_user_ajax = $_REQUEST['id_usuario'];
 
$id_usuario = $id_user;

// Validar si la solicitud AJAX contiene un id_usuario definido y válido
if (isset($_REQUEST['id_usuario']) && !empty($_REQUEST['id_usuario'])) {        
    $id_usuario = $_REQUEST['id_usuario'];
}


$stmt_1 = $mysqli->prepare("SELECT curp
                                  FROM usuarios
                                  WHERE id_usuario = ?");
$stmt_1->bind_param("i", $id_usuario);
if($stmt_1->execute()){
    $stmt_1->store_result(); 
    $stmt_1->bind_result($curp);
    $stmt_1->fetch();
    $resp["curp"] = $curp;
           
           
        $stmt = $mysqli->prepare("SELECT id_pago, rfc, archivo_rfc, archivo_curp, ine, archivo_ine, proveedor_unam, archivo_proveedor_unam, tipo_contratacion, archivo_tipo_contratacion
                                        FROM informacion_pagos
                                        WHERE fk_id_usuario = ?");
        $stmt->bind_param("i", $id_usuario);
        if($stmt->execute()){
            $stmt->store_result(); 
            $stmt->bind_result($id, $rfc, $archivo_rfc, $archivo_curp, $ine, $archivo_ine, $proveedor_unam, $archivo_proveedor_unam, $tipo_contratacion, $archivo_tipo_contratacion);
            $stmt->fetch();
            $resp["estatus"] = true;
            $resp["rfc"] = $rfc;
            $resp["archivo_rfc"] = $archivo_rfc;
            $resp["archivo_curp"] = $archivo_curp;
            $resp["ine"] = $ine;
            $resp["archivo_ine"] = $archivo_ine;
            $resp["proveedor_unam"] = $proveedor_unam;
            $resp["archivo_proveedor_unam"] = $archivo_proveedor_unam;
            $resp["tipo_contratacion"] = $tipo_contratacion;
            $resp["archivo_tipo_contratacion"] = $archivo_tipo_contratacion;
            $resp["mensaje"] = "Información de Pagos mostrada exitosamente";
        }else{
            $resp["estatus"] = false;
            $resp["mensaje"] = "No fue posible mostrar la información de pagos. Presione 'Aceptar' para actualizar la página (1)."; 
        }
}else{
    $resp["estatus"] = false;
    $resp["mensaje"] = "No fue posible mostrar la información de pagos. Presione 'Aceptar' para actualizar la página (1)."; 
}

$stmt_1->close();
$stmt->close(); 
echo json_encode($resp);

?>