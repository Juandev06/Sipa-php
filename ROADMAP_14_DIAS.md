# 🚀 ROADMAP INTENSIVO: 14 DÍAS - Spring Boot + Vue.js

**Tu perfil:**
- ✅ 6 horas diarias disponibles
- ✅ Conoces Java básico
- ✅ Prefieres aprender con videos
- 🎯 Objetivo: Sistema funcional en 2 semanas

---

## 📅 SEMANA 1: BACKEND (Spring Boot + MySQL)

### 🟢 DÍA 1: Setup + Fundamentos (Lunes)

#### Mañana (3 horas)

**9:00 - 9:30 | Instalar Herramientas**
1. **JDK 17**
   ```powershell
   # Verificar si ya tienes Java
   java -version
   
   # Si no, descargar de:
   # https://adoptium.net/temurin/releases/?version=17
   # Elegir: Windows x64 MSI
   ```

2. **IntelliJ IDEA Community**
   - https://www.jetbrains.com/idea/download/
   - Descargar versión Community (gratuita)
   - Instalación típica

3. **MySQL Workbench** (ya lo tienes)
4. **Postman**
   - https://www.postman.com/downloads/
   - Crear cuenta gratuita

**9:30 - 11:30 | Videos Fundamentales**

📺 **Video 1: "¿Qué es Spring Boot?" (30 min)**
- https://www.youtube.com/watch?v=5q_e2ok7P8Q
- Canal: MitoCode (Español)
- Toma notas de los conceptos clave

📺 **Video 2: "API REST desde CERO" (45 min)**
- https://www.youtube.com/watch?v=6Q0W2WhlW7w
- Canal: hdeleon.net
- Entiende qué es un endpoint

📺 **Video 3: "Primer proyecto Spring Boot" (45 min)**
- https://www.youtube.com/watch?v=Y-P0P3TTYG8
- Canal: La Geekipedia De Ernesto
- Pausa y sigue los pasos

**11:30 - 12:00 | Descanso + Café ☕**

#### Tarde (3 horas)

**12:00 - 13:30 | Tu Primer Proyecto Spring Boot**

1. **Abrir IntelliJ IDEA**
2. **New Project** → **Spring Initializr**
3. **Configuración:**
   ```
   Name: sipa-backend
   Language: Java
   Type: Maven
   Group: com.sipa
   Artifact: sipa-backend
   Package name: com.sipa.backend
   Java: 17
   ```

4. **Dependencias (muy importante):**
   - Spring Web
   - Spring Data JPA
   - MySQL Driver
   - Lombok
   - Spring Boot DevTools
   - Validation

5. **Crear proyecto** → Esperar descarga de dependencias (5-10 min)

**13:30 - 15:00 | Configurar MySQL**

1. **Crear base de datos de prueba**
   ```sql
   CREATE DATABASE sipa_test;
   USE sipa_test;
   ```

2. **Configurar `application.properties`**
   ```properties
   # Base de datos
   spring.datasource.url=jdbc:mysql://localhost:3306/sipa_test
   spring.datasource.username=serviciu_servisipa
   spring.datasource.password=&fOaqYUAX(;8
   spring.datasource.driver-class-name=com.mysql.cj.jdbc.Driver
   
   # JPA
   spring.jpa.hibernate.ddl-auto=update
   spring.jpa.show-sql=true
   spring.jpa.properties.hibernate.format_sql=true
   spring.jpa.properties.hibernate.dialect=org.hibernate.dialect.MySQL8Dialect
   
   # Puerto
   server.port=8080
   ```

3. **Ejecutar aplicación**
   - Click derecho en `SipaBackendApplication.java`
   - Run 'SipaBackendApplication'
   - Ver en consola: "Tomcat started on port 8080"

**15:00 - 15:30 | Tu Primera API**

Crear archivo: `src/main/java/com/sipa/backend/controller/HelloController.java`
```java
package com.sipa.backend.controller;

import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.RestController;

@RestController
public class HelloController {
    
    @GetMapping("/api/hello")
    public String hello() {
        return "¡Hola desde Spring Boot!";
    }
}
```

