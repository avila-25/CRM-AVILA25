<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '../conexion.php';
require '../funciones.php';
require '../var_sesion.php';

require_once __DIR__ . '/../../vendor/autoload.php';  // Autoload de Composer
require_once __DIR__ . '/../../bootstrap.php';       // Bootstrap que crea $entityManager



use App\Entity\Contactos;  // Importa la clase de entidad con namespace correcto

global $id_user, $nom_user, $rol_user;  
 
//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 2 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){
    header("Location: ../../index.php");
    die();
}

global $mysqli;
$resp = []; 

// Datos de la solicitud 
$id = $_REQUEST["id_contacto"];
$nombre = $_REQUEST["nombre"]; 
$correo = $_REQUEST["correo"];
$telefono = $_REQUEST["telefono"];
$apellido_paterno = $_REQUEST["apellido_paterno"];
$apellido_materno = $_REQUEST["apellido_materno"];
$institucion = $_REQUEST["institucion"];
$codigo_postal = $_REQUEST["codigo_postal"];

try {
    $conn = $entityManager->getConnection();
    $conn->beginTransaction();

    // Leer la entidad existente
    $contacto = $entityManager->find(Contactos::class, $id);

    if (!$contacto) {
        throw new \Exception("Contacto con ID $id no encontrado");
    }

    // Cambiar campos
    $contacto->setNombre($nombre);
    $contacto->setEmail($correo);
    $contacto->setTelefono($telefono);
    $contacto->setApellidoPaterno($apellido_paterno);
    $contacto->setApellidoMaterno($apellido_materno);
    $contacto->setInstitucion($institucion);
    $contacto->setCodigoPostal($codigo_postal);
    
    

    // Doctrine ya sigue la entidad, no necesitas persist()
    // Solo necesitas hacer flush
    $entityManager->flush();

    // Confirmar cambios
    $conn->commit();
    $resp["estatus"] = true;
    $resp["mensaje"] = "Contacto actualizado exitosamente";

} catch (\Exception $e) {
    // Rollback si hay transacción activa
    if ($entityManager->getConnection()->isTransactionActive()) {
        $entityManager->getConnection()->rollBack();
    }

    // Posible cerrar el EntityManager si está en mal estado (opcional)
    $entityManager->close();

    // Manejar error
    $resp["estatus"] = false;
    $resp["mensaje"] = "Error al actualizar contacto: " . $e->getMessage();
}

    //$mysqli->begin_transaction(); 
    
    /* try {
        // Actualiza en tabla cuota curso 
        $stmt_4 = $mysqli->prepare("UPDATE consejo  
                                    SET nombre = ?, fecha_inicio = ?, fecha_termino = ?, vigente = ?, observaciones = ?
                                    WHERE id_consejo  = ?");
        $stmt_4->bind_param('sssssi', $nombre, $fecha_inicio, $fecha_termino, $vigente, $observaciones, $id);

        if (!$stmt_4->execute()) {
            throw new Exception("Error al actualizar el consejo.");
        }
        $stmt_4->close();

        // Si no hay errores se agrega el usuario
        $mysqli->commit();
        $resp["estatus"] = true;
        $resp["mensaje"] = "Consejo actualizado exitosamente";
    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
    } */

echo json_encode($resp);
?>