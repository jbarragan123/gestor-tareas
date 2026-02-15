# 📡 Documentación Completa de API - Gestor de Tareas

## Base URL
```
http://localhost/gestor-tareas/api-gestor-tareas/public/api
```

---

## 👤 USUARIOS

### Listar todos los usuarios
```
GET /usuarios
```

**Respuesta:**
```json
{
  "usuarios": [
    {
      "id": 1,
      "nombre": "Juan Pérez",
      "email": "juan.perez@example.com",
      "fechaCreacion": "2026-02-14 10:00:00"
    }
  ],
  "total": 3
}
```

---

### Obtener un usuario específico
```
GET /usuarios/{id}
```

**Respuesta:**
```json
{
  "id": 1,
  "nombre": "Juan Pérez",
  "email": "juan.perez@example.com",
  "fechaCreacion": "2026-02-14 10:00:00",
  "cantidadProyectos": 3,
  "cantidadTareas": 4
}
```

---

### Crear un nuevo usuario
```
POST /usuarios
Content-Type: application/json

{
  "nombre": "Pedro González",
  "email": "pedro.gonzalez@example.com"
}
```

**Respuesta:**
```json
{
  "mensaje": "Usuario creado exitosamente",
  "usuario": {
    "id": 4,
    "nombre": "Pedro González",
    "email": "pedro.gonzalez@example.com",
    "fechaCreacion": "2026-02-14 18:30:00"
  }
}
```

---

### Actualizar un usuario
```
PUT /usuarios/{id}
Content-Type: application/json

{
  "nombre": "Juan Carlos Pérez",
  "email": "juancarlos.perez@example.com"
}
```

**Respuesta:**
```json
{
  "mensaje": "Usuario actualizado exitosamente",
  "usuario": {
    "id": 1,
    "nombre": "Juan Carlos Pérez",
    "email": "juancarlos.perez@example.com",
    "fechaCreacion": "2026-02-14 10:00:00"
  }
}
```

---

### Eliminar un usuario
```
DELETE /usuarios/{id}
```

**Respuesta:**
```json
{
  "mensaje": "Usuario eliminado exitosamente"
}
```

---

## 📁 PROYECTOS

### Listar todos los proyectos
```
GET /proyectos
```

**Respuesta:**
```json
{
  "proyectos": [
    {
      "id": 1,
      "nombre": "Sistema de Facturación",
      "descripcion": "Desarrollo de sistema de facturación electrónica",
      "fechaCreacion": "2026-02-14 10:00:00",
      "cantidadUsuarios": 2,
      "cantidadTareas": 3
    }
  ],
  "total": 4
}
```

---

### Obtener un proyecto específico
```
GET /proyectos/{id}
```

**Respuesta:**
```json
{
  "id": 1,
  "nombre": "Sistema de Facturación",
  "descripcion": "Desarrollo de sistema de facturación electrónica",
  "fechaCreacion": "2026-02-14 10:00:00",
  "cantidadUsuarios": 2,
  "cantidadTareas": 3
}
```

---

### Obtener tareas de un proyecto
```
GET /proyectos/{id}/tareas
```

**Respuesta:**
```json
{
  "proyecto": {
    "id": 1,
    "nombre": "Sistema de Facturación"
  },
  "tareas": [
    {
      "id": 1,
      "descripcion": "Implementación del módulo de autenticación",
      "horasTrabajadas": 8.5,
      "valor": 212500.00,
      "fechaCreacion": "2026-02-14 10:30:00",
      "usuario": {
        "id": 1,
        "nombre": "Juan Pérez"
      }
    }
  ],
  "totalTareas": 3
}
```

---

### Crear un nuevo proyecto
```
POST /proyectos
Content-Type: application/json

{
  "nombre": "E-commerce Platform",
  "descripcion": "Plataforma de comercio electrónico completa"
}
```

**Respuesta:**
```json
{
  "mensaje": "Proyecto creado exitosamente",
  "proyecto": {
    "id": 5,
    "nombre": "E-commerce Platform",
    "descripcion": "Plataforma de comercio electrónico completa",
    "fechaCreacion": "2026-02-14 18:30:00"
  }
}
```

---

### Actualizar un proyecto
```
PUT /proyectos/{id}
Content-Type: application/json

{
  "nombre": "E-commerce Platform v2",
  "descripcion": "Plataforma de comercio electrónico mejorada"
}
```

