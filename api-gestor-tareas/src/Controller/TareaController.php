<?php

namespace App\Controller;

use App\Entity\Tarea;
use App\Repository\TareaRepository;
use App\Repository\UsuarioRepository;
use App\Repository\ProyectoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/tareas')]
class TareaController extends AbstractController
{
    #[Route('', name: 'api_tareas_index', methods: ['GET'])]
    public function index(TareaRepository $tareaRepository): JsonResponse
    {
        $tareas = $tareaRepository->findAll();

        $tareasData = array_map(function($tarea) {
            return [
                'id' => $tarea->getId(),
                'descripcion' => $tarea->getDescripcion(),
                'horasTrabajadas' => (float)$tarea->getHorasTrabajadas(),
                'valor' => $tarea->getValor(),
                'fechaCreacion' => $tarea->getFechaCreacion()->format('Y-m-d H:i:s'),
                'proyecto' => [
                    'id' => $tarea->getProyecto()->getId(),
                    'nombre' => $tarea->getProyecto()->getNombre()
                ],
                'usuario' => [
                    'id' => $tarea->getUsuario()->getId(),
                    'nombre' => $tarea->getUsuario()->getNombre()
                ]
            ];
        }, $tareas);

        return $this->json([
            'tareas' => $tareasData,
            'total' => count($tareasData)
        ]);
    }

    #[Route('/{id}', name: 'api_tareas_show', methods: ['GET'])]
    public function show(int $id, TareaRepository $tareaRepository): JsonResponse
    {
        $tarea = $tareaRepository->find($id);

        if (!$tarea) {
            return $this->json([
                'error' => 'Tarea no encontrada'
            ], Response::HTTP_NOT_FOUND);
        }

        return $this->json([
            'id' => $tarea->getId(),
            'descripcion' => $tarea->getDescripcion(),
            'horasTrabajadas' => (float)$tarea->getHorasTrabajadas(),
            'valor' => $tarea->getValor(),
            'fechaCreacion' => $tarea->getFechaCreacion()->format('Y-m-d H:i:s'),
            'proyecto' => [
                'id' => $tarea->getProyecto()->getId(),
                'nombre' => $tarea->getProyecto()->getNombre(),
                'descripcion' => $tarea->getProyecto()->getDescripcion()
            ],
            'usuario' => [
                'id' => $tarea->getUsuario()->getId(),
                'nombre' => $tarea->getUsuario()->getNombre(),
                'email' => $tarea->getUsuario()->getEmail()
            ]
        ]);
    }

