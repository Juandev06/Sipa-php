# 🚀 CONFIGURACIÓN ENTORNO PHP - DESARROLLO LOCAL

## ✅ LO QUE YA TIENES

- ✅ XAMPP instalado en `C:\xampp\`
- ✅ MySQL/MariaDB corriendo (puerto 3306)
- ✅ Apache corriendo (puerto 80)
- ✅ phpMyAdmin disponible
- ✅ Código PHP en `C:\Users\juand\Desktop\SIPA\Parqueautomotor\`

---

## 📋 PASOS PARA CONFIGURAR (15 minutos)

### **PASO 1: Importar Base de Datos** ⏱️ 5 min

#### Opción A: phpMyAdmin (Visual - RECOMENDADO)

1. **Abre phpMyAdmin:**
   - Ya debería estar abierto en tu navegador
   - Si no: http://localhost/phpmyadmin
   - O haz clic en "Admin" junto a MySQL en XAMPP Control Panel

2. **Crear base de datos:**
   - Clic en "Nueva" (sidebar izquierdo)
   - Nombre: `serviciu_servisipa_dev`
   - Cotejamiento: `utf8mb4_unicode_ci`
   - Clic en "Crear"

3. **Importar datos:**
   - Selecciona `serviciu_servisipa_dev` (sidebar izquierdo)
   - Clic en pestaña "Importar"
   - Clic en "Seleccionar archivo"
   - Navega a: `C:\Users\juand\Desktop\SIPA\serviciu_servisipa.sql`
   - Scroll abajo → Clic en "Continuar"
   - ⏳ Espera 30-60 segundos
   - ✅ Deberías ver: "Importación finalizada correctamente"

#### Opción B: Línea de Comandos (Rápido - Avanzado)

```powershell
# Ejecuta esto en PowerShell:
cd C:\Users\juand\Desktop\SIPA
& "C:\xampp\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS serviciu_servisipa_dev CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
& "C:\xampp\mysql\bin\mysql.exe" -u root serviciu_servisipa_dev < serviciu_servisipa.sql
```

---

### **PASO 2: Configurar Proyecto PHP** ⏱️ 5 min

1. **Copiar proyecto a carpeta de XAMPP:**

```powershell
# Ejecuta en PowerShell:
Copy-Item -Path "C:\Users\juand\Desktop\SIPA\Parqueautomotor\Parqueautomotor" -Destination "C:\xampp\htdocs\sipa-dev" -Recurse -Force

Write-Host "✅ Proyecto copiado a C:\xampp\htdocs\sipa-dev"
```

2. **Modificar configuración de base de datos:**

Abre: `C:\xampp\htdocs\sipa-dev\app\Config\Database.php`

**Busca (línea ~35):**
```php
'database' => 'serviciu_servisipa',
```

**Cámbialo a:**
```php
'database' => 'serviciu_servisipa_dev',  // BD de desarrollo
```

**GUARDA el archivo** (Ctrl + S)

---

### **PASO 3: Probar que Funciona** ⏱️ 5 min

1. **Abre tu navegador**

2. **Ve a:** http://localhost/sipa-dev/public

3. **Deberías ver:**
   - La página de login del sistema
   - Sin errores de conexión

4. **Prueba login:**
   - Usuario: `apoyosistemas@serviciudad.gov.co`
   - Contraseña: (la contraseña del usuario con ID 1)
   - O usa los datos de cualquier usuario de la tabla `usuarios`

---

## 🔒 SEGURIDAD: ¿Qué NO puede pasar?

### ✅ SEGURO - Trabajas en:
- Base de datos: `serviciu_servisipa_dev` (localhost)
- Carpeta: `C:\xampp\htdocs\sipa-dev\`
- URL: `http://localhost/sipa-dev/public`

### ⛔ PRODUCCIÓN - NO tocas:
- Base de datos: `serviciu_servisipa` (servidor remoto)
- Servidor: `serviciudad.gov.co`
- URL: `https://www.serviciudad.gov.co/Parqueautomotor/public`

**Son COMPLETAMENTE INDEPENDIENTES.** No hay forma de que rompas producción.

---

## 🛠️ HERRAMIENTAS DISPONIBLES

### 1. XAMPP Control Panel
- **Ubicación:** `C:\xampp\xampp-control.exe`
- **Uso:**
  - Iniciar/Detener MySQL
  - Iniciar/Detener Apache
  - Ver logs de errores

