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

$id_info_personal = $_GET["id_info"];

    try { 
        $stmt = $mysqli->prepare("SELECT comentarios, estatus
                                  FROM informacion_personal
                                  WHERE id_informacion_personal = ?");
        $stmt->bind_param('i', $id_info_personal);
        
        if($stmt->execute()){
            $stmt->store_result();  
            $stmt->bind_result($comentarios, $estatus);
            $stmt->fetch();
            if($estatus == "" || $estatus == NULL){
                $estatus = "Excelente";
            }
            $resp["estatus"] = true;
            $resp["mensaje"] = $comentarios;
            $resp["estatus"] = $estatus;
        }else{
            $resp["estatus"] = false;
            $resp["mensaje"] = "No fue posible mostrar los comentarios del experto especialista. Favor de actualizar la página.";
        }

        // Si no hay errores se agrega la informacion
        $mysqli->commit();

    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "Error: " . $e->getMessage();
    }

echo json_encode($resp);


?>