<?php

namespace App\Service;

class PagolineaClient
{
    public function __construct(
        private string $baseUrl
    ) {}

    /**
     * Llama al WS de pagos con un payload JSON.
     *
     * @throws \RuntimeException si falla cURL o el HTTP no es 200
     */
    public function call(array $payload): array
    {
        $ch = curl_init($this->baseUrl);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE),
            CURLOPT_TIMEOUT        => 30,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err      = curl_error($ch);

        curl_close($ch);

        if ($response === false) {
            throw new \RuntimeException('Error cURL: ' . $err);
        }

        if ($httpCode !== 200) {
            throw new \RuntimeException("HTTP {$httpCode}: {$response}");
        }

        $decoded = json_decode($response, true);

        if (!is_array($decoded)) {
            throw new \RuntimeException('Respuesta no es JSON: ' . $response);
        }

        return $decoded;
    }
}
