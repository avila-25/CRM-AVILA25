<?php

namespace App\Notification;

use App\Entity\Payment;
use App\Mail\Email;
use App\Mail\MailerInterface;

class PaymentEmailNotifier
{
    public function __construct(
        private MailerInterface $mailer,
        private string $pagoLineaUrlBase // ej: https://tu-dominio.com/pago_en_linea.php
    ) {}

    /**
     * Notificación por correo para ficha de pago.
     */
    public function notifyFicha(
        Payment $payment,
        string $nombreAlumno,
        string $emailAlumno,
        string $concepto
    ): void {
        $referencia = $payment->getReferencia();
        $pdfUrl     = $payment->getPdfUrlAbs();
        $importe    = number_format($payment->getImporte(), 2, '.', ',');

        $html = "
            <h1>Ficha de pago – {$concepto}</h1>
            <p>Hola {$nombreAlumno},</p>
            <p>Se ha generado tu ficha de pago con la siguiente referencia:</p>
            <p><strong>{$referencia}</strong></p>
            <p>Puedes descargarla en el siguiente enlace:</p>
            <p><a href=\"{$pdfUrl}\" target=\"_blank\">Descargar ficha en PDF</a></p>
            <p>Importe: <strong>\${$importe}</strong> {$payment->getMoneda()}</p>
            <p>Por favor realiza el pago antes de la fecha límite indicada en la ficha.</p>
        ";

        $text = "Hola {$nombreAlumno},\n\n".
                "Se generó tu ficha de pago para {$concepto}.\n".
                "Referencia: {$referencia}\n".
                "Importe: {$importe} {$payment->getMoneda()}\n".
                "PDF: {$pdfUrl}\n";

        $email = Email::simpleHtml(
            toEmail: $emailAlumno,
            subject: "Ficha de pago – {$concepto}",
            htmlBody: $html,
            toName: $nombreAlumno,
            textBody: $text
        );

        $this->mailer->send($email);
    }

    /**
     * Notificación por correo para pago en línea.
     * Envía un enlace a la página que hará el auto-submit del formulario al banco.
     */
    public function notifyLinea(
        Payment $payment,
        string $nombreAlumno,
        string $emailAlumno,
        string $nombreCurso
    ): void {
        $pagoId  = $payment->getId();
        $importe = number_format($payment->getImporte(), 2, '.', ',');
        // Ej: https://tu-dominio.com/pago_en_linea.php?pago_id=123
        //$linkPago = rtrim($this->pagoLineaUrlBase, '/class/pagos/pagosLinea.php') . '?pago_id=' . $pagoId;
        $base = rtrim($this->pagoLineaUrlBase, '/');
        $linkPago = $base . '/class/pagos/pagosLinea.php?pago_id=' . $pagoId;
        // Verificar que la url tenga el uri correcto (por si acaso)

        $html = "
            <h1>Pago en línea – {$nombreCurso}</h1>
            <p>Hola {$nombreAlumno},</p>
            <p>Se ha generado un pago en línea por un importe de
                <strong>\${$importe}</strong> {$payment->getMoneda()}.</p>
            <p>Para completar tu pago, entra al siguiente enlace:</p>
            <p><a href=\"{$linkPago}\">Realizar pago ahora</a></p>
            <p>Serás redirigido al portal de pagos para ingresar los datos de tu tarjeta.</p>
        ";

        $text = "Hola {$nombreAlumno},\n\n".
                "Se generó un pago en línea para {$nombreCurso}.\n".
                "Importe: {$importe} {$payment->getMoneda()}.\n".
                "Para pagar entra a: {$linkPago}\n";

        $email = Email::simpleHtml(
            toEmail: $emailAlumno,
            subject: "Pago en línea – {$nombreCurso}",
            htmlBody: $html,
            toName: $nombreAlumno,
            textBody: $text
        );

        $this->mailer->send($email);
    }
}