    #[Route('/usuario/{id}', name: 'api_tareas_usuario', methods: ['GET'])]
    public function obtenerTareasUsuario(
        int $id,
        TareaRepository $tareaRepository,
        UsuarioRepository $usuarioRepository
    ): JsonResponse {
        $usuario = $usuarioRepository->find($id);

        if (!$usuario) {
            return $this->json([
                'error' => 'Usuario no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        $tareas = $tareaRepository->findTareasByUsuario($id);

        $tareasData = array_map(function($tarea) {
            // Obtener la tarifa del usuario en este proyecto
            $usuarioProyecto = $tarea->getUsuario()->getUsuarioProyectos()->filter(
                fn($up) => $up->getProyecto() === $tarea->getProyecto()
            )->first();

            $tarifaPorHora = $usuarioProyecto ? (float)$usuarioProyecto->getTarifaPorHora() : null;

            return [
                'id' => $tarea->getId(),
                'descripcion' => $tarea->getDescripcion(),
                'horasTrabajadas' => (float)$tarea->getHorasTrabajadas(),
                'tarifaPorHora' => $tarifaPorHora,
                'valor' => $tarea->getValor(),
                'fechaCreacion' => $tarea->getFechaCreacion()->format('Y-m-d H:i:s'),
                'proyecto' => [
                    'id' => $tarea->getProyecto()->getId(),
                    'nombre' => $tarea->getProyecto()->getNombre(),
                    'descripcion' => $tarea->getProyecto()->getDescripcion()
                ],
                'usuario' => [
                    'id' => $tarea->getUsuario()->getId(),
                    'nombre' => $tarea->getUsuario()->getNombre(),
                    'email' => $tarea->getUsuario()->getEmail()
                ]
            ];
        }, $tareas);

        return $this->json([
            'usuario' => [
                'id' => $usuario->getId(),
                'nombre' => $usuario->getNombre(),
                'email' => $usuario->getEmail()
            ],
            'tareas' => $tareasData,
            'totalTareas' => count($tareasData)
        ]);
    }

    #[Route('', name: 'api_tareas_create', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $em,
        ValidatorInterface $validator,
        UsuarioRepository $usuarioRepository,
        ProyectoRepository $proyectoRepository
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return $this->json([
                'error' => 'Datos inválidos'
            ], Response::HTTP_BAD_REQUEST);
        }

        $usuario = $usuarioRepository->find($data['usuarioId'] ?? 0);
        if (!$usuario) {
            return $this->json([
                'error' => 'Usuario no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        $proyecto = $proyectoRepository->find($data['proyectoId'] ?? 0);
        if (!$proyecto) {
            return $this->json([
                'error' => 'Proyecto no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        $tarea = new Tarea();
        $tarea->setDescripcion($data['descripcion'] ?? '');
        $tarea->setHorasTrabajadas($data['horasTrabajadas'] ?? '0');
        $tarea->setUsuario($usuario);
        $tarea->setProyecto($proyecto);

        $errors = $validator->validate($tarea);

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

        $em->persist($tarea);
        $em->flush();

        return $this->json([
            'mensaje' => 'Tarea creada exitosamente',
            'tarea' => [
                'id' => $tarea->getId(),
                'descripcion' => $tarea->getDescripcion(),
                'horasTrabajadas' => (float)$tarea->getHorasTrabajadas(),
                'valor' => $tarea->getValor(),
                'fechaCreacion' => $tarea->getFechaCreacion()->format('Y-m-d H:i:s'),
                'proyecto' => [
                    'id' => $proyecto->getId(),
                    'nombre' => $proyecto->getNombre()
                ],
                'usuario' => [
                    'id' => $usuario->getId(),
                    'nombre' => $usuario->getNombre()
                ]
            ]
        ], Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'api_tareas_update', methods: ['PUT'])]
    public function update(
        int $id,
        Request $request,
        TareaRepository $tareaRepository,
        UsuarioRepository $usuarioRepository,
        ProyectoRepository $proyectoRepository,
        EntityManagerInterface $em,
        ValidatorInterface $validator
    ): JsonResponse {
        $tarea = $tareaRepository->find($id);

        if (!$tarea) {
            return $this->json([
                'error' => 'Tarea no encontrada'
            ], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return $this->json([
                'error' => 'Datos inválidos'
            ], Response::HTTP_BAD_REQUEST);
        }

        if (isset($data['descripcion'])) {
            $tarea->setDescripcion($data['descripcion']);
        }

        if (isset($data['horasTrabajadas'])) {
            $tarea->setHorasTrabajadas($data['horasTrabajadas']);
        }

        if (isset($data['usuarioId'])) {
            $usuario = $usuarioRepository->find($data['usuarioId']);
            if (!$usuario) {
                return $this->json([
                    'error' => 'Usuario no encontrado'
                ], Response::HTTP_NOT_FOUND);
            }
            $tarea->setUsuario($usuario);
        }

        if (isset($data['proyectoId'])) {
            $proyecto = $proyectoRepository->find($data['proyectoId']);
            if (!$proyecto) {
                return $this->json([
                    'error' => 'Proyecto no encontrado'
                ], Response::HTTP_NOT_FOUND);
            }
            $tarea->setProyecto($proyecto);
        }

        $errors = $validator->validate($tarea);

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
            'mensaje' => 'Tarea actualizada exitosamente',
            'tarea' => [
                'id' => $tarea->getId(),
                'descripcion' => $tarea->getDescripcion(),
                'horasTrabajadas' => (float)$tarea->getHorasTrabajadas(),
                'valor' => $tarea->getValor(),
                'fechaCreacion' => $tarea->getFechaCreacion()->format('Y-m-d H:i:s'),
                'proyecto' => [
                    'id' => $tarea->getProyecto()->getId(),
                    'nombre' => $tarea->getProyecto()->getNombre()
                ],
                'usuario' => [
                    'id' => $tarea->getUsuario()->getId(),
                    'nombre' => $tarea->getUsuario()->getNombre()
                ]
            ]
        ]);
    }

    #[Route('/{id}', name: 'api_tareas_delete', methods: ['DELETE'])]
    public function delete(
        int $id,
        TareaRepository $tareaRepository,
        EntityManagerInterface $em
    ): JsonResponse {
        $tarea = $tareaRepository->find($id);

        if (!$tarea) {
            return $this->json([
                'error' => 'Tarea no encontrada'
            ], Response::HTTP_NOT_FOUND);
        }

        $em->remove($tarea);
        $em->flush();

        return $this->json([
            'mensaje' => 'Tarea eliminada exitosamente'
        ]);
    }
}
