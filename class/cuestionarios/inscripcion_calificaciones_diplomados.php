<?php
header('Content-Type: application/json; charset=utf-8');
error_reporting(0);

require '../conexion.php';
require '../funciones.php';
require '../var_sesion.php';
require __DIR__ . '/../helpers/debug_log.php'; // ajusta la ruta

global $id_user, $nom_user, $rol_user, $mysqli;

/* ===== Permisos ===== */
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

/* ===== Folio ===== */
$folio = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($folio <= 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Folio no válido'
    ]);
    exit;
}

/* ===== Helpers ===== */
function modalidadKeyForColumns($modalidad) {
    $m = mb_strtolower(trim((string)$modalidad), 'UTF-8');
    if ($m === 'presencial') return 'Presencial';
    if ($m === 'videoconferencia') return 'Videoconferencia';
    if ($m === 'en línea' || $m === 'en linea' || $m === 'enlinea') return 'enlinea';
    if (in_array($m, ['híbrido', 'hibrido', 'híbridos', 'hibridos', 'Hibrido', 'Híbrido'], true)) return 'Híbrido';
    if ($m === 'autogestivo' || $m === 'Autogestivo') return 'autogestivo';
    return null;
}

function obtenerNombreUsuario($mysqli, $idUsuario, &$cache) {
    if (!$idUsuario) return null;
    if (isset($cache[$idUsuario])) return $cache[$idUsuario];

    $stmt = $mysqli->prepare("SELECT CONCAT_WS(' ', nombre, ape_paterno, ape_materno) AS nombre FROM usuarios WHERE id_usuario = ? LIMIT 1");
    $stmt->bind_param("i", $idUsuario);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res && $res->num_rows > 0 ? $res->fetch_assoc() : null;
    $stmt->close();

    $cache[$idUsuario] = $row ? $row['nombre'] : null;
    return $cache[$idUsuario];
}

/* Ligas para m{mod}_e{pos}_liga_{modalidadCol}_{tipo} desde cuestionarios_diplomados */
function obtenerLigasCD(array $cd, int $mod, int $pos, string $modalidadCol) {
    $base = "m{$mod}_e{$pos}_liga_{$modalidadCol}_";
//log_info("obtenerLigasCD base: $base");
    $val = function($v){ return (is_string($v) && strlen(trim($v))>0) ? trim($v) : null; };
    $unica      = isset($cd[$base.'unico'])      ? $val($cd[$base.'unico'])      : null;
    $intermedia = isset($cd[$base.'intermedio']) ? $val($cd[$base.'intermedio']) : null;
    $final      = isset($cd[$base.'final'])      ? $val($cd[$base.'final'])      : null;
    return [$unica, $intermedia, $final];
}

