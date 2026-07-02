<?php

use Mpdf\Tag\B;

header('Content-Type: application/json; charset=utf-8');
error_reporting(0);

require '../conexion.php';
require '../funciones.php';
require '../var_sesion.php';
//require __DIR__ . '/../helpers/debug_log.php'; // ajusta la ruta

global $id_user, $nom_user, $rol_user, $mysqli;

if (
    $id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || 
    in_array($rol_user, [2,3,4,5,6,7,8])
) {
    echo json_encode([
        'status' => 'error',
        'message' => 'No tiene permisos para ver esta información'
    ]);
    exit;
}

$folio = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($folio <= 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Folio no válido'
    ]);
    exit;
}

// Consulta para obtener todos los expertos incluyendo repetidos
$sql = "
SELECT 
    u.id_usuario,
    CONCAT_WS(' ', u.nombre, u.ape_paterno, u.ape_materno) AS nombre_completo,
    ac.modalidad,
    1 AS posicion_experto
FROM arranque_cursos ac
JOIN usuarios u ON u.id_usuario = ac.fk_usuario_experto_1
WHERE ac.folio = ? AND u.id_usuario IS NOT NULL

UNION ALL

SELECT 
    u.id_usuario,
    CONCAT_WS(' ', u.nombre, u.ape_paterno, u.ape_materno) AS nombre_completo,
    ac.modalidad,
    2 AS posicion_experto
FROM arranque_cursos ac
JOIN usuarios u ON u.id_usuario = ac.fk_usuario_experto_2
WHERE ac.folio = ? AND u.id_usuario IS NOT NULL

UNION ALL

SELECT 
    u.id_usuario,
    CONCAT_WS(' ', u.nombre, u.ape_paterno, u.ape_materno) AS nombre_completo,
    ac.modalidad,
    3 AS posicion_experto
FROM arranque_cursos ac
JOIN usuarios u ON u.id_usuario = ac.fk_usuario_experto_3
WHERE ac.folio = ? AND u.id_usuario IS NOT NULL

UNION ALL

SELECT 
    u.id_usuario,
    CONCAT_WS(' ', u.nombre, u.ape_paterno, u.ape_materno) AS nombre_completo,
    ac.modalidad,
    4 AS posicion_experto
FROM arranque_cursos ac
JOIN usuarios u ON u.id_usuario = ac.fk_usuario_experto_4
WHERE ac.folio = ? AND u.id_usuario IS NOT NULL

UNION ALL

SELECT 
    u.id_usuario,
    CONCAT_WS(' ', u.nombre, u.ape_paterno, u.ape_materno) AS nombre_completo,
    ac.modalidad,
    5 AS posicion_experto
FROM arranque_cursos ac
JOIN usuarios u ON u.id_usuario = ac.fk_usuario_experto_5
WHERE ac.folio = ? AND u.id_usuario IS NOT NULL

ORDER BY posicion_experto
";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("iiiii", $folio, $folio, $folio, $folio, $folio);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'No se encontraron expertos para ese folio'
    ]);
    exit;
}

$expertos = [];
while ($row = $result->fetch_assoc()) {
    $expertos[] = $row;
}

/* ============================
   Traer ligas por folio
   ============================ */
$stmt2 = $mysqli->prepare("SELECT * FROM cuestionarios_cursos WHERE folio = ? LIMIT 1");
$stmt2->bind_param("i", $folio);
$stmt2->execute();
$res2 = $stmt2->get_result();
$cc = $res2 && $res2->num_rows > 0 ? $res2->fetch_assoc() : [];

/**
 * Normaliza la modalidad a las claves que usan las columnas.
 */
function modalidadKeyForColumns($modalidad) {
    $m = mb_strtolower(trim($modalidad), 'UTF-8');
    if ($m === 'presencial') return 'Presencial';
    if ($m === 'videoconferencia') return 'Videoconferencia';
    if ($m === 'en línea' || $m === 'en linea' || $m === 'en línea') return 'enlinea';
    if ($m === 'autogestivo' || $m === 'autogestivo' || $m === 'autogestivo' || $m === 'Autogestivo') return 'autogestivo';
    // NUEVO: híbridos
    if (in_array($m, ['híbrido', 'hibrido', 'híbridos', 'hibridos', 'Hibrido', 'Híbrido'], true)) return 'hibrido';
    return null;
}

