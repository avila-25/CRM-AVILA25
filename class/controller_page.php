<?php
/*
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
*/

//Desactiva todos las notificaciones de error de PHP
error_reporting(0);

require '../class/conexion.php';
require '../class/var_sesion.php';

global $id_user;
global $nom_user; 
global $rol_user;  

//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes 
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == ''){ 
    header("Location: ../index.php");                     
    die();                                             
}  


?>