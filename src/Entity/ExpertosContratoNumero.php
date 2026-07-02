<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'expertos_contrato_numero')]
#[ORM\UniqueConstraint(name: 'UNIQ_ECN_NUMERO', columns: ['numero_contrato'])]
#[ORM\UniqueConstraint(name: 'UNIQ_ECN_CURSO', columns: ['expertos_contrato_curso_id'])]
#[ORM\UniqueConstraint(name: 'UNIQ_ECN_DIPLO', columns: ['expertos_contrato_diplomado_id'])]
class ExpertosContratoNumero
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer', options: ['unsigned' => true])]
    private ?int $id = null;

    // DB-generated (DEFAULT NEXT VALUE FOR ...)
    #[ORM\Column(
        name: 'numero_contrato',
        type: 'integer',
        unique: true,
        options: ['unsigned' => true],
        insertable: false,
        updatable: false,
        generated: 'INSERT'
    )]
    private ?int $numeroContrato = null;

    #[ORM\OneToOne(inversedBy: 'contratoNumero', targetEntity: ExpertosContratoCurso::class)]
    #[ORM\JoinColumn(name: 'expertos_contrato_curso_id', referencedColumnName: 'id', nullable: true, onDelete: 'CASCADE')]
    private ?ExpertosContratoCurso $expertosContratoCurso = null;

    #[ORM\OneToOne(inversedBy: 'contratoNumero', targetEntity: ExpertosContratoDiplomado::class)]
    #[ORM\JoinColumn(name: 'expertos_contrato_diplomado_id', referencedColumnName: 'id', nullable: true, onDelete: 'CASCADE')]
    private ?ExpertosContratoDiplomado $expertosContratoDiplomado = null;

    public function getId(): ?int { return $this->id; }
    public function getNumeroContrato(): ?int { return $this->numeroContrato; }

    public function getExpertosContratoCurso(): ?ExpertosContratoCurso { return $this->expertosContratoCurso; }
    public function setExpertosContratoCurso(?ExpertosContratoCurso $ecc): self
    {
        $this->expertosContratoCurso = $ecc;
        if ($ecc !== null) $this->expertosContratoDiplomado = null; // XOR
        return $this;
    }

    public function getExpertosContratoDiplomado(): ?ExpertosContratoDiplomado { return $this->expertosContratoDiplomado; }
    public function setExpertosContratoDiplomado(?ExpertosContratoDiplomado $ecd): self
    {
        $this->expertosContratoDiplomado = $ecd;
        if ($ecd !== null) $this->expertosContratoCurso = null; // XOR
        return $this;
    }
}