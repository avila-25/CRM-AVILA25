<?php

namespace App\Mail;

class Email
{
    public function __construct(
        private string $toEmail,
        private ?string $toName,
        private string $subject,
        private string $htmlBody,
        private ?string $textBody = null
    ) {}

    public function getToEmail(): string
    {
        return $this->toEmail;
    }

    public function getToName(): ?string
    {
        return $this->toName;
    }

    public function getSubject(): string
    {
        return $this->subject;
    }

    public function getHtmlBody(): string
    {
        return $this->htmlBody;
    }

    public function getTextBody(): ?string
    {
        return $this->textBody;
    }

    public static function simpleHtml(
        string $toEmail,
        string $subject,
        string $htmlBody,
        ?string $toName = null,
        ?string $textBody = null
    ): self {
        return new self($toEmail, $toName, $subject, $htmlBody, $textBody);
    }
}
