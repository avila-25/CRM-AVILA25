<?php

namespace App\Mail;

use PHPMailer\PHPMailer\Exception as PhpMailerException;

class SmtpMailer implements MailerInterface
{
    public function __construct(
        private PhpMailerFactory $factory
    ) {}

    public function send(Email $email): void
    {
        $mailer = $this->factory->create();

        try {
            $toName = $email->getToName() ?? '';
            $mailer->clearAllRecipients();
            $mailer->addAddress($email->getToEmail(), $toName);

            $mailer->isHTML(true);
            $mailer->Subject = $email->getSubject();
            $mailer->Body    = $email->getHtmlBody();

            $textBody = $email->getTextBody()
                ?? 'Tu cliente de correo no soporta HTML.';

            $mailer->AltBody = $textBody;

            $mailer->send();
        } catch (PhpMailerException $e) {
            throw new \RuntimeException(
                'Error enviando correo: ' . $e->getMessage(),
                previous: $e
            );
        }
    }
}
