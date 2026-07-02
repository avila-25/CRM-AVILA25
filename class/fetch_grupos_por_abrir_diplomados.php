<?php
// Script para cargar los diplomados a editar en el menú Temarios/Editar diplomados/ validar_diplomados.php
//Desactiva todos las notificaciones de error de PHP
//error_reporting(0);
require '../class/conexion.php';
require '../class/funciones.php';
require '../class/var_sesion.php';

//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 6 || $rol_user == 7){  //Validacion de sesion si es null o vacio
    header("Location: inicio.php");                     //Direccionando a index
    die();
}

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

global $id_user;
global $nom_user;
global $rol_user;
global $mysqli;

$data = json_decode(file_get_contents('php://input'), true);
$id = isset($data['id']) ? $data['id'] : null;

 $sql = "SELECT 
    a.id_arranque_diplomado AS id_arranque,
    a.nombre,
    a.folio,
    COUNT(i.id_inscripciones_diplomados) AS total_inscripciones,
    SUM(CASE WHEN i.pagado = 'Si' THEN 1 ELSE 0 END) AS inscripciones_pagadas
    FROM arranque_diplomado AS a
    LEFT JOIN inscripciones_diplomados AS i
    ON a.folio = i.folio
    WHERE a.estatus IS NULL OR a.estatus <> 'Abierto'
    GROUP BY a.id_arranque_diplomado, a.nombre, a.folio
    ORDER BY a.nombre ASC";
$result = $mysqli->query($sql);
$diplomados = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $diplomados[] = array(
            'id' => $row['id_arranque'],
            'nombre' => $row['nombre'],
            'folio' => $row['folio'],
            'total_inscripciones' => (int)$row['total_inscripciones'],
            'inscripciones_pagadas' => (int)$row['inscripciones_pagadas']
        );
    }

    $response = array(
        'estado' => 'success',
        'diplomados' => $diplomados
    );
} else {
    $response = array(
        'estado' => 'error',
        'mensaje' => 'No se encontraron resultados.'
    );
}

// Salida JSON
header('Content-Type: application/json');
echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
return;
if($id){
   

    
    $query_diplomado = "SELECT d.fk_id_area_diplomado, d.fk_id_clasificacion_diplomado,
                               d.fecha_emision, d.duracion_horas, d.presentacion, d.descripcion,
                               d.objetivo, d.perfil_ingreso, d.oferta, d.habilidades, d.perfil_egreso,
                               d.recursos_tecnicos_generales, d.numero_modulos
                          FROM diplomados as d
                         WHERE d.id_diplomado = ? AND d.usuario_creador = ?";

        // Obtener módulos
    $query_modulos = "SELECT m.nombre as modulo, m.duracion_horas as duracion
                        FROM modulos as m
                       WHERE m.fk_id_diplomado = ?";
        
        if($stmt_diplomado = $mysqli->prepare($query_diplomado)){
            $stmt_diplomado->bind_param('ii', $id, $id_user);
            $stmt_diplomado->execute();
            $result_diplomado = $stmt_diplomado->get_result();

            if($diplomado = $result_diplomado->fetch_assoc()){
                // Obteneción de módulos para el diplomado seleccionado
                if($stmt_modulos = $mysqli->prepare($query_modulos)){
                    $stmt_modulos->bind_param('i', $id);
                    $stmt_modulos->execute();
                    $result_modulos = $stmt_modulos->get_result();
                    $modulos = array();
                    while($modulo = $result_modulos->fetch_assoc()){
                        $modulos[] = $modulo;
                    }

                    // Combinación de diplomado y módulos en la salida
                    $response = array(
                        'estado' => 'success',
                        'temario' => array_merge($diplomado, array('modulos' => $modulos))
                    );

                    echo json_encode($response);
                } else {
                    echo json_encode(array('estado' => 'error', 'mensaje' => 'Error al preparar consulta de módulos'));
                }
                $stmt_modulos->close();
            } else {
                echo json_encode(array('estado' => 'error', 'mensaje' => 'No se encontró el diplomado'));
            }
            $stmt_diplomado->close();
        } else {
            echo json_encode(array('estado' => 'error', 'mensaje' => 'Error al preparar consulta de diplomado'));
        }
} else{
    $query = "SELECT d.id_diplomado as id, d.nombre as nombre, ad.nombre as area,
                     d.fecha_emision as fecha_emision
                FROM diplomados as d
               INNER JOIN area_diplomado as ad on ad.id_area = d.fk_id_area_diplomado
               INNER JOIN usuarios as us on us.id_usuario = d.usuario_creador
               WHERE us.usuario = ?
               ORDER BY d.id_diplomado";

    if($stmt = $mysqli->prepare($query)){
        $stmt->bind_param("s", $nom_user);
        $stmt->execute();
        $result = $stmt->get_result();

        $diplomados = array();
        while($row = $result->fetch_assoc()){
            $diplomados[] = array(
                'id' => $row['id'],
                'nombre' => $row['nombre'],
                'area' =>$row['area'],
                'fecha_emision'=> $row['fecha_emision']
            );
        }
        echo json_encode(array('estado' => 'success', 'diplomados' => $diplomados));
    } else {
        echo json_encode(array('estado' => 'error', 'mensaje' => 'No se obtuvieron los diplomados'));
    }

}
   
$mysqli->close();

?>