/* Options por modalidad oficial, ocultando tipos que ya existen */
function construirOptionsTipo(array $cd, int $mod, int $pos, string $modalidadCol) {
    // Mapeo de IDs por modalidad y tipo
    $idsModalidad = [
        'Presencial' => [
            'unico'      => '687381',
            'intermedio' => '331867',
            'final'      => '729829'
        ],
        'Videoconferencia' => [
            'unico'      => '343185',
            'intermedio' => '723876',
            'final'      => '245364'
        ],
        'enlinea' => [
            'unico'      => '111984',
            'intermedio' => '497133',
            'final'      => '376914'
        ],
        'Híbrido' => [
            'unico'      => '376914',
            'intermedio' => '376914',
            'final'      => '376914'
        ],
        'autogestivo' => [
            'unico'      => '376914',
            'intermedio' => '376914',
            'final'      => '376914'
        ]
    ];

    // Obtener IDs según la modalidad actual
    $ids = $idsModalidad[$modalidadCol] ?? [
        'unico'      => '0',
        'intermedio' => '0',
        'final'      => '0'
    ];

    $tipos = [
        'unico'      => ['id' => $ids['unico'], 'label' => 'único'],
        'intermedio' => ['id' => $ids['intermedio'], 'label' => 'intermedio'],
        'final'      => ['id' => $ids['final'], 'label' => 'final'],
    ];
    
    $labels = [
        'Presencial' => 'Presencial',
        'Videoconferencia' => 'Videoconferencia',
        'enlinea' => 'Cursos en línea',
        'Híbrido' => 'Híbrido',
        'autogestivo' => 'Autogestivo'
    ];

    list($lu,$li,$lf) = obtenerLigasCD($cd, $mod, $pos, $modalidadCol);

    $opts = '<option value="0" selected>--Selecciona un cuestionario--</option>';
    $parciales = [];
    if ($lu===null) $parciales[] = '<option value="'.$tipos['unico']['id'].'">'.$labels[$modalidadCol].' '.$tipos['unico']['label'].'</option>';
    if ($li===null) $parciales[] = '<option value="'.$tipos['intermedio']['id'].'">'.$labels[$modalidadCol].' '.$tipos['intermedio']['label'].'</option>';
    if ($lf===null) $parciales[] = '<option value="'.$tipos['final']['id'].'">'.$labels[$modalidadCol].' '.$tipos['final']['label'].'</option>';

    if (!empty($parciales)) {
        $opts .= '<optgroup label="'.$labels[$modalidadCol].'">'.implode('', $parciales).'</optgroup>';
    } else {
        $opts .= '<option value="" disabled>-- Todas las evaluaciones ya han sido generadas --</option>';
    }
    return $opts;
}

/* ===== Traer fila de arranque_diplomado (modalidad y módulos/exp.) ===== */
$stmtA = $mysqli->prepare("SELECT * FROM arranque_diplomado WHERE folio = ? LIMIT 1");
$stmtA->bind_param("i", $folio);
$stmtA->execute();
$resA = $stmtA->get_result();
$ad = $resA && $resA->num_rows > 0 ? $resA->fetch_assoc() : null;
$stmtA->close();

if (!$ad) {
    echo json_encode(['status'=>'error','message'=>'No se encontró arranque del diplomado para ese folio']);
    exit;
}

/* Modalidad oficial del diplomado → clave de columnas en cuestionarios_diplomados */
$modalidadCol = modalidadKeyForColumns($ad['modalidad'] ?? '');
if ($modalidadCol === null) {
    echo json_encode(['status'=>'error','message'=>'El registro de arranque no tiene modalidad válida (Presencial/Videoconferencia/en línea /Híbrido/Autogestivo)']);
    exit;
}

/* ===== Traer fila de cuestionarios_diplomados (ligas existentes) ===== */
$stmtC = $mysqli->prepare("SELECT * FROM cuestionarios_diplomados WHERE folio = ? LIMIT 1");
$stmtC->bind_param("i", $folio);
$stmtC->execute();
$resC = $stmtC->get_result();
$cd = $resC && $resC->num_rows > 0 ? $resC->fetch_assoc() : [];
$stmtC->close();

/* ===== Render ===== */
//$baseUrl = 'https://capacitacioncontinua.tic.unam.mx/sacoc/index.php/';
$baseUrl = 'https://evalua.tic.unam.mx/index.php/';
$labelsModalidad = ['Presencial'=>'Presencial','Videoconferencia'=>'Videoconferencia','enlinea'=>'Cursos en línea', 'Híbrido'=>'Híbrido', 'autogestivo'=>'Autogestivo' ];

