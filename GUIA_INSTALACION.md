# 🛠️ GUÍA DE INSTALACIÓN: Todo lo que Necesitas (Paso a Paso)

## ⏱️ Tiempo estimado: 1-2 horas

---

## 1️⃣ JAVA JDK 17

### Descargar
1. Ve a: https://adoptium.net/temurin/releases/?version=17
2. Selecciona:
   - **Operating System:** Windows
   - **Architecture:** x64
   - **Package Type:** JDK
   - **Image Type:** JDK

3. Haz clic en el botón **.msi** (instalador)

### Instalar
1. Ejecuta el archivo descargado
2. **Next** en todas las pantallas
3. **IMPORTANTE:** Marca la opción "Set JAVA_HOME variable"
4. **Install** → Esperar
5. **Finish**

### Verificar
```powershell
# Abrir PowerShell
java -version

# Deberías ver algo como:
# openjdk version "17.0.x"
```

**⚠️ Si no funciona:**
1. Cierra y vuelve a abrir PowerShell
2. Reinicia la computadora

---

## 2️⃣ INTELLIJ IDEA COMMUNITY EDITION

### Descargar
1. Ve a: https://www.jetbrains.com/idea/download/
2. Baja hasta **IntelliJ IDEA Community Edition**
3. Click en **Download** (versión gratuita)

### Instalar
1. Ejecuta el `.exe` descargado
2. **Next**
3. Ruta de instalación (dejar por defecto)
4. **Opciones importantes - MARCAR:**
   - ✅ Create Desktop Shortcut
   - ✅ Update PATH variable
   - ✅ .java files association
   - ✅ Add "Open Folder as Project"

5. **Next** → **Install**
6. Esperar (puede tardar 5-10 min)
7. **Finish** → **Restart Now**

### Primera Configuración
1. Abrir IntelliJ IDEA
2. **Do not import settings**
3. Aceptar términos y condiciones
4. **Skip Remaining and Set Defaults**
5. Cerrar (ya está listo para usar)

---

## 3️⃣ POSTMAN

### Descargar
1. Ve a: https://www.postman.com/downloads/
2. Click en **Download** (Windows 64-bit)

### Instalar
1. Ejecuta el instalador
2. Se instala automáticamente
3. Se abre Postman

### Crear Cuenta
1. **Sign up for free**
2. Puedes usar Google para registrarte
3. O crear cuenta con email

### Primera Configuración
1. Skip tutorials
2. **Create Workspace** → "SIPA Testing"
3. Listo para usar

---

## 4️⃣ VISUAL STUDIO CODE (Para Vue.js)

### Descargar
1. Ve a: https://code.visualstudio.com/
2. **Download for Windows**

### Instalar
1. Ejecutar instalador
2. **Next** en todas las opciones
3. **Importante - MARCAR:**
   - ✅ Add "Open with Code" to context menu
   - ✅ Add to PATH

4. **Install** → **Finish**

### Extensiones Importantes
1. Abrir VS Code
2. Click en el ícono de extensiones (cuadraditos en la barra izquierda)
3. Buscar e instalar:
   - **Volar** (Soporte para Vue.js)
   - **ES7+ React/Redux/Vue snippets**
   - **Auto Rename Tag**
   - **Prettier - Code formatter**

---

## 5️⃣ NODE.JS (Para Vue.js)

### Descargar
1. Ve a: https://nodejs.org/
2. **Download** la versión **LTS** (Long Term Support)
   - Ejemplo: 20.11.0 LTS

### Instalar
1. Ejecutar `.msi` descargado
2. **Next** en todo
3. Aceptar licencia
4. Dejar opciones por defecto
5. **Install** → Esperar
6. **Finish**

### Verificar
```powershell
node --version
# Deberías ver: v20.x.x

npm --version
# Deberías ver: 10.x.x
```

---

## 6️⃣ GIT (Control de Versiones)

### Descargar
1. Ve a: https://git-scm.com/download/win
2. El download empieza automáticamente

