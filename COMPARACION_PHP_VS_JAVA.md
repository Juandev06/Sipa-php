# 🔄 COMPARACIÓN: PHP (CodeIgniter) vs. Java (Spring Boot)

## Ejemplo Real: "Listar Vehículos"

---

## 📄 LO QUE TIENES AHORA (PHP + CodeIgniter)

### 1. **Controlador** - `Vehiculos.php`
```php
<?php namespace App\Controllers;
use App\Models\VehiculosModel;

class Vehiculos extends BaseController {
    
    public function index() {
        $datos['session'] = $this->session->get();
        return view('menu', $datos) . view('Administrador/vehiculos.php', $datos);
    }
    
    public function listarVehiculos() {
        $model = new VehiculosModel();
        $vehiculos = $model->findAll();
        return json_encode($vehiculos);
    }
}
```

### 2. **Modelo** - `VehiculosModel.php`
```php
<?php namespace App\Models;
use CodeIgniter\Model;

class VehiculosModel extends Model {
    protected $table      = 'vehiculos';
    protected $primaryKey = 'id';
    protected $allowedFields = ['placa', 'marca', 'modelo', 'color'];
}
```

### 3. **Vista** - `vehiculos.php`
```php
<!DOCTYPE html>
<html>
<body>
    <h1>Vehículos</h1>
    <table id="tabla-vehiculos">
        <thead>
            <tr>
                <th>Placa</th>
                <th>Marca</th>
                <th>Modelo</th>
            </tr>
        </thead>
        <tbody>
            <!-- Se llena con JavaScript -->
        </tbody>
    </table>
    
    <script>
        // Petición Ajax para obtener vehículos
        fetch('/vehiculos/listarVehiculos')
            .then(response => response.json())
            .then(data => {
                let tbody = document.querySelector('#tabla-vehiculos tbody');
                data.forEach(v => {
                    tbody.innerHTML += `
                        <tr>
                            <td>${v.placa}</td>
                            <td>${v.marca}</td>
                            <td>${v.modelo}</td>
                        </tr>
                    `;
                });
            });
    </script>
</body>
</html>
```

**📊 PROBLEMAS con este enfoque:**
- ❌ HTML, PHP y JavaScript mezclados
- ❌ Difícil de mantener cuando crece
- ❌ No se puede reutilizar el backend para una app móvil
- ❌ La vista depende del servidor

---

## 🆕 LO QUE VAS A CONSTRUIR (Spring Boot + Vue.js)

### BACKEND (Spring Boot - Java)

#### 1. **Entidad (Modelo)** - `Vehiculo.java`
```java
package com.sipa.entity;

import jakarta.persistence.*;
import lombok.Data;

@Entity
@Table(name = "vehiculos")
@Data  // Genera getters/setters automáticamente
public class Vehiculo {
    
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    private Long id;
    
    @Column(nullable = false, unique = true)
    private String placa;
    
    private String marca;
    private String modelo;
    private String color;
    
    // Lombok genera automáticamente:
    // - getPlaca(), setPlaca()
    // - getMarca(), setMarca()
    // - etc.
}
```
**📝 Explicación:**
- `@Entity`: Le dice a Spring "esto es una tabla de la BD"
- `@Data`: Genera código automático (getters, setters, etc.)
- Es SOLO la estructura de datos, nada de lógica

---

#### 2. **Repository (Acceso a Datos)** - `VehiculoRepository.java`
```java
package com.sipa.repository;

import com.sipa.entity.Vehiculo;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.stereotype.Repository;
import java.util.Optional;

@Repository
public interface VehiculoRepository extends JpaRepository<Vehiculo, Long> {
    
    // Spring Boot genera automáticamente:
    // - findAll() - Listar todos
    // - findById(id) - Buscar por ID
    // - save(vehiculo) - Guardar/Actualizar
    // - deleteById(id) - Eliminar
    
    // Métodos personalizados (Spring los crea automáticamente):
    Optional<Vehiculo> findByPlaca(String placa);
    List<Vehiculo> findByMarca(String marca);
}
```
**📝 Explicación:**
- Solo DECLARAS qué necesitas, Spring lo IMPLEMENTA
- No escribes SQL, Spring lo genera
- `findByPlaca` → Spring entiende "buscar por placa"

