<?php

namespace App\Mail;

use PHPMailer\PHPMailer\PHPMailer;

class PhpMailerFactory
{
    public function __construct(private MailConfig $config)
    {
    }

    public function create(): PHPMailer
    {
        $mail = new PHPMailer(true);

        // Config básica desde MailConfig
        $mail->isSMTP();
        $mail->Host       = $this->config->getHost();
        $mail->SMTPAuth   = true;
        $mail->Username   = $this->config->getUsername();
        $mail->Password   = $this->config->getPassword();
        $mail->SMTPSecure = $this->config->getEncryption();
        $mail->Port       = $this->config->getPort();
        $mail->CharSet    = 'UTF-8';
        $mail->setLanguage('es');

        $mail->setFrom(
            $this->config->getFromEmail(),
            $this->config->getFromName()
        );

        return $mail;
    }
}
