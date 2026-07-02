<?php
//Activa los errores de php
/*ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);*/

//Desactiva todos las notificaciones de error de PHP	
error_reporting(0);
	
require 'conexion.php';
require 'funciones.php';

global $mysqli;
$resp=[]; 

$user_temp = htmlentities($_REQUEST["usuario"]);         //Obteniendo variables REQUEST y limpiando de caracrteres especiales
$pass_temp = htmlentities($_REQUEST["contrasena"]);
$user_temp_2 = $mysqli->real_escape_string($user_temp);     //Escapa caracteres para Injección SQL

$usuario = filter_var($user_temp_2, FILTER_SANITIZE_STRING);
$pass = filter_var($pass_temp, FILTER_SANITIZE_STRING); 


	//Query para buscar usuario en BD por usuario de formulario 
	$stmt = $mysqli->prepare("SELECT id_usuario, usuario, contrasena, correo, activo, fk_id_rol
	                            FROM usuarios 
								INNER JOIN rol_usuarios on fk_id_usuario= id_usuario 
								WHERE usuario = ?");
	$stmt->bind_param("s", $usuario);
	$stmt->execute(); 
	$result = $stmt->get_result();

	if($result->num_rows > 0) {   //Si usuario existe en BD
		$roles = [];
		$firstRow = true; //Para obtener una vez los datos
		$pass_bd = '';

		while($row = $result->fetch_assoc()){
			$roles[] = $row['fk_id_rol'];

			if($firstRow){
				$id_usuario = $row['id_usuario'];
				$usuario = $row['usuario'];
                $pass_bd = $row['contrasena'];
                $correo = $row['correo'];
				$activo = $row['activo'];
                $firstRow = false;
		    }
		}

		if($activo){                       //Si usuario esta activo

			$validaPassw = password_verify($pass, $pass_bd);

			if($validaPassw){                       //Si password de BD es igual a password de formulario	
					
					// Duración de sesión: 1 día (86400 segundos)
					ini_set('session.gc_maxlifetime', 86400);
					ini_set('session.cookie_lifetime', 86400);
					session_start();                //Inicializando variables de session
					// Actualiza la expiración de la cookie en cada petición
					if (isset($_COOKIE[session_name()])) {
						setcookie(session_name(), $_COOKIE[session_name()], time() + 86400, "/");
					}
					$_SESSION['id_usuario'] = $id_usuario;
					$_SESSION['nom_usuario'] = $usuario;
					$_SESSION['tipo_usuario'] = $roles; 
	
					$resp["estatus"] = true;	
					$resp["mensaje"] = "Acceso Permitido";      //Este codigo indica que el acceso es correcto
					
			}else{                   //Password incorrecto
				$resp["estatus"] = false;	
				$resp["mensaje"] = "El Usuario y/o Contraseña son incorrectos";
				$resp["indicacion"] = "Favor de verificarlo";

			}

		}else{                   //Usuario Inactivo
				$resp["estatus"] = false;	
				$resp["mensaje"] = "Usuario no activo";
				$resp["indicacion"] = "Favor de consultar con el administrador";
		}
	} else {                     //Usuario no existe en BD
		$resp["estatus"] = false;	
		$resp["mensaje"] = "El Usuario y/o Contraseña son incorrectos";
		$resp["indicacion"] = "Favor de verificarlo";
	}
echo json_encode($resp);
?>