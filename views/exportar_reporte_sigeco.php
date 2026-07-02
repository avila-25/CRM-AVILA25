<?php
// 1. Iniciamos el buffer para atrapar cualquier basura o espacio en blanco que rompa el archivo
ob_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

// 2. Incluimos TODOS los archivos base, justo como en tus otros módulos
require '../class/conexion.php';
require '../class/funciones.php';
require '../class/var_sesion.php';

global $mysqli;

// Usamos REQUEST por si el dato llega por POST o GET
$folio = $_REQUEST['folio'] ?? '';

if(empty($folio)) {
    die("Error: No se recibió ningún folio. Regresa e intenta de nuevo.");
}

// 3. Preparamos la consulta SQL
$sql = "
SELECT 
    p.nombre AS Nombre,
    CONCAT(p.apellido_paterno, ' ', p.apellido_materno) AS Apellidos,
    p.curp AS CURP,
    p.rfc AS Codigo_Identidad, 
    p.correo AS Correo_Electronico,
    '' AS Correo_Alterno, 
    '' AS Nivel_Estudio,
    ac.fecha_inicio AS Fecha_Inicio,
    ac.fecha_fin AS Fecha_Termino,
    ic.calificacion AS Calificacion,
    '' AS Nacionalidad,
    '' AS Genero,
    '' AS Fecha_Nacimiento
FROM arranque_cursos ac
INNER JOIN inscripciones_curso ic ON ac.folio = ic.folio
INNER JOIN participantes p ON p.id_participante = ic.fk_id_participante
WHERE ac.folio = ? 
  AND ic.pagado = 'Si'
  AND ac.estatus = 'abierto'
  AND (ic.temporal = 'ninguno' OR ic.temporal = 'alta');
";

$stmt = $mysqli->prepare($sql);

// SI LA BASE DE DATOS FALLA, ESTO TE DIRÁ EXACTAMENTE QUÉ COLUMNA ES EL PROBLEMA
if (!$stmt) {
    die("Error crítico en la consulta SQL: " . $mysqli->error);
}

$stmt->bind_param("i", $folio);
$stmt->execute();
$resultado = $stmt->get_result();

// 4. Limpiamos cualquier "basura" en la pantalla ANTES de mandar a descargar el archivo
ob_end_clean();

// 5. Forzamos la descarga del Excel (CSV)
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Reporte_SIGECO_Folio_' . $folio . '.csv');

$salida = fopen('php://output', 'w');

// BOM para que el Excel lea los acentos perfecto
fprintf($salida, chr(0xEF).chr(0xBB).chr(0xBF));

// Encabezados
fputcsv($salida, array(
    'Nombre*', 'Apellidos*', 'CURP*', 'Codigo de Identidad*', 
    'Correo Electronico*', 'Correo Alterno*', 'Nivel Estudio', 
    'Fecha Inicio', 'Fecha Termino', 'Calificación', 
    'Nacionalidad', 'Género', 'Fecha Nacimiento'
));

// Llenamos el archivo con la info
while ($fila = $resultado->fetch_assoc()) {
    fputcsv($salida, array(
        $fila['Nombre'],
        $fila['Apellidos'],
        $fila['CURP'],
        $fila['Codigo_Identidad'],
        $fila['Correo_Electronico'],
        $fila['Correo_Alterno'],
        $fila['Nivel_Estudio'],
        $fila['Fecha_Inicio'],
        $fila['Fecha_Termino'],
        $fila['Calificacion'],
        $fila['Nacionalidad'],
        $fila['Genero'],
        $fila['Fecha_Nacimiento']
    ));
}

// Cerramos
fclose($salida);
$stmt->close();
$mysqli->close();
exit;
?>