# 🚀 PLAN DE MIGRACIÓN: SIPA a Spring Boot + Vue.js

## 📋 LISTA DE VERIFICACIÓN DE HERRAMIENTAS

### Backend (Spring Boot - Java)
- [ ] JDK 17 o superior - https://adoptium.net/
- [ ] IntelliJ IDEA Community (IDE gratuito) - https://www.jetbrains.com/idea/download/
- [ ] Maven (gestor de dependencias - viene con IntelliJ)
- [ ] Postman (para probar APIs) - https://www.postman.com/downloads/

### Frontend (Vue.js)
- [ ] Node.js 18+ - https://nodejs.org/
- [ ] Visual Studio Code - https://code.visualstudio.com/
- [ ] Extensión Volar para VS Code

### Base de Datos
- [ ] MySQL Workbench (ya lo tienes probablemente)
- [ ] DBeaver (alternativa moderna) - https://dbeaver.io/

### Control de Versiones
- [ ] Git - https://git-scm.com/
- [ ] Cuenta GitHub - https://github.com/

---

## 🎯 FASE 0: PREPARACIÓN (Semana 1)

### Día 1-2: Conceptos Básicos
**¿Qué es una API REST?**
- Es como un "menú de restaurante" para tu aplicación
- El frontend "pide" datos al backend
- El backend "sirve" los datos en formato JSON

**Ejemplo simple:**
```
Frontend: "Dame la lista de vehículos"
Backend: [{"placa": "ABC123", "marca": "Toyota"}, ...]
```

**¿Qué es JSON?**
```json
{
  "placa": "ABC123",
  "marca": "Toyota",
  "modelo": 2020
}
```
Es como una "ficha" con información organizada.

### Día 3-4: Tu Primer "Hola Mundo"
**Spring Boot:**
1. Abrir IntelliJ IDEA
2. New Project → Spring Initializr
3. Agregar: Spring Web, Spring Data JPA, MySQL Driver
4. Ejecutar y ver "Tomcat started on port 8080"

**Vue.js:**
1. Abrir PowerShell
2. `npm create vue@latest`
3. `cd nombre-proyecto`
4. `npm install`
5. `npm run dev`
6. Abrir http://localhost:5173

### Día 5-7: Conectar las Piezas
- Hacer que Vue llame a Spring Boot
- Spring Boot devuelva un "Hola Mundo"
- Mostrar ese mensaje en Vue

---

## 📊 FASE 1: MODELAR LA BASE DE DATOS (Semana 2)

### Objetivo: Entender y documentar tus tablas

**Tablas Principales que Tienes:**
1. **usuarios** (login del sistema)
2. **vehiculos** (la información de cada vehículo)
3. **conductores** (quiénes conducen)
4. **cconductor** (qué conductor maneja qué vehículo)
5. **combustible** (registro de tanqueos)
6. **mantenimientos** (reparaciones y servicios)
7. **turnero** (sistema de turnos)

**Tarea:**
- [ ] Dibujar en papel cómo se relacionan las tablas
- [ ] Identificar las columnas importantes de cada tabla
- [ ] Decidir qué tablas migrar primero (empezar simple)

**Recomendación:** Empieza solo con:
- usuarios
- vehiculos
- conductores

---

## 🏗️ FASE 2: BACKEND - Tu Primera API (Semanas 3-4)

### Módulo 1: Sistema de Login

**Endpoints a crear:**
```
POST   /api/auth/login     - Iniciar sesión
POST   /api/auth/logout    - Cerrar sesión
GET    /api/auth/me        - Obtener usuario actual
```

**Archivos que crearás en Spring Boot:**
```
src/main/java/com/sipa/
├── entity/
│   └── Usuario.java        (representa tabla usuarios)
├── repository/
│   └── UsuarioRepository.java  (consultas a BD)
├── service/
│   └── AuthService.java    (lógica de negocio)
├── controller/
│   └── AuthController.java (recibe peticiones HTTP)
└── dto/
    └── LoginRequest.java   (datos que llegan)
```

### Módulo 2: CRUD de Vehículos

**Endpoints:**
```
GET    /api/vehiculos           - Listar todos
GET    /api/vehiculos/{id}      - Ver uno específico
POST   /api/vehiculos           - Crear nuevo
PUT    /api/vehiculos/{id}      - Actualizar
DELETE /api/vehiculos/{id}      - Eliminar
```

### Módulo 3: CRUD de Conductores
(Misma estructura que vehículos)

---

## 🎨 FASE 3: FRONTEND - Tus Primeras Pantallas (Semanas 5-6)

### Vista 1: Login
```
components/
├── LoginForm.vue       (formulario de login)
└── views/
    └── LoginView.vue   (página completa)
```

**Lo que hace:**
1. Usuario escribe email y contraseña
2. Vue envía datos a Spring Boot (POST /api/auth/login)
3. Spring Boot valida y devuelve token
4. Vue guarda el token
5. Redirige al dashboard

