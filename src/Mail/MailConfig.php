<?php

namespace App\Mail;

class MailConfig
{
    public function __construct(
        private string $host,
        private int $port,
        private string $username,
        private string $password,
        private string $encryption,
        private string $fromEmail,
        private string $fromName,
    ) {}

    public static function fromEnv(): self
    {
        return new self(
            host: $_ENV['SMTP_HOST'],
            port: (int) $_ENV['SMTP_PORT'],
            username: $_ENV['SMTP_USER'],
            password: $_ENV['SMTP_PASS'],
            encryption: $_ENV['SMTP_SECURE'],
            fromEmail: $_ENV['SMTP_FROM'],
            fromName: $_ENV['SMTP_FROM_NAME'],
        );
    }

    public function getHost(): string { return $this->host; }
    public function getPort(): int { return $this->port; }
    public function getUsername(): string { return $this->username; }
    public function getPassword(): string { return $this->password; }
    public function getEncryption(): string { return $this->encryption; }
    public function getFromEmail(): string { return $this->fromEmail; }
    public function getFromName(): string { return $this->fromName; }
}
