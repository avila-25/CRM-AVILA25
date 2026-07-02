<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '../conexion.php';
require '../funciones.php';
require '../var_sesion.php';

global $id_user, $nom_user, $rol_user; 
 
//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){
    header("Location: ../../index.php");
    die();
}

global $mysqli; 
$resp = [];

// Datos de la solicitud 
$clave = $_REQUEST["clave"]; 

    $mysqli->begin_transaction(); 
      
    try { 
        $stmt = $mysqli->prepare("SELECT COUNT(*) FROM curso_base WHERE clave = ?");
        $stmt->bind_param('s', $clave);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();

        //Buscar tambien en diplomado_base
        $stmt2 = $mysqli->prepare("SELECT COUNT(*) FROM diplomado_base WHERE clave = ?");
        $stmt2->bind_param('s', $clave);
        $stmt2->execute();
        $stmt2->bind_result($count2);
        $stmt2->fetch();
        $stmt2->close();
        $count += $count2;

        if ($count > 0) {
            $resp["estatus"] = true;
            $resp["mensaje"] = "La clave ya existe";
        } else {
            $resp["estatus"] = false;
            $resp["mensaje"] = "La clave no existe";
        }
    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
    }

echo json_encode($resp);
?>