**Probar:**
1. Reiniciar aplicación
2. Abrir navegador: http://localhost:8080/api/hello
3. ¡Deberías ver el mensaje!

**✅ Meta del día:** Aplicación corriendo + Primera API funcionando

---

### 🟢 DÍA 2: Entidades y Base de Datos (Martes)

#### Mañana (3 horas)

**9:00 - 10:00 | Videos JPA y Hibernate**

📺 **Video: "JPA y Hibernate explicado SIMPLE" (30 min)**
- https://www.youtube.com/watch?v=cVwWbPT7btQ
- Canal: MitoCode

📺 **Video: "Entidades en Spring Boot" (30 min)**
- https://www.youtube.com/watch?v=DvZhWV_l4tQ

**10:00 - 12:00 | Crear tu Primera Entidad: Usuario**

1. **Crear paquete:** `com.sipa.backend.entity`

2. **Crear clase:** `Usuario.java`
```java
package com.sipa.backend.entity;

import jakarta.persistence.*;
import lombok.Data;
import java.time.LocalDateTime;

@Entity
@Table(name = "usuarios")
@Data
public class Usuario {
    
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    private Long id;
    
    @Column(nullable = false, unique = true, length = 20)
    private String cedula;
    
    @Column(nullable = false, length = 100)
    private String nombres;
    
    @Column(nullable = false, length = 100)
    private String apellidos;
    
    @Column(nullable = false, unique = true, length = 100)
    private String email;
    
    @Column(nullable = false)
    private String password;
    
    @Column(length = 20)
    private String tipo; // "Administrador", "Usuario", "Superusuario"
    
    @Column(name = "fecha_creacion")
    private LocalDateTime fechaCreacion;
    
    @PrePersist
    protected void onCreate() {
        fechaCreacion = LocalDateTime.now();
    }
}
```

3. **Ejecutar aplicación**
   - Spring creará automáticamente la tabla en MySQL
   - Verifica en MySQL Workbench: ¡La tabla existe!

**12:00 - 12:30 | Descanso**

#### Tarde (3 horas)

**12:30 - 13:30 | Repository y Service**

1. **Crear paquete:** `com.sipa.backend.repository`

2. **Crear interface:** `UsuarioRepository.java`
```java
package com.sipa.backend.repository;

import com.sipa.backend.entity.Usuario;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.stereotype.Repository;
import java.util.Optional;

@Repository
public interface UsuarioRepository extends JpaRepository<Usuario, Long> {
    Optional<Usuario> findByCedula(String cedula);
    Optional<Usuario> findByEmail(String email);
}
```

3. **Crear paquete:** `com.sipa.backend.service`

4. **Crear clase:** `UsuarioService.java`
```java
package com.sipa.backend.service;

import com.sipa.backend.entity.Usuario;
import com.sipa.backend.repository.UsuarioRepository;
import lombok.RequiredArgsConstructor;
import org.springframework.stereotype.Service;
import java.util.List;

@Service
@RequiredArgsConstructor
public class UsuarioService {
    
    private final UsuarioRepository usuarioRepository;
    
    public List<Usuario> listarTodos() {
        return usuarioRepository.findAll();
    }
    
    public Usuario buscarPorId(Long id) {
        return usuarioRepository.findById(id)
            .orElseThrow(() -> new RuntimeException("Usuario no encontrado"));
    }
    
    public Usuario guardar(Usuario usuario) {
        return usuarioRepository.save(usuario);
    }
}
```

**13:30 - 15:00 | Controller de Usuarios**

