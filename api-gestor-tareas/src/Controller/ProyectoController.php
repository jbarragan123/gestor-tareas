<?php

namespace App\Controller;

use App\Entity\Proyecto;
use App\Repository\ProyectoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/proyectos')]
class ProyectoController extends AbstractController
{
    #[Route('', name: 'api_proyectos_index', methods: ['GET'])]
    public function index(ProyectoRepository $proyectoRepository): JsonResponse
    {
        $proyectos = $proyectoRepository->findAll();

        $proyectosData = array_map(function($proyecto) {
            return [
                'id' => $proyecto->getId(),
                'nombre' => $proyecto->getNombre(),
                'descripcion' => $proyecto->getDescripcion(),
                'fechaCreacion' => $proyecto->getFechaCreacion()->format('Y-m-d H:i:s'),
                'cantidadUsuarios' => $proyecto->getUsuarioProyectos()->count(),
                'cantidadTareas' => $proyecto->getTareas()->count()
            ];
        }, $proyectos);

        return $this->json([
            'proyectos' => $proyectosData,
            'total' => count($proyectosData)
        ]);
    }

    #[Route('/{id}', name: 'api_proyectos_show', methods: ['GET'])]
    public function show(int $id, ProyectoRepository $proyectoRepository): JsonResponse
    {
        $proyecto = $proyectoRepository->find($id);

        if (!$proyecto) {
            return $this->json([
                'error' => 'Proyecto no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        return $this->json([
            'id' => $proyecto->getId(),
            'nombre' => $proyecto->getNombre(),
            'descripcion' => $proyecto->getDescripcion(),
            'fechaCreacion' => $proyecto->getFechaCreacion()->format('Y-m-d H:i:s'),
            'cantidadUsuarios' => $proyecto->getUsuarioProyectos()->count(),
            'cantidadTareas' => $proyecto->getTareas()->count()
        ]);
    }

    #[Route('/{id}/tareas', name: 'api_proyectos_tareas', methods: ['GET'])]
    public function tareas(int $id, ProyectoRepository $proyectoRepository): JsonResponse
    {
        $proyecto = $proyectoRepository->find($id);

        if (!$proyecto) {
            return $this->json([
                'error' => 'Proyecto no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        $tareasData = array_map(function($tarea) {
            return [
                'id' => $tarea->getId(),
                'descripcion' => $tarea->getDescripcion(),
                'horasTrabajadas' => (float)$tarea->getHorasTrabajadas(),
                'valor' => $tarea->getValor(),
                'fechaCreacion' => $tarea->getFechaCreacion()->format('Y-m-d H:i:s'),
                'usuario' => [
                    'id' => $tarea->getUsuario()->getId(),
                    'nombre' => $tarea->getUsuario()->getNombre()
                ]
            ];
        }, $proyecto->getTareas()->toArray());

        return $this->json([
            'proyecto' => [
                'id' => $proyecto->getId(),
                'nombre' => $proyecto->getNombre()
            ],
            'tareas' => $tareasData,
            'totalTareas' => count($tareasData)
        ]);
    }

    #[Route('', name: 'api_proyectos_create', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $em,
        ValidatorInterface $validator
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return $this->json([
                'error' => 'Datos inválidos'
            ], Response::HTTP_BAD_REQUEST);
        }

        $proyecto = new Proyecto();
        $proyecto->setNombre($data['nombre'] ?? '');
        $proyecto->setDescripcion($data['descripcion'] ?? null);

        $errors = $validator->validate($proyecto);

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

        $em->persist($proyecto);
        $em->flush();

        return $this->json([
            'mensaje' => 'Proyecto creado exitosamente',
            'proyecto' => [
                'id' => $proyecto->getId(),
                'nombre' => $proyecto->getNombre(),
                'descripcion' => $proyecto->getDescripcion(),
                'fechaCreacion' => $proyecto->getFechaCreacion()->format('Y-m-d H:i:s')
            ]
        ], Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'api_proyectos_update', methods: ['PUT'])]
    public function update(
        int $id,
        Request $request,
        ProyectoRepository $proyectoRepository,
        EntityManagerInterface $em,
        ValidatorInterface $validator
    ): JsonResponse {
        $proyecto = $proyectoRepository->find($id);

        if (!$proyecto) {
            return $this->json([
                'error' => 'Proyecto no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return $this->json([
                'error' => 'Datos inválidos'
            ], Response::HTTP_BAD_REQUEST);
        }

        if (isset($data['nombre'])) {
            $proyecto->setNombre($data['nombre']);
        }

        if (isset($data['descripcion'])) {
            $proyecto->setDescripcion($data['descripcion']);
        }

        $errors = $validator->validate($proyecto);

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
            'mensaje' => 'Proyecto actualizado exitosamente',
            'proyecto' => [
                'id' => $proyecto->getId(),
                'nombre' => $proyecto->getNombre(),
                'descripcion' => $proyecto->getDescripcion(),
                'fechaCreacion' => $proyecto->getFechaCreacion()->format('Y-m-d H:i:s')
            ]
        ]);
    }

    #[Route('/{id}', name: 'api_proyectos_delete', methods: ['DELETE'])]
    public function delete(
        int $id,
        ProyectoRepository $proyectoRepository,
        EntityManagerInterface $em
    ): JsonResponse {
        $proyecto = $proyectoRepository->find($id);

        if (!$proyecto) {
            return $this->json([
                'error' => 'Proyecto no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        $em->remove($proyecto);
        $em->flush();

        return $this->json([
            'mensaje' => 'Proyecto eliminado exitosamente'
        ]);
    }
}
