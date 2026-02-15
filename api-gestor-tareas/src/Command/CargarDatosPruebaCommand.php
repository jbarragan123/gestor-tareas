<?php

namespace App\Command;

use App\Entity\Proyecto;
use App\Entity\Tarea;
use App\Entity\Usuario;
use App\Entity\UsuarioProyecto;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:cargar-datos-prueba',
    description: 'Carga datos de prueba en la base de datos',
)]
class CargarDatosPruebaCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $io->title('Cargando datos de prueba');

        // Crear usuarios
        $io->section('Creando usuarios...');
        $usuario1 = new Usuario();
        $usuario1->setNombre('Juan Pérez');
        $usuario1->setEmail('juan.perez@example.com');
        $this->entityManager->persist($usuario1);

        $usuario2 = new Usuario();
        $usuario2->setNombre('María García');
        $usuario2->setEmail('maria.garcia@example.com');
        $this->entityManager->persist($usuario2);

        $usuario3 = new Usuario();
        $usuario3->setNombre('Carlos López');
        $usuario3->setEmail('carlos.lopez@example.com');
        $this->entityManager->persist($usuario3);

        $io->success('3 usuarios creados');

        // Crear proyectos
        $io->section('Creando proyectos...');
        $proyecto1 = new Proyecto();
        $proyecto1->setNombre('Sistema de Facturación');
        $proyecto1->setDescripcion('Desarrollo de sistema de facturación electrónica para empresa retail');
        $this->entityManager->persist($proyecto1);

        $proyecto2 = new Proyecto();
        $proyecto2->setNombre('App Móvil de Delivery');
        $proyecto2->setDescripcion('Aplicación móvil para servicio de delivery de comida');
        $this->entityManager->persist($proyecto2);

        $proyecto3 = new Proyecto();
        $proyecto3->setNombre('Portal Web Corporativo');
        $proyecto3->setDescripcion('Portal web institucional con gestión de contenidos');
        $this->entityManager->persist($proyecto3);

        $proyecto4 = new Proyecto();
        $proyecto4->setNombre('Sistema de Inventario');
        $proyecto4->setDescripcion('Sistema de control de inventario y bodega');
        $this->entityManager->persist($proyecto4);

        $io->success('4 proyectos creados');

        // Asignar usuarios a proyectos con tarifas
        $io->section('Asignando usuarios a proyectos con tarifas...');

        // Juan Pérez en múltiples proyectos
        $up1 = new UsuarioProyecto();
        $up1->setUsuario($usuario1);
        $up1->setProyecto($proyecto1);
        $up1->setTarifaPorHora('25000.00');
        $this->entityManager->persist($up1);

        $up2 = new UsuarioProyecto();
        $up2->setUsuario($usuario1);
        $up2->setProyecto($proyecto2);
        $up2->setTarifaPorHora('30000.00');
        $this->entityManager->persist($up2);

        $up3 = new UsuarioProyecto();
        $up3->setUsuario($usuario1);
        $up3->setProyecto($proyecto4);
        $up3->setTarifaPorHora('28000.00');
        $this->entityManager->persist($up3);

        // María García en proyectos
        $up4 = new UsuarioProyecto();
        $up4->setUsuario($usuario2);
        $up4->setProyecto($proyecto2);
        $up4->setTarifaPorHora('35000.00');
        $this->entityManager->persist($up4);

        $up5 = new UsuarioProyecto();
        $up5->setUsuario($usuario2);
        $up5->setProyecto($proyecto3);
        $up5->setTarifaPorHora('32000.00');
        $this->entityManager->persist($up5);

        // Carlos López en proyectos
        $up6 = new UsuarioProyecto();
        $up6->setUsuario($usuario3);
        $up6->setProyecto($proyecto1);
        $up6->setTarifaPorHora('27000.00');
        $this->entityManager->persist($up6);

        $up7 = new UsuarioProyecto();
        $up7->setUsuario($usuario3);
        $up7->setProyecto($proyecto3);
        $up7->setTarifaPorHora('29000.00');
        $this->entityManager->persist($up7);

        $up8 = new UsuarioProyecto();
        $up8->setUsuario($usuario3);
        $up8->setProyecto($proyecto4);
        $up8->setTarifaPorHora('26000.00');
        $this->entityManager->persist($up8);

        $io->success('8 asignaciones de usuarios a proyectos creadas');

        // Crear tareas
        $io->section('Creando tareas...');

        // Tareas de Juan Pérez
        $tarea1 = new Tarea();
        $tarea1->setDescripcion('Implementación del módulo de autenticación y login de usuarios');
        $tarea1->setHorasTrabajadas('8.5');
        $tarea1->setUsuario($usuario1);
        $tarea1->setProyecto($proyecto1);
        $this->entityManager->persist($tarea1);

        $tarea2 = new Tarea();
        $tarea2->setDescripcion('Desarrollo de API REST para gestión de facturas');
        $tarea2->setHorasTrabajadas('12.0');
        $tarea2->setUsuario($usuario1);
        $tarea2->setProyecto($proyecto1);
        $this->entityManager->persist($tarea2);

        $tarea3 = new Tarea();
        $tarea3->setDescripcion('Diseño e implementación de interfaz de carrito de compras');
        $tarea3->setHorasTrabajadas('6.5');
        $tarea3->setUsuario($usuario1);
        $tarea3->setProyecto($proyecto2);
        $this->entityManager->persist($tarea3);

        $tarea4 = new Tarea();
        $tarea4->setDescripcion('Integración con pasarela de pagos');
        $tarea4->setHorasTrabajadas('10.0');
        $tarea4->setUsuario($usuario1);
        $tarea4->setProyecto($proyecto2);
        $this->entityManager->persist($tarea4);

        // Tareas de María García
        $tarea5 = new Tarea();
        $tarea5->setDescripcion('Implementación de geolocalización en tiempo real');
        $tarea5->setHorasTrabajadas('15.0');
        $tarea5->setUsuario($usuario2);
        $tarea5->setProyecto($proyecto2);
        $this->entityManager->persist($tarea5);

        $tarea6 = new Tarea();
        $tarea6->setDescripcion('Desarrollo de sistema de notificaciones push');
        $tarea6->setHorasTrabajadas('9.5');
        $tarea6->setUsuario($usuario2);
        $tarea6->setProyecto($proyecto2);
        $this->entityManager->persist($tarea6);

        $tarea7 = new Tarea();
        $tarea7->setDescripcion('Creación de panel administrativo con gráficos');
        $tarea7->setHorasTrabajadas('14.0');
        $tarea7->setUsuario($usuario2);
        $tarea7->setProyecto($proyecto3);
        $this->entityManager->persist($tarea7);

        $tarea8 = new Tarea();
        $tarea8->setDescripcion('Implementación de gestor de contenidos dinámico');
        $tarea8->setHorasTrabajadas('11.5');
        $tarea8->setUsuario($usuario2);
        $tarea8->setProyecto($proyecto3);
        $this->entityManager->persist($tarea8);

        // Tareas de Carlos López
        $tarea9 = new Tarea();
        $tarea9->setDescripcion('Desarrollo de reportes de facturación en PDF');
        $tarea9->setHorasTrabajadas('7.0');
        $tarea9->setUsuario($usuario3);
        $tarea9->setProyecto($proyecto1);
        $this->entityManager->persist($tarea9);

        $tarea10 = new Tarea();
        $tarea10->setDescripcion('Optimización de consultas SQL y rendimiento');
        $tarea10->setHorasTrabajadas('13.0');
        $tarea10->setUsuario($usuario3);
        $tarea10->setProyecto($proyecto4);
        $this->entityManager->persist($tarea10);

        $tarea11 = new Tarea();
        $tarea11->setDescripcion('Implementación de búsqueda avanzada de productos');
        $tarea11->setHorasTrabajadas('8.0');
        $tarea11->setUsuario($usuario3);
        $tarea11->setProyecto($proyecto4);
        $this->entityManager->persist($tarea11);

        $tarea12 = new Tarea();
        $tarea12->setDescripcion('Creación de sistema de respaldos automáticos');
        $tarea12->setHorasTrabajadas('5.5');
        $tarea12->setUsuario($usuario3);
        $tarea12->setProyecto($proyecto3);
        $this->entityManager->persist($tarea12);

        $io->success('12 tareas creadas');

        // Guardar todo en la base de datos
        $io->section('Guardando en la base de datos...');
        $this->entityManager->flush();

        $io->success('¡Datos de prueba cargados exitosamente!');
        $io->note([
            'Usuarios: 3',
            'Proyectos: 4',
            'Asignaciones Usuario-Proyecto: 8',
            'Tareas: 12'
        ]);

        return Command::SUCCESS;
    }
}
