# 📖 GLOSARIO: Términos Técnicos Explicados SIMPLE

## 🌐 CONCEPTOS BÁSICOS

### **Frontend** (La Cara)
**¿Qué es?** Lo que VES y TOCAS en una página web.
**Ejemplo:** Los botones, formularios, menús, colores.
**En tu caso:** Los formularios para agregar vehículos, las tablas que muestran datos.

**Analogía:** Es como la FACHADA de una casa. Bonita, pero sin ella la casa funciona igual.

---

### **Backend** (El Cerebro)
**¿Qué es?** Lo que NO ves, pero hace que todo funcione.
**Ejemplo:** Guardar datos, validar usuarios, hacer cálculos.
**En tu caso:** Verificar si la contraseña es correcta, guardar un vehículo nuevo.

**Analogía:** Es como el MOTOR de un carro. No lo ves, pero sin él no vas a ningún lado.

---

### **Base de Datos** (La Memoria)
**¿Qué es?** Donde se GUARDAN todos los datos.
**Ejemplo:** Nombres de usuarios, placas de vehículos, registros de combustible.

**Analogía:** Es como un ARCHIVO gigante con cajones etiquetados.

---

### **API** (El Mensajero)
**¿Qué es?** La forma en que el Frontend y Backend se COMUNICAN.
**Ejemplo:** 
- Frontend: "Dame la lista de vehículos"
- Backend: "Aquí está: [auto1, auto2, auto3]"

**Analogía:** Es como un MESERO en un restaurante:
- Tú (Frontend) pides la comida
- El mesero (API) lleva tu orden a la cocina
- La cocina (Backend) prepara la comida
- El mesero te trae la comida

---

### **JSON** (El Idioma Común)
**¿Qué es?** La forma en que se ENVÍAN los datos entre Frontend y Backend.
**Ejemplo:**
```json
{
  "nombre": "Juan",
  "edad": 25,
  "vehiculo": {
    "placa": "ABC123",
    "marca": "Toyota"
  }
}
```

**Analogía:** Es como hablar en ESPAÑOL en lugar de señas. Todos se entienden.

---

## 🔧 TECNOLOGÍAS

### **PHP** (Lo que TIENES ahora)
**¿Qué es?** Un lenguaje de programación para crear sitios web.
**Ventaja:** Fácil de aprender, barato de hospedar.
**Desventaja:** Menos popular ahora, mezcla HTML con lógica.

**Analogía:** Es como escribir una carta a MANO. Funciona, pero es lento.

---

### **Java / Spring Boot** (Lo que QUIERES)
**¿Qué es?** Java es un lenguaje, Spring Boot es un "kit de herramientas" para Java.
**Ventaja:** Muy profesional, usado en empresas grandes, bien organizado.
**Desventaja:** Más complejo de aprender al inicio.

**Analogía:** Es como usar WORD en lugar de escribir a mano. Al inicio es raro, pero después es más rápido.

---

### **JavaScript** (Lenguaje del Navegador)
**¿Qué es?** El único lenguaje que ENTIENDEN los navegadores web.
**Usa:** Hacer que las páginas sean interactivas (clicks, animaciones).

**Analogía:** Es el idioma nativo de los navegadores, como el inglés en USA.

---

### **Vue.js** (Framework de JavaScript)
**¿Qué es?** Una "caja de herramientas" para hacer páginas web interactivas más fácil.
**Ventaja:** Código más organizado, menos repetición.

**Analogía:** En lugar de construir una casa LADRILLO POR LADRILLO, usas bloques prefabricados.

**Alternativas:**
- **React**: Más popular, más tutoriales (Google lo recomienda más)
- **Alpine.js**: MUY simple, perfecto para principiantes

---

## 🏗️ ARQUITECTURA (Estructura del Proyecto)

### **Monolito** (Lo que TIENES)
```
┌─────────────────────────────┐
│   TODO JUNTO EN UN SOLO     │
│         PROYECTO            │
│                             │
│  HTML + PHP + JavaScript    │
│  mezclados en los mismos    │
│        archivos             │
└─────────────────────────────┘
```

**Ventaja:** Simple al inicio.
**Desventaja:** Se vuelve un desastre cuando crece.

**Analogía:** Es como tener TODO en una sola habitación (cocina, baño, cuarto).

---

### **Arquitectura Separada** (Lo que QUIERES)
```
┌──────────────┐         ┌──────────────┐
│   FRONTEND   │ ←API→   │   BACKEND    │
│   (Vue.js)   │         │ (Spring Boot)│
│              │         │              │
│  Solo diseño │         │ Solo lógica  │
└──────────────┘         └──────┬───────┘
                                │
                         ┌──────▼───────┐
                         │  BASE DATOS  │
                         └──────────────┘
```

**Ventaja:** Organizado, fácil de mantener, puedes cambiar partes sin romper todo.
**Desventaja:** Más complejo al inicio.

**Analogía:** Es como una casa con habitaciones separadas (cocina, baño, cuarto).

