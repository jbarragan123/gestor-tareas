# 🎬 GUION PARA VIDEO TÉCNICO - GESTOR DE TAREAS
**Tiempo máximo: 5 minutos**

---

## 📋 PREPARACIÓN ANTES DE GRABAR

### Tener abierto:
1. **Navegador** con las URLs de la API funcionando
2. **Postman** (opcional) para mostrar peticiones
3. **Editor de código** con las entidades abiertas
4. **phpMyAdmin** o MySQL Workbench para mostrar la BD

### URLs a tener listas:
- `http://localhost/gestor-tareas/api-gestor-tareas/public/api/tareas`
- `http://localhost/gestor-tareas/api-gestor-tareas/public/api/usuarios`
- `http://localhost/gestor-tareas/api-gestor-tareas/public/tareas`

---

## 🎯 GUION DEL VIDEO

---

### **[0:00 - 0:30] INTRODUCCIÓN (30 segundos)**

**[PANTALLA: Vista general del proyecto en el editor]**

> "Hola, voy a presentar el sistema de Gestor de Tareas que desarrollé como solución a la prueba técnica. Es una aplicación completa que permite gestionar usuarios, proyectos, tareas y tarifas, con cálculo automático de valores basados en horas trabajadas y tarifas por proyecto."

**Mostrar:** Estructura de carpetas del proyecto

---

### **[0:30 - 1:15] HERRAMIENTAS UTILIZADAS (45 segundos)**

**[PANTALLA: composer.json abierto]**

> "Para el desarrollo utilicé las siguientes tecnologías:"

**Backend:**
> "Symfony 7.4 como framework PHP principal, aprovechando su arquitectura MVC y sistema de inyección de dependencias. Doctrine ORM para el mapeo objeto-relacional y gestión de la base de datos con migraciones versionadas. PHP 8.2 con todas sus características modernas como atributos y tipos estrictos."

**[PANTALLA: Archivo .env mostrando DATABASE_URL]**

**Base de datos:**
> "MySQL 8 como motor de base de datos relacional, con codificación UTF8MB4 para soporte completo de caracteres internacionales."

**Frontend (preparado):**
> "El backend está diseñado como API REST lista para ser consumida por Ember.js, con CORS completamente configurado."

**[PANTALLA: Archivo nelmio_cors.yaml]**

> "Todas las respuestas están en formato JSON y las rutas están preparadas para el estándar REST."

---

### **[1:15 - 2:30] ESTRUCTURA DE LA BASE DE DATOS (1 minuto 15 segundos)**

**[PANTALLA: Diagrama mental en pantalla o phpMyAdmin mostrando las tablas]**

> "El diseño de la base de datos es el núcleo del sistema y consta de 4 tablas principales:"

**1. USUARIO**

**[PANTALLA: Mostrar entidad Usuario.php o tabla en MySQL]**

> "La tabla Usuario almacena id, nombre, email único, y fecha de creación. Cada usuario puede participar en múltiples proyectos."

**2. PROYECTO**

**[PANTALLA: Mostrar entidad Proyecto.php]**

> "Proyecto contiene id, nombre, descripción opcional, y fecha de creación. Los proyectos pueden tener múltiples usuarios asignados."

**3. USUARIO_PROYECTO (Tabla clave)**

**[PANTALLA: Mostrar entidad UsuarioProyecto.php - IMPORTANTE]**

> "Esta es la tabla más importante del sistema: UsuarioProyecto. Es una tabla intermedia que no solo relaciona usuarios con proyectos, sino que también almacena la tarifa por hora de cada usuario en cada proyecto específico. Esto permite que un mismo usuario tenga tarifas diferentes según el proyecto en el que trabaje."

> "Incluye una restricción UNIQUE en usuario_id y proyecto_id para evitar asignaciones duplicadas."

**4. TAREA**

**[PANTALLA: Mostrar entidad Tarea.php]**

> "La tabla Tarea registra las actividades: id, descripción, horas trabajadas en formato decimal, referencias a usuario y proyecto, y fecha de creación."

**[PANTALLA: Mostrar el método getValor() en Tarea.php]**

> "Lo interesante aquí es el método getValor: no almacena el valor en la base de datos, sino que lo calcula dinámicamente multiplicando las horas trabajadas por la tarifa del usuario en ese proyecto específico. Esto asegura que si cambia una tarifa, todos los valores se actualizan automáticamente."

**Relaciones:**

**[PANTALLA: Diagrama o código mostrando las relaciones]**

> "Las relaciones son: Usuario a Proyecto es muchos a muchos con atributos (la tarifa). Usuario a Tarea es uno a muchos. Y Proyecto a Tarea también es uno a muchos."

---

### **[2:30 - 3:30] API REST (1 minuto)**

**[PANTALLA: Navegador con JSON visible]**

> "El backend expone 23 endpoints RESTful completamente funcionales. Déjenme mostrarles algunos ejemplos:"

**GET /api/tareas**

**[PANTALLA: Abrir en navegador la URL]**

> "Este endpoint lista todas las tareas del sistema. Como pueden ver, cada tarea incluye su descripción, horas trabajadas, el valor calculado automáticamente, información del proyecto y del usuario."

**[SCROLLEAR el JSON para mostrar la estructura]**

> "El campo 'valor' se calculó en tiempo real: 8.5 horas por $25,000 pesos da $212,500."

**GET /api/tareas/usuario/1**

**[PANTALLA: Cambiar a esta URL]**

> "Este endpoint filtra las tareas de un usuario específico, en este caso Juan Pérez. Incluye un resumen del usuario y todas sus tareas con proyectos y valores."

