<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '../conexion.php';
require '../funciones.php';
require '../var_sesion.php';

global $id_user, $nom_user, $rol_user; 

require_once __DIR__ . '/../../vendor/autoload.php';  // Autoload de Composer
require_once __DIR__ . '/../../bootstrap.php';       // Bootstrap que crea $entityManager



use App\Entity\Institucion;  // Importa la clase de entidad con namespace correcto
 
//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){
    header("Location: ../../index.php");
    die();
}

global $mysqli; 
$resp = [];

// Datos de la solicitud 
$nombre = $_REQUEST["nombre"]; 
$correo = $_REQUEST["correo"];
/* $fecha_inicio = $_REQUEST["fecha_inicio"];  
$fecha_termino = $_REQUEST["fecha_termino"];
$vigente = $_REQUEST["vigente"];   
$observaciones = $_REQUEST["observaciones"]; */

try {
    $conn = $entityManager->getConnection();
    $conn->beginTransaction();

    $institucion = new Institucion();
    $institucion->setNombreInstitucion($nombre);
    $institucion->setEmail($correo);

    $entityManager->persist($institucion);
    $entityManager->flush();

    $conn->commit();

    $resp["estatus"] = true;
    $resp["mensaje"] = "Institución generada exitosamente";
}catch (Exception $e) {
    // Si algo falla, hacer rollback
    if ($entityManager->getConnection()->isTransactionActive()) {
        $entityManager->getConnection()->rollBack();
    }
    // Opcional: cerrar el EntityManager para que no quede en mal estado
    $entityManager->close();
    $resp["estatus"] = false;
    $resp["mensaje"] = "error: " . $e->getMessage();
}

    /* $mysqli->begin_transaction(); 
      
    try { 
        // Insert en tabla diplomado_base
        $stmt_3 = $mysqli->prepare("INSERT INTO consejo (nombre, fecha_inicio, fecha_termino, vigente, observaciones) VALUES(?,?,?,?,?)");
        $stmt_3->bind_param('sssss', $nombre, $fecha_inicio, $fecha_termino, $vigente, $observaciones);
        
        if (!$stmt_3->execute()) {
            throw new Exception("Error al insertar el Consejo.");
        }
        
        $usuario_id = $mysqli->insert_id;
        $stmt_3->close();

        // Si no hay errores se agrega el usuario
        $mysqli->commit();
        $resp["estatus"] = true;
        $resp["mensaje"] = "Consejo generado exitosamente";
    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
    } */

echo json_encode($resp);
?>