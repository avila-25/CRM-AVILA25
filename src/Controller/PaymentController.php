<?php

namespace App\Controller;

use App\Entity\Payment;
use App\Repository\PaymentRepository;
use App\Service\PaymentService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class PaymentController extends AbstractController
{
    #[Route('/pagos/generar', name: 'pagos_generar', methods: ['POST'])]
    public function generar(
        Request $request,
        PaymentService $paymentService
    ): JsonResponse {
        $inscripcionId = (int)$request->request->get('inscripcion_id');
        $tipo          = $request->request->get('tipo', 'linea'); // 'ficha' | 'linea'

        // Aquí deberías cargar los datos del alumno desde tu DB.
        // De momento lo dejo como ejemplo quemado:
        $alumno = [
            'nombre'   => 'Juan Pérez',
            'email'    => 'juan@example.com',
            'telefono' => '5512345678',
            'curso'    => 'Curso X',
            'importe'  => 1234.56,
        ];

        try {
            if ($tipo === 'ficha') {
                $payment = $paymentService->crearFicha(
                    inscripcionId: $inscripcionId,
                    importe: $alumno['importe'],
                    concepto: $alumno['curso']
                );
            } else {
                $payment = $paymentService->crearLinea(
                    inscripcionId: $inscripcionId,
                    importe: $alumno['importe'],
                    nombreAlumno: $alumno['nombre'],
                    emailAlumno: $alumno['email'],
                    telefono: $alumno['telefono']
                );
            }

            return $this->json([
                'ok'     => true,
                'pagoId' => $payment->getId(),
                'tipo'   => $payment->getTipo(),
                'estado' => $payment->getEstado(),
            ]);
        } catch (\Throwable $e) {
            return $this->json([
                'ok'    => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    #[Route('/pagos/consulta/{id}', name: 'pagos_consulta', methods: ['GET'])]
    public function consultar(
        int $id,
        PaymentRepository $repo,
        PaymentService $paymentService
    ): JsonResponse {
        /** @var Payment|null $payment */
        $payment = $repo->find($id);

        if (!$payment) {
            return $this->json(['ok' => false, 'error' => 'Pago no encontrado'], 404);
        }

        try {
            $response = $paymentService->consultarYActualizarEstado($payment);

            return $this->json([
                'ok'      => true,
                'estado'  => $payment->getEstado(),
                'detalle' => $response,
            ]);
        } catch (\Throwable $e) {
            return $this->json([
                'ok'    => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
