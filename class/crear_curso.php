<?php
//Script para  crear cursos y actualizar desde el Revisor
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

//Desactiva todos las notificaciones de error de PHP
//error_reporting(0);

require 'conexion.php';
require 'funciones.php';
require 'var_sesion.php';

global $id_user;
global $nom_user;
global $rol_user;

//Tipos de roll de usuario 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die();
}

$respuesta = [];

//Obteniendo datos enviados de jquery(JSON) para crear el curso
$nombreC = $_POST["nombreC"] ?? null;
$areaC = $_POST["areaC"] ?? null;
$clasificacionC = $_POST["clasificacionC"] ?? null;
$mesC = $_POST["mesC"] ?? null;
$yearC = filter_input(INPUT_POST, "yearC", FILTER_VALIDATE_INT);
$duracionC = $_POST["duracionC"] ?? null;
$presentacionC = $_POST["presentacionC"] ?? null;
$objetivoC = $_POST["objetivoC"] ?? null;
$ingresoC = $_POST["ingresoC"] ?? null;
$habilidadesC = $_POST["habilidadesC"] ?? null;
$habilidadesEspecialistaC = $_POST["habilidadesEspecialistaC"] ?? null;
$egresoC = $_POST["egresoC"] ?? null;
$expertosC = $_POST["expertosC"] ?? null;
$alumnosC = $_POST["alumnosC"] ?? null;
$contenidoC = $_POST["contenidoC"] ?? null;
$bibliografiaC = $_POST["bibliografiaC"] ?? null;

$rolC = 9; // Rol de revisor
$rolValidado = 8; // Rol de Responsable catálogo para cursos validados
$revisorC = $_POST["revisorC"] ?? null;
$estatusC = "Borrador";
$validado = "Validado";

// Obteniendo los datos actualizados enviados de jQuery para guardar
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$nombreA = $_POST["nombreA"] ?? null;
$areaA = $_POST["areaA"] ?? null;
$clasificacionA = $_POST["clasificacionA"] ?? null;
$mesA = $_POST["mesA"] ?? null;
$yearA = filter_input(INPUT_POST, "yearA", FILTER_VALIDATE_INT);
$duracionA = $_POST["duracionA"] ?? null;
$presentacionA = $_POST["presentacionA"] ?? null;
$objetivoA = $_POST["objetivoA"] ?? null;
$ingresoA = $_POST["ingresoA"] ?? null;
$egresoA = $_POST["egresoA"] ?? null;
$habilidadesA = $_POST["habilidadesA"] ?? null;
$habilidadesExpA = $_POST["habilidadesEspecialistaA"] ?? null;
$rTecnicosEA = $_POST["rTecnicosEA"] ?? null;
$rTecnicosAA = $_POST["rTecnicosAA"] ?? null;
$contenidoA = $_POST["contenidoA"] ?? null;
$bibliografiaA = $_POST["bibliografiaA"] ?? null;
$revisorA = $_POST["revisorA"] ?? null;

$accion = $_POST["accion"] ?? 'guardar';

