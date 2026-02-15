<?php

namespace App\Entity;

use App\Repository\TareaRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TareaRepository::class)]
class Tarea
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank(message: 'La descripción es obligatoria')]
    #[Assert\Length(min: 5, minMessage: 'La descripción debe tener al menos {{ limit }} caracteres')]
    private ?string $descripcion = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    #[Assert\NotBlank(message: 'Las horas trabajadas son obligatorias')]
    #[Assert\Positive(message: 'Las horas trabajadas deben ser un número positivo')]
    private ?string $horasTrabajadas = null;

    #[ORM\ManyToOne(targetEntity: Usuario::class, inversedBy: 'tareas')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Usuario $usuario = null;

    #[ORM\ManyToOne(targetEntity: Proyecto::class, inversedBy: 'tareas')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Proyecto $proyecto = null;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $fechaCreacion = null;

    public function __construct()
    {
        $this->fechaCreacion = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function setDescripcion(string $descripcion): static
    {
        $this->descripcion = $descripcion;
        return $this;
    }

    public function getHorasTrabajadas(): ?string
    {
        return $this->horasTrabajadas;
    }

    public function setHorasTrabajadas(string $horasTrabajadas): static
    {
        $this->horasTrabajadas = $horasTrabajadas;
        return $this;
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

    public function getFechaCreacion(): ?\DateTimeInterface
    {
        return $this->fechaCreacion;
    }

    public function setFechaCreacion(\DateTimeInterface $fechaCreacion): static
    {
        $this->fechaCreacion = $fechaCreacion;
        return $this;
    }

    /**
     * Calcula el valor de la tarea basado en las horas trabajadas y la tarifa del usuario en el proyecto
     */
    public function getValor(): ?float
    {
        $usuarioProyecto = $this->usuario->getUsuarioProyectos()->filter(
            fn($up) => $up->getProyecto() === $this->proyecto
        )->first();

        if ($usuarioProyecto) {
            return (float)$this->horasTrabajadas * (float)$usuarioProyecto->getTarifaPorHora();
        }

        return null;
    }
}
