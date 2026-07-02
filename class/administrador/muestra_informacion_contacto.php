<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
 
//Desactiva todos las notificaciones de error de PHP
//error_reporting(0);

require '../../class/conexion.php';
require '../../class/funciones.php'; 
require '../../class/var_sesion.php';

require_once __DIR__ . '/../../vendor/autoload.php';  // Autoload de Composer
require_once __DIR__ . '/../../bootstrap.php';       // Bootstrap que crea $entityManager

use App\Entity\Contactos;
use App\Entity\Institucion;  // Importa la clase de entidad con namespace correcto

global $id_user; 
global $nom_user;
global $rol_user; 
global $mysqli; 
 
$resp = [];

//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                      //Direccionando a index
    die();
}

$id = $_REQUEST["id_contacto"];

$contacto = $entityManager->getRepository(Contactos::class)->find($id);

if (!$contacto) {
    $resp["estatus"] = false;
    $resp["mensaje"] = "No fue posible mostrar la información. Presione 'Aceptar' para actualizar la página (2).";
    echo json_encode($resp);
    exit;
}
$resp["estatus"] = true;
$resp["correo"] = $contacto->getEmail();
$resp["telefono"] = $contacto->getTelefono();
$resp["nombre"] = $contacto->getNombre();
$resp["apellido_paterno"] = $contacto->getApellidoPaterno();
$resp["apellido_materno"] = $contacto->getApellidoMaterno();
$resp["institucion"] = $contacto->getInstitucion();
$resp["codigo_postal"] = $contacto->getCodigoPostal();

echo json_encode($resp);

?>