if ($id === null) {
    //Crear nuevo curso validado
    if ($revisorC === 'validado' && crearCursoValidado($nombreC, $areaC, $clasificacionC, $mesC, $yearC, $duracionC,
    $presentacionC, $objetivoC, $ingresoC, $habilidadesC, $habilidadesEspecialistaC, $egresoC, $expertosC, $alumnosC, $contenidoC,
    $bibliografiaC, $rolValidado, $id_user, $validado, $id_user)){
        $respuesta["estatus"]= true;
        $respuesta["mensaje"]= "curso_validado";
    } else if(crearCursoBD($nombreC, $areaC, $clasificacionC, $mesC, $yearC, $duracionC,
    $presentacionC, $objetivoC, $ingresoC, $habilidadesC, $habilidadesEspecialistaC, $egresoC, $expertosC, $alumnosC, $contenidoC,
    $bibliografiaC, $rolC, $revisorC, $estatusC, $id_user)){
        $respuesta["estatus"]= true;
        $respuesta["mensaje"] = "curso_agregado";
    } else {
        $respuesta["estatus"] = false;
        $respuesta["mensaje"] = "error_al_agregar";
    }
} else {
    $estado = $_REQUEST["estado"] ?? '';
    $comentariosA = $_REQUEST["comentariosA"] ?? '';

    switch($accion){
        case 'validar':
            if(actualizarEstatusCurso($id, 'Validado') &&
            guardarComentariosCurso($id, $comentariosA)) {
            $respuesta["estatus"] = true;
            $respuesta["mensaje"] = "curso_validado";
        } else {
            $respuesta["estatus"] = false;
            $respuesta["mensaje"] = "error_al_validar";
        }
        break;
        case 'rechazar':
            if(actualizarEstatusCurso($id, 'Borrador') && actualizarRevisorC($id, $revisorA) && guardarComentariosCurso($id, $comentariosA)){
            $respuesta["estatus"] = true;
            $respuesta["mensaje"] = "curso_regresado";
        } else {
            $respuesta["estatus"] = false;
            $respuesta["mensaje"] = "error_al_regresar";
        }
        break;
        case 'revisar':
            if(actualizarEstatusCurso($id, 'Revision') && catalogoC($id) &&
            guardarCursoBD($nombreA, $areaA, $clasificacionA, $mesA, $yearA, $duracionA, $presentacionA, 
                           $objetivoA, $ingresoA, $habilidadesA, $habilidadesExpA,$egresoA, $rTecnicosEA, $rTecnicosAA,
                           $contenidoA, $bibliografiaA, $id)){
            $respuesta["estatus"] = true;
            $respuesta["mensaje"] = "curso_enviado_revision";
        } else {
            $respuesta["estatus"] = false;
            $respuesta["mensaje"] = "error_al_regresar";
        }
        break;
        default:
        if($estado === 'revisar'){
            //Solo se actualizan los comentarios y se mantiene el estado Revisar
            if(guardarComentariosCurso($id, $comentariosA) && actualizarRevisorC($id, $revisorA)){
                $respuesta["estatus"] = true;
                $respuesta["mensaje"] = "comentarios_actualizados";
            } else {
                $respuesta["estatus"] = false;
                $respuesta["mensaje"] = "error_al_guardar_comentarios";
            }
        } else {
            if(guardarCursoBD($nombreA, $areaA, $clasificacionA, $mesA, $yearA, $duracionA, $presentacionA,
                            $objetivoA, $ingresoA, $habilidadesA, $habilidadesExpA, $egresoA, $rTecnicosEA, $rTecnicosAA,
                            $contenidoA, $bibliografiaA, $id)) {
                                $respuesta["estatus"] = true;
                                $respuesta["mensaje"] = "curso_actualizado";
                            } else {
                                $respuesta["estatus"] = false;
                                $respuesta["mensaje"] = "error_al_actualizar";
                            }
        }
        break;
    }
}
//Función para crear curso en la base de datos
function crearCursoBD($nombreC, $areaC, $clasificacionC, $mesC, $yearC, $duracionC, $presentacionC, $objetivoC,
                      $ingresoC, $habilidadesC, $habilidadesEspecialistaC, $egresoC, $expertosC, $alumnosC, $contenidoC, $bibliografiaC, $rolC, $revisorC,
                      $estatusC, $id_user) {
    global $mysqli;
    
    // Validar conexión a la base de datos
    if (!$mysqli) {
        error_log("Error: Conexión a la base de datos no disponible");
        return false;
    }
    
    $fecha_emision = $mesC . " de " . $yearC;

    // Preparando query para registrar curso en BD
    $stmt_3 = $mysqli->prepare("INSERT INTO cursos (
        nombre,
        fk_id_area_curso,
        fk_id_clasificacion_curso,
        fecha_emision,
        duracion_horas,
        presentacion,
        objetivo,
        perfil_ingreso,
        habilidades,
        habilidades_especialista,
        perfil_egreso,
        recurso_tecnico_especialista,
        recurso_tecnico_alumno,
        contenido,
        bibliografia,
        fk_id_rol,
        fk_id_usuario,
        estatus,
        usuario_creador)
        VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

    if (!$stmt_3) {
        error_log("Error preparando statement: " . $mysqli->error);
        return false;
    }

    $bind_result = $stmt_3->bind_param('siisissssssssssiisi',
        $nombreC, $areaC, $clasificacionC, $fecha_emision, $duracionC, $presentacionC,
        $objetivoC, $ingresoC, $habilidadesC, $habilidadesEspecialistaC, $egresoC, $expertosC, $alumnosC, $contenidoC,
        $bibliografiaC, $rolC, $revisorC, $estatusC, $id_user);

    if (!$bind_result) {
        error_log("Error en bind_param: " . $stmt_3->error);
        $stmt_3->close();
        return false;
    }

    if ($stmt_3->execute()) {
        $insert_id = $mysqli->insert_id;
        if ($insert_id > 0) {
            $stmt_3->close();
            return $insert_id; // Retornar el ID del registro insertado
        } else {
            error_log("Error: No se pudo obtener el ID del registro insertado");
            $stmt_3->close();
            return false;
        }
    } else {
        error_log("Error ejecutando query: " . $stmt_3->error);
        $stmt_3->close();
        return false;
    }
}

