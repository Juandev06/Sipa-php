# 🎯 ENTIDADES JAVA PARA TU BASE DE DATOS EXISTENTE

## ✅ Configuración de Base de Datos

Usa tu BD actual: `serviciu_servisipa` en `localhost:3306`

---

## 📁 ESTRUCTURA DE ARCHIVOS

```
sipa-backend/
└── src/
    └── main/
        └── java/
            └── com/
                └── serviciudad/
                    └── sipa/
                        ├── entity/          ← AQUÍ VAN ESTAS CLASES
                        │   ├── Usuario.java
                        │   ├── Vehiculo.java
                        │   ├── Conductor.java
                        │   ├── Combustible.java
                        │   ├── Mantenimiento.java
                        │   ├── ConductorVehiculo.java
                        │   ├── Turnero.java
                        │   └── Sala.java
                        ├── repository/
                        ├── service/
                        └── controller/
```

---

## 1️⃣ USUARIO.JAVA

```java
package com.serviciudad.sipa.entity;

import jakarta.persistence.*;
import lombok.Data;
import lombok.NoArgsConstructor;
import lombok.AllArgsConstructor;

@Data
@NoArgsConstructor
@AllArgsConstructor
@Entity
@Table(name = "usuarios")
public class Usuario {
    
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    @Column(name = "id_usuario")
    private Integer idUsuario;
    
    @Column(name = "nombres", nullable = false, length = 100)
    private String nombres;
    
    @Column(name = "apellidos", nullable = false, length = 100)
    private String apellidos;
    
    @Column(name = "cedula", nullable = false, length = 255)
    private String cedula;
    
    @Column(name = "telefonos", nullable = false, length = 250)
    private String telefonos;
    
    @Column(name = "email", nullable = false, columnDefinition = "TEXT")
    private String email;
    
    @Column(name = "departamento", nullable = false, length = 100)
    private String departamento;
    
    @Column(name = "cargo", nullable = false, length = 100)
    private String cargo;
    
    @Column(name = "estado", nullable = false, length = 100)
    private String estado;
    
    @Column(name = "password", nullable = false, length = 255)
    private String password;
    
    @Column(name = "tipo", nullable = false, length = 255)
    private String tipo;
    
    @Column(name = "permisos", nullable = false, length = 100)
    private String permisos;
    
    @Column(name = "imagen", length = 100)
    private String imagen;
}
```

---

## 2️⃣ VEHICULO.JAVA

```java
package com.serviciudad.sipa.entity;

import jakarta.persistence.*;
import lombok.Data;
import lombok.NoArgsConstructor;
import lombok.AllArgsConstructor;
import java.time.LocalDate;

@Data
@NoArgsConstructor
@AllArgsConstructor
@Entity
@Table(name = "vehiculos")
public class Vehiculo {
    
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    private Integer id;
    
    @Column(name = "propietario", length = 200)
    private String propietario;
    
    @Column(name = "identificacion", length = 200)
    private String identificacion;
    
    @Column(name = "tpropiedad", length = 200)
    private String tpropiedad;
    
    @Column(name = "vsoat")
    private LocalDate vsoat;
    
    @Column(name = "vtmecanica")
    private LocalDate vtmecanica;
    
    @Column(name = "vimpuesto")
    private LocalDate vimpuesto;
    
    @Column(name = "estado", length = 200)
    private String estado;
    
    @Column(name = "seccion", length = 200)
    private String seccion;
    
    @Column(name = "clase", length = 200)
    private String clase;
    
    @Column(name = "placa", length = 200)
    private String placa;
    
    @Column(name = "modelo", length = 200)
    private String modelo;
    
    @Column(name = "marca", length = 200)
    private String marca;
    
    @Column(name = "color", length = 200)
    private String color;
    
    @Column(name = "capacidad", length = 200)
    private String capacidad;
    
    @Column(name = "cilindraje", length = 200)
    private String cilindraje;
    
    @Column(name = "combustible", length = 200)
    private String combustible;
    
    @Column(name = "avaluo", length = 200)
    private String avaluo;
    
    @Column(name = "tcaja", length = 200)
    private String tcaja;
    
    @Column(name = "nmotor", length = 200)
    private String nmotor;
    
    @Column(name = "nserie", length = 200)
    private String nserie;
    
    @Column(name = "nchasis", length = 200)
    private String nchasis;
    
    @Column(name = "stp", length = 200)
    private String stp;
    
    @Column(name = "ssoat", length = 200)
    private String ssoat;
    
    @Column(name = "srt", length = 200)
    private String srt;
    
    @Column(name = "sff", length = 200)
    private String sff;
    
    @Column(name = "sfl", length = 200)
    private String sfl;
    
    @Column(name = "si", length = 200)
    private String si;
    
    @Column(name = "idconductor", length = 200)
    private String idconductor;
    
    @Column(name = "fcreacion", length = 200)
    private String fcreacion;
    
    @Column(name = "fmodificacion", length = 200)
    private String fmodificacion;
}
```

