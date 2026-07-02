<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use App\Repository\ArranqueDiplomadoModuloExtRepository;

#[ORM\Entity(repositoryClass: ArranqueDiplomadoModuloExtRepository::class)]
#[ORM\Table(name: 'arranque_diplomado_modulo_ext')]
#[ORM\UniqueConstraint(name: 'uq_arranque_modulo', columns: ['id_arranque_diplomado', 'numero_modulo'])]
#[ORM\Index(name: 'idx_arranque', columns: ['id_arranque_diplomado'])]
#[ORM\Index(name: 'idx_modulo', columns: ['numero_modulo'])]
#[ORM\Index(name: 'idx_folio', columns: ['folio'])]
class ArranqueDiplomadoModuloExt
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(name: 'id_arranque_diplomado', type: 'integer')]
    private int $idArranqueDiplomado;

    #[ORM\Column(name: 'numero_modulo', type: 'smallint', options: ['unsigned' => true])]
    private int $numeroModulo; // 1..20

    // NUEVO
    // Lo dejo nullable para que no te rompa inserts si aún no lo llenas.
    // Si SIEMPRE lo tendrás, cámbialo a nullable:false.
    #[ORM\Column(name: 'folio', type: 'integer', nullable: true, options: ['unsigned' => true])]
    private ?int $folio = null;

    #[ORM\Column(name: 'hora_inicio', type: 'time', nullable: true)]
    private ?\DateTimeInterface $horaInicio = null;

    #[ORM\Column(name: 'hora_fin', type: 'time', nullable: true)]
    private ?\DateTimeInterface $horaFin = null;

    public function getId(): ?int { return $this->id; }

    public function getIdArranqueDiplomado(): int { return $this->idArranqueDiplomado; }
    public function setIdArranqueDiplomado(int $idArranqueDiplomado): self {
        $this->idArranqueDiplomado = $idArranqueDiplomado;
        return $this;
    }

    public function getNumeroModulo(): int { return $this->numeroModulo; }
    public function setNumeroModulo(int $numeroModulo): self {
        $this->numeroModulo = $numeroModulo;
        return $this;
    }

    public function getFolio(): ?int { return $this->folio; }
    public function setFolio(?int $folio): self {
        $this->folio = $folio;
        return $this;
    }

    public function getHoraInicio(): ?\DateTimeInterface { return $this->horaInicio; }
    public function setHoraInicio(?\DateTimeInterface $horaInicio): self {
        $this->horaInicio = $horaInicio;
        return $this;
    }

    public function getHoraFin(): ?\DateTimeInterface { return $this->horaFin; }
    public function setHoraFin(?\DateTimeInterface $horaFin): self {
        $this->horaFin = $horaFin;
        return $this;
    }
}
