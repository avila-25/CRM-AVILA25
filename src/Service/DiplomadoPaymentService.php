<?php

namespace App\Service;

use App\Entity\DiplomadoPayment;
use App\Repository\DiplomadoPaymentRepository;
use Doctrine\ORM\EntityManagerInterface;

//require __DIR__ . '/../../class/helpers/debug_log.php';

class DiplomadoPaymentService
{
    public function __construct(
        private PagolineaClient $client,
        private DiplomadoPaymentRepository $repository,
        private EntityManagerInterface $em
    ) {}

    public function crearFicha(
        int $inscripcionId,
        int $parcialidad,
        float $importe,
        string $concepto
    ): DiplomadoPayment {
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

        $payment = DiplomadoPayment::fromFichaResponse(
            diplomadoInscripcionId: $inscripcionId,
            parcialidad: $parcialidad,
            importe: $importe,
            wsRequest: $payload,
            response: $response
        );

        $this->repository->save($payment);
        return $payment;
    }

    public function crearLinea(
        int $inscripcionId,
        int $parcialidad,
        float $importe,
        string $nombreAlumno,
        string $emailAlumno,
        string $telefono
    ): DiplomadoPayment {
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

        $payment = DiplomadoPayment::fromLineaResponse(
            diplomadoInscripcionId: $inscripcionId,
            parcialidad: $parcialidad,
            importe: $importe,
            wsRequest: $payload,
            response: $response
        );

        $this->repository->save($payment);
        return $payment;
    }

    public function consultarYActualizarEstado(DiplomadoPayment $payment): array
    {
        // Si ya está pagado, no consultes al WS (evita llamadas)
        if (strtolower($payment->getEstado()) === 'pagado') {
            return $payment->getWsResponse();
        }

        $payload = ['modo' => 'consulta'];

        if ($payment->getTipo() === 'ficha') {
            $ref = $payment->getReferencia();
            if (!$ref) throw new \RuntimeException('La ficha no tiene referencia.');
            $payload['referencia'] = $ref;
        } else {
            $orden = $payment->getOrdenLocal();
            if (!$orden) throw new \RuntimeException('El pago en línea no tiene orden_local.');
            $payload['id'] = $orden;
        }

        $response = $this->client->call($payload);

        if (!($response['ok'] ?? false)) {
            throw new \RuntimeException('Error en consulta: ' . json_encode($response));
        }
        log_info("------");
        log_info("Consultar WS pago_id={$payment->getId()} tipo={$payment->getTipo()} estado={$payment->getEstado()}");
        log_info('Respuesta consulta WS:', $response);
        log_info("------");

        $estadoAnterior = strtolower($payment->getEstado());

        $estadoExterno = $response['estado'] ?? 'desconocido';
        $payment->setEstado($estadoExterno);

        $esPagado = in_array(strtolower($estadoExterno), ['pagado', 'liquidado', 'aprobado'], true)
            || ($response['pagado'] ?? false) === true;

        if ($esPagado) {
            $payment->marcarPagado();
        }
        $payment->setWsConsulta($response);
        $payment->setWsConsultaEn(new \DateTimeImmutable());

        // aquí también podrías “marcar parcialidad pagada” en otra tabla si lo necesitas
        // SOLO si pasa a pagado (transición)
        // if ($estadoAnterior !== 'pagado' && strtolower($payment->getEstado()) === 'pagado') { ... }

        $this->repository->save($payment);
        return $response;
    }
}
