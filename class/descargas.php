<?php
// Ensure database connection is included
require_once 'conexion.php'; // Make sure this path is correct

// Function to get temario data from database
function obtenerDatosTemario($id) {
    global $conexion; // Use your global database connection
    
    // Sanitize input
    $id = intval($id);
    
    // Prepared statement to prevent SQL injection
    $query = "SELECT * FROM cursos WHERE id = ? AND estado = 'validado'";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        die("No se encontró el temario o no está validado.");
    }
    
    return $result->fetch_assoc();
}

// Require necessary libraries
require __DIR__ . '/../vendor/autoload.php';
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

class DocumentGenerator {
    // ... (rest of the class remains the same as in your original code)
}

// Handle download request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate input
    if (!isset($_POST['download_doc']) || 
        !isset($_POST['format']) || 
        !isset($_POST['id']) || 
        $_POST['estado'] !== 'validado') {
        die("Parámetros inválidos");
    }

    try {
        $temarioData = obtenerDatosTemario($_POST['id']);
        $generator = new DocumentGenerator($temarioData);
        
        if ($_POST['format'] === 'pdf') {
            $generator->generatePDF();
        } elseif ($_POST['format'] === 'word') {
            $generator->generateWord();
        } else {
            die("Formato no válido");
        }
    } catch (Exception $e) {
        die("Error al generar el documento: " . $e->getMessage());
    }
    exit;
}
?>