function crearCursoValidado($nombreC, $areaC, $clasificacionC, $mesC, $yearC, $duracionC,
$presentacionC, $objetivoC, $ingresoC, $habilidadesC, $habilidadesEspecialistaC, $egresoC, $expertosC, $alumnosC, $contenidoC,
$bibliografiaC, $rolValidado, $revisorC, $validado, $id_user) {
    global $mysqli;
    $fecha_emision = $mesC . " de " . $yearC;

    //Preparando query para registrar curso en BD
    $stmt_3 = $mysqli->prepare("INSERT INTO cursos (
    nombre,
    fk_id_area_curso,
    fk_id_clasificacion_curso,
    fecha_emision,
    duracion_horas,
    presentacion,
    objetivo,
    perfil_ingreso,
    habilidades,
    habilidades_especialista,
    perfil_egreso,
    recurso_tecnico_especialista,
    recurso_tecnico_alumno,
    contenido,
    bibliografia,
    fk_id_rol,
    fk_id_usuario,
    estatus,
    usuario_creador)
    VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

    $stmt_3->bind_param('siisissssssssssiisi',
    $nombreC, $areaC, $clasificacionC, $fecha_emision, $duracionC, $presentacionC,
    $objetivoC, $ingresoC, $habilidadesC, $habilidadesEspecialistaC, $egresoC, $expertosC, $alumnosC, $contenidoC,
    $bibliografiaC, $rolValidado, $id_user, $validado, $id_user);

    if ($stmt_3->execute()){
        if($mysqli->insert_id > 0){       //Validando si se inserto el usuario en BD por ID, en caso contrario devuelve error
            $stmt_3->close();
            return true;
        }else{
            $stmt_3->close();
            return false;
        }
    } else { //Respuesta de query fue erronea
        return false;
    }
}

