<?php
//Crea el revisor en la página crear_revisor.php, respnsable catálogo es quien puede agregar revisores 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

//Desactiva todos las notificaciones de error de PHP
//error_reporting(0);

require 'conexion.php';
require 'funciones.php';
require 'var_sesion.php';

global $id_user;
global $nom_user;
global $rol_user;

//Tipos de roll de usuario 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8 || $rol_user == 9){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php"); //Direccionando a index
    die();
}

global $mysqli;
$resp = [];

//Obteniendo datos enviados de jquery(JSON)
$nombre = $_REQUEST["nombre"];
$apellido_pat = $_REQUEST["ape_paterno"]; 
$apellido_mat = $_REQUEST["ape_materno"];
$curp = $_REQUEST["curp"]; 
$correo = $_REQUEST["email"];
$clasificacion = $_REQUEST["clasificacion"];
$usuario = $_REQUEST["user"];
$pass_hash = hashPassword($_REQUEST["password"]);       //Encriptando password
$tipo_usuario = 5; //Rol revisor

 //Revisamos si el usuario existe como revisor
$stmt = $mysqli->prepare("SELECT u.curp, ru.fk_id_rol FROM usuarios u  LEFT JOIN rol_usuarios ru ON u.id_usuario = ru.fk_id_usuario WHERE u.curp = ? and ru.fk_id_rol = ?");
$stmt->bind_param("si", $curp, $tipo_usuario);
$stmt->execute();
$stmt->store_result();
$num = $stmt->num_rows;
$stmt->bind_result($id_curp_bd, $user_id);
$stmt->close();

if($num > 0){  //El CURP existe en usuarios como revisor
	$resp["estatus"] = false;
	$resp["mensaje"] = "curp_existe_como_revisor";
} else {
	//Verificar si el CURP existe con otro rol
	$stmt_3=$mysqli->prepare("SELECT u.curp, ru.fk_id_rol, r.nombre_rol 
	                            FROM usuarios u  
						        LEFT JOIN rol_usuarios ru ON u.id_usuario = ru.fk_id_usuario 
						        LEFT JOIN rol r ON r.id_rol = ru.fk_id_rol 
						       WHERE u.curp = ?");
	$stmt_3->bind_param("s", $curp, );
	$stmt_3->execute();
	$result = $stmt_3->get_result();
	$usuario_existente = $result-> fetch_assoc();
	$stmt_3->close();

	if($usuario_existente){
		$resp["estatus"] = false;
		$resp["mensaje"] = "curp_existe_otro_rol";
		$resp["rol_existente"] = $usuario_existente;
	}else{
		if(!correoExisteBD($correo)){
			if (!usuarioExisteBD($usuario)){
				if(!crearRevisorBD($nombre, $apellido_pat, $apellido_mat, $curp, $correo, $usuario, $pass_hash)){
					$resp["estatus"] = false;
					$resp["mensaje"] = "error";
					} else {
						$resp["estatus"] = true;
						$resp["mensaje"] = "experto_agregado";					
						}
			} else {
				$resp["estatus"] = false;
				$resp["mensaje"] = "usuario_existe";
			}
		} else{
			$resp["estatus"] = false;
			$resp["mensaje"] = "correo_existe";
		}
    }
}
//Revisar si el usuario existe en la BD
function usuarioExisteBD($usuario){
	global $mysqli;

	//Query para buscar usuario en BD
	$stmt_2 = $mysqli->prepare("SELECT id_usuario FROM usuarios WHERE usuario = ? LIMIT 1");
	$stmt_2->bind_param("s", $usuario);
	$stmt_2->execute();
	$stmt_2->store_result();
	$user = $stmt_2->num_rows;
	$stmt_2->close();

	//Si usuario no existe en BD, se INSERTA en BD
	if ($user == 0){
		return false;
	} else { //Cuando usuario ya existe en BD
		return true;
	}
}

function correoExisteBD($correo){
	global $mysqli;

	//Query para buscar usuario en BD
	$stmt_2 = $mysqli->prepare("SELECT id_usuario FROM usuarios WHERE correo = ? LIMIT 1"); 
	$stmt_2->bind_param("s", $correo);
	$stmt_2->execute();
	$stmt_2->store_result();
	$value = $stmt_2->num_rows;
	$stmt_2->close();
 
	//Si usuario no existe en BD, se INSERTA en BD
	if ($value == 0){
		return false;
	} else { //Cuando usuario ya existe en BD
		return true;
	}
}

function crearRevisorBD($nombre, $apellido_pat, $apellido_mat, $curp, $correo, $usuario, $pass_hash) {
    global $mysqli;
    $tipo_usuario = 5;

    $mysqli->begin_transaction();

    try {
        $stmt_usuarios = $mysqli->prepare("INSERT INTO usuarios (nombre, ape_paterno, ape_materno, curp, correo, usuario, contrasena) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt_usuarios->bind_param('sssssss', $nombre, $apellido_pat, $apellido_mat, $curp, $correo, $usuario, $pass_hash);

        if ($stmt_usuarios->execute()) {
			$usuario_id = $mysqli->insert_id;
        	$stmt_usuarios->close();

			$stmt_rol = $mysqli->prepare("INSERT INTO rol_usuarios (fk_id_usuario, fk_id_rol) VALUES (?, ?)");
			$stmt_rol->bind_param('ii', $usuario_id, $tipo_usuario);
			if ($stmt_rol->execute()) {
				$stmt_rol->close(); 

				//Actualizando la clasificacion del usuario no tiene rol asginado
                $stmt_3 = $mysqli->prepare("UPDATE usuarios SET clasificacion_fiscal = ? WHERE id_usuario = ?");
                $stmt_3->bind_param('ss', $clasificacion, $usuario_id);
                if ($stmt_3->execute()) {
					return true;
                }else{        //Error insertar rol en BD
					$stmt_3->close();
					throw new Exception("Error actualizando clasificación fiscaal del usuario en BD");
				}

				
			}else{        //Error insertar rol en BD
				$stmt_rol->close();
				throw new Exception("Error inserting into rol_usuarios table");
			}

        }else{   //Error al insertar usuario en BD
			$stmt_usuarios->close();
			throw new Exception("Error al insertar el usuario en Base de Datos");
		}

        $mysqli->commit();
        return true;

    } catch (Exception $e) {
        $mysqli->rollback();
        error_log("Transaction failed: " . $e->getMessage());
        return false;
    }
}

echo json_encode($resp);

?>