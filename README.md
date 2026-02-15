# 📋 Gestor de Tareas - Sistema Completo

Sistema completo de gestión de tareas con API REST (Backend) y aplicación web (Frontend) que permite administrar usuarios, proyectos, tarifas por hora y registro de tareas con cálculo automático de valores.

---

## 🛠 Tecnologías Utilizadas

### Backend (API REST)
- **Framework**: Symfony 7.4 (PHP 8.2+)
- **Base de Datos**: MySQL 8.0+
- **ORM**: Doctrine ORM 3.6
- **Validación**: Symfony Validator
- **CORS**: NelmioCorsBundle 2.6
- **Gestor de Dependencias**: Composer
- **Servidor**: PHP Built-in Server / Symfony CLI

### Frontend (Aplicación Web)
- **Framework**: Ember.js 6.10 (Octane Edition)
- **Data Layer**: WarpDrive (Ember Data 5.8)
- **Templates**: Glimmer Components (sintaxis GJS)
- **Build Tool**: Vite 7 + Embroider 4
- **Estilos**: CSS3 Vanilla (sin frameworks)
- **Testing**: QUnit + Ember QUnit
- **Node**: 20+

### Base de Datos
- **Motor**: MySQL 8.0+ / MariaDB 10.11+
- **Estructura**: 4 tablas relacionales
- **Collation**: utf8mb4_unicode_ci

---

## 📊 Estructura de la Base de Datos

### Entidades y Relaciones

#### 1. **Usuario**
```
- id (PK)
- nombre (varchar 255)
- email (varchar 191, unique)
- fechaCreacion (datetime)
```

#### 2. **Proyecto**
```
- id (PK)
- nombre (varchar 255)
- descripcion (text)
- fechaCreacion (datetime)
```

#### 3. **UsuarioProyecto** (Tabla intermedia con atributos)
```
- id (PK)
- usuario_id (FK → Usuario)
- proyecto_id (FK → Proyecto)
- tarifaPorHora (decimal 10,2)
- fechaAsignacion (datetime)
- CONSTRAINT UNIQUE (usuario_id, proyecto_id)
```

#### 4. **Tarea**
```
- id (PK)
- descripcion (text)
- horasTrabajadas (decimal 10,2)
- usuario_id (FK → Usuario)
- proyecto_id (FK → Proyecto)
- fechaCreacion (datetime)
```

### Relaciones
- **Usuario ↔ Proyecto**: Relación muchos a muchos con atributos (tarifa específica por proyecto)
- **Usuario → Tarea**: Relación uno a muchos (un usuario puede tener múltiples tareas)
- **Proyecto → Tarea**: Relación uno a muchos (un proyecto puede tener múltiples tareas)

### Características Especiales
- **Cálculo automático de valor**: El valor de cada tarea se calcula multiplicando `horasTrabajadas` × `tarifaPorHora` del usuario en ese proyecto específico
- **Validaciones**: Email único, campos obligatorios, validación de formato
- **Cascade Delete**: Al eliminar usuarios o proyectos se eliminan sus relaciones

---

## 🚀 Instalación y Ejecución

### Prerequisitos

#### Para Backend:
- PHP >= 8.2
- Composer
- MySQL >= 8.0 o MariaDB >= 10.11
- Extensiones PHP: `ext-ctype`, `ext-iconv`

#### Para Frontend:
- Node.js >= 20
- npm

---

## 🔧 Configuración e Instalación

### 1️⃣ Backend (Symfony + MySQL)

#### Paso 1: Instalar dependencias
```bash
cd api-gestor-tareas
composer install
```

#### Paso 2: Configurar base de datos
Copia el archivo de ejemplo y configura tus credenciales:
```bash
cp .env.example .env
```

Edita el archivo `.env` y configura la conexión a MySQL:
```env
DATABASE_URL="mysql://root:@127.0.0.1:3306/gestor_tareas"
# Cambia 'root' por tu usuario de MySQL
# Agrega tu contraseña después de los dos puntos si la tienes
```

#### Paso 3: Crear la base de datos
```bash
php bin/console doctrine:database:create
```

#### Paso 4: Ejecutar migraciones
```bash
php bin/console doctrine:migrations:migrate
```
Confirma con `yes` cuando te lo solicite.

#### Paso 5: Cargar datos de prueba (IMPORTANTE)
```bash
php bin/console app:cargar-datos-prueba
```

