<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'info_contrato_curso')]
class InfoContratoCurso
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer', options: ['unsigned' => true])]
    private ?int $id = null;

    #[ORM\Column(name: 'folio_grupo', type: 'integer', options: ['unsigned' => true])]
    private int $folioGrupo;

    #[ORM\Column(name: 'num_contrato', type: 'integer', options: ['unsigned' => true])]
    private int $numContrato;

    #[ORM\Column(name: 'status', type: 'string', length: 50)]
    private string $status = 'nuevo';

    /**
     * Relación 1:N con expertos_contrato_curso
     */
    #[ORM\OneToMany(mappedBy: 'infoContratoCurso', targetEntity: ExpertosContratoCurso::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $expertos;

    public function __construct()
    {
        $this->expertos = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getFolioGrupo(): int { return $this->folioGrupo; }
    public function setFolioGrupo(int $folioGrupo): self { $this->folioGrupo = $folioGrupo; return $this; }

    public function getNumContrato(): int { return $this->numContrato; }
    public function setNumContrato(int $numContrato): self { $this->numContrato = $numContrato; return $this; }

    public function getStatus(): string { return $this->status; }
    public function setStatus(string $status): self { $this->status = $status; return $this; }

    /** @return Collection<int, ExpertosContratoCurso> */
    public function getExpertos(): Collection { return $this->expertos; }

    public function addExperto(ExpertosContratoCurso $experto): self
    {
        if (!$this->expertos->contains($experto)) {
            $this->expertos->add($experto);
            $experto->setInfoContratoCurso($this);
        }
        return $this;
    }

    public function removeExperto(ExpertosContratoCurso $experto): self
    {
        if ($this->expertos->removeElement($experto)) {
            if ($experto->getInfoContratoCurso() === $this) {
                $experto->setInfoContratoCurso(null);
            }
        }
        return $this;
    }
}
