<?php

namespace App\Controller;

use App\Repository\TareaRepository;
use App\Repository\UsuarioRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TareaWebController extends AbstractController
{
    #[Route('/tareas', name: 'web_tareas_index')]
    public function index(TareaRepository $tareaRepository): Response
    {
        $tareas = $tareaRepository->createQueryBuilder('t')
            ->leftJoin('t.proyecto', 'p')
            ->leftJoin('t.usuario', 'u')
            ->addSelect('p', 'u')
            ->orderBy('t.fechaCreacion', 'DESC')
            ->getQuery()
            ->getResult();

        return $this->render('tarea/index.html.twig', [
            'tareas' => $tareas
        ]);
    }

    #[Route('/tareas/usuario/{id}', name: 'web_tareas_usuario')]
    public function tareasUsuario(int $id, TareaRepository $tareaRepository, UsuarioRepository $usuarioRepository): Response
    {
        $usuario = $usuarioRepository->find($id);

        if (!$usuario) {
            throw $this->createNotFoundException('Usuario no encontrado');
        }

        $tareas = $tareaRepository->findTareasByUsuario($id);

        return $this->render('tarea/usuario.html.twig', [
            'usuario' => $usuario,
            'tareas' => $tareas
        ]);
    }
}
