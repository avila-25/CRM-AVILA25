<?php

namespace App\UseCase;

use App\Mail\Email;
use App\Mail\MailerInterface;

class SendWelcomeEmail
{
    public function __construct(
        private MailerInterface $mailer
    ) {}

    public function handle(string $toEmail, string $toName): void
    {
        $html = "
            <h1>¡Bienvenido, {$toName}!</h1>
            <p>Gracias por registrarte en nuestra plataforma.</p>
        ";

        $text = "Bienvenido, {$toName}! Gracias por registrarte en nuestra plataforma.";

        $email = Email::simpleHtml(
            toEmail: $toEmail,
            subject: 'Bienvenido a la plataforma',
            htmlBody: $html,
            toName: $toName,
            textBody: $text
        );

        $this->mailer->send($email);
    }
}