1. **Crear:** `UsuarioController.java`
```java
package com.sipa.backend.controller;

import com.sipa.backend.entity.Usuario;
import com.sipa.backend.service.UsuarioService;
import lombok.RequiredArgsConstructor;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping("/api/usuarios")
@RequiredArgsConstructor
public class UsuarioController {
    
    private final UsuarioService usuarioService;
    
    @GetMapping
    public ResponseEntity<List<Usuario>> listarTodos() {
        return ResponseEntity.ok(usuarioService.listarTodos());
    }
    
    @GetMapping("/{id}")
    public ResponseEntity<Usuario> buscarPorId(@PathVariable Long id) {
        return ResponseEntity.ok(usuarioService.buscarPorId(id));
    }
    
    @PostMapping
    public ResponseEntity<Usuario> crear(@RequestBody Usuario usuario) {
        return ResponseEntity.ok(usuarioService.guardar(usuario));
    }
}
```

**15:00 - 15:30 | Probar con Postman**

1. **Abrir Postman**
2. **Crear usuario (POST):**
   ```
   URL: http://localhost:8080/api/usuarios
   Método: POST
   Body → raw → JSON
   ```
   ```json
   {
     "cedula": "1234567890",
     "nombres": "Juan",
     "apellidos": "Pérez",
     "email": "juan@test.com",
     "password": "123456",
     "tipo": "Administrador"
   }
   ```

3. **Listar usuarios (GET):**
   ```
   URL: http://localhost:8080/api/usuarios
   Método: GET
   ```

**✅ Meta del día:** CRUD básico de usuarios funcionando

---

### 🟢 DÍA 3: Migrar Tabla Vehículos (Miércoles)

#### Mañana (3 horas)

**9:00 - 10:00 | Video de Relaciones JPA**

📺 **Video: "Relaciones JPA (OneToMany, ManyToOne)" (40 min)**
- https://www.youtube.com/watch?v=O_XL9Qj7q5I
- Canal: MitoCode

**10:00 - 12:00 | Entidad Vehiculo**

1. **Analizar tabla actual en MySQL:**
```sql
USE serviciu_servisipa;
DESCRIBE vehiculos;
```

2. **Crear:** `Vehiculo.java`
```java
package com.sipa.backend.entity;

import jakarta.persistence.*;
import lombok.Data;
import java.time.LocalDate;

@Entity
@Table(name = "vehiculos")
@Data
public class Vehiculo {
    
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    private Long id;
    
    @Column(nullable = false, length = 200)
    private String propietario;
    
    @Column(length = 200)
    private String identificacion;
    
    @Column(nullable = false, unique = true, length = 20)
    private String placa;
    
    @Column(length = 10)
    private String modelo;
    
    @Column(length = 100)
    private String marca;
    
    @Column(length = 50)
    private String color;
    
    @Column(length = 50)
    private String capacidad;
    
    @Column(length = 50)
    private String cilindraje;
    
    @Column(length = 50)
    private String combustible;
    
    @Column(length = 100)
    private String avaluo;
    
    @Column(name = "tpropiedad")
    private LocalDate vencimientoTarjetaPropiedad;
    
    @Column(name = "vsoat")
    private LocalDate vencimientoSoat;
    
    @Column(name = "vtmecanica")
    private LocalDate vencimientoTecnomecanica;
    
    @Column(name = "vimpuesto")
    private LocalDate vencimientoImpuesto;
    
    @Column(length = 20)
    private String estado; // "Activo", "Inactivo"
    
    // Rutas de archivos
    @Column(length = 255)
    private String imagenTarjetaPropiedad;
    
    @Column(length = 255)
    private String imagenSoat;
    
    @Column(length = 255)
    private String imagenTecnomecanica;
    
    @Column(length = 255)
    private String imagenImpuesto;
}
```

**12:00 - 12:30 | Descanso**

#### Tarde (3 horas)

**12:30 - 15:30 | Repository, Service y Controller**

**VehiculoRepository.java:**
```java
package com.sipa.backend.repository;

import com.sipa.backend.entity.Vehiculo;
import org.springframework.data.jpa.repository.JpaRepository;
import java.util.Optional;

public interface VehiculoRepository extends JpaRepository<Vehiculo, Long> {
    Optional<Vehiculo> findByPlaca(String placa);
}
```

