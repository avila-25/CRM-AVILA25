<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'conexion.php';
require 'funciones.php';
require 'var_sesion.php';

global $id_user, $nom_user, $rol_user; 

//Validación de usuarios
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){
    header("Location: ../index.php");
    die();
}

global $mysqli;
$resp = [];

// Datos de la solicitud
$nombre = $_REQUEST["nombre"];
$apellido_pat = $_REQUEST["ape_paterno"]; 
$apellido_mat = $_REQUEST["ape_materno"];
$curp = $_REQUEST["curp"]; 
$correo = $_REQUEST["email"];
$tipo_usuario = $_REQUEST["tipo_usuario"];              //Puede ser 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
$usuario = $_REQUEST["user"];
$pass_hash = hashPassword($_REQUEST["password"]);       //Encriptando password
$tipo = $_REQUEST["tipo"];

// Revisamos si el CURP existe en la BD
$stmt = $mysqli->prepare("SELECT u.curp FROM usuarios u WHERE u.curp = ?");
$stmt->bind_param("s", $curp);
$stmt->execute();
$stmt->store_result();
$num = $stmt->num_rows;
$stmt->close();

if($num == 0){
    if(!correoExisteBD($correo)){
        if(!usuarioExisteBD($usuario)){
            $mysqli->begin_transaction();
            
            try {
                // Insert en tabla usuarios
                $stmt_3 = $mysqli->prepare("INSERT INTO usuarios (nombre, ape_paterno, ape_materno, curp, correo, usuario, contrasena, clasificacion_fiscal) VALUES(?,?,?,?,?,?,?,?)");
                $stmt_3->bind_param('ssssssss', $nombre, $apellido_pat, $apellido_mat, $curp, $correo, $usuario, $pass_hash, $tipo);
                
                if (!$stmt_3->execute()) {
                    throw new Exception("Error al insertar el usuario.");
                }
                
                $usuario_id = $mysqli->insert_id;
                $stmt_3->close();

                // Insert en la tabla rol_usuarios
                $stmt_4 = $mysqli->prepare("INSERT INTO rol_usuarios (fk_id_usuario, fk_id_rol) VALUES(?,?)");
                $stmt_4->bind_param('ii', $usuario_id, $tipo_usuario);
                
                if (!$stmt_4->execute()) {
                    throw new Exception("Error al insertar el rol.");
                }
                
                $stmt_4->close();

                // Si no hay errores se agrega el usuario
                $mysqli->commit();
                $resp["estatus"] = true;
                $resp["mensaje"] = "usuario_agregado";
            } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
                $mysqli->rollback();
                $resp["estatus"] = false;
                $resp["mensaje"] = "error: " . $e->getMessage();
            }
        } else {
            $resp["estatus"] = false;
            $resp["mensaje"] = "usuario_existe";
        }
    } else {
        $resp["estatus"] = false;
        $resp["mensaje"] = "correo_existe";
    }
} else {
    $resp["estatus"] = false;
    $resp["mensaje"] = "curp_existe";
}

function usuarioExisteBD($usuario){
    global $mysqli;
    $stmt_2 = $mysqli->prepare("SELECT id_usuario FROM usuarios WHERE usuario = ? LIMIT 1");
    $stmt_2->bind_param("s", $usuario);
    $stmt_2->execute();
    $stmt_2->store_result();
    $num = $stmt_2->num_rows;
    $stmt_2->close();
    return $num > 0;
}

function correoExisteBD($correo){
    global $mysqli;
    $stmt_2 = $mysqli->prepare("SELECT id_usuario FROM usuarios WHERE correo = ? LIMIT 1");
    $stmt_2->bind_param("s", $correo);
    $stmt_2->execute();
    $stmt_2->store_result();
    $value = $stmt_2->num_rows;
    $stmt_2->close();
    return $value > 0;
}

echo json_encode($resp);
?>