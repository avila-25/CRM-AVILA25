<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '../../class/conexion.php';
require '../../class/funciones.php';
require '../../class/var_sesion.php';

global $id_user;
global $nom_user;
global $rol_user;
global $mysqli;

$resp = [];

// Sanitiza/asegura el parámetro
$id = isset($_REQUEST["id"]) ? (int)$_REQUEST["id"] : 0;

// Validación de rol
if (
    $id_user == null || $id_user == '' ||
    $nom_user == null || $nom_user == '' ||
    $rol_user == null || $rol_user == '' ||
    $rol_user == 2 || $rol_user == 4 || $rol_user == 5 ||
    $rol_user == 6 || $rol_user == 7 || $rol_user == 8
) {
    header("Location: ../index.php");
    die();
}

// Query
$sql = "
SELECT
    ac.folio,
    p.nombre,
    p.apellido_paterno,
    p.apellido_materno,
    p.id_participante,
    id.recursador,  
    id.observaciones,
    -- nombres de módulos
    ac.nombre_modulo_1, ac.nombre_modulo_2, ac.nombre_modulo_3, ac.nombre_modulo_4, ac.nombre_modulo_5,
    ac.nombre_modulo_6, ac.nombre_modulo_7, ac.nombre_modulo_8, ac.nombre_modulo_9, ac.nombre_modulo_10,
    ac.nombre_modulo_11, ac.nombre_modulo_12, ac.nombre_modulo_13, ac.nombre_modulo_14, ac.nombre_modulo_15,
    ac.nombre_modulo_16, ac.nombre_modulo_17, ac.nombre_modulo_18, ac.nombre_modulo_19, ac.nombre_modulo_20,
    -- calificaciones
    id.calificacion_m1, id.calificacion_m2, id.calificacion_m3, id.calificacion_m4, id.calificacion_m5,
    id.calificacion_m6, id.calificacion_m7, id.calificacion_m8, id.calificacion_m9, id.calificacion_m10,
    id.calificacion_m11, id.calificacion_m12, id.calificacion_m13, id.calificacion_m14, id.calificacion_m15,
    id.calificacion_m16, id.calificacion_m17, id.calificacion_m18, id.calificacion_m19, id.calificacion_m20
FROM arranque_diplomado ac
JOIN inscripciones_diplomados id ON ac.folio = id.folio
JOIN participantes p ON p.id_participante = id.fk_id_participante
WHERE id.pagado = 'Si'
  AND ac.estatus = 'abierto'
  AND (id.temporal = 'ninguno' or id.temporal = 'alta')
  AND ac.folio = ?
";

// Ejecutar con prepared statement
if ($stmt = $mysqli->prepare($sql)) {
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        $result = $stmt->get_result();

        $rows = [];
        $nombres_modulos = array_fill(1, 20, null);

        while ($fila = $result->fetch_assoc()) {
            // Captura nombres de módulos (solo la primera fila basta)
            if ($nombres_modulos[1] === null) {
                for ($i = 1; $i <= 20; $i++) {
                    $campoNom = 'nombre_modulo_' . $i;
                    $nombre = isset($fila[$campoNom]) ? trim((string)$fila[$campoNom]) : '';
                    $nombres_modulos[$i] = $nombre !== '' ? $nombre : null;
                }
            }
            $rows[] = $fila;
        }
        $stmt->close();

        $accordion_html = '<div class="accordion" id="accordionModulos">' . PHP_EOL;

        // Helper para construir tabla
        $buildTablaModulo = function (array $rows, int $mod, string $nombreModulo) {

            $campo = 'calificacion_m' . $mod;

            $html  = '<table border="1" style="width:100%; border-collapse: collapse;">';
            $html .= '<div class="text-end mb-2">';
            //Boton de descarga que contendra el nombre del modulo, y que se replicara el for de abajo para cada modulo
            $html .= '<button class="btn-guardar btn-pdf" 
            data-mod="' . $mod . '" 
            data-nombre="' . htmlspecialchars($nombreModulo) . '">
            Descargar
            </button>';
            $html .= '</div>';
            $html .= '<thead style="position: sticky; top: 0; background-color: #f1f1f1;">';
            $html .= '<tr>';
            $html .= '<th style="display:none;">Folio</th>';
            $html .= '<th>Nombre</th>';
            $html .= '<th>Calificación</th>';
            $html .= '</tr>';
            $html .= '</thead><tbody>';

            $contador = 0;
            foreach ($rows as $fila) {
                $rowColor = ($contador % 2 === 0) ? 'background-color: #ffffff;' : 'background-color: #f2f2f2;';

                $nombreCompleto = trim(($fila["nombre"] ?? '') . ' ' . ($fila["apellido_paterno"] ?? '') . ' ' . ($fila["apellido_materno"] ?? ''));

                if (isset($fila["recursador"]) && strtolower($fila["recursador"]) === 'si') {
                    $nombreCompleto .= " (Recursador) " . htmlspecialchars($fila["observaciones"]);
                }

                $valor = isset($fila[$campo]) ? htmlspecialchars($fila[$campo]) : '';

                $html .= '<tr style="' . $rowColor . '">';
                $html .= '<td style="display:none;">' . htmlspecialchars((string)$fila["folio"]) . '</td>';
                $html .= '<td>' . htmlspecialchars($nombreCompleto) . '</td>';
                $html .= '<td><input type="text" id="calificacion_' . $campo . '_' . (int)$fila["id_participante"] . '" value="' . $valor . '" class="calificacion-input"></td>';
                $html .= '</tr>';

                $contador++;
            }

            $html .= '</tbody></table>';
            return $html;
        };

        // Construir acordeones solo de módulos con nombre válido
        for ($m = 1; $m <= 20; $m++) {
            if ($nombres_modulos[$m] === null) {
                continue; // Saltar módulos sin nombre
            }

            $headingId = 'heading_m' . $m;
            $collapseId = 'collapse_m' . $m;
            $tituloModulo = 'Módulo ' . $m . ' — ' . htmlspecialchars($nombres_modulos[$m]);

            $accordion_html .= '  <div class="accordion-item">' . PHP_EOL;
            $accordion_html .= '    <h2 class="accordion-header" id="' . $headingId . '">' . PHP_EOL;
            $accordion_html .= '      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#' . $collapseId . '" aria-expanded="false" aria-controls="' . $collapseId . '">';
            $accordion_html .= $tituloModulo;
            $accordion_html .= '      </button>' . PHP_EOL;
            $accordion_html .= '    </h2>' . PHP_EOL;
            $accordion_html .= '    <div id="' . $collapseId . '" class="accordion-collapse collapse" aria-labelledby="' . $headingId . '" data-bs-parent="#accordionModulos">' . PHP_EOL;
            $accordion_html .= '      <div class="accordion-body">' . PHP_EOL;

            $accordion_html .= $buildTablaModulo($rows, $m, $nombres_modulos[$m] ?? '') . PHP_EOL;
            $accordion_html .= '      </div>' . PHP_EOL;
            $accordion_html .= '    </div>' . PHP_EOL;
            $accordion_html .= '  </div>' . PHP_EOL;
        }

        $accordion_html .= '</div>';

        $resp = array('status' => 'success', 'data' => $accordion_html);
    } else {
        $stmt->close();
        $resp = array('status' => 'error', 'message' => 'Error al ejecutar la consulta.');
    }
} else {
    $resp = array('status' => 'error', 'message' => 'No se pudo preparar la consulta.');
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode($resp);


