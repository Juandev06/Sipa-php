@echo off
echo ============================================
echo CREANDO BASE DE DATOS DE DESARROLLO
echo ============================================
echo.

cd C:\xampp\mysql\bin

echo Intentando crear base de datos...
echo.

mysql.exe -u root -e "DROP DATABASE IF EXISTS serviciu_servisipa_dev; CREATE DATABASE serviciu_servisipa_dev CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; SHOW DATABASES LIKE 'serviciu%%';"

if %ERRORLEVEL% EQU 0 (
    echo.
    echo ============================================
    echo BASE DE DATOS CREADA EXITOSAMENTE!
    echo ============================================
    echo.
    echo Ahora importa los datos:
    echo 1. Ve a: C:\xampp\mysql\bin
    echo 2. Ejecuta: mysql.exe -u root serviciu_servisipa_dev ^< C:\Users\juand\Desktop\SIPA\serviciu_servisipa.sql
    echo.
) else (
    echo.
    echo ============================================
    echo ERROR AL CREAR BASE DE DATOS
    echo ============================================
    echo.
    echo MySQL requiere contraseña.
    echo Intenta manualmente con:
    echo mysql.exe -u root -p
    echo.
)

pause
