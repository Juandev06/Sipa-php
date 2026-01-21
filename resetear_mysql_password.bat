@echo off
echo ============================================
echo RESETEANDO CONTRASEÑA DE MySQL A VACIA
echo ============================================
echo.
echo PASO 1: Deteniendo MySQL...
echo.

net stop MySQL
if %ERRORLEVEL% NEQ 0 (
    echo MySQL no se pudo detener con 'net stop'. Intentando con taskkill...
    taskkill /F /IM mysqld.exe 2>nul
    timeout /t 2 /nobreak >nul
)

echo.
echo PASO 2: Iniciando MySQL en modo seguro (sin contraseña)...
echo.

cd C:\xampp\mysql\bin
start /B mysqld.exe --skip-grant-tables --shared-memory

timeout /t 5 /nobreak >nul

echo.
echo PASO 3: Reseteando contraseña...
echo.

mysql.exe -u root -e "FLUSH PRIVILEGES; ALTER USER 'root'@'localhost' IDENTIFIED BY ''; FLUSH PRIVILEGES;"

if %ERRORLEVEL% EQU 0 (
    echo.
    echo ✅ Contraseña reseteada exitosamente!
    echo.
) else (
    echo.
    echo Intentando método alternativo...
    mysql.exe -u root -e "UPDATE mysql.user SET Password=PASSWORD('') WHERE User='root'; FLUSH PRIVILEGES;"
)

echo.
echo PASO 4: Deteniendo MySQL seguro...
echo.

taskkill /F /IM mysqld.exe 2>nul
timeout /t 3 /nobreak >nul

echo.
echo PASO 5: Iniciando MySQL normalmente...
echo.
echo Por favor, ve a XAMPP Control Panel y presiona START en MySQL
echo.
echo ============================================
echo PROCESO COMPLETADO
echo ============================================
echo.
echo Ahora MySQL root NO tiene contraseña (vacía)
echo Esto es SEGURO para desarrollo local.
echo.

pause