### Instalar
1. Ejecutar instalador
2. **Next** hasta llegar a "Choosing the default editor"
3. Seleccionar: **Use Visual Studio Code as Git's default editor**
4. **Next** en todo lo demás (dejar opciones por defecto)
5. **Install** → **Finish**

### Configurar Git (Primera vez)
```powershell
# Tu nombre
git config --global user.name "Tu Nombre"

# Tu email
git config --global user.email "tu@email.com"

# Verificar
git config --list
```

---

## 7️⃣ MYSQL WORKBENCH (Ya lo tienes)

### Verificar que funciona
1. Abrir MySQL Workbench
2. Conectar a tu servidor local
3. Verificar que ves la BD `serviciu_servisipa`

**Si no tienes MySQL:**
1. Descargar: https://dev.mysql.com/downloads/installer/
2. MySQL Installer for Windows
3. Instalación completa (incluye Workbench)

---

## 8️⃣ CREAR ESTRUCTURA DE CARPETAS

```powershell
# Navegar a tu carpeta SIPA
cd C:\Users\juand\Desktop\SIPA

# Crear carpeta para el nuevo proyecto
mkdir nuevo-sistema
cd nuevo-sistema

# Aquí crearás:
# - sipa-backend (Spring Boot)
# - sipa-frontend (Vue.js)
```

---

## 9️⃣ OPCIONAL: HERRAMIENTAS EXTRAS

### GitHub Desktop (Si prefieres GUI para Git)
- https://desktop.github.com/

### DBeaver (Alternativa a MySQL Workbench)
- https://dbeaver.io/download/

### Insomnia (Alternativa a Postman)
- https://insomnia.rest/download

---

## ✅ CHECKLIST FINAL

Verifica que TODO esté instalado:

```powershell
# Ejecuta estos comandos uno por uno:

java -version
# ✅ Debe mostrar: openjdk version "17.x.x"

mvn -version
# ⚠️ Si da error, IntelliJ lo instalará automáticamente

node --version
# ✅ Debe mostrar: v20.x.x

npm --version
# ✅ Debe mostrar: 10.x.x

git --version
# ✅ Debe mostrar: git version 2.x.x

code --version
# ✅ Debe mostrar versión de VS Code
```

---

## 🎯 PRÓXIMO PASO

**Una vez todo instalado:**

1. **Descansa 10 minutos** ☕
2. **Abre IntelliJ IDEA**
3. **Sigue la guía del Día 1** en ROADMAP_14_DIAS.md
4. **Crea tu primer proyecto Spring Boot**

---

## 🆘 SOLUCIÓN DE PROBLEMAS

### "java: command not found"
**Solución:**
1. Reiniciar computadora
2. Si persiste, agregar manualmente a PATH:
   - Buscar "Variables de entorno" en Windows
   - Editar PATH
   - Agregar: `C:\Program Files\Eclipse Adoptium\jdk-17.x.x\bin`

### "IntelliJ no encuentra Java"
**Solución:**
1. File → Project Structure
2. Project SDK → Add SDK → Download JDK
3. Seleccionar Eclipse Temurin 17

### "Postman no se conecta"
**Solución:**
1. Verificar que la aplicación Spring Boot esté corriendo
2. Verificar el puerto (debe ser 8080)
3. Desactivar antivirus temporalmente

### "npm install da error"
**Solución:**
```powershell
# Limpiar caché
npm cache clean --force

# Intentar de nuevo
npm install
```

---

## 📞 AYUDA ADICIONAL

Si te atoras:
1. **Google:** "error exacto + spring boot"
2. **Stack Overflow en español**
3. **ChatGPT:** Pega el error completo
4. **YouTube:** Busca el error específico

---

**🎉 ¡Felicidades! Ya tienes todo instalado.**
**Ahora sí, a programar. Ve al archivo ROADMAP_14_DIAS.md y comienza con el Día 1.**
