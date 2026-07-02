<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: "contactos")]
class Contactos
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $id = null;

    #[ORM\Column(type: "string", length: 255)]
    private string $nombre;

    #[ORM\Column(type: "string", length: 255)]
    private string $apellido_paterno;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
    private ?string $apellido_materno;

    #[ORM\Column(type: "string", length: 255)]
    private ?string $email = null;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
    private ?string $institucion = null;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
    private ?string $codigo_postal = null;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
    private ?string $telefono = null;
    

    public function getId(): ?int { return $this->id; }
    public function getNombre(): string { return $this->nombre; }
    public function setNombre(string $n): self { $this->nombre = $n; return $this; }
    public function getApellidoPaterno(): string { return $this->apellido_paterno; }
    public function setApellidoPaterno(string $t): self { $this->apellido_paterno = $t; return $this; }
    public function getApellidoMaterno(): ?string { return $this->apellido_materno; }
    public function setApellidoMaterno(?string $t): self { $this->apellido_materno = $t; return $this; }
    public function getEmail(): ?string { return $this->email; }
    public function setEmail(?string $e): self { $this->email = $e; return $this; }
    public function getInstitucion(): ?string { return $this->institucion; }
    public function setInstitucion(?string $i): self { $this->institucion = $i; return $this; }
    public function getCodigoPostal(): ?string { return $this->codigo_postal; }
    public function setCodigoPostal(?string $c): self { $this->codigo_postal = $c; return $this; }
    public function getTelefono(): ?string { return $this->telefono; }
    public function setTelefono(?string $t): self { $this->telefono = $t; return $this; }
}
