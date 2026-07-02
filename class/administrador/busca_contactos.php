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

use App\Entity\Contactos;  // Importa la clase de entidad con namespace correcto

global $id_user;
global $nom_user;
global $rol_user;
global $mysqli;

//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == ''  || $rol_user == 2 || $rol_user == 3 || $rol_user == 2 || $rol_user == 6 || $rol_user == 7){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET'){
    //$response = ['select_html' => '', 'Contactoses_data' => []];
    $entityManager = getEntityManager();
    $contactos = $entityManager->getRepository(Contactos::class)->findAll();
    $contactos_array = array();
    $select_html = '<option value="" selected disabled hidden>Elige una opción</option>';
    $select_html .= '<option value="0">ninguno</option>';
    foreach ($contactos as $contacto) {
        $select_html .= '<option value="'.$contacto->getId().'">'.$contacto->getNombre(). ' ' . $contacto->getApellidoPaterno(). ' ' . $contacto->getApellidoMaterno().'</option>';
        $contactos_array[] = array(
            'id' => $contacto->getId(),
            'nombre' => $contacto->getNombre()
        );
    }
    $response = array(
        'select_html' => $select_html,
        'contactos_data' => $contactos_array
    );

    echo json_encode($response);

    /* $result_areas = $mysqli->query("SELECT id_area, nombre FROM area_diplomado");
    $areas_array = array();

    if($result_areas){
        $select_html = '<option value="" selected disabled hidden>Elige una opción</option>';

        while($fila = $result_areas->fetch_assoc()){
            $select_html .= '<option value="'.$fila["id_area"].'" name="'.$fila["nombre"].'">'.$fila["nombre"].'</option>';

            // Arreglo para la tabla
            $areas_array[] = array(
                'id' => $fila["id_area"],
                'nombre' => $fila["nombre"]
            );
        }

        $response = array(
            'select_html' => $select_html,
            'areas_data' => $areas_array
        );

        echo json_encode($response);
    } else {
        echo json_encode(array('select_html' => 0, 'areas_data' => array()));
    } */
}
 
 //$mysqli->close();

?>