Este comando cargará automáticamente:
- ✅ **3 usuarios** (Juan Pérez, María García, Carlos López)
- ✅ **4 proyectos** (Sistema de Facturación, App Móvil de Delivery, Portal Web, Sistema de Inventario)
- ✅ **8 asignaciones** de usuarios a proyectos con tarifas específicas
- ✅ **12 tareas** con horas trabajadas y valores calculados

#### Paso 6: Iniciar el servidor de desarrollo

**Opción A - Con Symfony CLI** (recomendado):
```bash
symfony server:start
```

**Opción B - Con PHP Built-in Server**:
```bash
php -S localhost:8000 -t public
```

✅ **Backend disponible en:** `http://localhost:8000`
✅ **API REST en:** `http://localhost:8000/api`

---

### 2️⃣ Frontend (Ember.js)

**Importante**: Asegúrate de tener el backend corriendo antes de iniciar el frontend.

#### Paso 1: Instalar dependencias
```bash
cd web-gestor-tareas
npm install
```

#### Paso 2: Iniciar servidor de desarrollo
```bash
npm start
```

✅ **Frontend disponible en:** `http://localhost:4200`

El servidor incluye:
- 🔄 Hot Module Replacement (HMR)
- ⚡ Recarga automática al guardar cambios
- 🐛 Source maps para debugging

---

## 📡 Documentación de APIs

### Base URL
```
http://localhost:8000/api
```

### Resumen de Endpoints

| Recurso | Listar | Ver Detalle | Crear | Actualizar | Eliminar |
|---------|--------|-------------|-------|------------|----------|
| **Usuarios** | `GET /usuarios` | `GET /usuarios/{id}` | `POST /usuarios` | `PUT /usuarios/{id}` | `DELETE /usuarios/{id}` |
| **Proyectos** | `GET /proyectos` | `GET /proyectos/{id}` | `POST /proyectos` | `PUT /proyectos/{id}` | `DELETE /proyectos/{id}` |
| **Tareas** | `GET /tareas` | `GET /tareas/{id}` | `POST /tareas` | `PUT /tareas/{id}` | `DELETE /tareas/{id}` |

### Endpoints Especiales

#### 🔑 Obtener tareas de un usuario
```
GET /api/tareas/usuario/{id}
```
Retorna todas las tareas de un usuario específico con información completa del proyecto.

#### 🔑 Obtener tareas de un proyecto
```
GET /api/proyectos/{id}/tareas
```
Retorna todas las tareas asociadas a un proyecto.

#### 🔑 Obtener proyectos de un usuario
```
GET /api/usuarios/{usuarioId}/proyectos
```
Retorna todos los proyectos asignados a un usuario con sus tarifas.

#### 🔑 Obtener usuarios de un proyecto
```
GET /api/proyectos/{proyectoId}/usuarios
```
Retorna todos los usuarios asignados a un proyecto con sus tarifas.

#### 🔑 Asignar usuario a proyecto
```
POST /api/usuarios/{usuarioId}/proyectos
Content-Type: application/json

{
  "proyectoId": 1,
  "tarifaPorHora": "30000.00"
}
```

### 📄 Documentación Completa
Para ver la documentación detallada de todos los endpoints con ejemplos de requests y responses, consulta:

**[API_ENDPOINTS.md](api-gestor-tareas/API_ENDPOINTS.md)**

Este archivo incluye:
- ✅ Ejemplos de requests y responses completos
- ✅ Códigos de error y manejo de excepciones
- ✅ Headers requeridos
- ✅ Configuración de CORS
- ✅ Ejemplos con cURL y JavaScript

**Total de Endpoints**: 23

---

## 🌐 Funcionalidades de la Aplicación Web

### Vista Principal - Lista de Usuarios
- Lista de todos los usuarios registrados
- Diseño de tarjetas con efectos hover
- Información de email
- Navegación directa a las tareas de cada usuario

### Vista de Tareas por Usuario
- Lista completa de tareas del usuario
- Información detallada por tarea:
  - Descripción de la tarea
  - Proyecto asociado
  - Horas trabajadas
  - Valor calculado (horas × tarifa)
  - Fecha de creación
- **Resumen con estadísticas**:
  - Total de horas trabajadas
  - Valor total generado
  - Número de tareas completadas