---

## 3️⃣ CONDUCTOR.JAVA

```java
package com.serviciudad.sipa.entity;

import jakarta.persistence.*;
import lombok.Data;
import lombok.NoArgsConstructor;
import lombok.AllArgsConstructor;

@Data
@NoArgsConstructor
@AllArgsConstructor
@Entity
@Table(name = "conductores")
public class Conductor {
    
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    @Column(name = "idconductores")
    private Integer idConductores;
    
    @Column(name = "cedula", nullable = false)
    private Integer cedula;
    
    @Column(name = "nombres", nullable = false, length = 200)
    private String nombres;
    
    @Column(name = "apellidos", nullable = false, length = 200)
    private String apellidos;
    
    @Column(name = "telefonos", nullable = false, length = 200)
    private String telefonos;
    
    @Column(name = "direccion", nullable = false, length = 200)
    private String direccion;
    
    @Column(name = "felicencia", nullable = false, length = 200)
    private String felicencia;
    
    @Column(name = "fvlicencia", nullable = false, length = 200)
    private String fvlicencia;
    
    @Column(name = "estado", nullable = false, length = 200)
    private String estado;
    
    @Column(name = "imagenlicencia", nullable = false, length = 200)
    private String imagenlicencia;
    
    @Column(name = "imagencedula", nullable = false, length = 200)
    private String imagencedula;
    
    @Column(name = "usuario", nullable = false, length = 200)
    private String usuario;
    
    @Column(name = "usuarioedita", nullable = false, length = 200)
    private String usuarioedita;
    
    @Column(name = "fcreacion", nullable = false, length = 200)
    private String fcreacion;
    
    @Column(name = "fmodificacion", nullable = false, length = 2000)
    private String fmodificacion;
}
```

---

## 4️⃣ COMBUSTIBLE.JAVA

```java
package com.serviciudad.sipa.entity;

import jakarta.persistence.*;
import lombok.Data;
import lombok.NoArgsConstructor;
import lombok.AllArgsConstructor;
import java.time.LocalDate;

@Data
@NoArgsConstructor
@AllArgsConstructor
@Entity
@Table(name = "combustible")
public class Combustible {
    
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    @Column(name = "idcombustible")
    private Integer idCombustible;
    
    @Column(name = "placa", nullable = false, length = 200)
    private String placa;
    
    @Column(name = "fecha", nullable = false)
    private LocalDate fecha;
    
    @Column(name = "tcombustible", nullable = false, length = 200)
    private String tcombustible;
    
    @Column(name = "kilometraje", nullable = false, length = 200)
    private String kilometraje;
    
    @Column(name = "precio", nullable = false)
    private Integer precio;
    
    @Column(name = "ngalones", nullable = false)
    private Float ngalones;
    
    @Column(name = "total", nullable = false)
    private Float total;
    
    @Column(name = "factura", nullable = false, length = 200)
    private String factura;
    
    @Column(name = "fcreacion", nullable = false, length = 200)
    private String fcreacion;
    
    @Column(name = "fmodificacion", nullable = false, length = 200)
    private String fmodificacion;
}
```

---

## 5️⃣ MANTENIMIENTO.JAVA

