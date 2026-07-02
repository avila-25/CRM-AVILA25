<?php
session_start(); // Inicio de uso de sesiones
require_once 'conexion.php';

// Tiempo máximo de inactividad (20 minutos)
$tiempo_max_inactivo = 4320 * 60;

if (basename($_SERVER['PHP_SELF']) !== 'index.php') {

    $tiempo_max_inactivo = 4320 * 60;

    if (isset($_SESSION['ultima_actividad'])) {
        $tiempo_inactivo = time() - $_SESSION['ultima_actividad'];

        if ($tiempo_inactivo > $tiempo_max_inactivo) {
            session_unset();
            session_destroy();
            header("Location: " . env('BASE_URL') . "index.php?mensaje=sesion_expirada");
            exit();
        }
    }

    $_SESSION['ultima_actividad'] = time();
}

// Variables de sesión
$id_user = $_SESSION['id_usuario'] ?? null;
$nom_user = $_SESSION['nom_usuario'] ?? null;
$rol_user = $_SESSION['tipo_usuario'] ?? null;
?>