**POST - Crear tarea**

**[PANTALLA: Postman o mostrar código con curl]**

> "Para crear una tarea, enviamos un POST con JSON:"

```json
{
  "descripcion": "Implementar sistema de reportes",
  "horasTrabajadas": "5.5",
  "usuarioId": 1,
  "proyectoId": 1
}
```

**[Si se puede, hacer la petición y mostrar el resultado]**

> "La API valida todos los campos y devuelve la tarea creada con su valor calculado."

**Otros endpoints:**

**[PANTALLA: Mostrar brevemente la documentación API_ENDPOINTS.md]**

> "Además tenemos CRUD completo para usuarios, proyectos, y endpoints especiales para gestionar las asignaciones de usuarios a proyectos con sus tarifas. Todo está documentado en el archivo API_ENDPOINTS.md"

---

### **[3:30 - 4:15] VISTA WEB (45 segundos)**

**[PANTALLA: Navegador en la vista web /tareas]**

> "Para cumplir con el requisito de la vista web, desarrollé una interfaz usando Twig, el motor de plantillas de Symfony."

**[MOSTRAR: La tabla con las tareas]**

> "Esta vista muestra todas las tareas del sistema en una tabla ordenada por fecha, con columnas para descripción, usuario, proyecto, horas trabajadas, valor calculado y fecha."

**[HACER CLIC en el nombre de un usuario]**

**[PANTALLA: Vista de usuario específico]**

> "Al hacer clic en un usuario, vemos una vista detallada de todas sus tareas con tres tarjetas de resumen: total de tareas, total de horas trabajadas, y el valor total generado."

> "Aunque esta vista web está lista para la evaluación, el diseño real está pensado para ser consumido desde Ember.js mediante la API REST."

---

### **[4:15 - 4:50] INTERACCIÓN DE COMPONENTES (35 segundos)**

**[PANTALLA: Mostrar el flujo en código o diagrama simple]**

> "El flujo de una petición es el siguiente:"

**[Ir mostrando cada archivo mientras se explica]**

1. **Router de Symfony** identifica la ruta `/api/tareas`
2. **TareaController** recibe la petición
3. **TareaRepository** consulta la base de datos usando Doctrine
4. **Entidad Tarea** con su método `getValor()` calcula el valor dinámicamente
5. El controlador serializa a JSON
6. Se devuelve la respuesta HTTP

**[PANTALLA: Mostrar el método getValor() una vez más]**

> "El cálculo inteligente ocurre aquí: busca la relación usuario-proyecto, obtiene la tarifa, y multiplica por las horas. Todo en tiempo real, sin almacenar valores redundantes."

**Arquitectura por capas:**

> "Seguimos una arquitectura limpia: Controladores para presentación, Entidades con lógica de negocio, Repositorios para persistencia, y Doctrine como capa de abstracción de base de datos."

---

### **[4:50 - 5:00] CONCLUSIÓN (10 segundos)**

**[PANTALLA: Volver a mostrar la vista general del proyecto o las APIs funcionando]**

> "Este sistema demuestra una arquitectura sólida y escalable, con separación clara de responsabilidades, validaciones completas, y un diseño flexible que permite tarifas diferentes por usuario y proyecto. La API REST está lista para ser consumida por cualquier frontend moderno, y todo el código está en español siguiendo las mejores prácticas de Symfony y PHP moderno."

> "Gracias por su atención."

---

## ✅ CHECKLIST ANTES DE GRABAR

- [ ] WAMP corriendo
- [ ] Navegador abierto en las URLs de API
- [ ] Base de datos con datos de prueba cargados
- [ ] Editor de código con archivos clave abiertos:
  - [ ] UsuarioProyecto.php (tabla clave)
  - [ ] Tarea.php (método getValor)
  - [ ] TareaController.php
- [ ] Verificar que todas las URLs funcionan
- [ ] Tener API_ENDPOINTS.md visible
- [ ] Probar que puedes hacer scroll suave en el JSON
- [ ] Verificar audio y calidad de video

---

## 🎯 PUNTOS CLAVE A ENFATIZAR

1. **UsuarioProyecto**: La tabla que permite tarifas diferentes por proyecto
2. **getValor()**: Cálculo dinámico sin redundancia en BD
3. **23 endpoints**: CRUD completo, no solo lectura
4. **Validaciones**: Todas las entidades validadas
5. **CORS**: Listo para consumir desde Ember.js
6. **Código en español**: Nombres, mensajes, todo en español

---

## 💡 CONSEJOS PARA GRABAR

- **Habla claro y pausado**
- **No uses muletillas** ("ehh", "este", "bueno")
- **Muestra código mientras explicas**, no solo hables
- **Haz zoom si es necesario** para que se vea bien el código
- **Practica antes** al menos 2 veces para ajustar el tiempo
- **Graba en 1080p** mínimo
- **Usa un micrófono decente**
- **Evita ruido de fondo**

---

## ⏱️ DISTRIBUCIÓN DEL TIEMPO

| Sección | Tiempo | Acumulado |
|---------|--------|-----------|
| Introducción | 0:30 | 0:30 |
| Herramientas | 0:45 | 1:15 |
| Base de datos | 1:15 | 2:30 |
| API REST | 1:00 | 3:30 |
| Vista Web | 0:45 | 4:15 |
| Interacción | 0:35 | 4:50 |
| Conclusión | 0:10 | 5:00 |

**TOTAL: 5:00 minutos exactos**

---

¡Éxito con tu video! 🎬🚀
