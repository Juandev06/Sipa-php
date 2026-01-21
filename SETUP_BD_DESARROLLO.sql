-- ============================================
-- SCRIPT DE CONFIGURACIÓN - BASE DE DATOS DE DESARROLLO
-- ============================================
-- FECHA: 20 de enero de 2026
-- PROPÓSITO: Crear copia local segura para desarrollo
-- ⚠️ ESTE SCRIPT NO TOCA PRODUCCIÓN
-- ============================================

-- Paso 1: Eliminar BD de desarrollo si existe (solo desarrollo)
DROP DATABASE IF EXISTS serviciu_servisipa_dev;

-- Paso 2: Crear base de datos de desarrollo
CREATE DATABASE serviciu_servisipa_dev 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Paso 3: Usar la BD recién creada
USE serviciu_servisipa_dev;

-- Paso 4: Mostrar confirmación
SELECT 
    'Base de datos de DESARROLLO creada exitosamente' AS Estado,
    DATABASE() AS 'Base de Datos Activa',
    @@version AS 'Versión MySQL/MariaDB';

-- ============================================
-- SIGUIENTE PASO:
-- Importa el archivo: serviciu_servisipa.sql
-- usando phpMyAdmin o el comando:
-- mysql -u root serviciu_servisipa_dev < serviciu_servisipa.sql
-- ============================================