### Vista 2: Lista de Vehículos
```
components/
├── VehiculoTable.vue      (tabla de vehículos)
├── VehiculoCard.vue       (tarjeta de cada vehículo)
└── views/
    └── VehiculosView.vue  (página completa)
```

### Vista 3: Formulario de Vehículo
- Crear/Editar vehículo
- Subir imágenes
- Validaciones

---

## 📈 FASE 4: FUNCIONALIDADES INTERMEDIAS (Semanas 7-8)

- [ ] Asignación de conductores a vehículos
- [ ] Registro de combustible
- [ ] Dashboard con estadísticas básicas
- [ ] Búsqueda y filtros

---

## 🚀 FASE 5: FUNCIONALIDADES AVANZADAS (Semanas 9-10)

- [ ] Registro de mantenimientos
- [ ] Sistema de turnos
- [ ] Reportes en PDF
- [ ] Notificaciones

---

## 📚 RECURSOS DE APRENDIZAJE

### Spring Boot (Español)
- [ ] "Spring Boot de 0 a 100" - YouTube (MitoCode)
- [ ] Spring Boot Guía Oficial - https://spring.io/guides

### Vue.js (Español)
- [ ] Vue.js 3 Documentación Oficial (español) - https://es.vuejs.org/
- [ ] "Vue.js desde Cero" - YouTube (Bluuweb)

### Conceptos Generales
- [ ] ¿Qué es REST? - https://www.youtube.com/watch?v=SLwpqD8n3d0
- [ ] ¿Qué es JSON? - https://www.json.org/json-es.html
- [ ] Git y GitHub en 30 minutos

---

## 🎯 METAS SEMANALES

**Semana 1:** Herramientas instaladas + Hola Mundo funcionando
**Semana 2:** Base de datos documentada + Primeras entidades en Java
**Semana 3:** Login funcionando (Backend)
**Semana 4:** CRUD de vehículos (Backend)
**Semana 5:** Login funcionando (Frontend conectado)
**Semana 6:** Lista de vehículos mostrándose en Vue
**Semana 7-8:** Formularios y funciones intermedias
**Semana 9-10:** Pulir y agregar funciones avanzadas

---

## 🆘 CUANDO TE ATORES

1. **Google es tu amigo**: "spring boot crear entidad ejemplo"
2. **Stack Overflow**: Probablemente alguien ya tuvo tu problema
3. **ChatGPT/GitHub Copilot**: Pide explicaciones simples
4. **Comunidades**: r/SpringBoot, r/vuejs (Reddit)

---

## ✅ CONSEJOS IMPORTANTES

1. **NO intentes aprender todo a la vez**
   - Primero domina Spring Boot (2-3 semanas)
   - Luego Vue.js (2 semanas)
   - Después conéctalos

2. **Usa Git desde el DÍA 1**
   ```bash
   git init
   git add .
   git commit -m "Inicio del proyecto"
   ```

3. **Haz commits pequeños y frecuentes**
   - Cada funcionalidad que termine = commit
   - Si algo se rompe, puedes volver atrás

4. **Empieza con lo MÍNIMO funcional**
   - Login + Lista de vehículos
   - Eso es suficiente para semana 6
   - Lo demás es "extra"

5. **Pide ayuda específica**
   - ✅ "¿Cómo guardo un archivo en Spring Boot?"
   - ❌ "No entiendo nada de Spring Boot"

---

## 📝 NOTAS DE MIGRACIÓN

### Equivalencias PHP → Java

| PHP (CodeIgniter) | Java (Spring Boot) |
|-------------------|-------------------|
| Controller | @RestController |
| Model | @Entity + @Repository |
| Session | JWT Token |
| $_POST | @RequestBody |
| $_GET | @RequestParam |

### Equivalencias JavaScript → Vue.js

| JavaScript puro | Vue.js |
|----------------|--------|
| getElementById() | ref() / v-model |
| addEventListener() | @click, @submit |
| fetch() | axios.get() |
| innerHTML | {{ variable }} |

---

## 🎁 BONUS: Alternativas más SIMPLES

Si Spring Boot te parece muy complejo, considera:

**Backend:**
- **Node.js + Express**: Usa JavaScript (más fácil si ya sabes JS)
- **Python + FastAPI**: Código más simple y legible

**Frontend:**
- **Alpine.js**: Más simple que Vue, similar a lo que ya tienes
- **React**: Más popular que Vue (más tutoriales)

---

## 📞 SIGUIENTE PASO

**Dime en qué fase quieres empezar y te guío paso a paso:**

1. ¿Quieres que te ayude a instalar las herramientas?
2. ¿Prefieres que te explique un concepto específico primero?
3. ¿Te creo el proyecto inicial de Spring Boot?
4. ¿Te explico mejor las diferencias entre lo que tienes y lo que quieres?

**¡No tengas miedo de preguntar "tonterías"! Todos empezamos desde cero.**