---

#### 3. **Service (Lógica de Negocio)** - `VehiculoService.java`
```java
package com.sipa.service;

import com.sipa.entity.Vehiculo;
import com.sipa.repository.VehiculoRepository;
import lombok.RequiredArgsConstructor;
import org.springframework.stereotype.Service;
import java.util.List;

@Service
@RequiredArgsConstructor  // Inyecta dependencias automáticamente
public class VehiculoService {
    
    private final VehiculoRepository vehiculoRepository;
    
    // Listar todos los vehículos
    public List<Vehiculo> listarTodos() {
        return vehiculoRepository.findAll();
    }
    
    // Buscar por ID
    public Vehiculo buscarPorId(Long id) {
        return vehiculoRepository.findById(id)
            .orElseThrow(() -> new RuntimeException("Vehículo no encontrado"));
    }
    
    // Guardar nuevo vehículo
    public Vehiculo guardar(Vehiculo vehiculo) {
        // Validaciones
        if (vehiculo.getPlaca() == null || vehiculo.getPlaca().isEmpty()) {
            throw new RuntimeException("La placa es obligatoria");
        }
        return vehiculoRepository.save(vehiculo);
    }
    
    // Eliminar vehículo
    public void eliminar(Long id) {
        vehiculoRepository.deleteById(id);
    }
}
```
**📝 Explicación:**
- Aquí va la LÓGICA del negocio (validaciones, cálculos)
- Usa el Repository para acceder a la BD
- Separa la lógica del acceso a datos

---

#### 4. **Controller (API REST)** - `VehiculoController.java`
```java
package com.sipa.controller;

import com.sipa.entity.Vehiculo;
import com.sipa.service.VehiculoService;
import lombok.RequiredArgsConstructor;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping("/api/vehiculos")
@CrossOrigin(origins = "http://localhost:5173")  // Permite peticiones de Vue
@RequiredArgsConstructor
public class VehiculoController {
    
    private final VehiculoService vehiculoService;
    
    // GET /api/vehiculos - Listar todos
    @GetMapping
    public ResponseEntity<List<Vehiculo>> listarTodos() {
        List<Vehiculo> vehiculos = vehiculoService.listarTodos();
        return ResponseEntity.ok(vehiculos);
    }
    
    // GET /api/vehiculos/123 - Buscar por ID
    @GetMapping("/{id}")
    public ResponseEntity<Vehiculo> buscarPorId(@PathVariable Long id) {
        Vehiculo vehiculo = vehiculoService.buscarPorId(id);
        return ResponseEntity.ok(vehiculo);
    }
    
    // POST /api/vehiculos - Crear nuevo
    @PostMapping
    public ResponseEntity<Vehiculo> crear(@RequestBody Vehiculo vehiculo) {
        Vehiculo nuevoVehiculo = vehiculoService.guardar(vehiculo);
        return ResponseEntity.ok(nuevoVehiculo);
    }
    
    // PUT /api/vehiculos/123 - Actualizar
    @PutMapping("/{id}")
    public ResponseEntity<Vehiculo> actualizar(
        @PathVariable Long id, 
        @RequestBody Vehiculo vehiculo
    ) {
        vehiculo.setId(id);
        Vehiculo actualizado = vehiculoService.guardar(vehiculo);
        return ResponseEntity.ok(actualizado);
    }
    
    // DELETE /api/vehiculos/123 - Eliminar
    @DeleteMapping("/{id}")
    public ResponseEntity<Void> eliminar(@PathVariable Long id) {
        vehiculoService.eliminar(id);
        return ResponseEntity.noContent().build();
    }
}
```
**📝 Explicación:**
- `@RestController`: Esto es una API REST
- `@GetMapping`, `@PostMapping`: Define qué tipo de petición acepta
- `@PathVariable`: Toma el ID de la URL
- `@RequestBody`: Toma los datos del cuerpo de la petición
- **NO genera HTML**, solo devuelve JSON

---

