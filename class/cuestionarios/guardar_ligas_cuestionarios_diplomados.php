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

$respuesta = ['estatus' => false, 'mensaje' => ''];

// 1=Admin, 2=Control Esc, 3=Informes, 4=Participantes, 5=EE, 6=Coordinación, 7=Dirección, 8=Catálogo
if ($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || in_array($rol_user, [2,4,5,6,7,8])) {
    header("Location: ../index.php");
    die();
}

// === Parámetros ===
$folio     = isset($_POST['folio']) ? (int)$_POST['folio'] : 0;
$modulo    = isset($_POST['modulo']) ? (int)$_POST['modulo'] : 0;               // <--- NUEVO
$posicion  = isset($_POST['posicion']) ? (int)$_POST['posicion'] : 0;            // 1 ó 2
$idUsuario = isset($_POST['idUsuario']) ? (int)$_POST['idUsuario'] : 0;

// tipo en minúsculas (unico/intermedio/final)
$tipo = isset($_POST['tipo']) ? strtolower(preg_replace('/[^a-z]/', '', $_POST['tipo'])) : '';

// modalidad EXACTA según tu esquema: Videoconferencia | Presencial | enlinea
$modalidad = isset($_POST['modalidad']) ? preg_replace('/[^a-zA-Z]/', '', $_POST['modalidad']) : '';

$columnaFront = isset($_POST['columna']) ? $_POST['columna'] : '';
$liga         = isset($_POST['liga']) ? trim($_POST['liga']) : '';

// === Validaciones ===
if ($folio <= 0) {
    $respuesta['mensaje'] = 'Folio inválido';
    echo json_encode($respuesta); exit;
}
if ($modulo < 1 || $modulo > 20) {
    $respuesta['mensaje'] = 'Módulo inválido (1-20)';
    echo json_encode($respuesta); exit;
}
if ($posicion < 1 || $posicion > 2) {
    $respuesta['mensaje'] = 'Posición de experto inválida (1-2)';
    echo json_encode($respuesta); exit;
}
if (!in_array($tipo, ['unico','intermedio','final'])) {
    $respuesta['mensaje'] = 'Tipo de evaluación inválido';
    echo json_encode($respuesta); exit;
}
if (!in_array($modalidad, ['Videoconferencia','Presencial','enlinea', 'Hibrido', 'Autogestivo'])) {
    $respuesta['mensaje'] = 'Modalidad inválida';
    echo json_encode($respuesta); exit;
}
if ($liga === '') {
    $respuesta['mensaje'] = 'La liga no puede estar vacía';
    echo json_encode($respuesta); exit;
}

// === Construcción exacta de columnas según tu tabla ===
$colLigaEsperada   = "m{$modulo}_e{$posicion}_liga_{$modalidad}_{$tipo}";
$colExpertoEsperada = "fk_usuario_experto_{$posicion}_m{$modulo}";

// Opcional: coherencia con lo que te manda el front
if ($columnaFront !== '' && $columnaFront !== $colLigaEsperada) {
    $respuesta['mensaje'] = 'Inconsistencia en datos recibidos (columna de liga no coincide con módulo/posición/tipo/modalidad)';
    $respuesta['debug'] = ['front' => $columnaFront, 'esperada' => $colLigaEsperada];
    echo json_encode($respuesta); exit;
}

// === Validar columnas en la tabla real ===
$dbname = $mysqli->query("SELECT DATABASE() AS db")->fetch_assoc()['db'] ?? '(desconocida)';
$escColLiga = $mysqli->real_escape_string($colLigaEsperada);
$escColExp  = $mysqli->real_escape_string($colExpertoEsperada);

$chkLiga = $mysqli->query("SHOW COLUMNS FROM cuestionarios_diplomados LIKE '{$escColLiga}'");
if (!$chkLiga || $chkLiga->num_rows === 0) {
    $respuesta['mensaje'] = "La columna de liga '{$colLigaEsperada}' no existe en cuestionarios_diplomados (DB: {$dbname})";
    echo json_encode($respuesta); exit;
}
$chkExp = $mysqli->query("SHOW COLUMNS FROM cuestionarios_diplomados LIKE '{$escColExp}'");
if (!$chkExp || $chkExp->num_rows === 0) {
    $respuesta['mensaje'] = "La columna de experto '{$colExpertoEsperada}' no existe en cuestionarios_diplomados (DB: {$dbname})";
    echo json_encode($respuesta); exit;
}

try {
    $mysqli->begin_transaction();

    // ---- UPSERT del folio (requiere que id_cuestionario_diplomado_modulo sea AUTO_INCREMENT o tenga DEFAULT que permita INSERT solo con folio)
    $stmtUpsert = $mysqli->prepare("
        INSERT INTO cuestionarios_diplomados (folio)
        VALUES (?)
        ON DUPLICATE KEY UPDATE folio = folio
    ");
    if ($stmtUpsert === false) {
        throw new Exception("Prepare UPSERT folio falló: " . $mysqli->error);
    }
    $stmtUpsert->bind_param("i", $folio);
    $stmtUpsert->execute();
    $stmtUpsert->close();

    // ---- Actualizar liga
    $sqlUpdateLiga = "UPDATE cuestionarios_diplomados SET {$colLigaEsperada} = ? WHERE folio = ?";
    $stmtLiga = $mysqli->prepare($sqlUpdateLiga);
    if ($stmtLiga === false) {
        throw new Exception("Prepare UPDATE liga falló: " . $mysqli->error);
    }
    $stmtLiga->bind_param("si", $liga, $folio);
    $stmtLiga->execute();
    $stmtLiga->close();

    // ---- Actualizar experto (solo si > 0)
    if ($idUsuario > 0) {
        $sqlUpdateExp = "UPDATE cuestionarios_diplomados SET {$colExpertoEsperada} = ? WHERE folio = ?";
        $stmtExp = $mysqli->prepare($sqlUpdateExp);
        if ($stmtExp === false) {
            throw new Exception("Prepare UPDATE experto falló: " . $mysqli->error);
        }
        $stmtExp->bind_param("ii", $idUsuario, $folio);
        $stmtExp->execute();
        $stmtExp->close();
    }

    $mysqli->commit();

    $respuesta['estatus'] = true;
    $respuesta['mensaje'] = 'Actualización realizada correctamente';
    $respuesta['datos'] = [
        'folio' => $folio,
        'modulo' => $modulo,
        'posicion_experto' => $posicion,
        'columna_liga_actualizada' => $colLigaEsperada,
        'columna_experto_actualizada' => ($idUsuario > 0 ? $colExpertoEsperada : null),
        'id_experto' => ($idUsuario > 0 ? $idUsuario : null),
        'liga_guardada' => $liga
    ];

} catch (Throwable $e) {
    $mysqli->rollback();
    $respuesta['mensaje'] = 'Error en la base de datos: ' . $e->getMessage();
    error_log('guardar_ligas_diplomados: ' . $e->getMessage());
}

echo json_encode($respuesta);
