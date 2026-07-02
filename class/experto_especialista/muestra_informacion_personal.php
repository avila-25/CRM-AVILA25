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
 
$resp = [];

//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == ''){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                      //Direccionando a index
    die();
}


 
$id_usuario = $id_user;


// Validar si la solicitud AJAX contiene un id_usuario definido y válido
if (isset($_REQUEST['id_usuario']) && !empty($_REQUEST['id_usuario'])) {        
    $id_usuario = $_REQUEST['id_usuario'];
}

$stmt_1 = $mysqli->prepare("SELECT nombre, ape_paterno, ape_materno, correo
                                  FROM usuarios 
                                  WHERE id_usuario = ?");
$stmt_1->bind_param("i", $id_usuario);
if($stmt_1->execute()){
    $stmt_1->store_result();  
    $stmt_1->bind_result($nombre, $primer_apellido, $segundo_apellido, $correo_principal);
    $stmt_1->fetch();

    $resp["nombre"] = $nombre;
    $resp["primer_apellido"] = $primer_apellido;
    $resp["segundo_apellido"] = $segundo_apellido;
    $resp["correo_principal"] = $correo_principal;
    

        $stmt = $mysqli->prepare("SELECT id_informacion_personal, fecha_nac, fotografia, nacionalidad, horario, dias_disponibles, modalidad_cursos, calle, num_exterior, num_interior, colonia, delegacion, codigo_postal, estado, telefono_principal, telefono_recados, correo_cursos, ocupacion
                                        FROM informacion_personal 
                                        WHERE fk_id_usuario = ?");
        $stmt->bind_param("i", $id_usuario);
        if($stmt->execute()){
            $stmt->store_result();  
            $stmt->bind_result($id, $fecha_nac, $fotografia, $nacionalidad, $horario, $dias_disponibles, $modalidad_cursos, $calle, $num_exterior, $num_interior, $colonia, $delegacion, $codigo_postal, $estado, $telefono_principal, $telefono_recados, $correo_cursos, $ocupacion);
            $stmt->fetch();
            $resp["estatus"] = true;

            $resp["fecha_nac"] = $fecha_nac;
            $resp["fotografia"] = $fotografia;
            $resp["nacionalidad"] = $nacionalidad;
            $resp["horario"] = $horario;
            $resp["dias_disponibles"] = $dias_disponibles;
            $resp["modalidad_cursos"] = $modalidad_cursos;

            $resp["calle"] = $calle;
            $resp["num_exterior"] = $num_exterior;
            $resp["num_interior"] = $num_interior;
            $resp["colonia"] = $colonia;
            $resp["delegacion"] = $delegacion;
            $resp["codigo_postal"] = $codigo_postal;
            $resp["estado"] = $estado;
            $resp["telefono_principal"] = $telefono_principal;
            $resp["telefono_recados"] = $telefono_recados;
            $resp["correo_cursos"] = $correo_cursos;
            $resp["ocupacion"] = $ocupacion;
            $resp["mensaje"] = "Información de Grado Académico y Carrera mostrada exitosamente";

        }else{
            $resp["estatus"] = false;
            $resp["mensaje"] = "No fue posible mostrar la información personal. Presione 'Aceptar' para actualizar la página (1).";
        }            

}else{
    $resp["estatus"] = false;
    $resp["mensaje"] = "No fue posible mostrar la información personal. Presione 'Aceptar' para actualizar la página (1).";
}
$stmt_1->close();
$stmt->close(); 
echo json_encode($resp);

?>