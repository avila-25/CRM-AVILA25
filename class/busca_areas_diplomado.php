<?php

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
global $mysqli;

//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == ''  || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 6 || $rol_user == 7){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET'){
    $result_areas = $mysqli->query("SELECT id_area, nombre FROM area_diplomado");
    $areas_array = array();

    if($result_areas){
        $select_html = '<option value="" selected disabled hidden>Elige una opción</option>';

        while($fila = $result_areas->fetch_assoc()){
            $select_html .= '<option value="'.$fila["id_area"].'" name="'.$fila["nombre"].'">'.$fila["nombre"].'</option>';

            // Arreglo para la tabla
            $areas_array[] = array(
                'id' => $fila["id_area"],
                'nombre' => $fila["nombre"]
            );
        }

        $response = array(
            'select_html' => $select_html,
            'areas_data' => $areas_array
        );

        echo json_encode($response);
    } else {
        echo json_encode(array('select_html' => 0, 'areas_data' => array()));
    }
 }
 elseif($_SERVER['REQUEST_METHOD'] === 'POST'){
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    switch ($action){
        case 'update':
            $id = $_POST['id'];
            $nombre = $_POST['nombre'];

            $stmt = $mysqli->prepare("UPDATE area_diplomado SET nombre = ? WHERE id_area = ?");
            $stmt->bind_param("si", $nombre, $id);

            if($stmt->execute()){
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Área actualizada correctamente'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Error al actualizar el área: ' . $stmt->error
                ]);
            }
            $stmt->close();
            break;

        case 'add':
            $id = $_POST['id'];
            $nombre = $_POST['nombre'];

            $check_stmt = $mysqli->prepare("SELECT COUNT(*) FROM area_diplomado WHERE id_area = ?");
            $check_stmt->bind_param("i", $id);
            $check_stmt->execute();
            $check_stmt->bind_result($count);
            $check_stmt->fetch();
            $check_stmt->close();

            if($count > 0){
                echo json_encode([
                    'status' => 'error',
                    'message' => 'El ID de área ya existe'
                ]);
                exit;
            }

            $stmt = $mysqli->prepare("INSERT INTO area_diplomado (id_area, nombre) VALUES (?, ?)");
            $stmt->bind_param("is", $id, $nombre);

             if($stmt->execute()){
                 echo json_encode([
                     'status' => 'success',
                     'message' => 'Área agregada correctamente'
                 ]);
             } else {
                 echo json_encode([
                     'status' => 'error',
                     'message' => 'Error al agregar el área: ' . $stmt->error
                 ]);
             }
             $stmt->close();
             break;

        default:
            echo json_encode([
                'status' => 'error',
                'message' => 'Áccion no válida'
            ]);

    }
 }
 
 $mysqli->close();

?>