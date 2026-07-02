<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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

//Obteniendo datos enviados de jquery(JSON)
$nombre = $_POST['nombre'] ?? '';
$area = $_POST['area'] ?? '';
$clasificacion = $_POST['clasificacion'] ?? '';
$mes = $_POST['mes'] ?? '';
$year = filter_input(INPUT_POST, "year", FILTER_VALIDATE_INT);
$duracion = $_POST['duracion'] ?? '';
$oferta = $_POST['oferta'] ?? '';
$habilidades = $_POST['habilidades'] ?? '';
$presentacion = $_POST['presentacion'] ?? '';
$descripcion = $_POST['descripcion'] ?? '';
$objetivo = $_POST['objetivo'] ?? '';
$perfil_ingreso = $_POST['ingreso'] ?? '';
$perfil_egreso = $_POST['egreso'] ?? '';
$recursos_tecnicos = $_POST['expertos'] ?? '';
$numero_modulos = filter_input(INPUT_POST, "modulos", FILTER_VALIDATE_INT);
$modulos = json_decode($_POST['modulos_data'] ?? '[]', true);

$id = $_POST["id"] ?? null;
$nombreM = $_POST["nombreM"] ?? null;
$nivelM = $_POST["nivelM"] ?? null;
$duracionM = $_POST["duracionM"] ?? null;
$presentacionM = $_POST["presentacionM"] ?? null;
$objetivoM = $_POST["objetivoM"] ?? null;
$ingresoM = $_POST["ingresoM"] ?? null;
$habilidadesM = $_POST["habilidadesM"] ?? null;
$egresoM = $_POST["egresoM"] ?? null;
$expertoM = $_POST["expertoM"] ?? null;
$alumnoM = $_POST["alumnoM"] ?? null;
$contenidoM = $_POST["contenidoM"] ?? null;
$bibliografiaM = $_POST["bibliografiaM"] ?? null;
$revisorM = $_POST["revisorM"] ?? null;

$estatus = "Borrador";
$validado = "Validado";
$accion = $_POST["accion"] ?? 'guardar';

$success = true;
$message = '';

