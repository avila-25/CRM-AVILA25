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

 
if($result_medicos = $mysqli->query("SELECT U.id_usuario, IP.id_informacion_personal, U.nombre, U.ape_paterno, U.ape_materno, GA.grado_estudios, GA.carrera, IP.ocupacion, U.correo, IP.estatus
                                     FROM usuarios AS U
                                     RIGHT JOIN informacion_personal AS IP ON IP.fk_id_usuario = U.id_usuario
                                     RIGHT JOIN grado_academico_carrera AS GA ON GA.fk_id_usuario = U.id_usuario
                                     ORDER BY U.nombre ASC"))
{    
 
	while($fila = $result_medicos->fetch_assoc()){   //Filas de cada consulta se almacenan como arreglo en el arreglo tabla (arreglo de arreglos)

                
                //$estatus = "background-color: rgb(231 124 0);";

                if($fila["estatus"] == "" || $fila["estatus"] == NULL){
                        $estatus = "background-color:rgb(10, 187, 25);";
                }else if($fila["estatus"] == "Excelente"){
                        $estatus = "background-color:rgb(10, 187, 25);";
                }else if($fila["estatus"] == "Pendientes"){
                        $estatus = "background-color: rgb(231 124 0);";
                }else if($fila["estatus"] == "No invitar"){
                        $estatus = "background-color: rgb(219 20 20);";
                }
 
                $btn_ver = '<button class="button" type="button" id="btn_ver" value="'.$fila["id_usuario"].'" style="padding: 0.25rem 0.5rem; background-color: #1987E0; color: white; border-radius: 5px 5px; border-radius: 50%;"><i class="fas fa-eye"></i></button>';
                $btn_comentar = '<button class="button" data-bs-toggle="modal" data-bs-target="#comentarios" type="button" id="btn_comentarios" value="'.$fila["id_informacion_personal"].'" style="padding: 0.25rem 0.5rem; color: white; border-radius: 5px 5px; border-radius: 50%; '.$estatus.'"><i class="fas fa-eye"></i></button>';

                //$btn_ver = '<button class="button" id="btn_ver" value="'.$fila["id_usuario"].'" style="border-radius: 50px; background-color: #004179; color: white;"><i class="fas fa-eye"></i></button>';

                $tabla[] = [$fila["nombre"]." ".$fila["ape_paterno"]." ".$fila["ape_materno"], $fila["grado_estudios"], $fila["carrera"], $fila["correo"], $btn_ver, $btn_comentar];
        
	}


}else{    //Si consulta a la BD falla
	$tabla = 0;

} 

echo json_encode($tabla);
?>


