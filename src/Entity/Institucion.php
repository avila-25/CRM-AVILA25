<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: "instituciones")]
class Institucion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $id = null;

    #[ORM\Column(type: "string", length: 255)]
    private string $nombre_institucion;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
    private ?string $email = null;
    
    #[ORM\Column(type: "string", length: 13, nullable: true)]
    private ?string $rfc  = null;

    public function getId(): ?int { return $this->id; }
    public function getNombreInstitucion(): string { return $this->nombre_institucion; }
    public function setNombreInstitucion(string $t): self { $this->nombre_institucion = $t; return $this; }
    public function getRfc(): ?string { return $this->rfc; }
    public function setRfc(?string $c): self { $this->rfc = $c; return $this; }
    public function getEmail(): ?string { return $this->email; }
    public function setEmail(?string $e): self { $this->email = $e; return $this; }
}
