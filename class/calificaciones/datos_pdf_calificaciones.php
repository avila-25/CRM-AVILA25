<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '../../class/conexion.php';
require '../../class/funciones.php';
require '../../class/var_sesion.php';

global $id_user;
global $nom_user;
global $rol_user;
global $mysqli;

if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == ''){
    header("Location: ../index.php");
    die();
}

$resp = [];
$folio = $_REQUEST["folio"] ?? '';

if(empty($folio)){
    echo json_encode(['estatus' => false, 'mensaje' => 'Folio no proporcionado']);
    exit;
}

$stmt = $mysqli->prepare("
   SELECT
    ac.nombre                                     AS nombre_curso,
    ac.programa                                   AS programa,
    ac.folio                                      AS folio,
    ac.clave_arranque                             AS grupo, 
   CONCAT_WS('\n',
        CONCAT(u1.nombre, ' ', u1.ape_paterno, ' ', u1.ape_materno),
        CONCAT(u2.nombre, ' ', u2.ape_paterno, ' ', u2.ape_materno),
        CONCAT(u3.nombre, ' ', u3.ape_paterno, ' ', u3.ape_materno),
        CONCAT(u4.nombre, ' ', u4.ape_paterno, ' ', u4.ape_materno),
        CONCAT(u5.nombre, ' ', u5.ape_paterno, ' ', u5.ape_materno)
    )AS instructores,
    ac.cupo                                       AS cupo_maximo,
    ac.duracion_horas                             AS duracion,
    CONCAT(ac.fecha_inicio, ' - ', ac.fecha_fin) AS periodo,
    CONCAT(ac.hora_inicio, ' - ', ac.hora_fin)   AS horario,
    s.nombre                                      AS sede

FROM arranque_cursos ac

LEFT JOIN usuarios u1 ON u1.id_usuario = ac.fk_usuario_experto_1
LEFT JOIN usuarios u2 ON u2.id_usuario = ac.fk_usuario_experto_2
LEFT JOIN usuarios u3 ON u3.id_usuario = ac.fk_usuario_experto_3
LEFT JOIN usuarios u4 ON u4.id_usuario = ac.fk_usuario_experto_4
LEFT JOIN usuarios u5 ON u5.id_usuario = ac.fk_usuario_experto_5

LEFT JOIN sede s ON s.id = ac.sede_id

WHERE ac.folio = ?;
");
$stmt->bind_param("i", $folio);

if($stmt->execute()){
    $stmt->store_result();
    $stmt->bind_result(
    $nombre_curso, $programa, $folio_result, $grupo,
    $instructores,  
    $cupo_maximo,
    $duracion,
    $periodo,
    $horario,
    $sede
);

    $stmt->fetch();

    if($nombre_curso != null){
        $resp["estatus"]      = true;
        $resp["nombre_curso"] = $nombre_curso;
        $resp["programa"]     = $programa;
        $resp["folio"]        = $folio_result;
        $resp["cupo_maximo"]  = $cupo_maximo;
        $resp["duracion"]     = $duracion;
        $resp["periodo"]      = $periodo;
        $resp["horario"]      = $horario;
        $resp["grupo"]        = $grupo;
        $resp["instructores"] = $instructores;
        $resp["sede"]         = $sede ?? '';
    } else {
        $resp["estatus"]  = false;
        $resp["mensaje"]  = "El folio no existe en sistema, favor de verificarlo";
    }
} else {
    $resp["estatus"]  = false;
    $resp["mensaje"]  = "No fue posible obtener los datos. Intenta de nuevo.";
}

$stmt->close();
echo json_encode($resp);



/* QUERY FINAL PARA LOS INSTRUCTORES 
SELECT
    ac.nombre                                     AS nombre_curso,
    ac.programa                                   AS programa,
    ac.folio                                      AS folio,
    CONCAT_WS('\n',
        CONCAT(u1.nombre, ' ', u1.ape_paterno, ' ', u1.ape_materno),
        CONCAT(u2.nombre, ' ', u2.ape_paterno, ' ', u2.ape_materno),
        CONCAT(u3.nombre, ' ', u3.ape_paterno, ' ', u3.ape_materno),
        CONCAT(u4.nombre, ' ', u4.ape_paterno, ' ', u4.ape_materno),
        CONCAT(u5.nombre, ' ', u5.ape_paterno, ' ', u5.ape_materno)
    )AS instructores,
    ac.cupo                                       AS cupo_maximo,
    ac.duracion_horas                             AS duracion,
    CONCAT(ac.fecha_inicio, ' - ', ac.fecha_fin) AS periodo,
    CONCAT(ac.hora_inicio, ' - ', ac.hora_fin)   AS horario,
    s.nombre                                      AS sede

FROM arranque_cursos ac

LEFT JOIN usuarios u1 ON u1.id_usuario = ac.fk_usuario_experto_1
LEFT JOIN usuarios u2 ON u2.id_usuario = ac.fk_usuario_experto_2
LEFT JOIN usuarios u3 ON u3.id_usuario = ac.fk_usuario_experto_3
LEFT JOIN usuarios u4 ON u4.id_usuario = ac.fk_usuario_experto_4
LEFT JOIN usuarios u5 ON u5.id_usuario = ac.fk_usuario_experto_5

LEFT JOIN sede s ON s.id = ac.sede_id

WHERE ac.folio = ?;*/
?>

