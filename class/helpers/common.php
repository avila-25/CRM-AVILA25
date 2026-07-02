<?php
require_once __DIR__ . '/../../vendor/autoload.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$appRoot = dirname(__DIR__, 2);
$assetsPath = $appRoot . '/public/assets/';


require $appRoot . '/class/conexion.php';
require $appRoot . '/class/funciones.php';
require $appRoot . '/class/var_sesion.php';

$appBaseUrl = env('BASE_URL');
//require_once __DIR__ . '/../../confg/config.php';

global $id_user;
global $nom_user;
global $rol_user;

// Tipos de rol de usuario validación
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == ''){
    //$indexSte
    //Redireccionar al login usando mi app ruta base
    $indexStr = $appBaseUrl . 'index.php';
    //redireccionar
    header("Location: " . $indexStr);
    die();
}

