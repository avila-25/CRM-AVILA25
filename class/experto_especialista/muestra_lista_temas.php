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

$cont = 1; 

//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == ''){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die(); 
}  

$id_user_ajax = $_REQUEST['id_usuario']; 
 
$id_usuario = $id_user;

$bloq_input = "";

// Validar si la solicitud AJAX contiene un id_usuario definido y válido
if (isset($_REQUEST['id_usuario']) && !empty($_REQUEST['id_usuario'])) {        
    $id_usuario = $_REQUEST['id_usuario'];
    $bloq_input = "disabled";
}

$stmt = $mysqli->prepare("SELECT id_tema, area_tematica, curso_diplomado, version_tema, nivel, sistema_operativo
                                  FROM temas_impartir
                                  WHERE fk_id_usuario = ?");
$stmt->bind_param("i", $id_usuario);
if($stmt->execute()){ 
    $result = $stmt->get_result();

    $resp = ["estatus" => true, 
    "mensaje" => "Información de temas a impartir mostrada exitosamente."
   ];
    
    while($fila = $result->fetch_assoc()) {
    //$stmt->store_result();  

        $resp["secc_tema_" . $cont] = [
            "id_tema" => $fila['id_tema'],
            "area_tematica" => $fila['area_tematica'],
            "curso_diplomado" => $fila['curso_diplomado'],
            "version_tema" => $fila['version_tema'],
            "nivel" => $fila['nivel'],
            "sistema_operativo" => $fila['sistema_operativo'],
            "bloquear" => $bloq_input
        ];
        $cont = $cont + 1;
    }
}else{
    $resp["estatus"] = false;
    $resp["mensaje"] = "No fue posible mostrar la información de los temas a impartir. Presione 'Aceptar' para actualizar la página (1)."; 
}

echo json_encode($resp);

?>