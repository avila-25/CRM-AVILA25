<?php
//Una vez que se ha seleccionado el rol del usuario,  busca el revisor en temarios para la sección CURSO
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
 
//Desactiva todos las notificaciones de error de PHP
//error_reporting(0);

require '../class/conexion.php';
require '../class/funciones.php';
require '../class/var_sesion.php';

global $id_user;
global $nom_user;
global $rol_user;

//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 6 || $rol_user == 7){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die();
}

global $mysqli;

$rol_id = 9;    //Rol de revisores en BD

if($rol_id > 0) {
    $stmt = $mysqli->prepare("SELECT u.id_usuario, u.nombre, u.ape_paterno, u.ape_materno
                                FROM usuarios u
                                LEFT JOIN rol_usuarios ru
                                  ON u.id_usuario = ru.fk_id_usuario
                               WHERE ru.fk_id_rol = ?
                               ORDER BY nombre ASC");
    $stmt->bind_param("i", $rol_id);
    
    if($stmt->execute()) {
        $result = $stmt->get_result();
        $revisores = array();
        while($row = $result->fetch_assoc()) {
            $revisores[] = array(
                'id_usuario' => $row['id_usuario'],
                'nombre_completo' => $row['nombre'] . ' ' . $row['ape_paterno'] . ' ' . $row['ape_materno']
            );
        }
        echo json_encode(array('estado' => 'success', 'revisores' => $revisores));
    } else {
        echo json_encode(array('estado' => 'error', 'message' => 'Error al obtener a los revisores'));
    }
    $stmt->close();
} else {
    echo json_encode(array('estado' => 'error', 'message' => 'Invalid role ID'));
}
?>