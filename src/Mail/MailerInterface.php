<?php

namespace App\Mail;

interface MailerInterface
{
    /**
     * @throws \RuntimeException si falla el envío
     */
    public function send(Email $email): void;
}
