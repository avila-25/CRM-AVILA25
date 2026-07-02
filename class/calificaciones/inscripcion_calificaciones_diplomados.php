<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '../conexion.php';
require '../funciones.php';
require '../var_sesion.php';

global $id_user, $nom_user, $rol_user, $mysqli;

// Validación de rol (ajusta si 3=Informes también puede)
if (
    $id_user == null || $id_user == '' ||
    $nom_user == null || $nom_user == '' ||
    $rol_user == null || $rol_user == '' ||
    $rol_user == 2 || $rol_user == 3 || $rol_user == 4 ||
    $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8
) {
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode(['status' => 'error', 'message' => 'No autorizado.']);
    exit;
}

header("Content-Type: application/json; charset=utf-8");

if (!isset($_POST['calificaciones'])) {
    echo json_encode(['status' => 'error', 'message' => 'No se recibieron calificaciones.']);
    exit;
}

$items = json_decode($_POST['calificaciones'], true);
if (!is_array($items)) {
    echo json_encode(['status' => 'error', 'message' => 'Formato inválido de calificaciones.']);
    exit;
}

// Whitelist de columnas válidas
$cols_validas = [];
for ($i = 1; $i <= 20; $i++) {
    $cols_validas['calificacion_m' . $i] = true;
}

$actualizadas = 0;
$errores = [];

foreach ($items as $row) {
    $folio = isset($row['folio']) ? (int)$row['folio'] : 0;
    $idParticipante = isset($row['idParticipante']) ? (int)$row['idParticipante'] : 0;
    $campo = isset($row['campo']) ? trim($row['campo']) : '';
    $calif = isset($row['calificacion']) ? trim((string)$row['calificacion']) : '';

    if ($folio <= 0 || $idParticipante <= 0 || $campo === '' || !isset($cols_validas[$campo])) {
        $errores[] = "Entrada inválida (folio:$folio, participante:$idParticipante, campo:$campo).";
        continue;
    }

    // Construir SQL con columna whitelisteada
    if ($calif === '') {
        // Guardar NULL si viene vacío
        $sql = "UPDATE inscripciones_diplomados SET $campo = NULL WHERE folio = ? AND fk_id_participante = ?";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param('ii', $folio, $idParticipante);
            if ($stmt->execute()) {
                $actualizadas += ($stmt->affected_rows >= 0 ? 1 : 0);
            } else {
                $errores[] = "Error al actualizar (folio:$folio, participante:$idParticipante, campo:$campo).";
            }
            $stmt->close();
        } else {
            $errores[] = "No se pudo preparar (NULL) para $campo.";
        }
    } else {
        // Guardar valor (tu columna es TEXT, permitimos decimales como string)
        $sql = "UPDATE inscripciones_diplomados SET $campo = ? WHERE folio = ? AND fk_id_participante = ?";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param('sii', $calif, $folio, $idParticipante);
            if ($stmt->execute()) {
                $actualizadas += ($stmt->affected_rows >= 0 ? 1 : 0);
            } else {
                $errores[] = "Error al actualizar (folio:$folio, participante:$idParticipante, campo:$campo).";
            }
            $stmt->close();
        } else {
            $errores[] = "No se pudo preparar (valor) para $campo.";
        }
    }
}

if (count($errores) > 0 && $actualizadas === 0) {
    echo json_encode(['status' => 'error', 'message' => 'No se actualizaron registros.', 'errores' => $errores]);
} else {
    echo json_encode(['status' => 'success', 'actualizadas' => $actualizadas, 'errores' => $errores]);
}