### 2. phpMyAdmin
- **URL:** http://localhost/phpmyadmin
- **Uso:**
  - Ver tablas y datos
  - Ejecutar consultas SQL
  - Exportar/Importar bases de datos

### 3. VS Code (Ya lo tienes)
- **Extensiones recomendadas:**
  - PHP Intelephense
  - PHP Debug
  - MySQL (por Weijan Chen)

---

## 📁 ESTRUCTURA DEL PROYECTO

```
C:\xampp\htdocs\sipa-dev\
├── app/
│   ├── Config/
│   │   └── Database.php       ← Configuración BD (YA MODIFICADO)
│   ├── Controllers/           ← Lógica del negocio
│   ├── Models/                ← Interacción con BD
│   └── Views/                 ← HTML/Frontend
├── public/
│   ├── index.php              ← Punto de entrada
│   ├── css/
│   ├── js/
│   └── img/
└── writable/
    └── logs/                  ← Logs de errores
```

---

## 🐛 SOLUCIÓN DE PROBLEMAS

### Error: "403 Forbidden"
**Solución:**
```apache
# Edita: C:\xampp\apache\conf\httpd.conf
# Busca: "Require all denied"
# Cámbialo a: "Require all granted"
# Reinicia Apache en XAMPP Control Panel
```

### Error: "Connection refused" o "No database selected"
**Solución:**
1. Verifica que MySQL esté corriendo (XAMPP Control Panel)
2. Verifica que modificaste `Database.php` correctamente
3. Verifica que la BD `serviciu_servisipa_dev` exista en phpMyAdmin

### Error: "Call to undefined function CodeIgniter\..."
**Solución:**
```powershell
# Instalar dependencias de Composer:
cd C:\xampp\htdocs\sipa-dev
composer install
```

Si no tienes Composer instalado:
- Descarga: https://getcomposer.org/Composer-Setup.exe
- Ejecuta el instalador
- Reinicia PowerShell

---

## 📝 PRÓXIMOS PASOS (Después del setup)

### 1. Familiarizarte con el código
- Explora los Controllers en `app/Controllers/`
- Revisa los Models en `app/Models/`
- Entiende las Views en `app/Views/`

### 2. Hacer cambios de prueba
- Modifica algún texto en una vista
- Recarga el navegador
- Verifica el cambio

### 3. Aprender CodeIgniter 4
- Documentación: https://codeigniter.com/user_guide/
- Tutorial español: https://www.youtube.com/watch?v=P-QJBrVVuHk

---

## 🎯 ESTADO ACTUAL

- [x] XAMPP instalado
- [x] MySQL corriendo
- [x] Apache corriendo
- [x] phpMyAdmin accesible
- [ ] Base de datos importada ← **HAZLO AHORA**
- [ ] Proyecto configurado ← **DESPUÉS DE IMPORTAR BD**
- [ ] Sistema funcionando ← **PRUÉBALO AL FINAL**

---

## 💡 TIPS IMPORTANTES

1. **SIEMPRE trabaja en `http://localhost/sipa-dev/`**
   - NUNCA modifiques archivos en `C:\Users\juand\Desktop\SIPA\Parqueautomotor\`
   - Esa es tu copia de respaldo

2. **Usa Git para control de versiones:**
```powershell
cd C:\xampp\htdocs\sipa-dev
git init
git add .
git commit -m "Configuración inicial desarrollo"
```

3. **Haz backups de la BD regularmente:**
   - phpMyAdmin → Exportar
   - Guarda el .sql con fecha
   - Ejemplo: `sipa_dev_2026-01-20.sql`

4. **Revisa logs cuando algo falle:**
   - `C:\xampp\htdocs\sipa-dev\writable\logs\`
   - `C:\xampp\apache\logs\error.log`

---

## ✅ CHECKLIST FINAL

Antes de empezar a programar:

- [ ] phpMyAdmin abre sin errores
- [ ] Base de datos `serviciu_servisipa_dev` existe
- [ ] Tiene todas las tablas (usuarios, vehiculos, etc.)
- [ ] Archivo `Database.php` apunta a `serviciu_servisipa_dev`
- [ ] http://localhost/sipa-dev/public muestra el sistema
- [ ] Puedes hacer login

**Cuando completes estos pasos, estás LISTO para trabajar.** 🚀

---

**¿Necesitas ayuda con algún paso? ¡Pregunta!**