**Respuesta:**
```json
{
  "mensaje": "Proyecto actualizado exitosamente",
  "proyecto": {
    "id": 1,
    "nombre": "E-commerce Platform v2",
    "descripcion": "Plataforma de comercio electrónico mejorada",
    "fechaCreacion": "2026-02-14 10:00:00"
  }
}
```

---

### Eliminar un proyecto
```
DELETE /proyectos/{id}
```

**Respuesta:**
```json
{
  "mensaje": "Proyecto eliminado exitosamente"
}
```

---

## ✅ TAREAS

### Listar todas las tareas
```
GET /tareas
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

---

### Obtener una tarea específica
```
GET /tareas/{id}
```

**Respuesta:**
```json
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
```

---

### Obtener tareas de un usuario
```
GET /tareas/usuario/{id}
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

---

### Crear una nueva tarea
```
POST /tareas
Content-Type: application/json

{
  "descripcion": "Implementar sistema de notificaciones por email",
  "horasTrabajadas": "6.5",
  "usuarioId": 1,
  "proyectoId": 1
}
```

**Respuesta:**
```json
{
  "mensaje": "Tarea creada exitosamente",
  "tarea": {
    "id": 13,
    "descripcion": "Implementar sistema de notificaciones por email",
    "horasTrabajadas": 6.5,
    "valor": 162500.00,
    "fechaCreacion": "2026-02-14 18:30:00",
    "proyecto": {
      "id": 1,
      "nombre": "Sistema de Facturación"
    },
    "usuario": {
      "id": 1,
      "nombre": "Juan Pérez"
    }
  }
}
```

---

### Actualizar una tarea
```
PUT /tareas/{id}
Content-Type: application/json

{
  "descripcion": "Implementar y mejorar sistema de notificaciones",
  "horasTrabajadas": "8.0",
  "usuarioId": 2,
  "proyectoId": 1
}
```

**Respuesta:**
```json
{
  "mensaje": "Tarea actualizada exitosamente",
  "tarea": {
    "id": 1,
    "descripcion": "Implementar y mejorar sistema de notificaciones",
    "horasTrabajadas": 8.0,
    "valor": 200000.00,
    "fechaCreacion": "2026-02-14 10:30:00",
    "proyecto": {
      "id": 1,
      "nombre": "Sistema de Facturación"
    },
    "usuario": {
      "id": 2,
      "nombre": "María García"
    }
  }
}
```

---

### Eliminar una tarea
```
DELETE /tareas/{id}
```

**Respuesta:**
```json
{
  "mensaje": "Tarea eliminada exitosamente"
}
```

---

## 🔗 USUARIO-PROYECTO (Asignaciones y Tarifas)

### Obtener proyectos de un usuario
```
GET /usuarios/{usuarioId}/proyectos
```

**Respuesta:**
```json
{
  "usuario": {
    "id": 1,
    "nombre": "Juan Pérez"
  },
  "proyectos": [
    {
      "proyecto": {
        "id": 1,
        "nombre": "Sistema de Facturación",
        "descripcion": "Desarrollo de sistema de facturación electrónica"
      },
      "tarifaPorHora": 25000.00,
      "fechaAsignacion": "2026-02-14 10:00:00"
    }
  ],
  "total": 3
}
```

---

### Obtener usuarios de un proyecto
```
GET /proyectos/{proyectoId}/usuarios
```

**Respuesta:**
```json
{
  "proyecto": {
    "id": 1,
    "nombre": "Sistema de Facturación"
  },
  "usuarios": [
    {
      "usuario": {
        "id": 1,
        "nombre": "Juan Pérez",
        "email": "juan.perez@example.com"
      },
      "tarifaPorHora": 25000.00,
      "fechaAsignacion": "2026-02-14 10:00:00"
    }
  ],
  "total": 2
}
```

---

### Asignar usuario a proyecto con tarifa
```
POST /usuarios/{usuarioId}/proyectos
Content-Type: application/json

{
  "proyectoId": 1,
  "tarifaPorHora": "30000.00"
}
```