### Características de Diseño
- ✅ Diseño responsivo (mobile, tablet, desktop)
- ✅ Gradientes modernos y atractivos
- ✅ Animaciones suaves en transiciones
- ✅ Efectos hover en tarjetas
- ✅ Formato de moneda colombiana (COP)
- ✅ Formato de fechas localizado en español
- ✅ Paleta de colores profesional

---

## 📁 Estructura del Proyecto

```
gestor-tareas/
│
├── api-gestor-tareas/              # Backend (Symfony)
│   ├── bin/                        # Scripts ejecutables
│   │   └── console                 # CLI de Symfony
│   ├── config/                     # Configuración de Symfony
│   │   ├── packages/               # Config por paquete
│   │   └── routes.yaml             # Rutas de la aplicación
│   ├── migrations/                 # Migraciones de base de datos
│   ├── public/                     # Punto de entrada web
│   │   └── index.php               # Front controller
│   ├── src/
│   │   ├── Command/
│   │   │   └── CargarDatosPruebaCommand.php  # Comando de datos de prueba
│   │   ├── Controller/
│   │   │   ├── UsuarioController.php         # CRUD de usuarios
│   │   │   ├── ProyectoController.php        # CRUD de proyectos
│   │   │   ├── TareaController.php           # CRUD de tareas (API)
│   │   │   ├── UsuarioProyectoController.php # Asignaciones
│   │   │   └── TareaWebController.php        # Vistas web
│   │   ├── Entity/
│   │   │   ├── Usuario.php         # Entidad Usuario
│   │   │   ├── Proyecto.php        # Entidad Proyecto
│   │   │   ├── UsuarioProyecto.php # Entidad intermedia
│   │   │   └── Tarea.php           # Entidad Tarea (con cálculo de valor)
│   │   ├── Repository/             # Repositorios Doctrine
│   │   └── Kernel.php              # Kernel de Symfony
│   ├── templates/                  # Plantillas Twig
│   ├── .env.example               # Ejemplo de configuración
│   ├── composer.json              # Dependencias PHP
│   └── API_ENDPOINTS.md           # Documentación completa de API
│
├── web-gestor-tareas/             # Frontend (Ember.js)
│   ├── app/
│   │   ├── adapters/
│   │   │   └── application.js     # Configuración de API REST
│   │   ├── helpers/
│   │   │   ├── format-currency.js # Helper para formato de moneda
│   │   │   └── format-date.js     # Helper para formato de fechas
│   │   ├── models/
│   │   │   ├── usuario.js         # Modelo Usuario
│   │   │   ├── proyecto.js        # Modelo Proyecto
│   │   │   └── tarea.js           # Modelo Tarea
│   │   ├── routes/
│   │   │   ├── index.js           # Ruta principal (lista usuarios)
│   │   │   └── usuarios/
│   │   │       └── tareas.js      # Ruta tareas por usuario
│   │   ├── styles/
│   │   │   └── app.css            # Estilos globales
│   │   ├── templates/
│   │   │   ├── application.hbs    # Template principal
│   │   │   ├── index.gjs          # Vista lista de usuarios
│   │   │   └── usuarios/
│   │   │       └── tareas.gjs     # Vista tareas por usuario
│   │   ├── app.js                 # Configuración de la app
│   │   └── router.js              # Configuración de rutas
│   ├── public/                    # Archivos estáticos
│   ├── tests/                     # Tests de la aplicación
│   ├── package.json              # Dependencias npm
│   ├── vite.config.mjs           # Configuración de Vite
│   └── ember-cli-build.js        # Configuración de build
│
└── README.md                      # Este archivo
```

---

## 💡 Características Técnicas Destacadas

### Backend

#### 1. **Cálculo Automático de Valores**
El método `getValor()` en la entidad `Tarea` calcula dinámicamente el valor de cada tarea:
```php
public function getValor(): ?float
{
    $usuarioProyecto = $this->usuario->getUsuarioProyectos()->filter(
        fn($up) => $up->getProyecto() === $this->proyecto
    )->first();

    if ($usuarioProyecto) {
        return (float)$this->horasTrabajadas * (float)$usuarioProyecto->getTarifaPorHora();
    }
    return null;
}
```

#### 2. **Validaciones Robustas**
- Validación de email único a nivel de base de datos
- Validación de campos obligatorios con Symfony Validator
- Validación de formatos (email, números positivos)
- Mensajes de error personalizados en español

