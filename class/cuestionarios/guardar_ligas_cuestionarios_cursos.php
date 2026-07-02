<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

//Desactiva todos las notificaciones de error de PHP
//error_reporting(0);

require '../../class/conexion.php';
require '../../class/funciones.php'; 
require '../../class/var_sesion.php';

global $id_user; 
global $nom_user;   
global $rol_user;
global $mysqli; 

$respuesta = ['estatus' => false, 'mensaje' => ''];

//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die(); 
}   

// Obtener parámetros con validación moderna (sin FILTER_SANITIZE_STRING deprecated)
$folio = isset($_POST['folio']) ? (int)$_POST['folio'] : 0;
$posicion = isset($_POST['posicion']) ? (int)$_POST['posicion'] : 0;
$idUsuario = isset($_POST['idUsuario']) ? (int)$_POST['idUsuario'] : 0;
$tipo = isset($_POST['tipo']) ? preg_replace('/[^a-z]/', '', $_POST['tipo']) : '';
$modalidad = isset($_POST['modalidad']) ? preg_replace('/[^a-zA-Z]/', '', $_POST['modalidad']) : '';
$columna = isset($_POST['columna']) ? $_POST['columna'] : '';
$liga = isset($_POST['liga']) ? trim($_POST['liga']) : '';

// Validación de parámetros
if($folio <= 0) {
    $respuesta['mensaje'] = 'Folio inválido';
    echo json_encode($respuesta);
    exit;
}

if($posicion < 1 || $posicion > 5) {
    $respuesta['mensaje'] = 'Posición de experto inválida (1-5)';
    echo json_encode($respuesta);
    exit;
}

if(!in_array($tipo, ['unico', 'intermedio', 'final'])) {
    $respuesta['mensaje'] = 'Tipo de evaluación inválido';
    echo json_encode($respuesta);
    exit;
}

if(!in_array($modalidad, ['Videoconferencia', 'Presencial', 'enlinea', 'autogestivo', 'Hibrido'])) {
    $respuesta['mensaje'] = 'Modalidad inválida';
    echo json_encode($respuesta);
    exit;
}

// Validar la liga
if(empty($liga)) {
    $respuesta['mensaje'] = 'La liga no puede estar vacía';
    echo json_encode($respuesta);
    exit;
}


// Verificar estructura de columna
$columnaEsperada = "e{$posicion}_liga_{$modalidad}_{$tipo}";
if($columna !== $columnaEsperada) {
    $respuesta['mensaje'] = 'Inconsistencia en datos recibidos';
    echo json_encode($respuesta);
    exit;
}

try {
    $mysqli->begin_transaction();

    // Verificar/crear registro
    $stmtCheck = $mysqli->prepare("SELECT 1 FROM cuestionarios_cursos WHERE folio = ?");
    $stmtCheck->bind_param("i", $folio);
    $stmtCheck->execute();
    
    if($stmtCheck->get_result()->num_rows === 0) {
        $stmtInsert = $mysqli->prepare("INSERT INTO cuestionarios_cursos (folio) VALUES (?)");
        $stmtInsert->bind_param("i", $folio);
        $stmtInsert->execute();
        $stmtInsert->close();
    }
    $stmtCheck->close();

    // Actualizar liga con el valor proporcionado
    $sqlUpdate = "UPDATE cuestionarios_cursos SET $columna = ? WHERE folio = ?";
    $stmtUpdate = $mysqli->prepare($sqlUpdate);
    $stmtUpdate->bind_param("si", $liga, $folio);
    $stmtUpdate->execute();

    // Actualizar experto
    $columnaExperto = "fk_usuario_experto_$posicion";
    $sqlExperto = "UPDATE cuestionarios_cursos SET $columnaExperto = ? WHERE folio = ?";
    $stmtExperto = $mysqli->prepare($sqlExperto);
    $stmtExperto->bind_param("ii", $idUsuario, $folio);
    $stmtExperto->execute();

    $mysqli->commit();

    $respuesta['estatus'] = true;
    $respuesta['mensaje'] = 'Actualización realizada correctamente';
    $respuesta['datos'] = [
        'folio' => $folio,
        'columna_actualizada' => $columna,
        'experto_actualizado' => $idUsuario,
        'posicion_experto' => $posicion,
        'liga_guardada' => $liga
    ];

} catch(Exception $e) {
    $mysqli->rollback();
    $respuesta['mensaje'] = 'Error en la base de datos: ' . $e->getMessage();
    error_log('Error en guardar_ligas: ' . $e->getMessage());
}

echo json_encode($respuesta);