if($id === null){
    //Crear un diplomado y modulos nuevos
    // Inicia la transacción
    $mysqli->begin_transaction();

    try {
        // Insertar diplomado
        $diplomado_id = crearDiplomadoBD($nombre, $area, $clasificacion, $mes, $year, $duracion, $oferta, $habilidades, $presentacion, $descripcion, $objetivo, $perfil_ingreso, $perfil_egreso, $recursos_tecnicos, $numero_modulos, $id_user);
        $rol_revisor = 9;
        if (!$diplomado_id) {
            throw new Exception("Error al guardar el diplomado");
        }

        // Insertar módulos
        $total_modulos = count($modulos);
        $modulos_validados = 0;
        foreach ($modulos as $modulo) {
            if ($modulo['revisor'] == 'validado') {
                $modulos_validados++;
            }
            if (!crearModuloBD(
                $diplomado_id,
                $modulo['modulo'],
                $modulo['nivel_modulo'],
                $modulo['duracion_modulo'],
                $modulo['presentacion_modulo'],
                $modulo['objetivos_modulo'],
                $modulo['ingreso_modulo'],
                $modulo['habilidades_especialista_modulo'],
                $modulo['egreso_modulo'],
                $modulo['recursos_ee'],
                $modulo['recursos_a'],
                $modulo['temario'],
                $modulo['bibliografia'],
                $rol_revisor,
                $modulo['revisor'],
                $estatus,
                $id_user,
            )) {
                throw new Exception("Error al guardar el módulo: " . $modulo['modulo']);
            }
        }
        

        // Si todo va bien, confirmamos la transacción
        if ($modulos_validados === $total_modulos && $total_modulos > 0) {
            $mysqli->query("UPDATE diplomados SET validado = 1 WHERE id_diplomado = $diplomado_id");
        }
        $mysqli->commit();
        $respuesta["estatus"] = true;
        $respuesta["mensaje"] = "Diplomado y módulos agregados exitosamente"; ///REVISAR
    } catch (Exception $e) {
        // Si hay algún error, se hace rollback
        $mysqli->rollback();
        $respuesta["estatus"] = false;
        $respuesta["mensaje"] = $e->getMessage();
    }

} else {
    $estado = $_REQUEST["estado"] ?? null;
    $comentariosM = $_REQUEST["comentariosM"] ?? '';

    if($estado === null){
        if(actualizarDiplomado($nombre, $area, $clasificacion, $mes, $year, $duracion, $presentacion, $descripcion, $objetivo, $perfil_ingreso, $oferta, $habilidades, $perfil_egreso, $recursos_tecnicos, $id)){
            $respuesta["estatus"] = true;
            $respuesta["mensaje"] = "diplomado_actualizado";
            } else {
                $respuesta["estatus"] = false;
                $respuesta["mensaje"] = "error_al_actualizar";
            }
    } else{
        switch($accion){
            case 'validar':
                if(actualizarEstatusModulo($id, 'Validado') &&
                guardarComentariosModulo($id, $comentariosM)) {
                $respuesta["estatus"] = true;
                $respuesta["mensaje"] = "modulo_validado";
            } else {
                $respuesta["estatus"] = false;
                $respuesta["mensaje"] = "error_al_validar";
            }
            break;

            case 'rechazar':
                if(actualizarEstatusModulo($id, 'Borrador') && actualizarRevisorM($id, $revisorM) &&
                guardarComentariosModulo($id, $comentariosM)){
                $respuesta["estatus"] = true;
                $respuesta["mensaje"] = "modulo_regresado";
            } else {
                $respuesta["estatus"] = false;
                $respuesta["mensaje"] = "error_al_regresar";
            }
            break;

            case 'revisar':
                if(actualizarEstatusModulo($id, 'Revision') && catalogoM($id) &&
                guardarModuloBD($nombreM, $nivelM, $duracionM, $presentacionM, $objetivoM, $ingresoM, $habilidadesM,
                $egresoM, $expertoM, $alumnoM, $contenidoM, $bibliografiaM, $id, $comentariosM)){
                $respuesta["estatus"] = true;
                $respuesta["mensaje"] = "modulo_enviado_revision";
            } else {
                $respuesta["estatus"] = false;
                $respuesta["mensaje"] = "error_al_regresar";
            }
            break;

            default:
            if($estado === 'revisar'){
                //Solo se actualizan los comentarios y se mantiene el estado Revisar
                if(guardarComentariosModulo($id, $comentariosM) && actualizarRevisorM($id, $revisorM)){
                    $respuesta["estatus"] = true;
                    $respuesta["mensaje"] = "comentarios_actualizados";
                } else {
                    $respuesta["estatus"] = false;
                    $respuesta["mensaje"] = "error_al_guardar_comentarios";
                }
            } else {
                if(guardarModuloBD($nombreM, $nivelM, $duracionM, $presentacionM, $objetivoM, $ingresoM, $habilidadesM,
                                   $egresoM, $expertoM, $alumnoM, $contenidoM, $bibliografiaM, $id)) {
                                    $respuesta["estatus"] = true;
                                    $respuesta["mensaje"] = "modulo_actualizado";
                                } else {
                                    $respuesta["estatus"] = false;
                                    $respuesta["mensaje"] = "error_al_actualizar";
                                }
            }
            break;
        }
    }
}

