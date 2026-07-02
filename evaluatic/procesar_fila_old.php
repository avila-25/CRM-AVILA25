<?php
declare(strict_types=1);

// --- Salida y errores: siempre JSON, sin HTML ---
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', '0'); // No mostrar errores al cliente
ini_set('log_errors', '1');     // Loguearlos en el servidor
error_reporting(E_ALL);

ob_start(); // Captura cualquier echo/var_dump/notice accidental

// --- Config ---
$apiUrl   = 'https://capacitacioncontinua.tic.unam.mx/sacoc/index.php/admin/remotecontrol';
$username = 'valeria';
$password = 'T1qaANvoCVbt';
$urlbaselimeS = ''; // agrega tu base si la necesitas, p.ej. "https://.../index.php/123?lang=es"

// --- Helpers ---
function json_ok(array $data = []): void {
    $buf = ob_get_clean(); // descarta cualquier salida previa
    echo json_encode($data + ['status' => 'ok'], JSON_UNESCAPED_UNICODE);
    exit;
}
function json_err(string $msg, array $extra = [], int $code = 500): void {
    http_response_code($code);
    $buf = ob_get_clean(); // descarta cualquier salida previa
    echo json_encode(['status' => 'error', 'message' => $msg] + $extra, JSON_UNESCAPED_UNICODE);
    exit;
}
function body_json_or_post(): array {
    $raw = file_get_contents('php://input') ?: '';
    $j = $raw ? json_decode($raw, true) : null;
    if (json_last_error() === JSON_ERROR_NONE && is_array($j)) return $j;
    if (!empty($_POST)) return $_POST;
    return [];
}

// Llamada JSON-RPC a LimeSurvey RC2
function callLimeSurvey(string $method, array $params = []) {
    global $apiUrl;
    $request = json_encode(['method' => $method, 'params' => $params, 'id' => 1], JSON_UNESCAPED_UNICODE);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true); // asegura POST explícito
    curl_setopt($ch, CURLOPT_POSTFIELDS, $request);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // solo si es necesario en dev

    $response = curl_exec($ch);
    if ($response === false) {
        $err = curl_error($ch);
        curl_close($ch);
        return ['error' => "CURL error: $err"];
    }
    $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $decoded = json_decode($response, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        return ['error' => 'Respuesta no JSON de LSRC', 'http' => $http, 'raw' => mb_substr($response, 0, 500)];
    }
    return $decoded;
}

// --- Entrada ---
$datos = body_json_or_post();
if (!$datos || empty($datos['accion'])) {
    json_err('Petición inválida: falta "accion" o body vacío', ['debug' => ['received' => $datos]], 400);
}
$accion = (string)$datos['accion'];