**VehiculoService.java:**
```java
package com.sipa.backend.service;

import com.sipa.backend.entity.Vehiculo;
import com.sipa.backend.repository.VehiculoRepository;
import lombok.RequiredArgsConstructor;
import org.springframework.stereotype.Service;
import java.util.List;

@Service
@RequiredArgsConstructor
public class VehiculoService {
    
    private final VehiculoRepository vehiculoRepository;
    
    public List<Vehiculo> listarTodos() {
        return vehiculoRepository.findAll();
    }
    
    public Vehiculo buscarPorId(Long id) {
        return vehiculoRepository.findById(id)
            .orElseThrow(() -> new RuntimeException("Vehículo no encontrado"));
    }
    
    public Vehiculo buscarPorPlaca(String placa) {
        return vehiculoRepository.findByPlaca(placa)
            .orElseThrow(() -> new RuntimeException("Vehículo no encontrado"));
    }
    
    public Vehiculo guardar(Vehiculo vehiculo) {
        return vehiculoRepository.save(vehiculo);
    }
    
    public void eliminar(Long id) {
        vehiculoRepository.deleteById(id);
    }
}
```

**VehiculoController.java:**
```java
package com.sipa.backend.controller;

import com.sipa.backend.entity.Vehiculo;
import com.sipa.backend.service.VehiculoService;
import lombok.RequiredArgsConstructor;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping("/api/vehiculos")
@CrossOrigin(origins = "*")
@RequiredArgsConstructor
public class VehiculoController {
    
    private final VehiculoService vehiculoService;
    
    @GetMapping
    public ResponseEntity<List<Vehiculo>> listarTodos() {
        return ResponseEntity.ok(vehiculoService.listarTodos());
    }
    
    @GetMapping("/{id}")
    public ResponseEntity<Vehiculo> buscarPorId(@PathVariable Long id) {
        return ResponseEntity.ok(vehiculoService.buscarPorId(id));
    }
    
    @GetMapping("/placa/{placa}")
    public ResponseEntity<Vehiculo> buscarPorPlaca(@PathVariable String placa) {
        return ResponseEntity.ok(vehiculoService.buscarPorPlaca(placa));
    }
    
    @PostMapping
    public ResponseEntity<Vehiculo> crear(@RequestBody Vehiculo vehiculo) {
        return ResponseEntity.ok(vehiculoService.guardar(vehiculo));
    }
    
    @PutMapping("/{id}")
    public ResponseEntity<Vehiculo> actualizar(
        @PathVariable Long id,
        @RequestBody Vehiculo vehiculo
    ) {
        vehiculo.setId(id);
        return ResponseEntity.ok(vehiculoService.guardar(vehiculo));
    }
    
    @DeleteMapping("/{id}")
    public ResponseEntity<Void> eliminar(@PathVariable Long id) {
        vehiculoService.eliminar(id);
        return ResponseEntity.noContent().build();
    }
}
```

**Probar todo en Postman:**
- GET /api/vehiculos
- POST /api/vehiculos
- PUT /api/vehiculos/1
- DELETE /api/vehiculos/1

**✅ Meta del día:** CRUD completo de vehículos

---

### 🟢 DÍA 4: Sistema de Autenticación (Jueves)

#### Todo el día (6 horas)

📺 **Videos del día:**
- "Spring Security JWT desde cero" (1 hora)
  https://www.youtube.com/watch?v=nwqQYCM4YT8

**Implementar:**
1. Spring Security
2. JWT (JSON Web Tokens)
3. Login endpoint
4. Proteger endpoints

(Código detallado disponible si lo necesitas)

**✅ Meta del día:** Login funcionando con JWT

---

### 🟢 DÍA 5: Resto de Entidades (Viernes)

- Conductores
- Combustible
- Mantenimientos

**✅ Meta del día:** Todas las tablas migradas

---

### 🟢 DÍA 6-7: Fin de Semana - Repaso y Práctica

