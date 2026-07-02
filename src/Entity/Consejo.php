<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'consejo')]
class Consejo
{
    public function __construct()
    {
        $this->fechaCreacion = new \DateTimeImmutable();
    }
    #[ORM\Id]
    #[ORM\Column(name: 'id_consejo', type: 'integer')]
    private int $id;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $nombre = null;

    #[ORM\Column(name: 'fecha_inicio', type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $fechaInicio = null;

    #[ORM\Column(name: 'fecha_termino', type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $fechaTermino = null;

    // Si "vigente" es tipo bandera, ideal sería boolean/tinyint, pero lo dejo string como pediste
    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $vigente = null;

    // LONGTEXT en MySQL
    #[ORM\Column(type: 'text', nullable: true, options: ['length' => 4294967295])]
    private ?string $observaciones = null;

    // TIMESTAMP DEFAULT current_timestamp()
    #[ORM\Column(name: 'fecha_creacion', type: 'datetime_immutable')]
    private \DateTimeImmutable $fechaCreacion;

    #[ORM\PrePersist]
    public function prePersist(): void
    {
        if (!isset($this->fechaCreacion)) {
            $this->fechaCreacion = new \DateTimeImmutable();
        }
    }

    public function getId(): int { return $this->id; }
    public function setId(int $id): self { $this->id = $id; return $this; }

    public function getNombre(): ?string { return $this->nombre; }
    public function setNombre(?string $nombre): self { $this->nombre = $nombre; return $this; }

    public function getFechaInicio(): ?\DateTimeImmutable { return $this->fechaInicio; }
    public function setFechaInicio(?\DateTimeImmutable $fechaInicio): self { $this->fechaInicio = $fechaInicio; return $this; }

    public function getFechaTermino(): ?\DateTimeImmutable { return $this->fechaTermino; }
    public function setFechaTermino(?\DateTimeImmutable $fechaTermino): self { $this->fechaTermino = $fechaTermino; return $this; }

    public function getVigente(): ?string { return $this->vigente; }
    public function setVigente(?string $vigente): self { $this->vigente = $vigente; return $this; }

    public function getObservaciones(): ?string { return $this->observaciones; }
    public function setObservaciones(?string $observaciones): self { $this->observaciones = $observaciones; return $this; }

    public function getFechaCreacion(): \DateTimeImmutable { return $this->fechaCreacion; }
    public function setFechaCreacion(\DateTimeImmutable $fechaCreacion): self { $this->fechaCreacion = $fechaCreacion; return $this; }
}
