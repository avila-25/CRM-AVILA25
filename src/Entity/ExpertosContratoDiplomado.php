<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use App\Entity\ExpertosContratoNumero;

#[ORM\Entity]
#[ORM\Table(name: 'expertos_contrato_diplomado')]
#[ORM\Index(name: 'IDX_ECC_INFO', columns: ['info_contrato_diplomado_id'])]
#[ORM\Index(name: 'IDX_ECC_CONSEJO', columns: ['consejo_id'])]
#[ORM\Index(name: 'IDX_ECC_USER', columns: ['user_id'])]
class ExpertosContratoDiplomado
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer', options: ['unsigned' => true])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: InfoContratoDiplomado::class, inversedBy: 'expertos')]
    #[ORM\JoinColumn(name: 'info_contrato_diplomado_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?InfoContratoDiplomado $infoContratoDiplomado = null;

    #[ORM\Column(name: 'nombre_experto', type: 'string', length: 255)]
    private string $nombreExperto;

    #[ORM\Column(type: 'decimal', precision: 5, scale: 2)]
    private string $porcentaje = '0.00';

    #[ORM\Column(name: 'fecha_envio', type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $fechaEnvio = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $observaciones = null;

    #[ORM\ManyToOne(targetEntity: Consejo::class)]
    #[ORM\JoinColumn(name: 'consejo_id', referencedColumnName: 'id_consejo', nullable: true, onDelete: 'SET NULL')]
    private ?Consejo $consejo = null;

    #[ORM\Column(name: 'user_id', type: 'integer', nullable: true, options: ['unsigned' => true])]
    private ?int $userId = null;

    // ✅ NUEVO: status varchar(255)
    #[ORM\Column(name: 'status', type: 'string', length: 255)]
    private string $status = 'nuevo';

    #[ORM\OneToOne(mappedBy: 'expertosContratoDiplomado', targetEntity: ExpertosContratoNumero::class, cascade: ['persist', 'remove'])]
    private ?ExpertosContratoNumero $contratoNumero = null;

    #[ORM\Column(name: 'numero_contrato', type: 'integer', nullable: true, options: ['unsigned' => true])]
    private ?int $numeroContrato = null;

    public function getNumeroContrato(): ?int { return $this->numeroContrato; }
    public function setNumeroContrato(?int $numero): self { $this->numeroContrato = $numero; return $this; }

    public function getContratoNumero(): ?ExpertosContratoNumero { return $this->contratoNumero; }

    public function setContratoNumero(?ExpertosContratoNumero $numero): self
    {
        $this->contratoNumero = $numero;
        if ($numero !== null) {
            $numero->setExpertosContratoDiplomado($this);
        }
        return $this;
    }

    public function getId(): ?int { return $this->id; }

    public function getInfoContratoDiplomado(): ?InfoContratoDiplomado { return $this->infoContratoDiplomado; }
    public function setInfoContratoDiplomado(?InfoContratoDiplomado $info): self { $this->infoContratoDiplomado = $info; return $this; }

    public function getNombreExperto(): string { return $this->nombreExperto; }
    public function setNombreExperto(string $nombreExperto): self { $this->nombreExperto = $nombreExperto; return $this; }

    public function getPorcentaje(): float { return (float)$this->porcentaje; }
    public function setPorcentaje(float $porcentaje): self
    {
        $this->porcentaje = number_format($porcentaje, 2, '.', '');
        return $this;
    }

    public function getFechaEnvio(): ?\DateTimeImmutable { return $this->fechaEnvio; }
    public function setFechaEnvio(?\DateTimeImmutable $fechaEnvio): self { $this->fechaEnvio = $fechaEnvio; return $this; }

    public function getObservaciones(): ?string { return $this->observaciones; }
    public function setObservaciones(?string $observaciones): self { $this->observaciones = $observaciones; return $this; }

    public function getConsejo(): ?Consejo { return $this->consejo; }
    public function setConsejo(?Consejo $consejo): self { $this->consejo = $consejo; return $this; }

    public function getUserId(): ?int { return $this->userId; }
    public function setUserId(?int $userId): self { $this->userId = $userId; return $this; }

    public function getStatus(): string { return $this->status; }
    public function setStatus(string $status): self { $this->status = $status; return $this; }
}
