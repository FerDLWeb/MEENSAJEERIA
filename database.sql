-- ==================== BASE DE DATOS MENSAJERÍA ====================
-- Este script crea la base de datos y las tablas necesarias

-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS mensajeria_app;
USE mensajeria_app;

-- ==================== TABLA USUARIOS ====================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    correo VARCHAR(100) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    foto_perfil VARCHAR(255) DEFAULT 'default.jpg',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================== TABLA MENSAJES ====================
CREATE TABLE IF NOT EXISTS mensajes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    remitente_id INT NOT NULL,
    destinatario_id INT NOT NULL,
    contenido TEXT NOT NULL,
    fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    leido INT DEFAULT 0,
    FOREIGN KEY (remitente_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (destinatario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================== CREAR ÍNDICES ====================
-- Índices para mejorar el rendimiento
CREATE INDEX idx_nombre ON usuarios(nombre);
CREATE INDEX idx_correo ON usuarios(correo);
CREATE INDEX idx_remitente ON mensajes(remitente_id);
CREATE INDEX idx_destinatario ON mensajes(destinatario_id);
CREATE INDEX idx_fecha ON mensajes(fecha_envio);
