<?php

namespace App\Notification;

use App\Entity\DiplomadoPayment;
use App\Mail\SmtpMailer;

class DiplomadoPaymentEmailNotifier
{
    public function __construct(
        private SmtpMailer $mailer,
        private string $pagoLineaUrlBase
    ) {}

    private function buildPagoLink(int $pagoId): string
    {
        // ✅ siempre agrega el uri
        return rtrim($this->pagoLineaUrlBase, '/') . '/class/pagos/pagosLineaDiplomado.php?pago_id=' . $pagoId;
    }

    public function notifyLinea(DiplomadoPayment $payment, string $nombre, string $email, string $curso): void
    {
        $link = $this->buildPagoLink((int)$payment->getId());

        // Aquí manda tu correo igual que en PaymentEmailNotifier
        // $this->mailer->send(...)
    }

    public function notifyFicha(DiplomadoPayment $payment, string $nombre, string $email, string $curso): void
    {
        // Igual que tu notifier actual (PDF link etc)
        // $pdf = $payment->getPdfUrlAbs();
    }
}
