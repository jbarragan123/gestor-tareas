<?php

namespace App\Repository;

use App\Entity\Tarea;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Tarea>
 */
class TareaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Tarea::class);
    }

    /**
     * Obtiene todas las tareas de un usuario con sus relaciones cargadas
     */
    public function findTareasByUsuario(int $usuarioId): array
    {
        return $this->createQueryBuilder('t')
            ->leftJoin('t.proyecto', 'p')
            ->leftJoin('t.usuario', 'u')
            ->addSelect('p', 'u')
            ->where('t.usuario = :usuarioId')
            ->setParameter('usuarioId', $usuarioId)
            ->orderBy('t.fechaCreacion', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