function crearDiplomadoBD($nombre, $area, $clasificacion, $mes, $year, $duracion, $oferta, $habilidades, $presentacion, $descripcion, $objetivo,
                          $perfil_ingreso, $perfil_egreso, $recursos_tecnicos, $numero_modulos, $id_user){
    global $mysqli;
    $fecha = $mes . " de " . $year;
    
    $stmt = $mysqli->prepare("INSERT INTO diplomados (nombre, fk_id_area_diplomado, fk_id_clasificacion_diplomado,
                              fecha_emision, duracion_horas, presentacion, descripcion, objetivo, oferta, habilidades, 
                              perfil_ingreso, perfil_egreso, recursos_tecnicos_generales, numero_modulos, usuario_creador) 
                              VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        throw new Exception("Error al preparar la sentencia: " . $mysqli->error);
    }    
    
    $stmt->bind_param('siisissssssssii',
           $nombre, $area, $clasificacion, $fecha, $duracion, $presentacion, $descripcion, $objetivo, $oferta,
           $habilidades, $perfil_ingreso, $perfil_egreso, $recursos_tecnicos, $numero_modulos, $id_user);

    if (!$stmt->execute()) {
        throw new Exception("Error al ejecutar la sentencia: " . $stmt->error);
    }
    $diplomado_id = $mysqli->insert_id;
    $stmt->close();
    return $diplomado_id;
}

function crearModuloBD($diplomado_id, $modulo, $nivel_modulo, $duracion_modulo,
         $presentacion_modulo, $objetivos_modulo, $ingreso_modulo, $habilidades_especialista_modulo, $egreso_modulo, 
         $recursos_ee, $recursos_a, $temario, $bibliografia, $rol_revisor, $revisor, $estatus, $id_user){
    global $mysqli;

    // Update status if revisor is 'validado'
    $final_estatus = ($revisor === 'validado') ? 'Validado' : $estatus;
    $final_rol = ($revisor === 'validado') ? 8 : $rol_revisor; // 8 es Responsable de Catálogo
    $final_revisor = ($revisor === 'validado') ? $id_user : $revisor;

    $stmt = $mysqli->prepare("INSERT INTO modulos (fk_id_diplomado, nombre, nivel, duracion_horas,
                              presentacion, objetivos, perfil_ingreso, habilidades, perfil_egreso, recurso_tecnico_especialista,
                              recurso_tecnico_alumno, contenido, bibliografia, fk_id_rol, fk_id_usuario, estatus, usuario_creador)
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param('isiisssssssssiiss',
           $diplomado_id, $modulo, $nivel_modulo, $duracion_modulo, $presentacion_modulo, $objetivos_modulo, 
           $ingreso_modulo, $habilidades_especialista_modulo, $egreso_modulo, $recursos_ee, $recursos_a, 
           $temario, $bibliografia, $final_rol, $final_revisor, $final_estatus, $id_user);

    if ($stmt->execute()) {
        $stmt->close();
        return true;
    } else {
        $error = $stmt->error;
        $stmt->close();
        throw new Exception("Error al insertar módulo: " . $error);
    }
}

