<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
 
//Desactiva todos las notificaciones de error de PHP
//error_reporting(0); 

require '../../class/conexion.php';
require '../../class/funciones.php'; 
require '../../class/var_sesion.php';  

// C:\xampp\htdocs\crm\class\administrador\busca_todos_instituciones.php

require_once __DIR__ . '/../../vendor/autoload.php';  // Autoload de Composer
require_once __DIR__ . '/../../bootstrap.php';       // Bootstrap que crea $entityManager



use App\Entity\Contactos;  // Importa la clase de entidad con namespace correcto

global $id_user;
global $nom_user;
global $rol_user;
global $mysqli;  

//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){
    header("Location: ../../index.php");
    die();
}

$tabla = [];    //Generando arreglo, que despues se convertira en matriz de arreglos


$contactoRepo = $entityManager->getRepository(Contactos::class);
$contactos = $contactoRepo->findAll();

if ($contactos) {
    foreach ($contactos as $contacto) {
        //$btn_ver = '<button class="button" type="button" id="btn_ver" value="'.$institucion->getId().'" style="padding: 0.25rem 0.5rem; background-color: #1987E0; color: white; border-radius: 5px 5px; border-radius: 50%;"><i class="fas fa-eye"></i></button>';
        $btn_editar = '<button class="button" type="button" id="btn_editar" value="'.$contacto->getId().'" style="padding: 0.25rem 0.5rem; color: white; border-radius: 5px 5px; border-radius: 50%; background-color:rgb(10, 187, 25);"><i class="fas fa-pen"></i></button>';
        $tabla[] = [$contacto->getNombre(), $contacto->getApellidoPaterno(), $contacto->getEmail(), $btn_editar]; 
    }
} else {
    $tabla = 0;
}

echo json_encode($tabla);
?>