📺 **Proyecto completo guiado:**
- "Construir API REST completa con Spring Boot" (3-4 horas)
  https://www.youtube.com/watch?v=Vnq8g58-5PY

---

## 📅 SEMANA 2: FRONTEND (Vue.js)

### 🟢 DÍA 8: Setup Vue.js (Lunes)

#### Mañana (3 horas)

**9:00 - 9:30 | Instalar Node.js**
```powershell
# Descargar de: https://nodejs.org/
# Versión LTS (Long Term Support)

# Verificar instalación:
node --version
npm --version
```

**9:30 - 11:30 | Videos Vue.js**

📺 **Video 1: "Vue.js 3 - Introducción" (40 min)**
- https://www.youtube.com/watch?v=GAQB7Y4X5fM
- Canal: Bluuweb

📺 **Video 2: "Crear proyecto Vue.js" (30 min)**
- https://www.youtube.com/watch?v=0u0_X9aM4Pc

📺 **Video 3: "Vue.js Composition API" (40 min)**
- https://www.youtube.com/watch?v=VFZhx-lG8HM

**11:30 - 12:00 | Descanso**

#### Tarde (3 horas)

**12:00 - 13:00 | Crear Proyecto Vue**

```powershell
# Navegar a tu carpeta
cd C:\Users\juand\Desktop\SIPA

# Crear proyecto
npm create vue@latest

# Responder:
# Project name: sipa-frontend
# TypeScript: No
# JSX: No
# Vue Router: Yes
# Pinia: Yes
# Vitest: No
# ESLint: Yes
# Prettier: Yes

# Entrar al proyecto
cd sipa-frontend

# Instalar dependencias
npm install

# Ejecutar
npm run dev

# Abrir: http://localhost:5173
```

**13:00 - 15:00 | Instalar dependencias extras**

```powershell
# Axios (para llamar APIs)
npm install axios

# Bootstrap Vue
npm install bootstrap@5.3.0

# Iconos
npm install bootstrap-icons
```

**15:00 - 15:30 | Estructura del proyecto**

Entender carpetas:
- `src/components/` - Componentes reutilizables
- `src/views/` - Páginas completas
- `src/router/` - Rutas
- `src/assets/` - Imágenes, CSS

**✅ Meta del día:** Vue.js corriendo + Dependencias instaladas

---

### 🟢 DÍA 9-14: Construir Frontend

- Día 9: Login y autenticación
- Día 10: Lista de vehículos
- Día 11: Formulario crear/editar vehículo
- Día 12: Dashboard con estadísticas
- Día 13: Conductores y asignaciones
- Día 14: Pulir y testing

---

## 📚 RECURSOS ADICIONALES

### Canales de YouTube (Español)
1. **MitoCode** - Spring Boot profesional
2. **Bluuweb** - Vue.js desde cero
3. **La Geekipedia De Ernesto** - Tutoriales prácticos
4. **hdeleon.net** - Conceptos claros

### Documentación Oficial
- Spring Boot: https://spring.io/guides
- Vue.js: https://es.vuejs.org/
- MySQL: https://dev.mysql.com/doc/

### Comunidades
- Discord "Programación en Español"
- Stack Overflow en español
- Reddit: r/SpringBoot, r/vuejs

---

## 🎯 CHECKPOINTS IMPORTANTES

**Fin Semana 1:**
- ✅ Backend completo funcionando
- ✅ Todas las APIs probadas en Postman
- ✅ Base de datos migrada

**Fin Semana 2:**
- ✅ Login funcionando
- ✅ Lista y CRUD de vehículos
- ✅ Interface básica pero funcional

---

## 💡 CONSEJOS

1. **No te saltes días** - La consistencia es clave
2. **Haz commits diarios** en Git
3. **Si te atoras más de 1 hora** - busca ayuda
4. **Pausa los videos** y replica el código
5. **Toma notas** de conceptos clave

---

**🚀 ¿LISTO PARA EMPEZAR? Abre IntelliJ IDEA y vamos con el Día 1!**
