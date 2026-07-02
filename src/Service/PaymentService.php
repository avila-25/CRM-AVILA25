<?php

namespace App\Service;

use App\Entity\Payment;
use App\Repository\PaymentRepository;
use Doctrine\ORM\EntityManagerInterface;

class PaymentService
{
    public function __construct(
        private PagolineaClient $client,
        private PaymentRepository $repository,
        private EntityManagerInterface $em
    ) {}

    /**
     * Genera ficha (modo=ficha), crea Payment y lo guarda.
     */
    public function crearFicha(
        int $inscripcionId,
        float $importe,
        string $concepto
    ): Payment {
        $payload = [
            'modo'      => 'ficha',
            'ag_id'     => (int)$_ENV['PAGOLINEA_AG_ID'],
            'sede'      => (int)$_ENV['PAGOLINEA_SEDE'],
            'importe'   => $importe,
            'concepto'  => $concepto,
            'tipo_pago' => $_ENV['PAGOLINEA_TIPO_PAGO_NI'],
        ];

        $response = $this->client->call($payload);

        if (!($response['ok'] ?? false) || ($response['tipo'] ?? '') !== 'ficha') {
            throw new \RuntimeException('Error al generar ficha: ' . json_encode($response));
        }

        $payment = Payment::fromFichaResponse(
            inscripcionId: $inscripcionId,
            importe: $importe,
            wsRequest: $payload,
            response: $response
        );

        $this->repository->save($payment);

        return $payment;
    }

    /**
     * Genera pago en línea (modo=linea), crea Payment y lo guarda.
     */
    public function crearLinea(
        int $inscripcionId,
        float $importe,
        string $nombreAlumno,
        string $emailAlumno,
        string $telefono
    ): Payment {
        $payload = [
            'modo'     => 'linea',
            'ag_id'    => (int)$_ENV['PAGOLINEA_AG_ID'],
            'importe'  => $importe,
            'nombre'   => $nombreAlumno,
            'email'    => $emailAlumno,
            'telefono' => $telefono,
        ];

        $response = $this->client->call($payload);

        if (!($response['ok'] ?? false) || ($response['tipo'] ?? '') !== 'linea') {
            throw new \RuntimeException('Error al generar pago en línea: ' . json_encode($response));
        }

        $payment = Payment::fromLineaResponse(
            inscripcionId: $inscripcionId,
            importe: $importe,
            wsRequest: $payload,
            response: $response
        );

        $this->repository->save($payment);

        return $payment;
    }

    /**
     * Llama al WS en modo=consulta y actualiza estado del Payment.
     */
    public function consultarYActualizarEstado(Payment $payment): array
    {
        $payload = ['modo' => 'consulta'];

        if ($payment->getTipo() === 'ficha') {
            $ref = $payment->getReferencia();
            if (!$ref) {
                throw new \RuntimeException('La ficha no tiene referencia.');
            }
            $payload['referencia'] = $ref;
        } else {
            $orden = $payment->getOrdenLocal();
            if (!$orden) {
                throw new \RuntimeException('El pago en línea no tiene orden_local.');
            }
            $payload['id'] = $orden;
        }

        log_info("------");
        log_info('payload:', $payload);
        log_info("------");

        $response = $this->client->call($payload);

        log_info("------");
        log_info("Consultar WS pago_id={$payment->getId()} tipo={$payment->getTipo()} estado={$payment->getEstado()}");
        log_info('Respuesta consulta WS:', $response);
        log_info("------");

        if (!($response['ok'] ?? false)) {
            throw new \RuntimeException('Error en consulta: ' . json_encode($response));
        }
        
        $estadoAnterior = strtolower($payment->getEstado());

        $estadoExterno = $response['estado'] ?? 'desconocido';
        $payment->setEstado($estadoExterno);

        if (in_array(strtolower($estadoExterno), ['pagado', 'liquidado', 'aprobado'], true) || ($response['pagado'] ?? false) === true) {
            $payment->marcarPagado();
        }

        // ✅ transición a pagado
        $pasoAPagado = ($estadoAnterior !== 'pagado') && (strtolower($payment->getEstado()) === 'pagado');

        if ($pasoAPagado) {
            $this->marcarInscripcionComoPagada(
                inscripcionId: $payment->getInscripcionId(),
                paymentId: (int)$payment->getId(),
                tipo: $payment->getTipo()
            );
        }

        //$payment->setWsResponse($response);
        $this->em->flush();

        return $response;
    }

    private function marcarInscripcionComoPagada(int $inscripcionId, int $paymentId, string $tipo): void
    {
        $conn = $this->em->getConnection();

        // ✅ idempotente: solo actualiza si aún no está pagado
        // Ajusta nombres de columnas a tu tabla real:
        // ejemplo columnas: pagado (0/1), pagado_en, pago_id, pago_tipo
        $sql = "
            UPDATE inscripciones_curso
            SET pagado = 'Si'
            WHERE id_inscripciones_curso  = :inscripcionId
            AND (pagado IS NULL OR pagado = 'No')
        ";

        $conn->executeStatement($sql, [
            'pagoId'        => $paymentId,
            'inscripcionId' => $inscripcionId,
        ]);
    }

}