#### 3. **API RESTful**
- Arquitectura REST estándar
- Respuestas JSON consistentes
- Manejo de errores HTTP apropiado (404, 400, 409)
- CORS configurado para desarrollo

#### 4. **Comandos de Consola**
Comando personalizado para cargar datos de prueba de manera rápida y consistente.

### Frontend

#### 1. **Ember Data (WarpDrive)**
- Manejo de estado centralizado
- Sincronización automática con API
- Caché inteligente de datos
- Relaciones entre modelos

#### 2. **Helpers Personalizados**
```javascript
// Format Currency
{{format-currency 150000}}  // → $150.000,00 COP

// Format Date
{{format-date "2026-02-14"}}  // → 14 de febrero de 2026
```

#### 3. **Arquitectura Moderna**
- Glimmer Components (sintaxis GJS)
- Vite para builds ultra rápidos
- Hot Module Replacement (HMR)
- Code splitting automático

---

## 🧪 Datos de Prueba

### Usuarios Cargados
1. **Juan Pérez** - juan.perez@example.com
2. **María García** - maria.garcia@example.com
3. **Carlos López** - carlos.lopez@example.com

### Proyectos Cargados
1. **Sistema de Facturación** - Sistema de facturación electrónica
2. **App Móvil de Delivery** - App para servicio de delivery de comida
3. **Portal Web Corporativo** - Portal web institucional
4. **Sistema de Inventario** - Control de inventario y bodega

### Tarifas de Ejemplo
- Juan Pérez en Sistema de Facturación: $25.000/hora
- Juan Pérez en App Móvil: $30.000/hora
- María García en App Móvil: $35.000/hora
- María García en Portal Web: $32.000/hora
- Carlos López en varios proyectos: $26.000 - $29.000/hora

### Tareas de Ejemplo
Se cargan **12 tareas** reales con descripciones y horas trabajadas que simulan proyectos reales:
- Implementación de módulos de autenticación
- Desarrollo de APIs REST
- Diseño de interfaces
- Integraciones con pasarelas de pago
- Sistemas de geolocalización
- Y más...

---

## 🔧 Comandos Útiles

### Backend (Symfony)

```bash
# Ver todas las rutas disponibles
php bin/console debug:router

# Limpiar caché
php bin/console cache:clear

# Ver estado de migraciones
php bin/console doctrine:migrations:status

# Crear nueva migración
php bin/console make:migration

# Crear nueva entidad
php bin/console make:entity

# Validar esquema de base de datos
php bin/console doctrine:schema:validate

# Ver servicios disponibles
php bin/console debug:container

# Cargar datos de prueba (nuevamente)
php bin/console app:cargar-datos-prueba
```

### Frontend (Ember.js)

```bash
# Iniciar servidor de desarrollo
npm start

# Compilar para producción
npm run build

# Ejecutar tests
npm test

# Ejecutar linters
npm run lint

# Corregir errores de linting automáticamente
npm run lint:fix

# Formatear código con Prettier
npm run format
```

---

## 🐛 Troubleshooting

### Problemas Comunes del Backend

#### Error: "Database connection failed"
```bash
# Verifica que MySQL esté corriendo
# En WAMP: ícono verde
# En XAMPP: MySQL debe estar "Running"

# Verifica las credenciales en .env
DATABASE_URL="mysql://root:@127.0.0.1:3306/gestor_tareas"
```

#### Error: "Table doesn't exist"
```bash
# Ejecuta las migraciones
php bin/console doctrine:migrations:migrate
```

#### Error: "Port 8000 already in use"
```bash
# Usa otro puerto
php -S localhost:8080 -t public
```

### Problemas Comunes del Frontend

#### Error: "Cannot connect to API"
Verifica que:
1. El backend esté corriendo en `http://localhost:8000`
2. La configuración en `app/adapters/application.js` sea correcta
3. CORS esté habilitado en el backend

#### Error: "npm install fails"
```bash
# Limpia caché de npm
npm cache clean --force

# Elimina node_modules y reinstala
rm -rf node_modules package-lock.json
npm install
```

#### Error: "Port 4200 already in use"
```bash
# Mata el proceso en el puerto 4200
# Windows:
netstat -ano | findstr :4200
taskkill /PID <PID> /F

# Linux/Mac:
lsof -ti:4200 | xargs kill
```

---

## 📚 Rutas de la Aplicación

