<?php

use App\Entity\Payment;
use App\Repository\PaymentRepository;
use App\Service\PagolineaClient;
use App\Service\PaymentService;
use App\Mail\MailConfig;
use App\Mail\PhpMailerFactory;
use App\Mail\SmtpMailer;
use App\Notification\PaymentEmailNotifier;

require __DIR__ . '/../../class/helpers/debug_log.php'; // ajusta la ruta
require_once __DIR__ . '/../../vendor/autoload.php';    // Autoload de Composer
require_once __DIR__ . '/../../bootstrap.php';         // Bootstrap que crea $entityManager

header('Content-Type: application/json; charset=utf-8');

//log_info('Generar pago - inicio');

// ---------------------------------------------------------------------
// 1. Leer parámetros de POST y hacer validaciones
// ---------------------------------------------------------------------

// inscripcion_id: debe ser entero >= 1
$inscripcionId = filter_input(
    INPUT_POST,
    'inscripcion_id',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

$tipo = $_POST['tipo'] ?? 'linea'; // 'ficha' | 'linea'

// alumno debe ser un array: alumno[nombre], alumno[email], etc.
$alumnoPost = $_POST['alumno'] ?? null;

$errors = [];

// Validar inscripción
if (!$inscripcionId) {
    $errors[] = 'inscripcion_id es obligatorio y debe ser un entero mayor a 0.';
}

// Validar tipo
$tiposValidos = ['ficha', 'linea'];
if (!in_array($tipo, $tiposValidos, true)) {
    $errors[] = 'tipo debe ser "ficha" o "linea".';
}

// Validar estructura de alumno
if (!is_array($alumnoPost)) {
    $errors[] = 'Los datos del alumno son obligatorios.';
    $alumnoPost = [];
}

// Normalizar datos de alumno
$nombreRaw   = trim($alumnoPost['nombre']   ?? '');
$emailRaw    = trim($alumnoPost['email']    ?? '');
$telefonoRaw = trim($alumnoPost['telefono'] ?? '');
$cursoRaw    = trim($alumnoPost['curso']    ?? '');
$importeRaw  = trim($alumnoPost['importe']  ?? '');

// Si vienen con + en lugar de espacio (por alguna razón), los normalizamos
$nombre = str_replace('+', ' ', $nombreRaw);
$curso  = str_replace('+', ' ', $cursoRaw);

// Validar nombre
if ($nombre === '') {
    $errors[] = 'El nombre del alumno es obligatorio.';
}

// Validar email
if ($emailRaw === '' || !filter_var($emailRaw, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'El email del alumno es obligatorio y debe ser válido.';
}
$email = $emailRaw;

// Validar teléfono (puedes ajustar la regla)
$telefono = preg_replace('/\D+/', '', $telefonoRaw); // deja solo dígitos
if ($telefono === '') {
    $telefono = 8888888888; // Teléfono por defecto si no se proporciona
    //$errors[] = 'El teléfono del alumno es obligatorio.';
}

// Validar curso / concepto
if ($curso === '') {
    $errors[] = 'El curso (concepto) es obligatorio.';
}

// Normalizar y validar importe
// Quitamos posibles símbolos de moneda, comas, espacios
$importeNormalizado = str_replace(['$', ',', ' '], '', $importeRaw);

if ($importeNormalizado === '' || !is_numeric($importeNormalizado)) {
    $errors[] = 'El importe es obligatorio y debe ser numérico.';
} else {
    $importe = (float) $importeNormalizado;
    if ($importe <= 0) {
        $errors[] = 'El importe debe ser mayor a 0.';
    }
}

// Si hubo errores, regresamos 422 con el detalle
if (!empty($errors)) {
    //log_info('Generar pago - errores de validación: ' . implode(' | ', $errors));

    http_response_code(422);
    echo json_encode([
        'ok'      => false,
        'message' => 'Errores de validación',
        'errors'  => $errors,
        'data'    => [
            'inscripcion_id' => $inscripcionId,
            'tipo'           => $tipo,
            'alumno'         => $alumnoPost,
        ],
    ]);
    exit;
}

// Alumno ya validado y normalizado
$alumno = [
    'nombre'   => $nombre,
    'email'    => $email,
    'telefono' => $telefono,
    'curso'    => $curso,
    'importe'  => $importe,
];

//log_info('Generar pago - datos validados correctamente');

// ---------------------------------------------------------------------
// 2. Preparar repositorio y servicios
// ---------------------------------------------------------------------
try {
    /** @var PaymentRepository $paymentRepo */
    $paymentRepo     = $entityManager->getRepository(App\Entity\Payment::class);
    
    $pagolineaClient = new PagolineaClient($_ENV['PAGOLINEA_URL']);
    $paymentService  = new PaymentService($pagolineaClient, $paymentRepo, $entityManager);

    // Instanciar tu stack de email
    $mailConfig  = MailConfig::fromEnv();
    $mailFactory = new PhpMailerFactory($mailConfig);
    $mailer      = new SmtpMailer($mailFactory);

    $notifier = new PaymentEmailNotifier(
        mailer: $mailer,
        pagoLineaUrlBase: $_ENV['BASE_URL'] // viene del .env
    );

    // Verificar duplicado: no puede haber 2 pagos del mismo tipo para la misma inscripción
    if ($paymentRepo->existsByInscripcionAndTipo($inscripcionId, $tipo)) {
        http_response_code(409); // Conflicto
        echo json_encode([
            'ok'      => false,
            'message' => 'Ya existe un pago registrado para esta inscripción con el mismo tipo.',
            'errors'  => ["Ya existe un pago '$tipo' para esta inscripción ($inscripcionId)."]
        ]);
        exit;
    }

    // -----------------------------------------------------------------
    // 3. Crear pago según tipo
    // -----------------------------------------------------------------
    if ($tipo === 'ficha') {
        // Pago tipo ficha
        $payment = $paymentService->crearFicha(
            inscripcionId: $inscripcionId,
            importe: $alumno['importe'],
            concepto: $alumno['curso']
        );

        // Enviar correo con ficha
        $notifier->notifyFicha(
            $payment,
            $alumno['nombre'],
            $alumno['email'],
            $alumno['curso']
        );
    } else {
        // Pago tipo línea
        $payment = $paymentService->crearLinea(
            inscripcionId: $inscripcionId,
            importe: $alumno['importe'],
            nombreAlumno: $alumno['nombre'],
            emailAlumno: $alumno['email'],
            telefono: $alumno['telefono']
        );

        // Enviar correo con link a pago en línea
        $notifier->notifyLinea(
            $payment,
            $alumno['nombre'],
            $alumno['email'],
            $alumno['curso']
        );
    }

    // -----------------------------------------------------------------
    // 4. Respuesta OK
    // -----------------------------------------------------------------
    echo json_encode([
        'ok'     => true,
        'pagoId' => $payment->getId(),
        'tipo'   => $payment->getTipo(),
        'estado' => $payment->getEstado(),
    ]);
} catch (Throwable $e) {
    //log_info('Generar pago - EXCEPTION: ' . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'ok'    => false,
        'error' => $e->getMessage(),
    ]);
}
