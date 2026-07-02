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
$nom_cuota = $_REQUEST["nom_cuota"]; 
$modalidad = $_REQUEST["modalidad"]; 
$nivel_diplomado = $_REQUEST["nivel_diplomado"];
$horas = $_REQUEST["horas"];   
$cuota_particular = $_REQUEST["cuota_particular"];

$honorario_exp_especialista = $_REQUEST["honorario_exp_especialista"];
$gasto_admin = $_REQUEST["gasto_admin"];

$gasto_computo = $_REQUEST["gasto_computo"];
$rec_min_grupo = $_REQUEST["rec_min_grupo"];
$rec_total_grupo = $_REQUEST["rec_total_grupo"];
$cuota_hora = $_REQUEST["cuota_hora"];
$cuota_grupo = $_REQUEST["cuota_grupo"];

$comentarios = $_REQUEST["comentarios"];

// Revisamos si el Nombre de cuota existe en la BD
$stmt = $mysqli->prepare("SELECT nombre FROM cuota_diplomado WHERE nombre = ?");
$stmt->bind_param("s", $nom_cuota);
$stmt->execute();
$stmt->store_result();
$num = $stmt->num_rows;
$stmt->close();

if($num == 0){

    $mysqli->begin_transaction();
    
    try {
        // Insert en tabla cuota curso
        $stmt_3 = $mysqli->prepare("INSERT INTO cuota_diplomado (nombre, modalidad, nivel_diplomado, horas, cuota_particular, honorario_mas_iva_exp_especialista, gasto_administrativo, recurso_informatico, rec_minima_grupo, rec_total_grupo, cuota_hora, cuota_grupo, comentarios) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt_3->bind_param('sssssssssssss', $nom_cuota, $modalidad, $nivel_diplomado, $horas, $cuota_particular, $honorario_exp_especialista, $gasto_admin, $gasto_computo, $rec_min_grupo, $rec_total_grupo, $cuota_hora, $cuota_grupo, $comentarios);
        
        if (!$stmt_3->execute()) {
            throw new Exception("Error al insertar la cuota.");
        }
        
        $usuario_id = $mysqli->insert_id;
        $stmt_3->close();

        // Si no hay errores se agrega el usuario
        $mysqli->commit();
        $resp["estatus"] = true;
        $resp["mensaje"] = "Cuota-Diplomado generado exitosamente";
    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
    }

} else {
    $resp["estatus"] = false;
    $resp["mensaje"] = "Ya existe el nombre del Diplomado-Cuota en el sistema, favor de registrar otro nombre.";
}

echo json_encode($resp);
?>