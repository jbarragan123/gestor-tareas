<?php

namespace App\Entity;

use App\Repository\ProyectoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ProyectoRepository::class)]
class Proyecto
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'El nombre del proyecto es obligatorio')]
    #[Assert\Length(min: 3, max: 255, minMessage: 'El nombre debe tener al menos {{ limit }} caracteres')]
    private ?string $nombre = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $descripcion = null;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $fechaCreacion = null;

    #[ORM\OneToMany(targetEntity: UsuarioProyecto::class, mappedBy: 'proyecto', orphanRemoval: true)]
    private Collection $usuarioProyectos;

    #[ORM\OneToMany(targetEntity: Tarea::class, mappedBy: 'proyecto')]
    private Collection $tareas;

    public function __construct()
    {
        $this->usuarioProyectos = new ArrayCollection();
        $this->tareas = new ArrayCollection();
        $this->fechaCreacion = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): static
    {
        $this->nombre = $nombre;
        return $this;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function setDescripcion(?string $descripcion): static
    {
        $this->descripcion = $descripcion;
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
     * @return Collection<int, UsuarioProyecto>
     */
    public function getUsuarioProyectos(): Collection
    {
        return $this->usuarioProyectos;
    }

    public function addUsuarioProyecto(UsuarioProyecto $usuarioProyecto): static
    {
        if (!$this->usuarioProyectos->contains($usuarioProyecto)) {
            $this->usuarioProyectos->add($usuarioProyecto);
            $usuarioProyecto->setProyecto($this);
        }
        return $this;
    }

    public function removeUsuarioProyecto(UsuarioProyecto $usuarioProyecto): static
    {
        if ($this->usuarioProyectos->removeElement($usuarioProyecto)) {
            if ($usuarioProyecto->getProyecto() === $this) {
                $usuarioProyecto->setProyecto(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Tarea>
     */
    public function getTareas(): Collection
    {
        return $this->tareas;
    }

    public function addTarea(Tarea $tarea): static
    {
        if (!$this->tareas->contains($tarea)) {
            $this->tareas->add($tarea);
            $tarea->setProyecto($this);
        }
        return $this;
    }

    public function removeTarea(Tarea $tarea): static
    {
        if ($this->tareas->removeElement($tarea)) {
            if ($tarea->getProyecto() === $this) {
                $tarea->setProyecto(null);
            }
        }
        return $this;
    }
}
