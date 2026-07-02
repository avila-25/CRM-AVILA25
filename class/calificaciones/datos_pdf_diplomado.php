<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '../../class/conexion.php';
require '../../class/funciones.php';
require '../../class/var_sesion.php';

global $id_user, $nom_user, $rol_user, $mysqli;

if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == ''){
    echo json_encode(['estatus' => false, 'mensaje' => 'Sesión inválida']);
    exit;
}

$folio = isset($_REQUEST["folio"]) ? (int)$_REQUEST["folio"] : 0;

if(empty($folio)){
    echo json_encode(['estatus' => false, 'mensaje' => 'Folio no proporcionado']);
    exit;
}

$stmt = $mysqli->prepare("
    SELECT
        ad.nombre                                       AS nombre_diplomado,
        ad.programa                                     AS programa,
        ad.folio                                        AS folio,
        CONCAT_WS('\n',
            CONCAT(u1.nombre, ' ', u1.ape_paterno, ' ', u1.ape_materno),
            CONCAT(u2.nombre, ' ', u2.ape_paterno, ' ', u2.ape_materno),
            CONCAT(u3.nombre, ' ', u3.ape_paterno, ' ', u3.ape_materno),
            CONCAT(u4.nombre, ' ', u4.ape_paterno, ' ', u4.ape_materno),
            CONCAT(u5.nombre, ' ', u5.ape_paterno, ' ', u5.ape_materno)
        )                                               AS instructores,
        ad.cupo                                         AS cupo_maximo,
        ad.duracion_horas                               AS duracion,
        CONCAT(ad.fecha_inicio, ' - ', ad.fecha_fin)   AS periodo,
        CONCAT(ad.hora_inicio, ' - ', ad.hora_fin)     AS horario,
        s.nombre                                        AS sede
    FROM arranque_diplomado ad
    LEFT JOIN usuarios u1 ON u1.id_usuario = ad.fk_usuario_coordinador_1
    LEFT JOIN usuarios u2 ON u2.id_usuario = ad.fk_usuario_coordinador_2
    LEFT JOIN usuarios u3 ON u3.id_usuario = ad.fk_usuario_coordinador_3
    LEFT JOIN usuarios u4 ON u4.id_usuario = ad.fk_usuario_coordinador_4
    LEFT JOIN usuarios u5 ON u5.id_usuario = ad.fk_usuario_coordinador_5
    LEFT JOIN sede s ON s.id = ad.sede_id
    WHERE ad.folio = ?
");

$stmt->bind_param("i", $folio);

if($stmt->execute()){
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if($row){
        echo json_encode([
            'estatus'          => true,
            'nombre_diplomado' => $row['nombre_diplomado'],
            'programa'         => $row['programa'],
            'folio'            => $row['folio'],
            'instructores'     => $row['instructores'] ?? 'Sin instructores',
            'cupo_maximo'      => $row['cupo_maximo'],
            'duracion'         => $row['duracion'],
            'periodo'          => $row['periodo'],
            'horario'          => $row['horario'],
            'sede'             => $row['sede'] ?? ''
        ]);
    } else {
        echo json_encode(['estatus' => false, 'mensaje' => 'El folio no existe en sistema']);
    }
} else {
    echo json_encode(['estatus' => false, 'mensaje' => 'No fue posible obtener los datos']);
}

$stmt->close();
?>