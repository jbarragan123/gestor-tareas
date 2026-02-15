<?php

namespace App\Entity;

use App\Repository\UsuarioProyectoRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UsuarioProyectoRepository::class)]
#[ORM\UniqueConstraint(name: 'usuario_proyecto_unique', columns: ['usuario_id', 'proyecto_id'])]
class UsuarioProyecto
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Usuario::class, inversedBy: 'usuarioProyectos')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'El usuario es obligatorio')]
    private ?Usuario $usuario = null;

    #[ORM\ManyToOne(targetEntity: Proyecto::class, inversedBy: 'usuarioProyectos')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'El proyecto es obligatorio')]
    private ?Proyecto $proyecto = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    #[Assert\NotBlank(message: 'La tarifa por hora es obligatoria')]
    #[Assert\Positive(message: 'La tarifa debe ser un número positivo')]
    private ?string $tarifaPorHora = null;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $fechaAsignacion = null;

    public function __construct()
    {
        $this->fechaAsignacion = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsuario(): ?Usuario
    {
        return $this->usuario;
    }

    public function setUsuario(?Usuario $usuario): static
    {
        $this->usuario = $usuario;
        return $this;
    }

    public function getProyecto(): ?Proyecto
    {
        return $this->proyecto;
    }

    public function setProyecto(?Proyecto $proyecto): static
    {
        $this->proyecto = $proyecto;
        return $this;
    }

    public function getTarifaPorHora(): ?string
    {
        return $this->tarifaPorHora;
    }

    public function setTarifaPorHora(string $tarifaPorHora): static
    {
        $this->tarifaPorHora = $tarifaPorHora;
        return $this;
    }

    public function getFechaAsignacion(): ?\DateTimeInterface
    {
        return $this->fechaAsignacion;
    }

    public function setFechaAsignacion(\DateTimeInterface $fechaAsignacion): static
    {
        $this->fechaAsignacion = $fechaAsignacion;
        return $this;
    }
}
