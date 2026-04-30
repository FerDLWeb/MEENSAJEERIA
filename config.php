<?php
// Configuración de conexión a la base de datos
// Datos de conexión MySQL
$host = 'localhost';
$usuario = 'root';
$contrasena = '';
$base_datos = 'mensajeria_app';

// Crear conexión a MySQL
$conexion = new mysqli($host, $usuario, $contrasena);

// Verificar si hay error en la conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Crear la base de datos si no existe
$sql_crear_bd = "CREATE DATABASE IF NOT EXISTS $base_datos";
if ($conexion->query($sql_crear_bd) === TRUE) {
    // Base de datos creada o ya existe
} else {
    die("Error al crear la base de datos: " . $conexion->error);
}

// Seleccionar la base de datos
$conexion->select_db($base_datos);

// Crear tabla de usuarios si no existe
$sql_usuarios = "CREATE TABLE IF NOT EXISTS usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    correo VARCHAR(100) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    foto_perfil VARCHAR(255) DEFAULT 'default.jpg',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conexion->query($sql_usuarios) !== TRUE) {
    die("Error al crear tabla usuarios: " . $conexion->error);
}

// Crear tabla de mensajes si no existe
$sql_mensajes = "CREATE TABLE IF NOT EXISTS mensajes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    remitente_id INT NOT NULL,
    destinatario_id INT NOT NULL,
    contenido TEXT NOT NULL,
    fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    leido INT DEFAULT 0,
    FOREIGN KEY (remitente_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (destinatario_id) REFERENCES usuarios(id) ON DELETE CASCADE
)";

if ($conexion->query($sql_mensajes) !== TRUE) {
    die("Error al crear tabla mensajes: " . $conexion->error);
}

// Iniciar sesión
session_start();

// Establecer zona horaria
date_default_timezone_set('America/Mexico_City');
?>
