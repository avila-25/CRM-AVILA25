<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'conexion.php';
require 'funciones.php';
require 'var_sesion.php';

global $id_user;
global $nom_user;
global $rol_user;

// Tipos de rol de usuario validación
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){
    header("Location: ../index.php");
    die();
}

global $mysqli;
$resp = [];

// Verificar si la solicitud es POST y si está confirmada
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmado']) && $_POST['confirmado'] == 1) {
    $curp = $_REQUEST["curp"];
    $tipo_usuario = 9; // Rol revisor 

    if ($curp) {
        // Buscar el usuario por CURP
        $stmt = $mysqli->prepare("SELECT id_usuario FROM usuarios WHERE curp = ?");
        $stmt->bind_param("s", $curp);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();
        $stmt->close();

        if ($usuario) {
            $id_usuario = $usuario['id_usuario'];
            //El usuario no tiene rol asginado
            $stmt = $mysqli->prepare("INSERT INTO rol_usuarios (fk_id_usuario, fk_id_rol) VALUES(?, ?)");
            $stmt->bind_param('ii', $id_usuario, $tipo_usuario);
            if ($stmt->execute()) {
                $resp["estatus"] = true;
                $resp["mensaje"] = "usuario_actualizado";
            } else {
                $stmt->close();
            }
            $stmt->close();
        } else {
            $resp["estatus"] = false;
            $resp["mensaje"] = "usuario_no_encontrado";
        }
    }
} else {
    $resp["estatus"] = false;
    $resp["mensaje"] = "solicitud_invalida";
}

echo json_encode($resp);
?>