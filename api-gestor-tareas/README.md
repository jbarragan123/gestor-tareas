# Gestor de Tareas - API Backend

Sistema de gestión de tareas desarrollado con **Symfony 7.4** y **MySQL** que permite administrar usuarios, proyectos, tarifas y tareas.

## 📋 Características

- **Gestión de Usuarios**: Crear y administrar usuarios del sistema
- **Gestión de Proyectos**: Crear proyectos con descripción
- **Tarifas por Proyecto**: Cada usuario puede tener una tarifa diferente por cada proyecto
- **Registro de Tareas**: Registrar tareas con horas trabajadas y cálculo automático de valor
- **API REST**: Endpoints para consumir desde frontend (Ember.js)
- **Vista Web**: Interfaz web para visualizar tareas

## 🏗️ Estructura de la Base de Datos

### Entidades

1. **Usuario**
   - `id` (PK)
   - `nombre`
   - `email` (único)
   - `fechaCreacion`

2. **Proyecto**
   - `id` (PK)
   - `nombre`
   - `descripcion`
   - `fechaCreacion`

3. **UsuarioProyecto** (Tabla intermedia)
   - `id` (PK)
   - `usuario_id` (FK)
   - `proyecto_id` (FK)
   - `tarifaPorHora` (decimal)
   - `fechaAsignacion`
   - UNIQUE constraint en (`usuario_id`, `proyecto_id`)

4. **Tarea**
   - `id` (PK)
   - `descripcion`
   - `horasTrabajadas` (decimal)
   - `usuario_id` (FK)
   - `proyecto_id` (FK)
   - `fechaCreacion`

### Relaciones

- **Usuario ↔ Proyecto**: Relación muchos a muchos con atributos (tarifa)
- **Usuario → Tarea**: Relación uno a muchos
- **Proyecto → Tarea**: Relación uno a muchos

## 🚀 Instalación

### Requisitos

- PHP >= 8.2
- Composer
- MySQL >= 8.0 o MariaDB >= 10.11
- WAMP/XAMPP o servidor local con MySQL

### Pasos de instalación

1. **Clonar/ubicar el proyecto**
   ```bash
   cd c:\wamp64\www\gestor-tareas\api-gestor-tareas
   ```

2. **Instalar dependencias**
   ```bash
   composer install
   ```

3. **Configurar la base de datos**

   Editar el archivo `.env` y configurar la conexión a MySQL:
   ```env
   DATABASE_URL="mysql://root:@127.0.0.1:3306/gestor_tareas"
   ```

4. **Crear la base de datos**
   ```bash
   php bin/console doctrine:database:create
   ```

5. **Ejecutar las migraciones**
   ```bash
   php bin/console doctrine:migrations:migrate
   ```

6. **Cargar datos de prueba** (opcional)
   ```bash
   php bin/console app:cargar-datos-prueba
   ```

7. **Iniciar el servidor de desarrollo**
   ```bash
   symfony server:start
   ```

   O si no tienes Symfony CLI:
   ```bash
   php -S localhost:8000 -t public
   ```

## 📡 API REST - Endpoints

### Listar todas las tareas
```
GET /api/tareas
```

**Respuesta:**
```json
{
  "tareas": [
    {
      "id": 1,
      "descripcion": "Implementación del módulo de autenticación",
      "horasTrabajadas": 8.5,
      "valor": 212500.00,
      "fechaCreacion": "2026-02-14 10:30:00",
      "proyecto": {
        "id": 1,
        "nombre": "Sistema de Facturación"
      },
      "usuario": {
        "id": 1,
        "nombre": "Juan Pérez"
      }
    }
  ],
  "total": 12
}
```

### Obtener tareas de un usuario específico
```
GET /api/tareas/usuario/{id}
```

**Respuesta:**
```json
{
  "usuario": {
    "id": 1,
    "nombre": "Juan Pérez",
    "email": "juan.perez@example.com"
  },
  "tareas": [
    {
      "id": 1,
      "descripcion": "Implementación del módulo de autenticación",
      "horasTrabajadas": 8.5,
      "valor": 212500.00,
      "fechaCreacion": "2026-02-14 10:30:00",
      "proyecto": {
        "id": 1,
        "nombre": "Sistema de Facturación",
        "descripcion": "Desarrollo de sistema de facturación electrónica"
      },
      "usuario": {
        "id": 1,
        "nombre": "Juan Pérez",
        "email": "juan.perez@example.com"
      }
    }
  ],
  "totalTareas": 4
}
```

## 🌐 Rutas Web

### Ver todas las tareas
```
GET /tareas
```
Vista web con tabla de todas las tareas del sistema.

### Ver tareas de un usuario
```
GET /tareas/usuario/{id}
```
Vista web con las tareas de un usuario específico, incluyendo totales de horas y valores.

## 💻 Comandos Útiles

### Crear nueva entidad
```bash
php bin/console make:entity
```

### Crear nueva migración
```bash
php bin/console make:migration
```

### Ejecutar migraciones
```bash
php bin/console doctrine:migrations:migrate
```

### Limpiar caché
```bash
php bin/console cache:clear
```

### Ver rutas disponibles
```bash
php bin/console debug:router
```

## 🔧 Desarrollo

### Estructura del proyecto

```
src/
├── Command/
│   └── CargarDatosPruebaCommand.php
├── Controller/
│   ├── TareaController.php (API)
│   └── TareaWebController.php (Vistas web)
├── Entity/
│   ├── Usuario.php
│   ├── Proyecto.php
│   ├── UsuarioProyecto.php
│   └── Tarea.php
└── Repository/
    ├── UsuarioRepository.php
    ├── ProyectoRepository.php
    ├── UsuarioProyectoRepository.php
    └── TareaRepository.php

templates/
└── tarea/
    ├── index.html.twig
    └── usuario.html.twig
```

## 🎯 Próximos Pasos

1. **Frontend con Ember.js**: Consumir la API REST desde una aplicación Ember.js
2. **Autenticación**: Implementar sistema de autenticación JWT
3. **CRUD Completo**: Agregar endpoints para crear, actualizar y eliminar registros
4. **Validaciones**: Agregar validaciones robustas en las entidades
5. **Tests**: Implementar tests unitarios y de integración

## 📹 Video Explicativo

Para la entrega se debe incluir un video (máx 5 min) explicando:

1. **Herramientas utilizadas**:
   - Symfony 7.4 (Framework PHP)
   - Doctrine ORM (Persistencia de datos)
   - MySQL (Base de datos)
   - Twig (Motor de plantillas)
   - Composer (Gestión de dependencias)

2. **Estructura de la base de datos**:
   - 4 tablas: Usuario, Proyecto, UsuarioProyecto, Tarea
   - Relaciones: ManyToMany con atributos, OneToMany

3. **API REST**:
   - 2 endpoints principales
   - Serialización a JSON
   - Cálculo dinámico de valores

4. **Vista Web**:
   - Listado general de tareas
   - Listado por usuario
   - Totalizadores

5. **Interacción de componentes**:
   - Controladores → Repositories → Entities
   - Cálculo de valor en Entity Tarea
   - Respuestas JSON para API

## 📝 Notas

- Todos los nombres de variables, funciones y comentarios están en español
- La base de datos se llama `gestor_tareas`
- El sistema calcula automáticamente el valor de cada tarea multiplicando las horas trabajadas por la tarifa del usuario en ese proyecto
- Se incluyen datos de prueba realistas para demostración

## 👤 Autor

Proyecto desarrollado como prueba técnica.
