<?php
//script para llenar las tables de cursos y diplomados para edición y revisión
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
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 4 || $rol_user == 6 || $rol_user == 7){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die();
}

$data = json_decode(file_get_contents('php://input'), true);
$id = isset($data['id']) ? $data['id'] : null;
$tipo = isset($data['tipo']) ? $data['tipo'] : null;

if($id && $tipo){
    //echo json_encode(array('tipo' => $tipo, 'id' => $id));
    //exit;
    if($tipo === 'curso'){
        $query = "SELECT c.fk_id_usuario, c.nombre, c.fk_id_area_curso, c.fk_id_clasificacion_curso, c.fecha_emision, c.duracion_horas, c.presentacion, c.objetivo, c.perfil_ingreso,
                         c.habilidades, c.habilidades_especialista, c.perfil_egreso, c.recurso_tecnico_especialista, c.recurso_tecnico_alumno, c.contenido, c.bibliografia, c.comentarios,
                         c.estatus
                    FROM cursos as c
                   WHERE c.id_curso = ?";
    } else if ($tipo === 'modulo'){
        $query = "SELECT m.nombre, m.nivel, m.duracion_horas, m.presentacion, m.objetivos, m.perfil_ingreso, m.habilidades,
                         m.perfil_egreso, m.recurso_tecnico_especialista, m.recurso_tecnico_alumno, m.contenido, m.bibliografia, m.comentarios, m.fk_id_rol,
                         m.fk_id_usuario, m.estatus
                    FROM modulos as m
                   WHERE m.id_modulo = ?";
    } else {
        echo json_encode(array('estado' => 'error', 'mensaje' => 'Tipo de temario no válido'));
        exit;
    }
        if($stmt = $mysqli->prepare($query)){
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();

            if($row = $result->fetch_assoc()){
                echo json_encode(array('estado' => 'success', 'temario' => $row));
            } else {
                echo json_encode(array('estado' => 'error', 'mensaje' => 'No se encontró el temario'));
            }
        } else{
            echo json_encode(array('estado' => 'error', 'mensaje' => 'Error en la consulta'));
        }
 } else {
    if ($rol_user == 9 ){

    } 
    $query = in_array(9, $rol_user) ? 
                "SELECT c.id_curso as id, 'curso' as tipo, c.nombre as nombre, 
                     ac.nombre as area, c.fecha_emision as fecha_emision, c.estatus
                FROM cursos as c
                INNER JOIN area_curso as ac ON c.fk_id_area_curso = ac.id_area
                INNER JOIN usuarios as us ON (
                   (c.estatus = 'Borrador' AND c.fk_id_usuario = us.id_usuario) OR
                   (c.estatus = 'Revision' AND c.usuario_creador = us.id_usuario) OR
                   (c.estatus = 'Validado' AND c.usuario_creador = us.id_usuario)
                )
                WHERE us.id_usuario = ?
                UNION
                SELECT m.id_modulo as id, 'modulo' as tipo,  m.nombre as nombre,
                     ad.nombre as area, d.fecha_emision as fecha_emision, m.estatus
                FROM diplomados as d
                INNER JOIN `modulos` as m ON d.id_diplomado = m.fk_id_diplomado
                INNER JOIN area_diplomado as ad on ad.id_area = d.fk_id_area_diplomado
                INNER JOIN usuarios as us ON (
                   (m.estatus = 'Borrador' AND m.fk_id_usuario = us.id_usuario) OR
                   (m.estatus = 'Revision' AND m.usuario_creador = us.id_usuario) OR
                   (m.estatus = 'Validado' AND m.usuario_creador = us.id_usuario)
                 )
                WHERE us.id_usuario = ?" :
                "SELECT c.id_curso as id, 'curso' as tipo, c.nombre as nombre, 
                     ac.nombre as area, c.fecha_emision as fecha_emision, c.estatus
                FROM cursos as c
                INNER JOIN area_curso as ac ON c.fk_id_area_curso = ac.id_area
                INNER JOIN usuarios as us ON (
                   (c.estatus = 'Borrador' AND c.fk_id_usuario = us.id_usuario) OR
                   (c.estatus = 'Revision' AND c.usuario_creador = us.id_usuario) OR
                   (c.estatus = 'Validado' AND c.usuario_creador = us.id_usuario)
                )
                UNION
                SELECT m.id_modulo as id, 'modulo' as tipo,  m.nombre as nombre,
                     ad.nombre as area, d.fecha_emision as fecha_emision, m.estatus
                FROM diplomados as d
                INNER JOIN `modulos` as m ON d.id_diplomado = m.fk_id_diplomado
                INNER JOIN area_diplomado as ad on ad.id_area = d.fk_id_area_diplomado
                INNER JOIN usuarios as us ON (
                   (m.estatus = 'Borrador' AND m.fk_id_usuario = us.id_usuario) OR
                   (m.estatus = 'Revision' AND m.usuario_creador = us.id_usuario) OR
                   (m.estatus = 'Validado' AND m.usuario_creador = us.id_usuario)
                 )";

    if($stmt = $mysqli->prepare($query)){
        if (in_array(9, $rol_user) ) {
            $stmt->bind_param("ii", $id_user, $id_user);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        $temarios_borrador = array();
        $temarios_revisar = array();
        $temarios_validar = array();

        while($row = $result->fetch_assoc()){
            $temario = array(
                'id' => $row['id'],
                'tipo' => $row['tipo'],
                'nombre' => $row['nombre'],
                'area' => $row['area'],
                'fecha_emision'=> $row['fecha_emision'],
                'estatus' => $row['estatus']
            );
        
            // Verificar el estatus y agregar al arreglo correspondiente
            if($row['estatus'] === 'Borrador'){
                $temarios_borrador[] = $temario;
            } else if ($row['estatus'] === 'Revision'){
                $temarios_revisar[] = $temario;
            } else if ($row['estatus'] === 'Validado'){
                $temarios_validar[] = $temario;
            }
        }
        echo json_encode(array(
            'estado' => 'success',
            'temarios_borrador' => $temarios_borrador,
            'temarios_revisar' => $temarios_revisar,
            'temarios_validar' => $temarios_validar,
            'rol_user' => $rol_user
        ));
    } else {
        echo json_encode(array('estado' => 'error', 'mensaje' => 'No se obtuvieron los temarios'));
    }

}

$mysqli->close();

?>