function guardarCursoBD($nombreA, $areaA, $clasificacionA, $mesA, $yearA, $duracionA,
                       $presentacionA, $objetivoA, $ingresoA, $habilidadesA, $habilidadesExpA, $egresoA, $rTecnicosEA,
                       $rTecnicosAA, $contenidoA, $bibliografiaA, $id) {
    global $mysqli;
    $fecha_emision = $mesA . " de " . $yearA;

    $stmt = $mysqli->prepare("UPDATE cursos SET
        nombre = ?,
        fk_id_area_curso = ?,
        fk_id_clasificacion_curso = ?,
        fecha_emision = ?,
        duracion_horas = ?,
        presentacion = ?,
        objetivo = ?,
        perfil_ingreso = ?,
        habilidades = ?,
        habilidades_especialista = ?,
        perfil_egreso = ?,
        recurso_tecnico_especialista = ?,
        recurso_tecnico_alumno = ?,
        contenido = ?,
        bibliografia = ?
        WHERE id_curso = ?");

    $stmt->bind_param('siisissssssssssi',
        $nombreA, $areaA, $clasificacionA, $fecha_emision, $duracionA,
        $presentacionA, $objetivoA, $ingresoA, $habilidadesA,$habilidadesExpA, $egresoA, $rTecnicosEA,
        $rTecnicosAA, $contenidoA, $bibliografiaA, $id);

    if ($stmt->execute() && $mysqli->affected_rows >= 0) {
        $stmt->close();
        return true;
    }

    $stmt->close();
    return false;
}

function guardarComentariosCurso($id, $comentariosA = ''){
    global $mysqli;
    $stmt = $mysqli->prepare("UPDATE cursos SET
    comentarios = ?
    WHERE id_curso = ?");

    $stmt->bind_param('si',$comentariosA, $id);

    if($stmt->execute() && $mysqli->affected_rows >= 0){
        $stmt->close();
        return true;
    }

    $stmt->close();
    return false;
}

function actualizarRevisorC($id, $revisorA = ''){
    global $mysqli;
    $stmt = $mysqli->prepare("UPDATE cursos SET
    fk_id_usuario = ?
    WHERE id_curso = ?");

    $stmt->bind_param('ii', $revisorA, $id);

    if($stmt->execute() && $mysqli->affected_rows >= 0){
        $stmt->close();
        return true;
    }

    $stmt->close();
    return false;
}

function catalogoC($id){
    global $mysqli;
    
    // Obtener el usuario_creador
    $stmt = $mysqli->prepare("SELECT usuario_creador FROM cursos WHERE id_curso = ?");
    $stmt->bind_param('i', $id); // Usar el parámetro $id en lugar de $_GET
    $stmt->execute();
    
    $catalogo = $stmt->get_result();
    $status = $catalogo->fetch_assoc();
    
    // Verificar si se encontró el usuario_creador
    if ($status) {
        $usuarioCreador = $status['usuario_creador']; // Obtener el valor de usuario_creador
        
        // Actualizar fk_id_usuario con el usuario_creador
        $stmt = $mysqli->prepare("UPDATE cursos SET fk_id_usuario = ? WHERE id_curso = ?");
        $stmt->bind_param('ii', $usuarioCreador, $id); // Enlazar usuarioCreador y id
        
        if ($stmt->execute() && $mysqli->affected_rows >= 0) {
            $stmt->close();
            return true;
        }
    }

    $stmt->close();
    return false;
}

function actualizarEstatusCurso($id, $nuevoEstatus){
    global $mysqli;

    $stmt = $mysqli->prepare("UPDATE cursos SET estatus = ? WHERE id_curso = ?");

    if (!$stmt) {
        error_log("Falló la preparación del query: " . $mysqli->error);
        return false;
    }

    $stmt->bind_param('si', $nuevoEstatus, $id);

    if(!$stmt->execute()) {
        error_log("La ejecución falló: " . $stmt->error);
        $stmt->close();
        return false;
    }

    if($stmt->execute() && $mysqli->affected_rows >= 0){
        $stmt->close();
        return true;
    } else {
        error_log("Ningún renglón fue afectado o el registro no existe.");
        $stmt->close();
        return false;
    }
}

//Fetch estatus del curso
if (isset($_GET['action']) && $_GET['action'] === 'getCourseStatus' && isset($_GET['id'])) {
    $courseId = $_GET['id'];
    $stmt = $mysqli->prepare("SELECT estatus FROM cursos WHERE id_curso = ?");
    $stmt->bind_param('i', $courseId);
    $stmt->execute();
    $result = $stmt->get_result();
    $status = $result->fetch_assoc();

    echo json_encode(['course_status' => $status['estatus']]);
    exit;
}

echo json_encode($respuesta);

?>