```java
package com.serviciudad.sipa.entity;

import jakarta.persistence.*;
import lombok.Data;
import lombok.NoArgsConstructor;
import lombok.AllArgsConstructor;

@Data
@NoArgsConstructor
@AllArgsConstructor
@Entity
@Table(name = "mantenimientos")
public class Mantenimiento {
    
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    @Column(name = "idmantenimientos")
    private Integer idMantenimientos;
    
    @Column(name = "facturam", nullable = false, length = 200)
    private String facturam;
    
    @Column(name = "fecha", nullable = false, length = 200)
    private String fecha;
    
    @Column(name = "placa", nullable = false, length = 200)
    private String placa;
    
    @Column(name = "tipo", nullable = false, length = 200)
    private String tipo;
    
    @Column(name = "revisado", nullable = false, length = 200)
    private String revisado;
    
    @Column(name = "detalle", nullable = false, columnDefinition = "TEXT")
    private String detalle;
    
    @Column(name = "iva", nullable = false)
    private Float iva;
    
    @Column(name = "cantidad", nullable = false)
    private Integer cantidad;
    
    @Column(name = "vunitario", nullable = false)
    private Integer vunitario;
    
    @Column(name = "vtotal", nullable = false)
    private Float vtotal;
    
    @Column(name = "totalfactura", nullable = false)
    private Float totalfactura;
}
```

---

## 6️⃣ CONDUCTORVEHICULO.JAVA (Tabla cconductor)

```java
package com.serviciudad.sipa.entity;

import jakarta.persistence.*;
import lombok.Data;
import lombok.NoArgsConstructor;
import lombok.AllArgsConstructor;

@Data
@NoArgsConstructor
@AllArgsConstructor
@Entity
@Table(name = "cconductor")
public class ConductorVehiculo {
    
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    @Column(name = "idconductor")
    private Integer idConductor;
    
    @Column(name = "placa", nullable = false, length = 200)
    private String placa;
    
    @Column(name = "conductor", nullable = false, length = 200)
    private String conductor;
    
    @Column(name = "fecha", nullable = false, length = 200)
    private String fecha;
}
```

---

## 7️⃣ TURNERO.JAVA

```java
package com.serviciudad.sipa.entity;

import jakarta.persistence.*;
import lombok.Data;
import lombok.NoArgsConstructor;
import lombok.AllArgsConstructor;
import java.time.LocalDateTime;

@Data
@NoArgsConstructor
@AllArgsConstructor
@Entity
@Table(name = "turnero")
public class Turnero {
    
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    @Column(name = "registro")
    private Integer registro;
    
    @Column(name = "turno", length = 200)
    private String turno;
    
    @Column(name = "fecha")
    private LocalDateTime fecha;
    
    @Column(name = "estado", length = 200)
    private String estado;
}
```

---

## 8️⃣ SALA.JAVA

```java
package com.serviciudad.sipa.entity;

import jakarta.persistence.*;
import lombok.Data;
import lombok.NoArgsConstructor;
import lombok.AllArgsConstructor;

@Data
@NoArgsConstructor
@AllArgsConstructor
@Entity
@Table(name = "sala")
public class Sala {
    
    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    @Column(name = "rsala")
    private Integer rsala;
    
    @Column(name = "idsala", length = 200)
    private String idsala;
    
    @Column(name = "fecha", length = 200)
    private String fecha;
    
    @Column(name = "estado", length = 200)
    private String estado;
}
```

---

## 🛠️ APPLICATION.PROPERTIES

Conecta a tu BD existente:

```properties
# Configuración de Base de Datos
spring.datasource.url=jdbc:mysql://localhost:3306/serviciu_servisipa
spring.datasource.username=serviciu_servisipa
spring.datasource.password=&fOaqYUAX(;8)
spring.datasource.driver-class-name=com.mysql.cj.jdbc.Driver

# JPA/Hibernate
spring.jpa.hibernate.ddl-auto=none
spring.jpa.show-sql=true
spring.jpa.properties.hibernate.format_sql=true
spring.jpa.properties.hibernate.dialect=org.hibernate.dialect.MySQLDialect

# Puerto del servidor
server.port=8080
```

---