/**
 * Obtiene las ligas para un experto específico según su posición
 */
function obtenerLigasPorPosicion(array $cc, int $posicion, string $modalidadCol) {
    $base = "e{$posicion}_liga_{$modalidadCol}_";
    $unica = $cc[$base.'unico'] ?? null;
    $intermedia = $cc[$base.'intermedio'] ?? null;
    $final = $cc[$base.'final'] ?? null;
    //log_info("-----------------------------------------");
    //log_info("Base para posición {$posicion} y modalidad {$modalidadCol}: {$base}");
    //log_info("Ligas crudas para posición {$posicion} y modalidad {$modalidadCol}: ", ['unica' => $unica, 'intermedia' => $intermedia, 'final' => $final]);

    // Sanitizar vacíos a null
    $unica = is_string($unica) && strlen(trim($unica)) > 0 ? trim($unica) : null;
    $intermedia = is_string($intermedia) && strlen(trim($intermedia)) > 0 ? trim($intermedia) : null;
    $final = is_string($final) && strlen(trim($final)) > 0 ? trim($final) : null;

    //log_info("Ligas sanitizadas para posición {$posicion} y modalidad {$modalidadCol}: ", ['unica' => $unica, 'intermedia' => $intermedia, 'final' => $final]);
    return [$unica, $intermedia, $final];
}

$html = '';

