# Gestor de Tareas - Prueba Técnica

Sistema completo de gestión de tareas con API REST y vista web.

## 🛠 Tecnologías Utilizadas

### Backend
- **Framework**: Symfony 7.x (PHP)
- **Base de datos**: MySQL
- **ORM**: Doctrine
- **Validación**: Symfony Validator

### Frontend
- **Framework**: Ember.js 6.x
- **Estilos**: CSS3 vanilla
- **Manejo de datos**: Ember Data (WarpDrive)

## 📊 Estructura de la Base de Datos

### Entidades Principales
1. **Usuario** - Información de usuarios del sistema
2. **Proyecto** - Proyectos disponibles
3. **UsuarioProyecto** - Relación muchos a muchos con tarifa específica
4. **Tarea** - Tareas registradas por usuarios en proyectos

### Características
- Un usuario puede pertenecer a múltiples proyectos
- Cada usuario tiene una tarifa diferente por proyecto
- Las tareas calculan automáticamente su valor (horas × tarifa)

## 🚀 Instalación y Ejecución

### Prerequisitos
- PHP 8.2 o superior
- Composer
- MySQL 8.0 o superior
- Node.js 20 o superior
- npm

### Backend (Symfony)

```bash
# Navegar a la carpeta del backend
cd api-gestor-tareas

# Instalar dependencias
composer install

# Configurar base de datos
# Editar el archivo .env con tus credenciales de MySQL
# DATABASE_URL="mysql://usuario:password@127.0.0.1:3306/gestor_tareas"

# Crear la base de datos
php bin/console doctrine:database:create

# Ejecutar migraciones
php bin/console doctrine:migrations:migrate

# (Opcional) Cargar datos de prueba
php bin/console app:cargar-datos-prueba

# Iniciar servidor
php -S localhost:8000 -t public
```

El backend estará disponible en: `http://localhost:8000`

### Frontend (Ember.js)

```bash
# Navegar a la carpeta del frontend
cd web-gestor-tareas

# Instalar dependencias
npm install

# Iniciar servidor de desarrollo
npm start
```

El frontend estará disponible en: `http://localhost:4200`

## 📡 API Endpoints

### Usuarios
- `GET /api/usuarios` - Listar todos los usuarios
- `GET /api/usuarios/{id}` - Obtener un usuario específico
- `POST /api/usuarios` - Crear usuario
- `PUT /api/usuarios/{id}` - Actualizar usuario
- `DELETE /api/usuarios/{id}` - Eliminar usuario

### Proyectos
- `GET /api/proyectos` - Listar todos los proyectos
- `GET /api/proyectos/{id}` - Obtener un proyecto específico
- `GET /api/proyectos/{id}/tareas` - Obtener tareas de un proyecto
- `POST /api/proyectos` - Crear proyecto
- `PUT /api/proyectos/{id}` - Actualizar proyecto
- `DELETE /api/proyectos/{id}` - Eliminar proyecto

### Tareas
- `GET /api/tareas` - Listar todas las tareas
- `GET /api/tareas/{id}` - Obtener una tarea específica
- **`GET /api/tareas/usuario/{id}` - Obtener tareas de un usuario** ⭐
- `POST /api/tareas` - Crear tarea
- `PUT /api/tareas/{id}` - Actualizar tarea
- `DELETE /api/tareas/{id}` - Eliminar tarea

### Usuario-Proyecto
- `GET /api/usuarios/{id}/proyectos` - Proyectos de un usuario
- `GET /api/proyectos/{id}/usuarios` - Usuarios de un proyecto
- `POST /api/usuarios/{id}/proyectos` - Asignar usuario a proyecto
- `PUT /api/usuarios/{usuarioId}/proyectos/{proyectoId}` - Actualizar tarifa
- `DELETE /api/usuarios/{usuarioId}/proyectos/{proyectoId}` - Desasignar usuario

## 🌐 Vista Web

La aplicación web permite:

1. **Ver lista de usuarios** - Página principal con todos los usuarios
2. **Ver tareas por usuario** - Al hacer clic en un usuario:
   - Lista de todas sus tareas
   - Información del proyecto asociado
   - Valor calculado (horas × tarifa)
   - Resumen con totales

### Navegación
- `/` - Lista de usuarios
- `/usuarios/:id/tareas` - Tareas de un usuario específico

## 🎨 Características de la Vista

- ✅ Diseño moderno y responsivo
- ✅ Gradientes atractivos
- ✅ Animaciones suaves
- ✅ Tarjetas con hover effects
- ✅ Resumen con estadísticas
- ✅ Formato de moneda colombiana (COP)
- ✅ Formato de fechas localizadas

## 🔧 Arquitectura

### Backend
```
api-gestor-tareas/
├── src/
│   ├── Controller/     # Controladores REST
│   ├── Entity/         # Entidades Doctrine
│   ├── Repository/     # Repositorios personalizados
│   └── Command/        # Comandos de consola
├── config/             # Configuración
└── migrations/         # Migraciones de BD
```

### Frontend
```
web-gestor-tareas/
├── app/
│   ├── adapters/       # Adaptadores de Ember Data
│   ├── models/         # Modelos de datos
│   ├── routes/         # Rutas de la aplicación
│   ├── templates/      # Templates Glimmer
│   ├── helpers/        # Helpers personalizados
│   └── styles/         # Estilos CSS
```

## 💡 Decisiones de Diseño

### Backend
- **Controladores simples**: Para CRUD básico, la lógica se mantiene en controladores
- **Cálculo en entidades**: El valor de la tarea se calcula en la entidad `Tarea`
- **Validación con atributos**: Uso de atributos PHP 8 para validaciones
- **Repositorios**: Queries personalizadas en repositorios

### Frontend
- **Ember Data**: Manejo de estado con WarpDrive (nueva versión de Ember Data)
- **Templates GJS**: Uso de sintaxis moderna de Ember (Glimmer templates)
- **Sin componentes complejos**: Templates simples para esta escala
- **CSS Vanilla**: Estilos puros sin frameworks adicionales

## 📝 Notas

- El sistema calcula automáticamente el valor de cada tarea
- CORS está habilitado para desarrollo local
- Los datos de prueba se pueden cargar con el comando de consola
- El frontend consume directamente la API REST

## 🎥 Video Explicativo

El video incluye:
1. Explicación de las herramientas utilizadas (Symfony, Ember.js, MySQL)
2. Estructura de la base de datos y relaciones
3. Arquitectura de la API REST
4. Funcionamiento de la vista web
5. Interacción entre componentes

---

Desarrollado como prueba técnica