// --- Flujo ---
try {
    switch ($accion) {

        case 'crear': {
            $fechaInicio = ($datos['fechaInicio'] ?? '') . ' 00:00:00';
            $fechaFin    = ($datos['fechaFin'] ?? '') . ' 00:00:00';
            $originalSurveyId = (string)($datos['tipoCuest'] ?? '');

            if (!$originalSurveyId) json_err('Falta tipoCuest', [], 400);

            // 1) Session key
            $session = callLimeSurvey('get_session_key', ['username' => $username, 'password' => $password]);
            if (empty($session['result'])) json_err('Error al obtener session key', ['lsrc' => $session], 502);
            $sessionKey = $session['result'];

            // 2) list_surveys
            $surveys = callLimeSurvey('list_surveys', [$sessionKey]);
            if (empty($surveys['result']) || !is_array($surveys['result'])) {
                json_err('list_surveys no devolvió result', ['lsrc' => $surveys], 502);
            }

            $tituloOriginal = null;
            $estado = null;
            foreach ($surveys['result'] as $survey) {
                if ((string)$survey['sid'] === $originalSurveyId) {
                    $tituloOriginal = $survey['surveyls_title'] ?? null;
                    $estado = $survey['active'] ?? null;
                    break;
                }
            }
            if (!$tituloOriginal || $estado === null) {
                json_err('No se pudo obtener el título o el estado de la encuesta (list_surveys)', ['sid' => $originalSurveyId], 404);
            }

            // 3) Nuevo nombre
            $fecha = date('Y-m-d');
            $nuevoNombre = "Clon{$tituloOriginal}{$fecha}";

            // 4) Copiar encuesta
            $copy = callLimeSurvey('copy_survey', [
                $sessionKey,
                $originalSurveyId,
                $nuevoNombre, // newTitle
                $nuevoNombre, // newSurveyName
                '', '', '',   // opciones
                false, false
            ]);
            $newSurveyId = $copy['result']['newsid'] ?? null;
            if (!$newSurveyId) {
                // liberar sesión antes de error
                callLimeSurvey('release_session_key', [$sessionKey]);
                json_err('Error al clonar con copy_survey', ['lsrc' => $copy], 502);
            }

            // 5) URL (si tienes base)
            $surveyURL = $urlbaselimeS ? ($urlbaselimeS . $newSurveyId) : (string)$newSurveyId;

            // 6) Fechas
            $set = callLimeSurvey('set_survey_properties', [
                $sessionKey,
                $newSurveyId,
                ['startdate' => $fechaInicio, 'expires' => $fechaFin]
            ]);

            // 7) Activar
            $activate = callLimeSurvey('activate_survey', [
                'sSessionKey' => $sessionKey,
                'iSurveyID'   => $newSurveyId
            ]);

            // 8) Logout (una sola vez)
            callLimeSurvey('release_session_key', [$sessionKey]);

            json_ok([
                'mensaje'     => $surveyURL,
                'newSurveyId' => $newSurveyId,
                'nuevoNombre' => $nuevoNombre,
                'surveyURL'   => $surveyURL
            ]);
        }

        case 'guardar': {
            $cuestionarioid = (int)($datos['folio'] ?? 0);
            $fechaInicio = ($datos['fechaInicio'] ?? '') . ' 00:00:00';
            $fechaFin    = ($datos['fechaFin'] ?? '') . ' 00:00:00';
            if (!$cuestionarioid) json_err('Falta folio', [], 400);

            $session = callLimeSurvey('get_session_key', ['username' => $username, 'password' => $password]);
            if (empty($session['result'])) json_err('Error al obtener session key', ['lsrc' => $session], 502);
            $sessionKey = $session['result'];

            $surveys = callLimeSurvey('list_surveys', [$sessionKey]);
            if (empty($surveys['result']) || !is_array($surveys['result'])) {
                callLimeSurvey('release_session_key', [$sessionKey]);
                json_err('list_surveys no devolvió result', ['lsrc' => $surveys], 502);
            }

            $tituloOriginal = null;
            $estado = null;
            foreach ($surveys['result'] as $survey) {
                if ((int)$survey['sid'] === $cuestionarioid) {
                    $tituloOriginal = $survey['surveyls_title'] ?? null;
                    $estado = $survey['active'] ?? null;
                    break;
                }
            }
            if (!$tituloOriginal || $estado === null) {
                callLimeSurvey('release_session_key', [$sessionKey]);
                json_err('No se pudo obtener el título o el estado de la encuesta (list_surveys)', ['sid' => $cuestionarioid], 404);
            }

            // Fechas
            $set = callLimeSurvey('set_survey_properties', [
                $sessionKey,
                $cuestionarioid,
                ['startdate' => $fechaInicio, 'expires' => $fechaFin]
            ]);

            // Activar
            $activate = callLimeSurvey('activate_survey', [
                'sSessionKey' => $sessionKey,
                'iSurveyID'   => $cuestionarioid
            ]);

            callLimeSurvey('release_session_key', [$sessionKey]);

            json_ok([
                'mensaje' => "Encuesta actualizada: $cuestionarioid con fecha: $fechaInicio y fecha fin: $fechaFin"
            ]);
        }

        case 'borrar': {
            $cuestionarioid = (int)($datos['folio'] ?? 0);
            if (!$cuestionarioid) json_err('Falta folio', [], 400);

            $session = callLimeSurvey('get_session_key', ['username' => $username, 'password' => $password]);
            if (empty($session['result'])) json_err('Error al obtener session key', ['lsrc' => $session], 502);
            $sessionKey = $session['result'];

            $surveys = callLimeSurvey('list_surveys', [$sessionKey]);
            if (empty($surveys['result']) || !is_array($surveys['result'])) {
                callLimeSurvey('release_session_key', [$sessionKey]);
                json_err('list_surveys no devolvió result', ['lsrc' => $surveys], 502);
            }

            $tituloOriginal = null;
            $estado = null;
            foreach ($surveys['result'] as $survey) {
                if ((int)$survey['sid'] === $cuestionarioid) {
                    $tituloOriginal = $survey['surveyls_title'] ?? null;
                    $estado = $survey['active'] ?? null;
                    break;
                }
            }
            if (!$tituloOriginal || $estado === null) {
                callLimeSurvey('release_session_key', [$sessionKey]);
                json_err('No se pudo obtener el título o el estado de la encuesta (list_surveys)', ['sid' => $cuestionarioid], 404);
            }

            $deleteResult = callLimeSurvey('delete_survey', [
                'sSessionKey' => $sessionKey,
                'iSurveyID'   => $cuestionarioid
            ]);
            callLimeSurvey('release_session_key', [$sessionKey]);

            if (($deleteResult['result']['status'] ?? '') === 'OK') {
                json_ok(['mensaje' => "🗑️ Encuesta con ID $cuestionarioid eliminada correctamente."]);
            } else {
                json_err('Error al eliminar la encuesta', ['lsrc' => $deleteResult], 502);
            }
        }

        default:
            json_err('Acción no soportada', ['accion' => $accion], 400);
    }
} catch (Throwable $e) {
    json_err('Excepción no controlada: ' . $e->getMessage(), [], 500);
}
