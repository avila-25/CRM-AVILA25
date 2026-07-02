<?php
/**
 * Simple logger estilo Laravel para proyectos PHP nativos (sin clases).
 * - Genera archivos diarios: storage/logs/app-YYYY-MM-DD.log
 * - Helpers: log_debug, log_info, log_warning, log_error, log_var
 */

# Ruta base donde se guardarán los logs
if (!defined('LOG_PATH')) {
    define('LOG_PATH', __DIR__ . '/storage/logs');
}

if (!is_dir(LOG_PATH)) {
    mkdir(LOG_PATH, 0777, true);
}

/**
 * Escribe una línea en el log.
 *
 * @param string $level   Nivel: debug|info|warning|error
 * @param string|mixed $message Mensaje o variable
 * @param array $context  Datos extra (opcional)
 */
function log_message($level, $message, array $context = [])
{
    $dateTime = date('Y-m-d H:i:s');
    $dateFile = date('Y-m-d');

    $file = LOG_PATH . "/app-{$dateFile}.log";

    // Si el mensaje NO es string, lo convertimos
    if (!is_string($message)) {
        $message = var_export($message, true);
    }

    // Si hay contexto, lo convertimos a JSON
    $contextString = '';
    if (!empty($context)) {
        $contextString = ' ' . json_encode($context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    // Formato tipo Laravel:
    // [2025-11-11 10:30:00] local.INFO: Mensaje {"key":"value"}
    $line = sprintf(
        "[%s] local.%s: %s%s%s",
        $dateTime,
        strtoupper($level),
        $message,
        $contextString,
        PHP_EOL
    );

    // Escribir en el archivo
    file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
}

/**
 * Helpers por nivel (como Laravel)
 */

function log_debug($message, array $context = [])
{
    log_message('debug', $message, $context);
}

function log_info($message, array $context = [])
{
    log_message('info', $message, $context);
}

function log_warning($message, array $context = [])
{
    log_message('warning', $message, $context);
}

function log_error($message, array $context = [])
{
    log_message('error', $message, $context);
}

/**
 * Log rápido para ver qué trae una variable en cierto punto.
 *
 * @param mixed  $var
 * @param string $label Etiqueta opcional
 */
function log_var($var, $label = '')
{
    $labelText = $label !== '' ? $label . ' => ' : '';
    $export = var_export($var, true);

    log_message('debug', $labelText . $export);
}