## 📦 DEPENDENCIAS (pom.xml)

```xml
<dependencies>
    <!-- Spring Boot Web -->
    <dependency>
        <groupId>org.springframework.boot</groupId>
        <artifactId>spring-boot-starter-web</artifactId>
    </dependency>

    <!-- Spring Data JPA -->
    <dependency>
        <groupId>org.springframework.boot</groupId>
        <artifactId>spring-boot-starter-data-jpa</artifactId>
    </dependency>

    <!-- MySQL Driver -->
    <dependency>
        <groupId>com.mysql</groupId>
        <artifactId>mysql-connector-j</artifactId>
        <scope>runtime</scope>
    </dependency>

    <!-- Lombok (Evita escribir getters/setters) -->
    <dependency>
        <groupId>org.projectlombok</groupId>
        <artifactId>lombok</artifactId>
        <optional>true</optional>
    </dependency>

    <!-- Spring Boot DevTools (Recarga automática) -->
    <dependency>
        <groupId>org.springframework.boot</groupId>
        <artifactId>spring-boot-devtools</artifactId>
        <scope>runtime</scope>
        <optional>true</optional>
    </dependency>

    <!-- Spring Security (Para autenticación) -->
    <dependency>
        <groupId>org.springframework.boot</groupId>
        <artifactId>spring-boot-starter-security</artifactId>
    </dependency>

    <!-- JWT para tokens -->
    <dependency>
        <groupId>io.jsonwebtoken</groupId>
        <artifactId>jjwt-api</artifactId>
        <version>0.11.5</version>
    </dependency>
    <dependency>
        <groupId>io.jsonwebtoken</groupId>
        <artifactId>jjwt-impl</artifactId>
        <version>0.11.5</version>
        <scope>runtime</scope>
    </dependency>
    <dependency>
        <groupId>io.jsonwebtoken</groupId>
        <artifactId>jjwt-jackson</artifactId>
        <version>0.11.5</version>
        <scope>runtime</scope>
    </dependency>

    <!-- Validation -->
    <dependency>
        <groupId>org.springframework.boot</groupId>
        <artifactId>spring-boot-starter-validation</artifactId>
    </dependency>
</dependencies>
```

---

## ✅ VENTAJAS DE USAR TU BD EXISTENTE

1. ✅ **No pierdes datos** - 10,000+ registros de combustible se mantienen
2. ✅ **No rediseñas tablas** - Usas la estructura que ya funciona
3. ✅ **Migración gradual** - Puedes migrar módulo por módulo
4. ✅ **Comparación fácil** - PHP y Java apuntan a la misma BD
5. ✅ **Rollback simple** - Si algo falla, vuelves a PHP

---

## 🎯 PRÓXIMOS PASOS

### Día 1 (HOY)
1. Instalar herramientas (GUIA_INSTALACION.md)
2. Crear proyecto Spring Boot en IntelliJ
3. Copiar estas entidades
4. Probar conexión a BD

### Día 2
1. Crear Repository para Usuario
2. Crear Service para Usuario
3. Crear Controller para Usuario
4. Probar CRUD con Postman

### Día 3
1. Migrar Vehiculo (igual que Usuario)
2. Probar endpoints

### Día 4-5
1. Autenticación con JWT
2. Migrar resto de entidades

---

## 🔒 IMPORTANTE: SEGURIDAD

### ⚠️ NO subas el `application.properties` a GitHub

Crea `.gitignore`:
```
application.properties
application-local.properties
*.log
target/
.idea/
```

### Usa variables de entorno (Recomendado):
```properties
spring.datasource.url=${DB_URL:jdbc:mysql://localhost:3306/serviciu_servisipa}
spring.datasource.username=${DB_USER:serviciu_servisipa}
spring.datasource.password=${DB_PASSWORD}
```

---

## 📞 SIGUIENTE ACCIÓN

**¿Ya instalaste todas las herramientas?**

Si SÍ → Crea el proyecto Spring Boot y copiamos estas entidades
Si NO → Sigue GUIA_INSTALACION.md primero

**¿Listo para crear tu primer proyecto Spring Boot?** 🚀
