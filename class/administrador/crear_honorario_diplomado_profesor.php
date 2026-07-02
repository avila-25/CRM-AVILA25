<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '../conexion.php';
require '../funciones.php';
require '../var_sesion.php';

global $id_user, $nom_user, $rol_user; 
 
//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){
    header("Location: ../../index.php");
    die();
}

global $mysqli; 
$resp = [];

// Datos de la solicitud 


 
$nombre = $_REQUEST["nombre"];  
$modalidad = $_REQUEST["modalidad"]; 
$tipo_experto = $_REQUEST["tipo_experto"];
$categoria = $_REQUEST["categoria"];
$hon_hora_curso = $_REQUEST["hon_hora_curso"];   
$codigo_tarifa = $_REQUEST["codigo_tarifa"];

$comentarios = $_REQUEST["comentarios"];

    $mysqli->begin_transaction();
       
    try { 
        // Insert en tabla cuota curso
        $stmt_3 = $mysqli->prepare("INSERT INTO honorarios_diplomado (nombre, modalidad, tipo_experto, categoria, honorario_hora, codigo_tarifa, comentarios) VALUES(?,?,?,?,?,?,?)");
        $stmt_3->bind_param('sssssss', $nombre, $modalidad, $tipo_experto, $categoria, $hon_hora_curso, $codigo_tarifa, $comentarios);
        
        if (!$stmt_3->execute()) {
            throw new Exception("Error al insertar el honorario.");
        }
        
        $usuario_id = $mysqli->insert_id;
        $stmt_3->close();

        // Si no hay errores se agrega el usuario
        $mysqli->commit();
        $resp["estatus"] = true;
        $resp["mensaje"] = "Honorario generado exitosamente";
    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
    }

echo json_encode($resp);
?>