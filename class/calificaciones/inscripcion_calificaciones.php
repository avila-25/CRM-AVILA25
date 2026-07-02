<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '../conexion.php';
require '../funciones.php';
require '../var_sesion.php';

global $id_user, $nom_user, $rol_user, $mysqli; 

//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){
    header("Location: ../../index.php");
    die();
}

$resp = [];

// No necesitas esta línea si ya estás inicializando $mysqli en el archivo conexion.php
//$mysqli = $conexion->getConexion();  // Este paso ya está hecho dentro de la clase Conexion

// Verificamos si se enviaron las calificaciones por POST
if (isset($_POST['calificaciones'])) {
    // Decodificamos el JSON recibido
    $calificaciones = json_decode($_POST['calificaciones'], true);

    // Recorrer las calificaciones y actualizar la base de datos
    foreach ($calificaciones as $calif) {
        // Obtenemos los datos del array
        $folio = $calif['folio'];
        $idParticipante = $calif['idParticipante'];
        $calificacion = $calif['calificacion'];

        // Preparar la consulta de actualización
        $stmt = $mysqli->prepare("UPDATE inscripciones_curso SET calificacion = ? WHERE folio = ? AND fk_id_participante = ?");
        $stmt->bind_param("ssi", $calificacion, $folio, $idParticipante);  // 'ssi' significa: string, string, integer

        // Ejecutar la consulta
        if ($stmt->execute()) {
            $response = "Calificación actualizada correctamente para el participante ID $idParticipante, Folio $folio.";
        } else {
            $response = "Error al actualizar la calificación para el participante ID $idParticipante, Folio $folio.";
        }

        // Cerrar la declaración
        $stmt->close();
    }

    // Enviar respuesta de éxito o error
    echo $response;

} else {
    // Si no se reciben datos
    echo "No se recibieron calificaciones.";
}


?>
