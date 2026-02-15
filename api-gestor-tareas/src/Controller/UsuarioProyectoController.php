<?php

namespace App\Controller;

use App\Entity\UsuarioProyecto;
use App\Repository\UsuarioRepository;
use App\Repository\ProyectoRepository;
use App\Repository\UsuarioProyectoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api')]
class UsuarioProyectoController extends AbstractController
{
    #[Route('/usuarios/{usuarioId}/proyectos', name: 'api_usuario_proyectos', methods: ['GET'])]
    public function proyectosUsuario(
        int $usuarioId,
        UsuarioRepository $usuarioRepository
    ): JsonResponse {
        $usuario = $usuarioRepository->find($usuarioId);

        if (!$usuario) {
            return $this->json([
                'error' => 'Usuario no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        $proyectos = [];
        foreach ($usuario->getUsuarioProyectos() as $up) {
            $proyectos[] = [
                'proyecto' => [
                    'id' => $up->getProyecto()->getId(),
                    'nombre' => $up->getProyecto()->getNombre(),
                    'descripcion' => $up->getProyecto()->getDescripcion()
                ],
                'tarifaPorHora' => (float)$up->getTarifaPorHora(),
                'fechaAsignacion' => $up->getFechaAsignacion()->format('Y-m-d H:i:s')
            ];
        }

        return $this->json([
            'usuario' => [
                'id' => $usuario->getId(),
                'nombre' => $usuario->getNombre()
            ],
            'proyectos' => $proyectos,
            'total' => count($proyectos)
        ]);
    }

    #[Route('/proyectos/{proyectoId}/usuarios', name: 'api_proyecto_usuarios', methods: ['GET'])]
    public function usuariosProyecto(
        int $proyectoId,
        ProyectoRepository $proyectoRepository
    ): JsonResponse {
        $proyecto = $proyectoRepository->find($proyectoId);

        if (!$proyecto) {
            return $this->json([
                'error' => 'Proyecto no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        $usuarios = [];
        foreach ($proyecto->getUsuarioProyectos() as $up) {
            $usuarios[] = [
                'usuario' => [
                    'id' => $up->getUsuario()->getId(),
                    'nombre' => $up->getUsuario()->getNombre(),
                    'email' => $up->getUsuario()->getEmail()
                ],
                'tarifaPorHora' => (float)$up->getTarifaPorHora(),
                'fechaAsignacion' => $up->getFechaAsignacion()->format('Y-m-d H:i:s')
            ];
        }

        return $this->json([
            'proyecto' => [
                'id' => $proyecto->getId(),
                'nombre' => $proyecto->getNombre()
            ],
            'usuarios' => $usuarios,
            'total' => count($usuarios)
        ]);
    }

    #[Route('/usuarios/{usuarioId}/proyectos', name: 'api_asignar_usuario_proyecto', methods: ['POST'])]
    public function asignarUsuarioProyecto(
        int $usuarioId,
        Request $request,
        UsuarioRepository $usuarioRepository,
        ProyectoRepository $proyectoRepository,
        UsuarioProyectoRepository $usuarioProyectoRepository,
        EntityManagerInterface $em,
        ValidatorInterface $validator
    ): JsonResponse {
        $usuario = $usuarioRepository->find($usuarioId);

        if (!$usuario) {
            return $this->json([
                'error' => 'Usuario no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return $this->json([
                'error' => 'Datos inválidos'
            ], Response::HTTP_BAD_REQUEST);
        }

        $proyecto = $proyectoRepository->find($data['proyectoId'] ?? 0);
        if (!$proyecto) {
            return $this->json([
                'error' => 'Proyecto no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        // Verificar si ya existe la asignación
        $existente = $usuarioProyectoRepository->findOneBy([
            'usuario' => $usuario,
            'proyecto' => $proyecto
        ]);

        if ($existente) {
            return $this->json([
                'error' => 'El usuario ya está asignado a este proyecto'
            ], Response::HTTP_CONFLICT);
        }

        $usuarioProyecto = new UsuarioProyecto();
        $usuarioProyecto->setUsuario($usuario);
        $usuarioProyecto->setProyecto($proyecto);
        $usuarioProyecto->setTarifaPorHora($data['tarifaPorHora'] ?? '0');

        $errors = $validator->validate($usuarioProyecto);

        if (count($errors) > 0) {
            $errorsArray = [];
            foreach ($errors as $error) {
                $errorsArray[$error->getPropertyPath()] = $error->getMessage();
            }
            return $this->json([
                'error' => 'Errores de validación',
                'detalles' => $errorsArray
            ], Response::HTTP_BAD_REQUEST);
        }

        $em->persist($usuarioProyecto);
        $em->flush();

        return $this->json([
            'mensaje' => 'Usuario asignado al proyecto exitosamente',
            'asignacion' => [
                'usuario' => [
                    'id' => $usuario->getId(),
                    'nombre' => $usuario->getNombre()
                ],
                'proyecto' => [
                    'id' => $proyecto->getId(),
                    'nombre' => $proyecto->getNombre()
                ],
                'tarifaPorHora' => (float)$usuarioProyecto->getTarifaPorHora(),
                'fechaAsignacion' => $usuarioProyecto->getFechaAsignacion()->format('Y-m-d H:i:s')
            ]
        ], Response::HTTP_CREATED);
    }

    #[Route('/usuarios/{usuarioId}/proyectos/{proyectoId}', name: 'api_actualizar_tarifa', methods: ['PUT'])]
    public function actualizarTarifa(
        int $usuarioId,
        int $proyectoId,
        Request $request,
        UsuarioRepository $usuarioRepository,
        ProyectoRepository $proyectoRepository,
        UsuarioProyectoRepository $usuarioProyectoRepository,
        EntityManagerInterface $em,
        ValidatorInterface $validator
    ): JsonResponse {
        $usuario = $usuarioRepository->find($usuarioId);
        if (!$usuario) {
            return $this->json([
                'error' => 'Usuario no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        $proyecto = $proyectoRepository->find($proyectoId);
        if (!$proyecto) {
            return $this->json([
                'error' => 'Proyecto no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        $usuarioProyecto = $usuarioProyectoRepository->findOneBy([
            'usuario' => $usuario,
            'proyecto' => $proyecto
        ]);

        if (!$usuarioProyecto) {
            return $this->json([
                'error' => 'Asignación no encontrada'
            ], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (!$data || !isset($data['tarifaPorHora'])) {
            return $this->json([
                'error' => 'Datos inválidos'
            ], Response::HTTP_BAD_REQUEST);
        }

        $usuarioProyecto->setTarifaPorHora($data['tarifaPorHora']);

        $errors = $validator->validate($usuarioProyecto);

        if (count($errors) > 0) {
            $errorsArray = [];
            foreach ($errors as $error) {
                $errorsArray[$error->getPropertyPath()] = $error->getMessage();
            }
            return $this->json([
                'error' => 'Errores de validación',
                'detalles' => $errorsArray
            ], Response::HTTP_BAD_REQUEST);
        }

        $em->flush();

        return $this->json([
            'mensaje' => 'Tarifa actualizada exitosamente',
            'asignacion' => [
                'usuario' => [
                    'id' => $usuario->getId(),
                    'nombre' => $usuario->getNombre()
                ],
                'proyecto' => [
                    'id' => $proyecto->getId(),
                    'nombre' => $proyecto->getNombre()
                ],
                'tarifaPorHora' => (float)$usuarioProyecto->getTarifaPorHora()
            ]
        ]);
    }

    #[Route('/usuarios/{usuarioId}/proyectos/{proyectoId}', name: 'api_desasignar_usuario_proyecto', methods: ['DELETE'])]
    public function desasignarUsuarioProyecto(
        int $usuarioId,
        int $proyectoId,
        UsuarioRepository $usuarioRepository,
        ProyectoRepository $proyectoRepository,
        UsuarioProyectoRepository $usuarioProyectoRepository,
        EntityManagerInterface $em
    ): JsonResponse {
        $usuario = $usuarioRepository->find($usuarioId);
        if (!$usuario) {
            return $this->json([
                'error' => 'Usuario no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        $proyecto = $proyectoRepository->find($proyectoId);
        if (!$proyecto) {
            return $this->json([
                'error' => 'Proyecto no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        $usuarioProyecto = $usuarioProyectoRepository->findOneBy([
            'usuario' => $usuario,
            'proyecto' => $proyecto
        ]);

        if (!$usuarioProyecto) {
            return $this->json([
                'error' => 'Asignación no encontrada'
            ], Response::HTTP_NOT_FOUND);
        }

        $em->remove($usuarioProyecto);
        $em->flush();

        return $this->json([
            'mensaje' => 'Usuario desasignado del proyecto exitosamente'
        ]);
    }
}
