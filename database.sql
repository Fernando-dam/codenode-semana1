-- =====================================================
-- Codenode – Semana 1
-- Archivo: database.sql
-- Ejecutar en phpMyAdmin o en la terminal de MySQL
-- =====================================================

-- 1. Crear la base de datos
CREATE DATABASE IF NOT EXISTS codenode_semana1
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- 2. Seleccionar la base de datos
USE codenode_semana1;

-- 3. Crear tabla de contactos
CREATE TABLE IF NOT EXISTS contactos (
    id          INT            UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100)   NOT NULL,
    email       VARCHAR(150)   NOT NULL,
    comentario  TEXT           NOT NULL,
    fecha       TIMESTAMP      DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Datos de prueba (opcional)
INSERT INTO contactos (nombre, email, comentario) VALUES
    ('Ana García',   'ana@ejemplo.com',   'Hola, me interesa el proyecto.'),
    ('Luis Pérez',   'luis@ejemplo.com',  'Muy buen trabajo, felicitaciones.');