#### 5. **Configuración de la BD** - `application.properties`
```properties
# Configuración de MySQL
spring.datasource.url=jdbc:mysql://localhost:3306/serviciu_servisipa
spring.datasource.username=serviciu_servisipa
spring.datasource.password=&fOaqYUAX(;8

# Configuración JPA
spring.jpa.hibernate.ddl-auto=update
spring.jpa.show-sql=true
spring.jpa.properties.hibernate.format_sql=true

# Puerto del servidor
server.port=8080
```

---

### FRONTEND (Vue.js)

#### 1. **Servicio API** - `vehiculoService.js`
```javascript
// src/services/vehiculoService.js
import axios from 'axios';

const API_URL = 'http://localhost:8080/api/vehiculos';

export default {
  // Listar todos
  async listarTodos() {
    const response = await axios.get(API_URL);
    return response.data;
  },
  
  // Buscar por ID
  async buscarPorId(id) {
    const response = await axios.get(`${API_URL}/${id}`);
    return response.data;
  },
  
  // Crear nuevo
  async crear(vehiculo) {
    const response = await axios.post(API_URL, vehiculo);
    return response.data;
  },
  
  // Actualizar
  async actualizar(id, vehiculo) {
    const response = await axios.put(`${API_URL}/${id}`, vehiculo);
    return response.data;
  },
  
  // Eliminar
  async eliminar(id) {
    await axios.delete(`${API_URL}/${id}`);
  }
};
```
**📝 Explicación:**
- Centraliza TODAS las llamadas a la API
- Si cambias la URL, solo lo cambias aquí
- Axios maneja automáticamente JSON

---

#### 2. **Componente Vue** - `VehiculosList.vue`
```vue
<template>
  <div class="vehiculos-container">
    <h1>Lista de Vehículos</h1>
    
    <!-- Botón para agregar nuevo -->
    <button @click="mostrarFormulario = true" class="btn-primary">
      + Agregar Vehículo
    </button>
    
    <!-- Loading spinner -->
    <div v-if="cargando" class="loading">
      Cargando vehículos...
    </div>
    
    <!-- Tabla de vehículos -->
    <table v-else class="tabla-vehiculos">
      <thead>
        <tr>
          <th>Placa</th>
          <th>Marca</th>
          <th>Modelo</th>
          <th>Color</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="vehiculo in vehiculos" :key="vehiculo.id">
          <td>{{ vehiculo.placa }}</td>
          <td>{{ vehiculo.marca }}</td>
          <td>{{ vehiculo.modelo }}</td>
          <td>{{ vehiculo.color }}</td>
          <td>
            <button @click="editar(vehiculo)" class="btn-edit">✏️</button>
            <button @click="eliminar(vehiculo.id)" class="btn-delete">🗑️</button>
          </td>
        </tr>
      </tbody>
    </table>
    
    <!-- Mensaje si no hay datos -->
    <p v-if="vehiculos.length === 0 && !cargando">
      No hay vehículos registrados
    </p>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue';
import vehiculoService from '@/services/vehiculoService';

export default {
  name: 'VehiculosList',
  
  setup() {
    // Estado del componente
    const vehiculos = ref([]);
    const cargando = ref(false);
    const mostrarFormulario = ref(false);
    
    // Cargar vehículos al montar el componente
    const cargarVehiculos = async () => {
      try {
        cargando.value = true;
        vehiculos.value = await vehiculoService.listarTodos();
      } catch (error) {
        alert('Error al cargar vehículos: ' + error.message);
      } finally {
        cargando.value = false;
      }
    };
    
    // Eliminar vehículo
    const eliminar = async (id) => {
      if (!confirm('¿Está seguro de eliminar este vehículo?')) {
        return;
      }
      
      try {
        await vehiculoService.eliminar(id);
        alert('Vehículo eliminado correctamente');
        cargarVehiculos(); // Recargar lista
      } catch (error) {
        alert('Error al eliminar: ' + error.message);
      }
    };
    
    // Editar vehículo
    const editar = (vehiculo) => {
      // Redirigir a formulario de edición
      console.log('Editar:', vehiculo);
    };
    
    // Cargar al montar
    onMounted(() => {
      cargarVehiculos();
    });
    
    // Exponer al template
    return {
      vehiculos,
      cargando,
      mostrarFormulario,
      cargarVehiculos,
      eliminar,
      editar
    };
  }
};
</script>

<style scoped>
.vehiculos-container {
  padding: 20px;
}

.tabla-vehiculos {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
}

.tabla-vehiculos th,
.tabla-vehiculos td {
  border: 1px solid #ddd;
  padding: 12px;
  text-align: left;
}

.tabla-vehiculos th {
  background-color: #4CAF50;
  color: white;
}

.btn-primary {
  background-color: #4CAF50;
  color: white;
  padding: 10px 20px;
  border: none;
  cursor: pointer;
}

.btn-edit {
  background-color: #2196F3;
  padding: 5px 10px;
  margin-right: 5px;
}

.btn-delete {
  background-color: #f44336;
  padding: 5px 10px;
}

.loading {
  text-align: center;
  padding: 20px;
  font-size: 18px;
}
</style>
```