### Backend (API REST)
- `http://localhost:8000/api/usuarios` - Gestión de usuarios
- `http://localhost:8000/api/proyectos` - Gestión de proyectos
- `http://localhost:8000/api/tareas` - Gestión de tareas
- `http://localhost:8000/api/tareas/usuario/{id}` - Tareas por usuario
- `http://localhost:8000/api/usuarios/{id}/proyectos` - Proyectos de usuario

### Frontend (Web)
- `http://localhost:4200/` - Lista de usuarios
- `http://localhost:4200/usuarios/{id}/tareas` - Tareas de usuario específico

---

## 🎨 Personalización

### Cambiar la URL de la API en Frontend
Edita `web-gestor-tareas/app/adapters/application.js`:
```javascript
export default class ApplicationAdapter extends RESTAdapter {
  host = 'http://tu-api-url.com';  // Cambia aquí
  namespace = 'api';
}
```

### Cambiar Colores del Frontend
Edita `web-gestor-tareas/app/styles/app.css`:
```css
:root {
  --primary: #667eea;    /* Color primario */
  --secondary: #764ba2;   /* Color secundario */
  --accent: #f093fb;      /* Color de acento */
}
```

---

## 📖 Documentación Adicional

### Symfony
- [Documentación Oficial de Symfony](https://symfony.com/doc/current/index.html)
- [Doctrine ORM](https://www.doctrine-project.org/projects/doctrine-orm/en/latest/)
- [Symfony REST API Best Practices](https://symfony.com/doc/current/best_practices.html)

### Ember.js
- [Guías de Ember.js](https://guides.emberjs.com/)
- [WarpDrive (Ember Data)](https://github.com/emberjs/data)
- [Glimmer Components](https://guides.emberjs.com/release/components/)
- [Ember CLI](https://cli.emberjs.com/)

---

## ✅ Checklist de Instalación

### Backend
- [ ] PHP 8.2+ instalado
- [ ] Composer instalado
- [ ] MySQL corriendo
- [ ] `composer install` ejecutado
- [ ] Archivo `.env` configurado
- [ ] Base de datos creada
- [ ] Migraciones ejecutadas
- [ ] Datos de prueba cargados
- [ ] Servidor corriendo en `localhost:8000`

### Frontend
- [ ] Node.js 20+ instalado
- [ ] `npm install` ejecutado
- [ ] Backend corriendo
- [ ] Servidor corriendo en `localhost:4200`

---

## 📝 Notas Importantes

1. **Validaciones**: Todos los campos tienen validación en backend, incluyendo email único y formatos correctos
2. **Cálculo de Valor**: El valor de cada tarea se calcula automáticamente y no se almacena en BD
3. **Datos de Prueba**: Los datos de prueba son realistas y permiten probar todas las funcionalidades
4. **CORS**: Está habilitado para desarrollo local, recuerda configurarlo para producción
5. **Decimales**: Los campos de horas y tarifas soportan hasta 2 decimales
6. **Fechas**: Se almacenan en formato `datetime` y se muestran formateadas en español en el frontend
7. **Cascade Delete**: Al eliminar un usuario o proyecto, se eliminan automáticamente sus relaciones

---

## 🚀 Próximos Pasos / Mejoras Futuras

- [ ] Sistema de autenticación JWT
- [ ] CRUD completo desde el frontend
- [ ] Paginación de resultados
- [ ] Filtros y búsqueda avanzada
- [ ] Reportes en PDF
- [ ] Dashboard con estadísticas
- [ ] Tests unitarios y de integración
- [ ] Dockerización del proyecto
- [ ] CI/CD con GitHub Actions

---

## 👨‍💻 Desarrollo

**Desarrollado como prueba técnica**

Sistema full-stack con:
- ✅ Backend API REST con Symfony 7.4
- ✅ Frontend SPA con Ember.js 6.10
- ✅ Base de datos MySQL con relaciones complejas
- ✅ Validaciones robustas
- ✅ Datos de prueba incluidos
- ✅ Documentación completa

---

## 📄 Licencia

Este proyecto es una prueba técnica y está disponible para fines educativos y de demostración.

---

**¿Necesitas ayuda?** Consulta la documentación detallada en cada carpeta:
- [Backend README](api-gestor-tareas/README.md)
- [Frontend README](web-gestor-tareas/README.md)
- [API Documentation](api-gestor-tareas/API_ENDPOINTS.md)