// CSS adicional para ligas y botones
$html .= '<style>
.btn-generar { background-color: #28a745; color: white; padding: 10px 20px; border-radius: 4px; font-weight: bold; border: none; }
.btn-generar:hover { background-color: #218838; }
.btn-copiar { background-color: #f8f9fa; color: #495057; border: 1px solid #ced4da; padding: 5px 10px; border-radius: 4px; cursor: pointer; margin-left: 5px; font-size: 12px; }
.btn-copiar:hover { background-color: #e9ecef; }
.enlace-item { display: flex; align-items: center; margin-bottom: 10px; }
.enlace-label { min-width: 80px; margin-right: 10px; }
.enlace-url { flex-grow: 1; margin-right: 10px; word-break: break-all; }
.botones-enlace { display: flex; margin-left: 10px; }
</style>';

// Prefijo para las ligas (concatenar al inicio)
//$baseUrl = 'https://capacitacioncontinua.tic.unam.mx/sacoc/index.php/';
$baseUrl = 'https://evalua.tic.unam.mx/index.php/';

// Comboselect de experto si hay varios
if (count($expertos) > 1) {
    $html .= '<div class="mb-3">
        <label for="selectExperto" class="form-label">Seleccione un experto:</label>
        <select id="selectExperto" class="form-select">
            <option value="" selected>--Elige un experto--</option>';
    
    $contador = 1;
    foreach ($expertos as $row) {
        $nombre = htmlspecialchars($row['nombre_completo'], ENT_QUOTES, 'UTF-8');
        $posicion = $row['posicion_experto'];
        $html .= '<option value="expertBlock_' . $contador . '">Mtro. ' . $nombre . ' (Exp. ' . $posicion . ')</option>';
        $contador++;
    }
    $html .= '</select></div>';
}

// Bloques de expertos
$contador = 1;
foreach ($expertos as $row) {
    $nombre = htmlspecialchars($row['nombre_completo'], ENT_QUOTES, 'UTF-8');
    $id_usuario = $row['id_usuario'];
    $modalidad = strtolower(htmlspecialchars($row['modalidad'], ENT_QUOTES, 'UTF-8'));
    $posicion = $row['posicion_experto'];

    // normalizar modalidad para columnas
    $modalidadCol = modalidadKeyForColumns($modalidad);

    // obtener ligas desde cuestionarios_cursos según posición y modalidad
    $liga_unica = $liga_intermedia = $liga_final = null;

//log_info("Contenido de cuestionarios_cursos (cc): y modalidad ", ['cc' => $cc, 'modalidad' => $modalidadCol]);
    if (!empty($cc) && $posicion !== null && $modalidadCol !== null) {
        //log_info("Obteniendo ligas para posición {$posicion} y modalidad {$modalidadCol}");
        list($liga_unica, $liga_intermedia, $liga_final) = obtenerLigasPorPosicion($cc, $posicion, $modalidadCol);
    }
    //log_info("Ligas obtenidas: ", ['liga_unica' => $liga_unica, 'liga_intermedia' => $liga_intermedia, 'liga_final' => $liga_final]);

    // Concatenar prefijo a las ligas existentes
    $liga_unica_full      = $liga_unica      ? $baseUrl . ltrim($liga_unica, '/')      : null;
    $liga_intermedia_full = $liga_intermedia ? $baseUrl . ltrim($liga_intermedia, '/') : null;
    $liga_final_full      = $liga_final      ? $baseUrl . ltrim($liga_final, '/')      : null;

    // valores para href/texto/data-url
    $hrefUnica = $liga_unica_full ?: '#';
    $hrefIntermedia = $liga_intermedia_full ?: '#';
    $hrefFinal = $liga_final_full ?: '#';

    $textUnica = $liga_unica_full ?: '[URL Única]';
    $textIntermedia = $liga_intermedia_full ?: '[URL Intermedia]';
    $textFinal = $liga_final_full ?: '[URL Final]';

    $sufijo = $contador > 1 ? "_$contador" : "";
    $display = count($expertos) > 1 ? 'display:none;' : 'display:block;';

    // Determinar qué opciones mostrar según las ligas existentes
    $mostrarUnico = empty($liga_unica);
    $mostrarIntermedio = empty($liga_intermedia);
    $mostrarFinal = empty($liga_final);

    $options = '<option value="0" selected>--Selecciona un cuestionario--</option>';

    if ($modalidad === 'presencial') {
        $options .= '<optgroup label="Presencial">';
        if ($mostrarUnico) {
            $options .= '<option value="687381">Presencial único</option>';
        }
        if ($mostrarIntermedio) {
            $options .= '<option value="331867">Presencial intermedio</option>';
        }
        if ($mostrarFinal) {
            $options .= '<option value="729829">Presencial final</option>';
        }
        $options .= '</optgroup>';
    } elseif ($modalidad === 'videoconferencia') {
        $options .= '<optgroup label="Videoconferencia">';
        if ($mostrarUnico) {
            $options .= '<option value="343185">Videoconferencia único</option>';
        }
        if ($mostrarIntermedio) {
            $options .= '<option value="723876">Videoconferencia intermedio</option>';
        }
        if ($mostrarFinal) {
            $options .= '<option value="245364">Videoconferencia final</option>';
        }
        $options .= '</optgroup>';
    } elseif ($modalidad === 'en línea' || $modalidad === 'en linea') {
        $options .= '<optgroup label="Cursos en línea">';
        if ($mostrarUnico) {
            $options .= '<option value="111984">Cursos en línea único</option>';
        }
        if ($mostrarIntermedio) {
            $options .= '<option value="497133">Cursos en línea intermedio</option>';
        }
        if ($mostrarFinal) {
            $options .= '<option value="376914">Cursos en línea final</option>';
        }
        $options .= '</optgroup>';
    } elseif (
        $modalidad === 'híbrido' ||
        $modalidad === 'hibrido' ||
        $modalidad === 'híbridos' ||
        $modalidad === 'hibridos' ||
        $modalidad === 'Híbrido'
    ) {
        $options .= '<optgroup label="Cursos híbridos">';
        if ($mostrarUnico) {
            $options .= '<option value="487494">Cursos híbridos único</option>';
        }
        if ($mostrarIntermedio) {
            $options .= '<option value="632943">Cursos híbridos intermedio</option>';
        }
        if ($mostrarFinal) {
            $options .= '<option value="258616">Cursos híbridos final</option>';
        }
        $options .= '</optgroup>';
    } elseif ($modalidad === 'autogestivo') {
        $options .= '<optgroup label="Cursos autogestivos">';
        if ($mostrarUnico) {
            $options .= '<option value="376914">Cursos autogestivos único</option>';
        }
        if ($mostrarIntermedio) {
            $options .= '<option value="376914">Cursos autogestivos intermedio</option>';
        }
        if ($mostrarFinal) {
            $options .= '<option value="376914">Cursos autogestivos final</option>';
        }
        $options .= '</optgroup>';
    }

    // Si no hay opciones disponibles (todas las ligas ya existen)
    if (strlen($options) <= 60) { // 60 caracteres es el length del option inicial + tags básicos
        $options .= '<option value="" disabled>-- Todas las evaluaciones ya han sido generadas --</option>';
    }

    $html .= '
    <div id="expertBlock_' . $contador . '" class="expert-block" style="' . $display . '">
        <div class="row g-2">
            <div class="col-md-6">
                <div class="form-group bottom20">
                    <label class="required">Experto (Posición ' . $posicion . '):</label>
                    <input type="text" class="form-control" id="experto' . $sufijo . '" value="Mtro. ' . $nombre . '" readonly>
                    <input type="hidden" id="idUsuario' . $sufijo . '" value="' . $id_usuario . '">
                    <input type="hidden" id="modalidad' . $sufijo . '" value="' . $modalidad . '">
                    <input type="hidden" id="posicionExperto' . $sufijo . '" value="' . $posicion . '">
                </div>
            </div>
            <div class="col-md-6">
                <label for="tipoCuest' . $sufijo . '" class="form-label">Tipo de cuestionario</label>
                <select id="tipoCuest' . $sufijo . '" class="form-select">
                    ' . $options . '
                </select>
            </div>
        </div>

        <div class="row g-2 mt-3">
            <div class="col-md-6">
                <label for="fechaInicio' . $sufijo . '" class="form-label">Fecha inicio</label>
                <input type="date" id="fechaInicio' . $sufijo . '" name="fechaInicio' . $sufijo . '" class="form-control">
            </div>
            <div class="col-md-6">
                <label for="fechaFin' . $sufijo . '" class="form-label">Fecha fin</label>
                <input type="date" id="fechaFin' . $sufijo . '" name="fechaFin' . $sufijo . '" class="form-control">
            </div>
        </div>

        <div class="enlaces-container mt-4">
            <div class="enlace-item">
                <span class="enlace-label">Única:</span>
                <a href="' . htmlspecialchars($hrefUnica, ENT_QUOTES, "UTF-8") . '" target="_blank" class="enlace-url liga-unica">' . htmlspecialchars($textUnica, ENT_QUOTES, "UTF-8") . '</a>
                <div class="botones-enlace">
                    <button type="button" class="btn-copiar" data-url="' . htmlspecialchars($liga_unica_full ?: '', ENT_QUOTES, "UTF-8") . '">Copiar liga</button>
                </div>
            </div>
            <div class="enlace-item">
                <span class="enlace-label">Intermedia:</span>
                <a href="' . htmlspecialchars($hrefIntermedia, ENT_QUOTES, "UTF-8") . '" target="_blank" class="enlace-url liga-intermedia">' . htmlspecialchars($textIntermedia, ENT_QUOTES, "UTF-8") . '</a>
                <div class="botones-enlace">
                    <button type="button" class="btn-copiar" data-url="' . htmlspecialchars($liga_intermedia_full ?: '', ENT_QUOTES, "UTF-8") . '">Copiar liga</button>
                </div>
            </div>
            <div class="enlace-item">
                <span class="enlace-label">Final:</span>
                <a href="' . htmlspecialchars($hrefFinal, ENT_QUOTES, "UTF-8") . '" target="_blank" class="enlace-url liga-final">' . htmlspecialchars($textFinal, ENT_QUOTES, "UTF-8") . '</a>
                <div class="botones-enlace">
                    <button type="button" class="btn-copiar" data-url="' . htmlspecialchars($liga_final_full ?: '', ENT_QUOTES, "UTF-8") . '">Copiar liga</button>
                </div>
            </div>
        </div>

        <div class="mt-4 text-center">
            <button type="button" id="btnCrearCuest' . $sufijo . '" class="btn btn-generar">Crear</button>
        </div>
        <hr class="my-4">
    </div>';

    $contador++;
}

echo json_encode([
    'status' => 'success',
    'data' => $html
]);
exit;
