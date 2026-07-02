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

//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){
    header("Location: ../../index.php");
    die();
}

$tabla = [];    //Generando arreglo, que despues se convertira en matriz de arreglos
 
if($result_cuotas = $mysqli->query("SELECT AD.id_arranque_diplomado, AD.nombre, AD.clave_diplomado, DI.nombre AS temario, AD.clave_arranque, AD.folio
                                    FROM arranque_diplomado AS AD
                                    INNER JOIN diplomados AS DI ON DI.id_diplomado = AD.fk_id_diplomado
                                    ORDER BY AD.folio DESC")) 
{    
	while($fila = $result_cuotas->fetch_assoc()){   //Filas de cada consulta se almacenan como arreglo en el arreglo tabla (arreglo de arreglos)
        $btn_ver = '<button class="button" type="button" id="btn_ver" value="'.$fila["id_arranque_diplomado"].'" style="padding: 0.25rem 0.5rem; background-color: #1987E0; color: white; border-radius: 5px 5px; border-radius: 50%;"><i class="fas fa-eye"></i></button>';
        $btn_editar = '<button class="button" type="button" id="btn_editar" value="'.$fila["id_arranque_diplomado"].'" style="padding: 0.25rem 0.5rem; color: white; border-radius: 5px 5px; border-radius: 50%; background-color:rgb(10, 187, 25);"><i class="fas fa-pen"></i></button>';
        //$tabla[] = [$fila["nombre"], $fila["clave_diplomado"], $fila["temario"] , $fila["clave_arranque"] ,$fila["folio"], $btn_ver, $btn_editar]; 
        $tabla[] = [$fila["nombre"], $fila["clave_diplomado"], $fila["temario"] , $fila["clave_arranque"] ,$fila["folio"], $btn_editar]; 
	}

}else{    //Si consulta a la BD falla
	$tabla = 0;
} 

echo json_encode($tabla);
?>


