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

$id = $_REQUEST["id"];

//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die(); 
}  
//Bucamos si folio no existe ne la base, regresamos mensaje de error, si existe, continuamos con la consulta de la información del arranque del diplomado para mostrarla en el modal
$sentence = "SELECT folio FROM arranque_diplomado WHERE folio = ? ;";
$stmt = $mysqli->prepare($sentence);
$stmt->bind_param("s", $id);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($folio);
$stmt->fetch();
if($stmt->num_rows == 0){
    $resp["estatus"] = false;
    $resp["mensaje"] = "El folio no existe en el sistema, favor de verificarlo";
    echo json_encode($resp); 
    exit;
}

$stmt_1 = $mysqli->prepare("SELECT 
                                CASE 
                                    WHEN folio = ? THEN folio
                                    WHEN folio_modulo_1 = ? THEN folio_modulo_1
                                    WHEN folio_modulo_2 = ? THEN folio_modulo_2
                                    WHEN folio_modulo_3 = ? THEN folio_modulo_3
                                    WHEN folio_modulo_4 = ? THEN folio_modulo_4
                                    WHEN folio_modulo_5 = ? THEN folio_modulo_5
                                    WHEN folio_modulo_6 = ? THEN folio_modulo_6
                                    WHEN folio_modulo_7 = ? THEN folio_modulo_7
                                    WHEN folio_modulo_8 = ? THEN folio_modulo_8
                                    WHEN folio_modulo_9 = ? THEN folio_modulo_9
                                    WHEN folio_modulo_10 = ? THEN folio_modulo_10
                                    WHEN folio_modulo_11 = ? THEN folio_modulo_11
                                    WHEN folio_modulo_12 = ? THEN folio_modulo_12
                                    WHEN folio_modulo_13 = ? THEN folio_modulo_13
                                    WHEN folio_modulo_14 = ? THEN folio_modulo_14
                                    WHEN folio_modulo_15 = ? THEN folio_modulo_15
                                    WHEN folio_modulo_16 = ? THEN folio_modulo_16
                                    WHEN folio_modulo_17 = ? THEN folio_modulo_17
                                    WHEN folio_modulo_18 = ? THEN folio_modulo_18
                                    WHEN folio_modulo_19 = ? THEN folio_modulo_19
                                    WHEN folio_modulo_20 = ? THEN folio_modulo_20
                                END AS folio_encontrado,
                                CASE 
                                    WHEN folio = ? 
                                     THEN CONCAT('CLAVE: ', clave_diplomado, ' FOLIO: ', folio, ' ', nombre, ' Fecha: ', fecha_inicio, ' al ', fecha_fin, ' Horario: ', hora_inicio, ' - ', hora_fin)
                                     /* THEN CONCAT(nombre, ' Fechas: ', fecha_inicio, ' ', fecha_inicio, ' Horario: ', hora_inicio, ' - ', hora_fin) */
                                    WHEN folio_modulo_1 = ? THEN nombre_modulo_1
                                    WHEN folio_modulo_2 = ? THEN nombre_modulo_2
                                    WHEN folio_modulo_3 = ? THEN nombre_modulo_3
                                    WHEN folio_modulo_4 = ? THEN nombre_modulo_4
                                    WHEN folio_modulo_5 = ? THEN nombre_modulo_5
                                    WHEN folio_modulo_6 = ? THEN nombre_modulo_6
                                    WHEN folio_modulo_7 = ? THEN nombre_modulo_7
                                    WHEN folio_modulo_8 = ? THEN nombre_modulo_8
                                    WHEN folio_modulo_9 = ? THEN nombre_modulo_9
                                    WHEN folio_modulo_10 = ? THEN nombre_modulo_10
                                    WHEN folio_modulo_11 = ? THEN nombre_modulo_11
                                    WHEN folio_modulo_12 = ? THEN nombre_modulo_12
                                    WHEN folio_modulo_13 = ? THEN nombre_modulo_13
                                    WHEN folio_modulo_14 = ? THEN nombre_modulo_14
                                    WHEN folio_modulo_15 = ? THEN nombre_modulo_15
                                    WHEN folio_modulo_16 = ? THEN nombre_modulo_16
                                    WHEN folio_modulo_17 = ? THEN nombre_modulo_17
                                    WHEN folio_modulo_18 = ? THEN nombre_modulo_18
                                    WHEN folio_modulo_19 = ? THEN nombre_modulo_19
                                    WHEN folio_modulo_20 = ? THEN nombre_modulo_20
                                END AS nombre_encontrado,
                                estatus
                            FROM arranque_diplomado
                            WHERE ? IN (
                                folio,
                                folio_modulo_1,
                                folio_modulo_2,
                                folio_modulo_3,
                                folio_modulo_4,
                                folio_modulo_5,
                                folio_modulo_6,
                                folio_modulo_7,
                                folio_modulo_8,
                                folio_modulo_9,
                                folio_modulo_10,
                                folio_modulo_11,
                                folio_modulo_12,
                                folio_modulo_13,
                                folio_modulo_14,
                                folio_modulo_15,
                                folio_modulo_16,
                                folio_modulo_17,
                                folio_modulo_18,
                                folio_modulo_19,
                                folio_modulo_20
                            )
                        ");

$params = array_fill(0, 43, $id); // 21 para el CASE + 1 para el WHERE
$stmt_1->bind_param(str_repeat("s", 43), ...$params);

if($stmt_1->execute()){
    $stmt_1->store_result();  
    $stmt_1->bind_result($folio_encontrado, $nombre_encontrado, $estatus_diplomado);
    $stmt_1->fetch();

    if($nombre_encontrado !== NULL){
        $resp["estatus"] = true;
        $resp["nombre"] = $nombre_encontrado; 
        $resp["folio_encontrado"] = $folio_encontrado;
        $resp["estatus_diplomado"] = $estatus_diplomado;
        $resp["mensaje"] = "Información de arranque diplomado mostrada exitosamente";
    } else {
        $resp["estatus"] = false;
        $resp["mensaje"] = "El folio no existe en el sistema, favor de verificarlo";
    }
} else {
    $resp["estatus"] = false;
    $resp["mensaje"] = "No fue posible mostrar la información. Presione 'Aceptar' para actualizar la página (1).";
}
$stmt_1->close();


echo json_encode($resp); 
?>