function actualizarDiplomado($nombre, $area, $clasificacion, $mes, $year, $duracion, $presentacion, $descripcion, $objetivo, $perfil_ingreso, $oferta,
                             $habilidades, $perfil_egreso, $recursos_tecnicos, $id) {
    global $mysqli;
    $fecha = $mes . " de " . $year;

    $stmt = $mysqli->prepare("UPDATE diplomados SET 
        nombre = ?,
        fk_id_area_diplomado = ?,
        fk_id_clasificacion_diplomado = ?,
        fecha_emision = ?,
        duracion_horas = ?,
        presentacion = ?,
        descripcion = ?,
        objetivo = ?,
        perfil_ingreso = ?,
        oferta = ?,
        habilidades = ?,
        perfil_egreso = ?,
        recursos_tecnicos_generales = ?
        WHERE id_diplomado = ?");

    $stmt->bind_param('siisissssssssi', 
    $nombre, $area, $clasificacion, $fecha, $duracion, $presentacion, $descripcion,
    $objetivo, $perfil_ingreso, $oferta, $habilidades, $perfil_egreso, $recursos_tecnicos, $id);

    if ($stmt->execute() && $mysqli->affected_rows >= 0) {
        $stmt->close();
        return true;
    }

    $stmt->close();
    return false;
}

function guardarModuloBD($nombreM, $nivelM, $duracionM, $presentacionM, $objetivoM, $ingresoM, $habilidadesM,
                         $egresoM, $expertoM, $alumnoM, $contenidoM, $bibliografiaM, $id) {
    global $mysqli;

    $stmt = $mysqli->prepare("UPDATE modulos SET 
        nombre = ?,
        nivel = ?,
        duracion_horas = ?,
        presentacion = ?,
        objetivos = ?,
        perfil_ingreso = ?,
        habilidades = ?,
        perfil_egreso = ?,
        recurso_tecnico_especialista = ?,
        recurso_tecnico_alumno = ?,
        contenido = ?,
        bibliografia = ?
        WHERE id_modulo = ?");

    $stmt->bind_param('siisssssssssi',
    $nombreM, $nivelM, $duracionM, $presentacionM, $objetivoM, $ingresoM, $habilidadesM,
    $egresoM, $expertoM, $alumnoM, $contenidoM, $bibliografiaM, $id);

    if ($stmt->execute() && $mysqli->affected_rows >= 0) {
        $stmt->close();
        return true;
    }

    $stmt->close();
    return false;
}

function guardarComentariosModulo($id, $comentariosM = ''){
    global $mysqli;
    $stmt = $mysqli->prepare("UPDATE modulos SET
    comentarios = ?
    WHERE id_modulo = ?");

    $stmt->bind_param('si', $comentariosM, $id);

    if($stmt->execute() && $mysqli->affected_rows >= 0){
        $stmt->close();
        return true;
    }

    $stmt->close();
    return false;
}
function actualizarEstatusModulo($id, $nuevoEstatus){
    global $mysqli;

    $stmt = $mysqli->prepare("UPDATE modulos SET estatus = ? WHERE id_modulo = ?");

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
        // checar si ya se valido todos los modulos del diplomado
        // Primero traer los modulos del diplomado con el fk_id_diplomado de este modulo
        $result = $mysqli->query("SELECT fk_id_diplomado FROM modulos WHERE id_modulo = $id");
        $row = $result->fetch_assoc();
        $fk_id_diplomado = $row['fk_id_diplomado'];
        //Buscar todos los modulos de ese diplomado donde status no sea Validado
        $result2 = $mysqli->query("SELECT COUNT(*) as pendientes FROM modulos WHERE fk_id_diplomado = $fk_id_diplomado AND estatus != 'Validado'");
        $row2 = $result2->fetch_assoc();
        if($row2['pendientes'] == 0){
            //Actualizar el diplomado a validado
            $mysqli->query("UPDATE diplomados SET validado = 1 WHERE id_diplomado = $fk_id_diplomado");
        }
        
        return true;
    } else {
        error_log("Ningún renglón fue afectado o el registro no existe.");
        $stmt->close();
        return false;
    }
}

function actualizarRevisorM($id, $revisorM = ''){
    global $mysqli;
    $stmt = $mysqli->prepare("UPDATE modulos SET
    fk_id_usuario = ?
    WHERE id_modulo = ?");

    $stmt->bind_param('ii', $revisorM, $id);

    if($stmt->execute() && $mysqli->affected_rows >= 0){
        $stmt->close();
        return true;
    }

    $stmt->close();
    return false;
}

function catalogoM($id){
    global $mysqli;
    
    // Obtener el usuario_creador
    $stmt = $mysqli->prepare("SELECT usuario_creador FROM modulos WHERE id_modulo = ?");
    $stmt->bind_param('i', $id); // Usar el parámetro $id en lugar de $_GET
    $stmt->execute();
    
    $catalogo = $stmt->get_result();
    $status = $catalogo->fetch_assoc();
    
    // Verificar si se encontró el usuario_creador
    if ($status) {
        $usuarioCreador = $status['usuario_creador']; // Obtener el valor de usuario_creador
        
        // Actualizar fk_id_usuario con el usuario_creador
        $stmt = $mysqli->prepare("UPDATE modulos SET fk_id_usuario = ? WHERE id_modulo = ?");
        $stmt->bind_param('ii', $usuarioCreador, $id); // Enlazar usuarioCreador y id
        
        if ($stmt->execute() && $mysqli->affected_rows >= 0) {
            $stmt->close();
            return true;
        }
    }

    $stmt->close();
    return false;
}

echo json_encode($respuesta);
?>