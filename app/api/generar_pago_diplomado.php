<?php

use App\Entity\DiplomadoPayment;
use App\Repository\DiplomadoPaymentRepository;
use App\Service\PagolineaClient;
use App\Service\DiplomadoPaymentService;
use App\Mail\MailConfig;
use App\Mail\PhpMailerFactory;
use App\Mail\SmtpMailer;
use App\Notification\DiplomadoPaymentEmailNotifier;

require __DIR__ . '/../../class/helpers/debug_log.php';
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$errors = [];

// ✅ soporta ambos nombres
$inscripcionId = (int)($_POST['diplomado_inscripcion_id'] ?? $_POST['inscripcion_id'] ?? 0);
$tipo          = $_POST['tipo'] ?? 'linea'; // ficha|linea
$parcialidad   = (int)($_POST['parcialidad'] ?? 0);
$alumnoPost    = $_POST['alumno'] ?? null;

if ($inscripcionId <= 0) $errors[] = 'inscripcion_id es obligatorio.';
if ($parcialidad < 1 || $parcialidad > 3) $errors[] = 'parcialidad debe ser 1..3.';
if (!in_array($tipo, ['ficha','linea'], true)) $errors[] = 'tipo debe ser ficha o linea.';
if (!is_array($alumnoPost)) $errors[] = 'alumno[...] es obligatorio.';
// ✅ Guard: si la inscripción ya está pagada, no permitas generar pagos
$conn = $entityManager->getConnection();

// Ajusta el nombre exacto de la PK si es distinto:
$sql = "SELECT pagado FROM inscripciones_diplomados WHERE id_inscripciones_diplomados = :id LIMIT 1";
$pagado = $conn->fetchOne($sql, ['id' => $inscripcionId]);

if ($pagado === false) {
    http_response_code(404);
    echo json_encode([
        'ok' => false,
        'message' => 'Inscripción no encontrada',
        'errors' => ["No existe inscripciones_diplomados.id_inscripciones_diplomados = {$inscripcionId}"]
    ]);
    exit;
}

if (strtolower(trim((string)$pagado)) === 'si') {
    http_response_code(409);
    echo json_encode([
        'ok' => true,
        'message' => 'La inscripción ya está pagada',
        'errors' => ['No se puede generar un nuevo pago porque el diplomado ya está liquidado.']
    ]);
    exit;
}

$alumnoPost = is_array($alumnoPost) ? $alumnoPost : [];

$nombre = trim(str_replace('+',' ', (string)($alumnoPost['nombre'] ?? '')));
$email  = trim((string)($alumnoPost['email'] ?? ''));
$tel    = preg_replace('/\D+/', '', (string)($alumnoPost['telefono'] ?? ''));
$curso  = trim(str_replace('+',' ', (string)($alumnoPost['curso'] ?? '')));
$importeRaw = str_replace(['$',',',' '], '', (string)($alumnoPost['importe'] ?? ''));

if ($nombre === '') $errors[] = 'alumno[nombre] es obligatorio.';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'alumno[email] inválido.';
if ($curso === '') $errors[] = 'alumno[curso] es obligatorio.';
if ($importeRaw === '' || !is_numeric($importeRaw) || (float)$importeRaw <= 0) $errors[] = 'alumno[importe] inválido.';
$importe = (float)$importeRaw;

if ($tel === '') $tel = '8888888888';

if ($errors) {
    http_response_code(422);
    echo json_encode(['ok'=>false,'message'=>'Errores de validación','errors'=>$errors]);
    exit;
}

try {
    /** @var DiplomadoPaymentRepository $repo */
    $repo = $entityManager->getRepository(DiplomadoPayment::class);

    // ✅ No duplicar misma combinación (inscripción + parcialidad + tipo)
    if ($repo->existsByInscripcionParcialidadTipo($inscripcionId, $parcialidad, $tipo)) {
        http_response_code(409);
        echo json_encode([
            'ok' => false,
            'message' => 'Ya existe un pago para esa parcialidad con ese tipo.',
            'errors' => ["Duplicado: inscripcion=$inscripcionId parcialidad=$parcialidad tipo=$tipo"]
        ]);
        exit;
    }

    // ✅ si ya pagó esa parcialidad (en cualquier tipo), bloquea generar
    $pagosParc = $repo->findByInscripcionAndParcialidad($inscripcionId, $parcialidad);
    foreach ($pagosParc as $p) {
        if (strtolower($p->getEstado()) === 'pagado') {
            http_response_code(409);
            echo json_encode([
                'ok' => false,
                'message' => 'Esta parcialidad ya está pagada.',
                'errors' => ["Ya existe un pago pagado para inscripcion=$inscripcionId parcialidad=$parcialidad"]
            ]);
            exit;
        }
    }

    $pagolineaClient = new PagolineaClient($_ENV['PAGOLINEA_URL']);
    $service = new DiplomadoPaymentService($pagolineaClient, $repo, $entityManager);

    // mail
    $mailConfig  = MailConfig::fromEnv();
    $mailFactory = new PhpMailerFactory($mailConfig);
    $mailer      = new SmtpMailer($mailFactory);

    $notifier = new DiplomadoPaymentEmailNotifier(
        mailer: $mailer,
        pagoLineaUrlBase: $_ENV['BASE_URL']
    );

    if ($tipo === 'ficha') {
        $payment = $service->crearFicha(
            inscripcionId: $inscripcionId,
            parcialidad: $parcialidad,
            importe: $importe,
            concepto: $curso
        );

        $notifier->notifyFicha($payment, $nombre, $email, $curso);

        echo json_encode([
            'ok'=>true,
            'message'=>'Pago generado',
            'pagoId'=>$payment->getId(),
            'tipo'=>$payment->getTipo(),
            'estado'=>$payment->getEstado(),
            'parcialidad'=>$parcialidad,
            'pdf'=>$payment->getPdfUrlAbs(),
        ]);
        exit;
    }

    // linea
    $payment = $service->crearLinea(
        inscripcionId: $inscripcionId,
        parcialidad: $parcialidad,
        importe: $importe,
        nombreAlumno: $nombre,
        emailAlumno: $email,
        telefono: $tel
    );

    $notifier->notifyLinea($payment, $nombre, $email, $curso);

    echo json_encode([
        'ok'=>true,
        'message'=>'Pago generado',
        'pagoId'=>$payment->getId(),
        'tipo'=>$payment->getTipo(),
        'estado'=>$payment->getEstado(),
        'parcialidad'=>$parcialidad,
        'url_pago'=> rtrim($_ENV['BASE_URL'], '/') . '/class/pagos/pagosLinea.php?pago_id=' . $payment->getId(),
    ]);
    exit;

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok'=>false,'message'=>'Error al generar pago','error'=>$e->getMessage()]);
    exit;
}
