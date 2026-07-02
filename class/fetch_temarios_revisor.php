<?php
// Script para cargar los temarios asignados al Revisor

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

$query = "SELECT c.id_curso as id, 'curso' as tipo, concat('<strong>Curso: </strong>', c.nombre) as nombre, ac.nombre as area, c.fecha_emision as fecha_emision
            FROM cursos as c
           INNER JOIN area_curso as ac ON fk_id_area_curso = id_area
           INNER JOIN rol_usuarios as ru on ru.fk_id_rol = c.fk_id_rol
           INNER JOIN usuarios as us on us.id_usuario = ru.fk_id_usuario
           WHERE us.usuario = ?
           UNION
          SELECT d.id_diplomado as id, 'diplomado' as tipo, concat('<strong>Módulo: </strong>', m.nombre, ', <strong>Diplomado: </strong>',  d.nombre) as nombre, ad.nombre as area, d.fecha_emision as fecha_emision
            FROM diplomados as d
           INNER JOIN `modulos` as m ON d.id_diplomado = m.fk_id_diplomado
           INNER JOIN area_diplomado as ad on ad.id_area = d.fk_id_area_diplomado
           INNER JOIN rol_usuarios as ru on ru.fk_id_rol = m.fk_id_rol
           INNER JOIN usuarios as us on us.id_usuario = ru.fk_id_usuario
           WHERE us.usuario = ?";

if($stmt = $mysqli->prepare($query)){
    $stmt->bind_param("ss", $nom_user, $nom_user);
    $stmt->execute();
    $result = $stmt->get_result();

    $temarios = array();
    while($row = $result->fetch_assoc()){
        $temarios[] = array(
            'id' => $row['id'],
            'tipo' => $row['tipo'],
            'nombre' => $row['nombre'],
            'area' =>$row['area'],
            'fecha_emision'=> $row['fecha_emision']
        );
    }
    echo json_encode(array('estado' => 'success', 'temarios' => $temarios));
} else {
    echo json_encode(array('estado' => 'error', 'mensaje' => 'No se obtuvieron los temarios'));
}

$mysqli->close();

?>