---

## 🔑 CONCEPTOS IMPORTANTES

### **CRUD** (Crear, Leer, Actualizar, Eliminar)
**¿Qué es?** Las 4 operaciones básicas que haces con datos.

**Ejemplo con vehículos:**
- **C**reate (Crear): Agregar un vehículo nuevo
- **R**ead (Leer): Ver la lista de vehículos
- **U**pdate (Actualizar): Cambiar la placa de un vehículo
- **D**elete (Eliminar): Borrar un vehículo

**En código:**
```
POST   /api/vehiculos      (Crear)
GET    /api/vehiculos      (Leer todos)
GET    /api/vehiculos/123  (Leer uno)
PUT    /api/vehiculos/123  (Actualizar)
DELETE /api/vehiculos/123  (Eliminar)
```

---

### **MVC** (Modelo-Vista-Controlador)
**¿Qué es?** Una forma de ORGANIZAR el código en 3 partes.

```
MODELO (Model)
├─ Representa los datos
└─ Ejemplo: vehiculo.java con placa, marca, modelo

VISTA (View)
├─ Lo que ve el usuario
└─ Ejemplo: formulario para agregar vehículo

CONTROLADOR (Controller)
├─ Conecta Modelo y Vista
└─ Ejemplo: cuando haces click en "Guardar", el controlador
            toma los datos y los guarda en la base de datos
```

**Analogía del Restaurante:**
- **Modelo**: Los ingredientes en la cocina
- **Vista**: El menú que lees
- **Controlador**: El mesero que toma tu orden

---

### **Repository / DAO** (Acceso a Datos)
**¿Qué es?** La capa que HABLA con la base de datos.

**Sin Repository:**
```java
// Tienes que escribir SQL a mano
String sql = "SELECT * FROM vehiculos WHERE placa = ?";
// 10 líneas más de código...
```

**Con Repository:**
```java
// Spring Boot lo hace automático
vehiculoRepository.findByPlaca("ABC123");
```

**Analogía:** Es como tener un ASISTENTE que busca archivos por ti en lugar de buscarlos tú mismo.

---

### **DTO** (Data Transfer Object)
**¿Qué es?** Un "contenedor" para mover datos entre capas.

**Problema:** No quieres enviar la contraseña del usuario al Frontend.

**Solución:**
```java
// Entity (tabla completa)
class Usuario {
  Long id;
  String nombre;
  String email;
  String passwordHash;  // ¡NO queremos enviar esto!
}

// DTO (solo lo que envías)
class UsuarioDTO {
  Long id;
  String nombre;
  String email;
  // Sin password
}
```

**Analogía:** Es como mostrar tu FOTO en el DNI pero no tu dirección completa.

---

### **Dependency Injection** (Inyección de Dependencias)
**¿Qué es?** Spring Boot te da las cosas que necesitas AUTOMÁTICAMENTE.

**Sin Inyección:**
```java
class VehiculoService {
  VehiculoRepository repo = new VehiculoRepository(); // Tú lo creas
}
```

**Con Inyección (Spring Boot):**
```java
@Service
class VehiculoService {
  @Autowired
  VehiculoRepository repo; // Spring Boot lo crea automáticamente
}
```

**Analogía:** Es como llegar a un hotel y que ya esté TODO listo (toallas, sábanas) sin que tú lo pidas.

---

### **JWT** (JSON Web Token)
**¿Qué es?** Una "credencial digital" para mantener la sesión del usuario.

**Cómo funciona:**
1. Usuario hace login
2. Backend genera un TOKEN (código secreto)
3. Frontend guarda ese token
4. En cada petición, Frontend envía el token
5. Backend verifica que el token es válido

**Analogía:** Es como la PULSERA que te dan en un parque de diversiones. Mientras la tengas, puedes subir a todos los juegos.

---

## 📦 HERRAMIENTAS

### **Maven / Gradle** (Gestores de Dependencias)
**¿Qué es?** Herramientas que DESCARGAN librerías que necesitas.

**Sin Maven:**
```
1. Buscar en Google "mysql connector java"
2. Descargar el archivo .jar
3. Copiarlo a tu proyecto
4. Repetir para cada librería (50 veces)
```

**Con Maven:**
```xml
<dependency>
  <groupId>mysql</groupId>
  <artifactId>mysql-connector-java</artifactId>
</dependency>
```
Y Maven descarga TODO automáticamente.

**Analogía:** Es como hacer compras en AMAZON en lugar de ir a 20 tiendas diferentes.

---

### **npm** (Node Package Manager)
**¿Qué es?** Lo mismo que Maven, pero para JavaScript.

```bash
npm install axios    # Instala librería axios
npm install vue      # Instala Vue.js
```

---

### **Git** (Control de Versiones)
**¿Qué es?** Una "máquina del tiempo" para tu código.

**Funciones:**
- Guardar versiones de tu código
- Volver atrás si algo se rompe
- Trabajar en equipo sin pisarse
- Tener un "backup" en la nube (GitHub)