**📝 Explicación:**
- `<template>`: El HTML (lo que se ve)
- `<script>`: La lógica (JavaScript)
- `<style scoped>`: Los estilos (CSS solo para este componente)
- `v-for`: Repite elementos (como un foreach)
- `v-if`: Muestra/oculta elementos (como un if)
- `@click`: Ejecuta función al hacer clic

---

## 📊 COMPARACIÓN LADO A LADO

| Aspecto | PHP (Lo que tienes) | Spring Boot + Vue (Lo que quieres) |
|---------|---------------------|-------------------------------------|
| **Líneas de código** | ~100 líneas mezcladas | ~200 líneas ORGANIZADAS |
| **Mantenibilidad** | 😕 Difícil cuando crece | 😊 Fácil, cada cosa en su lugar |
| **Reutilización** | ❌ No puedes usar en app móvil | ✅ Puedes crear app Android/iOS |
| **Testing** | 😔 Difícil de testear | 😊 Fácil de testear cada parte |
| **Escalabilidad** | 😕 Se vuelve lento | 😊 Puedes escalar cada parte |
| **Aprendizaje inicial** | ✅ Más fácil | ⚠️ Más curva de aprendizaje |
| **Oportunidades laborales** | 😕 Menos demandado | ✅ Muy demandado |
| **Organización** | 😕 Todo mezclado | ✅ Separado por responsabilidades |

---

## 🎯 VENTAJAS DEL NUEVO ENFOQUE

### 1. **Separación de Responsabilidades**
```
Backend (Spring Boot):
├─ Solo se preocupa de la LÓGICA y DATOS
└─ No sabe nada de HTML/CSS

Frontend (Vue.js):
├─ Solo se preocupa de la INTERFAZ
└─ No sabe nada de la base de datos
```

### 2. **Reutilización**
Con la misma API puedes crear:
- ✅ Aplicación web (Vue.js)
- ✅ App móvil Android (Kotlin)
- ✅ App móvil iOS (Swift)
- ✅ Aplicación de escritorio

### 3. **Trabajo en Equipo**
```
Desarrollador Backend:
├─ Trabaja en Spring Boot
└─ No toca el Frontend

Desarrollador Frontend:
├─ Trabaja en Vue.js
└─ No toca el Backend

Trabajan en PARALELO sin pisarse
```

### 4. **Testing**
```java
// Test del servicio (sin base de datos)
@Test
void deberiaListarVehiculos() {
  List<Vehiculo> vehiculos = vehiculoService.listarTodos();
  assertEquals(3, vehiculos.size());
}
```

### 5. **Escalabilidad**
```
Si tu app crece:
├─ Puedes separar el Backend en varios servidores
├─ El Frontend en otro servidor (CDN)
└─ La BD en otro servidor
```

---

## 🚀 PRÓXIMOS PASOS

**¿Qué quieres hacer ahora?**

1. **Ver el código completo de un CRUD simple**
   - Te muestro login + listar vehículos completo
   
2. **Crear tu primer proyecto Spring Boot**
   - Paso a paso, desde cero
   
3. **Entender mejor alguna parte**
   - ¿Repository? ¿Entity? ¿Controller?
   
4. **Ver una demostración funcionando**
   - Te doy un proyecto completo para que lo pruebes

**Dime qué prefieres y continuamos. ¡No tengas miedo de preguntar!**
