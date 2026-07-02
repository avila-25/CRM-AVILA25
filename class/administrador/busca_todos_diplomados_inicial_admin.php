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
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){
    header("Location: ../../index.php");
    die();
}

$tabla = [];    //Generando arreglo, que despues se convertira en matriz de arreglos
 
if($result_cuotas = $mysqli->query("SELECT DB.id_diplomado_base, DB.nombre AS nom_diplomado_base, DI.nombre AS nom_curso, DB.siglas, CD.nombre AS nom_cuota_diplomado, DB.observaciones
                                    FROM diplomado_base AS DB
                                    INNER JOIN diplomados AS DI ON DI.id_diplomado = DB.fk_id_diplomado
                                    INNER JOIN cuota_diplomado AS CD ON CD.id_cuota_diplomado = DB.fk_id_cuota
                                    ORDER BY DB.nombre ASC")) 
{    
 
	while($fila = $result_cuotas->fetch_assoc()){   //Filas de cada consulta se almacenan como arreglo en el arreglo tabla (arreglo de arreglos)
        $btn_ver = '<button class="button" type="button" id="btn_ver" value="'.$fila["id_diplomado_base"].'" style="padding: 0.25rem 0.5rem; background-color: #1987E0; color: white; border-radius: 5px 5px; border-radius: 50%;"><i class="fas fa-eye"></i></button>';
        $btn_editar = '<button class="button" type="button" id="btn_editar" value="'.$fila["id_diplomado_base"].'" style="padding: 0.25rem 0.5rem; color: white; border-radius: 5px 5px; border-radius: 50%; background-color:rgb(10, 187, 25);"><i class="fas fa-pen"></i></button>';
        $tabla[] = [$fila["nom_diplomado_base"], $fila["nom_curso"], $fila["siglas"] , $fila["nom_cuota_diplomado"], $btn_ver, $btn_editar]; 
	}

}else{    //Si consulta a la BD falla
	$tabla = 0;
} 

echo json_encode($tabla);
?>


