<?php

namespace App\Controller;

use App\Entity\Usuario;
use App\Repository\UsuarioRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/usuarios')]
class UsuarioController extends AbstractController
{
    #[Route('', name: 'api_usuarios_index', methods: ['GET'])]
    public function index(UsuarioRepository $usuarioRepository): JsonResponse
    {
        $usuarios = $usuarioRepository->findAll();

        $usuariosData = array_map(function($usuario) {
            return [
                'id' => $usuario->getId(),
                'nombre' => $usuario->getNombre(),
                'email' => $usuario->getEmail(),
                'fechaCreacion' => $usuario->getFechaCreacion()->format('Y-m-d H:i:s')
            ];
        }, $usuarios);

        return $this->json([
            'usuarios' => $usuariosData,
            'total' => count($usuariosData)
        ]);
    }

    #[Route('/{id}', name: 'api_usuarios_show', methods: ['GET'])]
    public function show(int $id, UsuarioRepository $usuarioRepository): JsonResponse
    {
        $usuario = $usuarioRepository->find($id);

        if (!$usuario) {
            return $this->json([
                'error' => 'Usuario no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        return $this->json([
            'id' => $usuario->getId(),
            'nombre' => $usuario->getNombre(),
            'email' => $usuario->getEmail(),
            'fechaCreacion' => $usuario->getFechaCreacion()->format('Y-m-d H:i:s'),
            'cantidadProyectos' => $usuario->getUsuarioProyectos()->count(),
            'cantidadTareas' => $usuario->getTareas()->count()
        ]);
    }

    #[Route('', name: 'api_usuarios_create', methods: ['POST'])]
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

        $usuario = new Usuario();
        $usuario->setNombre($data['nombre'] ?? '');
        $usuario->setEmail($data['email'] ?? '');

        $errors = $validator->validate($usuario);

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

        $em->persist($usuario);
        $em->flush();

        return $this->json([
            'mensaje' => 'Usuario creado exitosamente',
            'usuario' => [
                'id' => $usuario->getId(),
                'nombre' => $usuario->getNombre(),
                'email' => $usuario->getEmail(),
                'fechaCreacion' => $usuario->getFechaCreacion()->format('Y-m-d H:i:s')
            ]
        ], Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'api_usuarios_update', methods: ['PUT'])]
    public function update(
        int $id,
        Request $request,
        UsuarioRepository $usuarioRepository,
        EntityManagerInterface $em,
        ValidatorInterface $validator
    ): JsonResponse {
        $usuario = $usuarioRepository->find($id);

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

        if (isset($data['nombre'])) {
            $usuario->setNombre($data['nombre']);
        }

        if (isset($data['email'])) {
            $usuario->setEmail($data['email']);
        }

        $errors = $validator->validate($usuario);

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
            'mensaje' => 'Usuario actualizado exitosamente',
            'usuario' => [
                'id' => $usuario->getId(),
                'nombre' => $usuario->getNombre(),
                'email' => $usuario->getEmail(),
                'fechaCreacion' => $usuario->getFechaCreacion()->format('Y-m-d H:i:s')
            ]
        ]);
    }

    #[Route('/{id}', name: 'api_usuarios_delete', methods: ['DELETE'])]
    public function delete(
        int $id,
        UsuarioRepository $usuarioRepository,
        EntityManagerInterface $em
    ): JsonResponse {
        $usuario = $usuarioRepository->find($id);

        if (!$usuario) {
            return $this->json([
                'error' => 'Usuario no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        $em->remove($usuario);
        $em->flush();

        return $this->json([
            'mensaje' => 'Usuario eliminado exitosamente'
        ]);
    }
}
