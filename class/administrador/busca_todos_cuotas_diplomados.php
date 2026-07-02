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
 
$tabla = [];    //Generando arreglo, que despues se convertira en matriz de arreglos

 
if($result_cuotas = $mysqli->query("SELECT id_cuota_diplomado, nombre, modalidad, nivel_diplomado, horas
                                     FROM cuota_diplomado
                                     ORDER BY nombre ASC"))
{    
 
	while($fila = $result_cuotas->fetch_assoc()){   //Filas de cada consulta se almacenan como arreglo en el arreglo tabla (arreglo de arreglos)
        $btn_ver = '<button class="button" type="button" id="btn_ver" value="'.$fila["id_cuota_diplomado"].'" style="padding: 0.25rem 0.5rem; background-color: #1987E0; color: white; border-radius: 5px 5px; border-radius: 50%;"><i class="fas fa-eye"></i></button>';
        $btn_editar = '<button class="button" type="button" id="btn_editar" value="'.$fila["id_cuota_diplomado"].'" style="padding: 0.25rem 0.5rem; color: white; border-radius: 5px 5px; border-radius: 50%; background-color:rgb(10, 187, 25);"><i class="fas fa-pen"></i></button>';
        $tabla[] = [$fila["nombre"], $fila["modalidad"], $fila["nivel_diplomado"], $fila["horas"], $btn_ver, $btn_editar];  
	}

}else{    //Si consulta a la BD falla
	$tabla = 0;
} 

echo json_encode($tabla);
?>


