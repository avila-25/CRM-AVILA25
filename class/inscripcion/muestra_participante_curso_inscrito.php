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
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 9){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die();
}

$id_inscripcion = $_REQUEST['id_inscripcion'];
 
 
$stmt = $mysqli->prepare("SELECT IC.fk_id_participante, PA.nombre, PA.apellido_paterno, PA.apellido_materno, PA.correo, PA.curp, PA.rfc, PA.celular, PA.particular, IC.tipo_pago, IC.enterado, IC.forma_pago, IC.factura, IC.beca, IC.pagado, IC.temporal, IC.contacto_id 
                          FROM inscripciones_curso AS IC 
                          INNER JOIN participantes AS PA ON PA.id_participante = IC.fk_id_participante 
                          INNER JOIN arranque_cursos AS AC ON AC.folio = IC.folio 
                          WHERE IC.id_inscripciones_curso = ?");
$stmt->bind_param("i", $id_inscripcion); 

if($stmt->execute()){
    $stmt->store_result(); 
    $stmt->bind_result($fk_id_participante, $nombre, $apellido_paterno, $apellido_materno, $correo, $curp, $rfc, $celular, $particular, $tipo_pago, $enterado, $forma_pago, $factura, $beca, $pagado, $temporal, $contacto_id);
    $stmt->fetch();
    $resp["estatus"] = true;
    $resp["fk_id_participante"] = $fk_id_participante;
    $resp["nombre"] = $nombre;
    $resp["apellido_paterno"] = $apellido_paterno;
    $resp["apellido_materno"] = $apellido_materno;
    $resp["correo"] = $correo;
    $resp["curp"] = $curp;
    $resp["rfc"] = $rfc;
    $resp["celular"] = $celular;
    $resp["particular"] = $particular;
    $resp["tipo_pago"] = $tipo_pago;
    $resp["enterado"] = $enterado;
    $resp["forma_pago"] = $forma_pago;
    $resp["factura"] = $factura;
    $resp["beca"] = $beca;
    $resp["pagado"] = $pagado;
    $resp["temporal"] = $temporal;
    $resp["contacto_id"] = $contacto_id;
    $resp["mensaje"] = "Información de participante mostrada exitosamente";
 
}else{
    $resp["estatus"] = false;
    $resp["mensaje"] = "No fue posible mostrar la información del participante. Presione 'Aceptar' para actualizar la página (1)."; 
}

$stmt->close(); 
echo json_encode($resp);

?>