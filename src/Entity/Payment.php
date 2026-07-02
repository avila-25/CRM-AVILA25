<?php

namespace App\Entity;

use App\Repository\PaymentRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PaymentRepository::class)]
#[ORM\Table(name: 'pagos')]
#[ORM\HasLifecycleCallbacks]
class Payment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer', options: ['unsigned' => true])]
    private ?int $id = null;

    // Relación lógica con tu inscripción/alumno (por ahora solo ID)
    #[ORM\Column(name: 'inscripcion_id', type: 'integer', options: ['unsigned' => true])]
    private int $inscripcionId;

    // 'ficha' | 'linea'
    #[ORM\Column(type: 'string', length: 10)]
    private string $tipo;

    #[ORM\Column(type: 'string', length: 64, nullable: true)]
    private ?string $referencia = null;

    #[ORM\Column(name: 'orden_local', type: 'integer', nullable: true, options: ['unsigned' => true])]
    private ?int $ordenLocal = null;

    #[ORM\Column(type: 'string', length: 50, nullable: true)]
    private ?string $gateway = null;

    #[ORM\Column(name: 'post_url', type: 'string', length: 255, nullable: true)]
    private ?string $postUrl = null;

    #[ORM\Column(name: 'pdf_url_abs', type: 'string', length: 255, nullable: true)]
    private ?string $pdfUrlAbs = null;

    // Doctrine recomienda string para DECIMAL
    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private string $importe;

    #[ORM\Column(type: 'string', length: 3)]
    private string $moneda = 'MXN';

    #[ORM\Column(type: 'string', length: 20)]
    private string $estado = 'nuevo';

    #[ORM\Column(type: 'string', length: 128, nullable: true)]
    private ?string $hmac = null;

    #[ORM\Column(name: 'ws_modo', type: 'string', length: 20)]
    private string $wsModo;

    // JSON completos de lo enviado/recibido al WS
    #[ORM\Column(name: 'ws_request_json', type: 'json')]
    private array $wsRequest = [];

    #[ORM\Column(name: 'ws_response_json', type: 'json')]
    private array $wsResponse = [];

    #[ORM\Column(name: 'creado_en', type: 'datetime_immutable')]
    private \DateTimeImmutable $creadoEn;

    #[ORM\Column(name: 'actualizado_en', type: 'datetime_immutable')]
    private \DateTimeImmutable $actualizadoEn;

    #[ORM\Column(name: 'pagado_en', type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $pagadoEn = null;

    // --------- LIFECYCLE CALLBACKS ---------

    #[ORM\PrePersist]
    public function onPrePersist(): void
    {
        $now = new \DateTimeImmutable();
        $this->creadoEn      = $now;
        $this->actualizadoEn = $now;
    }

    #[ORM\PreUpdate]
    public function onPreUpdate(): void
    {
        $this->actualizadoEn = new \DateTimeImmutable();
    }

    // --------- FACTORÍAS ESTÁTICAS ---------

    public static function fromFichaResponse(
        int $inscripcionId,
        float $importe,
        array $wsRequest,
        array $response
    ): self {
        $p = new self();
        $p->inscripcionId = $inscripcionId;
        $p->tipo          = 'ficha';
        $p->importe       = number_format($importe, 2, '.', '');
        $p->moneda        = 'MXN';
        $p->estado        = 'pendiente';
        $p->referencia    = $response['referencia'] ?? null;
        $p->pdfUrlAbs     = $response['pdf_url_abs'] ?? null;
        $p->wsModo        = $wsRequest['modo'] ?? 'ficha';
        $p->wsRequest     = $wsRequest;
        $p->wsResponse    = $response;

        return $p;
    }

    public static function fromLineaResponse(
        int $inscripcionId,
        float $importe,
        array $wsRequest,
        array $response
    ): self {
        $p = new self();
        $p->inscripcionId = $inscripcionId;
        $p->tipo          = 'linea';
        $p->importe       = number_format($importe, 2, '.', '');
        $p->moneda        = 'MXN';
        $p->estado        = 'pendiente';
        $p->ordenLocal    = isset($response['ordenId_local']) ? (int)$response['ordenId_local'] : null;
        $p->gateway       = $response['gateway'] ?? null;
        $p->postUrl       = $response['post_url'] ?? null;
        $p->hmac          = $response['hmac'] ?? null;
        $p->wsModo        = $wsRequest['modo'] ?? 'linea';
        $p->wsRequest     = $wsRequest;
        $p->wsResponse    = $response;

        return $p;
    }

    // --------- GETTERS / SETTERS ESENCIALES ---------

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getInscripcionId(): int
    {
        return $this->inscripcionId;
    }

    public function setInscripcionId(int $inscripcionId): void
    {
        $this->inscripcionId = $inscripcionId;
    }

    public function getTipo(): string
    {
        return $this->tipo;
    }

    public function getReferencia(): ?string
    {
        return $this->referencia;
    }

    public function getOrdenLocal(): ?int
    {
        return $this->ordenLocal;
    }

    public function getImporte(): float
    {
        return (float)$this->importe;
    }

    public function getMoneda(): string
    {
        return $this->moneda;
    }

    public function getEstado(): string
    {
        return $this->estado;
    }

    public function setEstado(string $estado): void
    {
        $this->estado = $estado;
    }

    public function marcarPagado(?\DateTimeImmutable $cuando = null): void
    {
        $this->estado   = 'pagado';
        $this->pagadoEn = $cuando ?? new \DateTimeImmutable();
    }

    public function getGateway(): ?string
    {
        return $this->gateway;
    }

    public function getPostUrl(): ?string
    {
        return $this->postUrl;
    }

    public function getPdfUrlAbs(): ?string
    {
        return $this->pdfUrlAbs;
    }

    public function getWsRequest(): array
    {
        return $this->wsRequest;
    }

    public function getWsResponse(): array
    {
        return $this->wsResponse;
    }

    public function setWsResponse(array $response): void
    {
        $this->wsResponse = $response;
    }

    public function getCreadoEn(): \DateTimeImmutable
    {
        return $this->creadoEn;
    }

    public function getActualizadoEn(): \DateTimeImmutable
    {
        return $this->actualizadoEn;
    }

    public function getPagadoEn(): ?\DateTimeImmutable
    {
        return $this->pagadoEn;
    }
}
