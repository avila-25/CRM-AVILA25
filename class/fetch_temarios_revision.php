<?php
// Script para cargar los temarios asignados a los Revisores, actualiza el Revisor de
// los cursos o diplomados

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


//SELECT m.nombre as modulo, d.nombre, ad.nombre as area, d.fecha_emision as area FROM diplomados as d INNER JOIN `modulos` as m ON d.id_diplomado = m.fk_id_diplomado INNER JOIN area_diplomado as ad on ad.id_area = d.fk_id_area_diplomado WHERE 1
//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 6 || $rol_user == 7){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die();
}

$id = $_POST['id'] ?? null;;
$revisor_id = $_POST['revisor_id'] ?? null;;
$tipo = $_POST['tipo'] ?? null;;
$rol = 9;

if ($id === null) {
    $query = "SELECT c.id_curso as id, 'curso' as tipo, c.nombre as nombre, 
                     ac.nombre as area, c.fecha_emision as fecha_emision, c.estatus, 
                     CONCAT(us.nombre, ' ', us.ape_paterno, ' ', us.ape_materno) as revisor
              FROM cursos as c
              INNER JOIN area_curso as ac ON c.fk_id_area_curso = ac.id_area
              INNER JOIN usuarios as us ON c.fk_id_usuario = us.id_usuario
              WHERE c.usuario_creador = ? AND c.estatus = 'Borrador'
              
              UNION
              
              SELECT m.id_modulo as id, 'modulo' as tipo, m.nombre as nombre,
                     ad.nombre as area, d.fecha_emision as fecha_emision, m.estatus, 
                     CONCAT(us.nombre, ' ', us.ape_paterno, ' ', us.ape_materno) as revisor
              FROM diplomados as d
              INNER JOIN modulos as m ON d.id_diplomado = m.fk_id_diplomado
              INNER JOIN area_diplomado as ad ON ad.id_area = d.fk_id_area_diplomado
              INNER JOIN usuarios as us ON m.fk_id_usuario = us.id_usuario
              WHERE m.usuario_creador = ? AND m.estatus = 'Borrador'";

    if ($stmt = $mysqli->prepare($query)) {
        $id_user = intval($id_user); // Asegurar que sea un entero
        $stmt->bind_param("ii", $id_user, $id_user);
        $stmt->execute();
        $result = $stmt->get_result();

        $temarios = []; // Inicializar un array vacío
        while ($row = $result->fetch_assoc()) {
            $temarios[] = array(
                'id' => $row['id'],
                'tipo' => $row['tipo'],
                'nombre' => $row['nombre'],
                'area' => $row['area'],
                'fecha_emision' => $row['fecha_emision'],
                'estatus' => $row['estatus'],
                'revisor' => $row['revisor']
            );
        }

        header("Content-Type: application/json"); // Indicar que la respuesta es JSON
        if (!empty($temarios)) {
            echo json_encode(array(
                'estado' => 'success',
                'temarios' => $temarios
            ));
        } else {
            echo json_encode(array(
                'estado' => 'error',
                'mensaje' => 'No se obtuvieron temarios'
            ));
        }
    } else {
        echo json_encode(array(
            'estado' => 'error',
            'mensaje' => 'Error en la preparación de la consulta'
        ));
    }
} else {
    if(empty($id) || empty($revisor_id)) {
        echo json_encode(['estado' => 'error', 'message' => 'Datos incompletos']);
        exit;
    }

    $tabla = (strpos($tipo, 'C') !== false) ? 'cursos' : 'modulos';
    $id_columna = ($tabla == 'cursos') ? 'id_curso' : 'id_modulo';

    $stmt = $mysqli->prepare("UPDATE $tabla SET fk_id_usuario = ?, fk_id_rol = ? WHERE $id_columna = ?");

    $stmt->bind_param("iii", $revisor_id, $rol, $id);

    if($stmt->execute()){
        echo json_encode(['estado' => 'success', 'mensaje' => 'El revisor fue actualizado correctamente']);
    } else {
        echo json_encode(['estado' => 'error', 'mensaje' => 'No se pudo actualizar el revisor']);
    }

    $stmt->close();
    $mysqli->close();
}

?>