$html = '';
$html .= '<style>
.btn-generar { background-color:#28a745; color:#fff; padding:10px 20px; border-radius:4px; font-weight:bold; border:none; }
.btn-generar:hover { background-color:#218838; }
.btn-copiar { background-color:#f8f9fa; color:#495057; border:1px solid #ced4da; padding:5px 10px; border-radius:4px; cursor:pointer; margin-left:5px; font-size:12px; }
.btn-copiar:hover { background-color:#e9ecef; }
.enlace-item { display:flex; align-items:center; margin-bottom:10px; }
.enlace-label { min-width:80px; margin-right:10px; }
.enlace-url { flex-grow:1; margin-right:10px; word-break:break-all; }
.botones-enlace { display:flex; margin-left:10px; }
.accordion-button .badge { margin-left:.5rem; }
</style>';

$html .= '<div class="accordion" id="accordionModulos">';

$cacheUsuarios = [];

/* Render de cada experto dentro de un módulo */
$renderExperto = function(int $pos, int $mod, int $idUsuario, string $modalidadCol, array $cd, &$cacheUsuarios, $mysqli, $baseUrl) {
    if (!$idUsuario) return '';

    $nombre = obtenerNombreUsuario($mysqli, $idUsuario, $cacheUsuarios);
    $nombreSafe = htmlspecialchars($nombre ? $nombre : "Experto {$pos}", ENT_QUOTES, 'UTF-8');

    list($liga_unica, $liga_intermedia, $liga_final) = obtenerLigasCD($cd, $mod, $pos, $modalidadCol);

    $makeFull = function($v) use ($baseUrl) {
        if ($v === null) return [ '#', '[URL]' ];
        $full = $baseUrl . ltrim($v,'/');
        return [ $full, $full ];
    };
    list($hrefUnica, $textUnica)           = $makeFull($liga_unica);
    list($hrefIntermedia, $textIntermedia) = $makeFull($liga_intermedia);
    list($hrefFinal, $textFinal)           = $makeFull($liga_final);

    $options = construirOptionsTipo($cd, $mod, $pos, $modalidadCol);
    $sufijo = "_m{$mod}_e{$pos}";

    return '
    <div class="p-3 border rounded-3 mb-3">
        <div class="row g-2">
            <div class="col-md-6">
                <div class="form-group bottom20">
                    <label class="required">Experto (Posición '.$pos.'):</label>
                    <input type="text" class="form-control" id="experto'.$sufijo.'" value="Mtro. '.$nombreSafe.'" readonly>
                    <input type="hidden" id="idUsuario'.$sufijo.'" value="'.$idUsuario.'">
                    <input type="hidden" id="posicionExperto'.$sufijo.'" value="'.$pos.'">
                    <input type="hidden" id="modulo'.$sufijo.'" value="'.$mod.'">
                    <input type="hidden" id="modalidad'.$sufijo.'" value="'.$modalidadCol.'">
                </div>
            </div>
            <div class="col-md-6">
                <label for="tipoCuest'.$sufijo.'" class="form-label">Tipo de cuestionario</label>
                <select id="tipoCuest'.$sufijo.'" class="form-select">
                    '.$options.'
                </select>
            </div>
        </div>

        <div class="row g-2 mt-3">
            <div class="col-md-6">
                <label for="fechaInicio'.$sufijo.'" class="form-label">Fecha inicio</label>
                <input type="date" id="fechaInicio'.$sufijo.'" name="fechaInicio'.$sufijo.'" class="form-control">
            </div>
            <div class="col-md-6">
                <label for="fechaFin'.$sufijo.'" class="form-label">Fecha fin</label>
                <input type="date" id="fechaFin'.$sufijo.'" name="fechaFin'.$sufijo.'" class="form-control">
            </div>
        </div>

        <div class="enlaces-container mt-4">
            <div class="enlace-item">
                <span class="enlace-label">Única:</span>
                <a href="'.htmlspecialchars($hrefUnica, ENT_QUOTES, "UTF-8").'" target="_blank" class="enlace-url liga-unica">'.$textUnica.'</a>
                <div class="botones-enlace">
                    <button type="button" class="btn-copiar" data-url="'.htmlspecialchars($hrefUnica !== '#' ? $hrefUnica : '', ENT_QUOTES, "UTF-8").'">Copiar liga</button>
                </div>
            </div>
            <div class="enlace-item">
                <span class="enlace-label">Intermedia:</span>
                <a href="'.htmlspecialchars($hrefIntermedia, ENT_QUOTES, "UTF-8").'" target="_blank" class="enlace-url liga-intermedia">'.$textIntermedia.'</a>
                <div class="botones-enlace">
                    <button type="button" class="btn-copiar" data-url="'.htmlspecialchars($hrefIntermedia !== '#' ? $hrefIntermedia : '', ENT_QUOTES, "UTF-8").'">Copiar liga</button>
                </div>
            </div>
            <div class="enlace-item">
                <span class="enlace-label">Final:</span>
                <a href="'.htmlspecialchars($hrefFinal, ENT_QUOTES, "UTF-8").'" target="_blank" class="enlace-url liga-final">'.$textFinal.'</a>
                <div class="botones-enlace">
                    <button type="button" class="btn-copiar" data-url="'.htmlspecialchars($hrefFinal !== '#' ? $hrefFinal : '', ENT_QUOTES, "UTF-8").'">Copiar liga</button>
                </div>
            </div>
        </div>

        <div class="mt-4 text-center">
            <button type="button" id="btnCrearCuest'.$sufijo.'" class="btn btn-generar">Crear</button>
        </div>
    </div>';
};

/* === Iterar módulos 1..20: pintar solo si hay experto 1 o 2 === */
$totalModulos = 0;
for ($mod=1; $mod<=20; $mod++) {
    $fk1 = isset($ad["fk_experto_1_modulo_{$mod}"]) ? intval($ad["fk_experto_1_modulo_{$mod}"]) : 0;
    $fk2 = isset($ad["fk_experto_2_modulo_{$mod}"]) ? intval($ad["fk_experto_2_modulo_{$mod}"]) : 0;
    if (!$fk1 && !$fk2) continue;

    $totalModulos++;

    $headingId = "heading_m{$mod}";
    $collapseId = "collapse_m{$mod}";
    $showClass = ''; // siempre colapsado en el primer render

    $nombreModulo = trim((string)($ad["nombre_modulo_{$mod}"] ?? ''));
    $textoNombreModulo = ($nombreModulo !== '' ? ' — '.htmlspecialchars($nombreModulo, ENT_QUOTES, 'UTF-8') : '');
    $tituloModulo = 'Módulo '.$mod.$textoNombreModulo;

    // Contenido de expertos
    $contenidoMod = '';
    if ($fk1) $contenidoMod .= $renderExperto(1, $mod, $fk1, $modalidadCol, $cd, $cacheUsuarios, $mysqli, $baseUrl);
    if ($fk2) $contenidoMod .= $renderExperto(2, $mod, $fk2, $modalidadCol, $cd, $cacheUsuarios, $mysqli, $baseUrl);

    // Contar pendientes SOLO en modalidad oficial
    $pendientes = 0;
    foreach ([1,2] as $pos) {
        $fk = $pos===1 ? $fk1 : $fk2;
        if (!$fk) continue;
        list($lu,$li,$lf) = obtenerLigasCD($cd, $mod, $pos, $modalidadCol);
        if ($lu===null) $pendientes++;
        if ($li===null) $pendientes++;
        if ($lf===null) $pendientes++;
    }
    $badge = '<span class="badge rounded-pill bg-secondary"></span>';

    $html .= '
    <div class="accordion-item">
      <h2 class="accordion-header" id="'.$headingId.'">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#'.$collapseId.'" aria-expanded="false" aria-controls="'.$collapseId.'">
          '.$tituloModulo.' &nbsp; <small class="text-muted">('.$labelsModalidad[$modalidadCol].')</small> '.$badge.'
        </button>
      </h2>
      <div id="'.$collapseId.'" class="accordion-collapse collapse"
           aria-labelledby="'.$headingId.'" data-bs-parent="#accordionModulos">
        <div class="accordion-body">
            '.$contenidoMod.'
        </div>
      </div>
    </div>';
}

$html .= '</div>'; // fin accordion

if ($totalModulos === 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'No hay expertos registrados en ningún módulo para este folio'
    ]);
    exit;
}

echo json_encode([
    'status' => 'success',
    'data'   => $html
]);
exit;