**Respuesta:**
```json
{
  "mensaje": "Usuario asignado al proyecto exitosamente",
  "asignacion": {
    "usuario": {
      "id": 1,
      "nombre": "Juan Pérez"
    },
    "proyecto": {
      "id": 1,
      "nombre": "Sistema de Facturación"
    },
    "tarifaPorHora": 30000.00,
    "fechaAsignacion": "2026-02-14 18:30:00"
  }
}
```

---

### Actualizar tarifa de usuario en proyecto
```
PUT /usuarios/{usuarioId}/proyectos/{proyectoId}
Content-Type: application/json

{
  "tarifaPorHora": "35000.00"
}
```

**Respuesta:**
```json
{
  "mensaje": "Tarifa actualizada exitosamente",
  "asignacion": {
    "usuario": {
      "id": 1,
      "nombre": "Juan Pérez"
    },
    "proyecto": {
      "id": 1,
      "nombre": "Sistema de Facturación"
    },
    "tarifaPorHora": 35000.00
  }
}
```

---

### Desasignar usuario de proyecto
```
DELETE /usuarios/{usuarioId}/proyectos/{proyectoId}
```

**Respuesta:**
```json
{
  "mensaje": "Usuario desasignado del proyecto exitosamente"
}
```

---

## ⚠️ Manejo de Errores

### Recurso no encontrado (404)
```json
{
  "error": "Usuario no encontrado"
}
```

### Datos inválidos (400)
```json
{
  "error": "Datos inválidos"
}
```

### Errores de validación (400)
```json
{
  "error": "Errores de validación",
  "detalles": {
    "nombre": "El nombre es obligatorio",
    "email": "El email no es válido"
  }
}
```

### Conflicto (409)
```json
{
  "error": "El usuario ya está asignado a este proyecto"
}
```

---

## 🔑 Headers Requeridos

Todas las peticiones POST, PUT y DELETE requieren:
```
Content-Type: application/json
```

---

## ✅ CORS

CORS está configurado para aceptar peticiones desde cualquier origen durante desarrollo.

Métodos permitidos:
- GET
- POST
- PUT
- PATCH
- DELETE
- OPTIONS

Headers permitidos:
- Content-Type
- Authorization
- X-Requested-With

---

## 📝 Notas Importantes

1. **Valor de Tarea**: El campo `valor` se calcula automáticamente multiplicando `horasTrabajadas` × `tarifaPorHora` del usuario en ese proyecto.

2. **Fechas**: Todas las fechas se retornan en formato `Y-m-d H:i:s` (2026-02-14 18:30:00).

3. **Decimales**: Los campos `horasTrabajadas` y `tarifaPorHora` aceptan hasta 2 decimales.

4. **Validaciones**: Todos los campos obligatorios están validados en el backend.

5. **Cascade Delete**: Al eliminar un usuario o proyecto, se eliminan automáticamente sus relaciones (tareas, asignaciones).

---

## 🧪 Probar la API

### Con Postman:
1. Importa esta colección de URLs
2. Configura la base URL
3. Prueba cada endpoint

### Con cURL:
```bash
# Listar tareas
curl http://localhost/gestor-tareas/api-gestor-tareas/public/api/tareas

# Crear usuario
curl -X POST http://localhost/gestor-tareas/api-gestor-tareas/public/api/usuarios \
  -H "Content-Type: application/json" \
  -d '{"nombre":"Test User","email":"test@example.com"}'
```

### Desde Ember.js:
```javascript
// En tu adapter o servicio
const response = await fetch('http://localhost/gestor-tareas/api-gestor-tareas/public/api/tareas');
const data = await response.json();
console.log(data.tareas);
```

---

## 🎯 Resumen de Endpoints

| Recurso | GET (Listar) | GET (Ver) | POST (Crear) | PUT (Actualizar) | DELETE (Eliminar) |
|---------|--------------|-----------|--------------|------------------|-------------------|
| Usuarios | ✅ /usuarios | ✅ /usuarios/{id} | ✅ /usuarios | ✅ /usuarios/{id} | ✅ /usuarios/{id} |
| Proyectos | ✅ /proyectos | ✅ /proyectos/{id} | ✅ /proyectos | ✅ /proyectos/{id} | ✅ /proyectos/{id} |
| Tareas | ✅ /tareas | ✅ /tareas/{id} | ✅ /tareas | ✅ /tareas/{id} | ✅ /tareas/{id} |

**Total de Endpoints: 23**

---

¡Backend completamente funcional y listo para Ember.js! 🚀