**Comandos básicos:**
```bash
git init              # Empezar a usar Git
git add .             # Agregar archivos
git commit -m "msg"   # Guardar versión
git push              # Subir a GitHub
```

**Analogía:** Es como guardar partidas en un videojuego. Si mueres, vuelves al último checkpoint.

---

### **Postman** (Probador de APIs)
**¿Qué es?** Una herramienta para PROBAR si tu Backend funciona.

**Sin Postman:**
```
1. Crear el Frontend
2. Hacer clic en botones
3. Ver si funciona
4. Si no funciona, ¿es el Frontend o el Backend?
```

**Con Postman:**
```
1. Probar DIRECTAMENTE el Backend
2. Ver exactamente qué responde
3. Corregir errores
4. Ahora sí crear el Frontend
```

**Analogía:** Es como probar que el MOTOR de un carro funciona ANTES de ponerle las ruedas.

---

## 🎯 FLUJO DE TRABAJO TÍPICO

### Crear una nueva funcionalidad: "Lista de Vehículos"

**1. Backend (Spring Boot):**
```java
// 1. Crear la tabla (Entity)
@Entity
class Vehiculo {
  @Id Long id;
  String placa;
  String marca;
}

// 2. Crear el Repository
interface VehiculoRepository extends JpaRepository<Vehiculo, Long> {}

// 3. Crear el Controller
@RestController
class VehiculoController {
  @GetMapping("/api/vehiculos")
  List<Vehiculo> listar() {
    return vehiculoRepository.findAll();
  }
}
```

**2. Probar en Postman:**
```
GET http://localhost:8080/api/vehiculos
Respuesta: [{"id":1,"placa":"ABC123","marca":"Toyota"}]
```

**3. Frontend (Vue.js):**
```vue
<template>
  <div>
    <h1>Vehículos</h1>
    <ul>
      <li v-for="v in vehiculos">{{ v.placa }} - {{ v.marca }}</li>
    </ul>
  </div>
</template>

<script>
export default {
  data() {
    return { vehiculos: [] }
  },
  mounted() {
    fetch('http://localhost:8080/api/vehiculos')
      .then(r => r.json())
      .then(data => this.vehiculos = data)
  }
}
</script>
```

---

## ❓ PREGUNTAS FRECUENTES

**P: ¿Necesito ser experto en Java para usar Spring Boot?**
R: No. Necesitas saber lo básico (variables, if/else, bucles, clases). Lo demás lo aprendes en el camino.

**P: ¿Es mejor React o Vue?**
R: Ambos son excelentes. Vue es más fácil al inicio. React tiene más trabajo disponible.

**P: ¿Cuánto tiempo me toma aprender esto?**
R: Si estudias 2-3 horas diarias:
- Spring Boot básico: 2-3 semanas
- Vue.js básico: 1-2 semanas
- Unir ambos: 1 semana
- **Total: 6-8 semanas para hacer algo funcional**

**P: ¿Puedo usar otra base de datos en lugar de MySQL?**
R: Sí. PostgreSQL, SQL Server, Oracle. Spring Boot funciona con todas.

**P: ¿Qué pasa con los archivos (imágenes de vehículos)?**
R: Se suben al servidor y se guarda la RUTA en la base de datos, no el archivo completo.

---

## 🎓 CURSOS RECOMENDADOS (GRATIS)

### Spring Boot
1. **YouTube: MitoCode** - "Spring Boot de 0 a 100" (Español)
2. **Spring Academy** - https://spring.academy/ (Inglés, con certificado gratis)

### Vue.js
1. **YouTube: Bluuweb** - "Vue.js 3 desde Cero" (Español)
2. **Vue Mastery** - Primeros cursos gratis (Inglés)

### Git
1. **YouTube: Fazt** - "Git y GitHub desde Cero" (Español, 30 min)

---

## 💡 CONSEJOS FINALES

1. **No aprendas todo a la vez**
   - Semana 1-3: Solo Spring Boot
   - Semana 4-5: Solo Vue.js
   - Semana 6+: Unir ambos

2. **Programa TODOS LOS DÍAS** (aunque sean 30 minutos)
   - Es mejor 30 min diarios que 5 horas el sábado

3. **Copia código al inicio**
   - No tiene nada de malo copiar ejemplos
   - Con el tiempo entenderás qué hace cada línea

4. **Busca "tutorial + tu idioma"**
   - Hay MUY buenos tutoriales en español
   - No necesitas saber inglés perfecto

5. **Únete a comunidades**
   - Discord de programación en español
   - Grupos de Facebook de Spring Boot
   - Stack Overflow en español

---

**¿Listo para empezar? Dime qué quieres aprender primero:**
1. Instalar herramientas paso a paso
2. Crear tu primer proyecto Spring Boot
3. Entender mejor las tablas de tu base de datos actual
4. Ver ejemplos de código simple comentado línea por línea
