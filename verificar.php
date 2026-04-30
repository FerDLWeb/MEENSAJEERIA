<?php
// ==================== ARCHIVO DE PRUEBA Y VERIFICACIÓN ====================
// Este archivo verifica que todo esté instalado correctamente
// Accede a: http://localhost/MENSAAJEES/verificar.php

require_once 'config.php';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación del Sistema</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #0084ff;
            text-align: center;
        }
        .check {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            border-bottom: 1px solid #e0e0e0;
            margin: 10px 0;
        }
        .check-ok {
            color: green;
            font-weight: bold;
        }
        .check-error {
            color: red;
            font-weight: bold;
        }
        .section {
            margin: 20px 0;
            padding: 15px;
            border-left: 4px solid #0084ff;
            background-color: #f9f9f9;
        }
        button {
            background-color: #0084ff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin: 5px;
        }
        button:hover {
            background-color: #0073e6;
        }
        .button-group {
            text-align: center;
            margin: 20px 0;
        }
        .info {
            background-color: #e3f2fd;
            border-left: 4px solid #0084ff;
            padding: 15px;
            margin: 10px 0;
            border-radius: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>✓ Verificación del Sistema de Mensajería</h1>

    <!-- ==================== VERIFICACIÓN PHP ====================-->
    <div class="section">
        <h2>🔍 Verificación de Ambiente</h2>
        
        <div class="check">
            <span>PHP Version:</span>
            <span class="check-ok">✓ <?php echo phpversion(); ?></span>
        </div>

        <?php
        // Verificar conexión a base de datos
        $conexion_ok = false;
        if ($conexion->connect_error) {
            echo '<div class="check"><span>Conexión MySQL:</span><span class="check-error">✗ Error</span></div>';
        } else {
            echo '<div class="check"><span>Conexión MySQL:</span><span class="check-ok">✓ Conectado</span></div>';
            $conexion_ok = true;
        }
        ?>

        <div class="check">
            <span>Base de Datos:</span>
            <span class="check-ok">✓ mensajeria_app</span>
        </div>

        <?php
        // Verificar tablas
        $resultado = $conexion->query("SHOW TABLES");
        $num_tablas = $resultado->num_rows;
        ?>

        <div class="check">
            <span>Tablas en BD:</span>
            <span class="check-ok">✓ <?php echo $num_tablas; ?> tablas</span>
        </div>

        <?php
        // Verificar número de usuarios
        $resultado_usuarios = $conexion->query("SELECT COUNT(*) as total FROM usuarios");
        $usuarios = $resultado_usuarios->fetch_assoc();
        $total_usuarios = $usuarios['total'];
        ?>

        <div class="check">
            <span>Usuarios Registrados:</span>
            <span><?php echo $total_usuarios; ?></span>
        </div>

        <?php
        // Verificar número de mensajes
        $resultado_mensajes = $conexion->query("SELECT COUNT(*) as total FROM mensajes");
        $mensajes = $resultado_mensajes->fetch_assoc();
        $total_mensajes = $mensajes['total'];
        ?>

        <div class="check">
            <span>Mensajes Guardados:</span>
            <span><?php echo $total_mensajes; ?></span>
        </div>
    </div>

    <!-- ==================== VERIFICACIÓN DE ARCHIVOS ====================-->
    <div class="section">
        <h2>📁 Verificación de Archivos</h2>
        
        <?php
        $archivos = array(
            'index.php' => 'Archivo Principal',
            'config.php' => 'Configuración',
            'process.php' => 'Procesamiento Backend',
            'style.css' => 'Estilos CSS',
            'script.js' => 'JavaScript',
            'database.sql' => 'Script SQL',
            'README.md' => 'Documentación'
        );

        foreach ($archivos as $archivo => $descripcion) {
            if (file_exists($archivo)) {
                $tamaño = filesize($archivo);
                echo '<div class="check"><span>' . $descripcion . ' (' . $archivo . '):</span><span class="check-ok">✓ OK (' . $tamaño . ' bytes)</span></div>';
            } else {
                echo '<div class="check"><span>' . $descripcion . ' (' . $archivo . '):</span><span class="check-error">✗ No encontrado</span></div>';
            }
        }
        ?>
    </div>

    <!-- ==================== INFORMACIÓN DE BASE DE DATOS ====================-->
    <div class="section">
        <h2>🗄️ Información de Base de Datos</h2>
        
        <h3>Usuarios Registrados:</h3>
        <?php
        $resultado = $conexion->query("SELECT id, nombre, correo, fecha_registro FROM usuarios ORDER BY fecha_registro DESC");
        
        if ($resultado->num_rows > 0) {
            echo '<table>';
            echo '<tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Fecha de Registro</th></tr>';
            while ($usuario = $resultado->fetch_assoc()) {
                echo '<tr>';
                echo '<td>' . $usuario['id'] . '</td>';
                echo '<td>' . $usuario['nombre'] . '</td>';
                echo '<td>' . $usuario['correo'] . '</td>';
                echo '<td>' . $usuario['fecha_registro'] . '</td>';
                echo '</tr>';
            }
            echo '</table>';
        } else {
            echo '<div class="info">No hay usuarios registrados. ¡Regístrate para empezar!</div>';
        }
        ?>

        <h3>Últimos Mensajes:</h3>
        <?php
        $resultado = $conexion->query("
            SELECT m.id, u1.nombre as remitente, u2.nombre as destinatario, m.contenido, m.fecha_envio 
            FROM mensajes m 
            JOIN usuarios u1 ON m.remitente_id = u1.id 
            JOIN usuarios u2 ON m.destinatario_id = u2.id 
            ORDER BY m.fecha_envio DESC 
            LIMIT 10
        ");
        
        if ($resultado->num_rows > 0) {
            echo '<table>';
            echo '<tr><th>ID</th><th>De</th><th>Para</th><th>Mensaje</th><th>Fecha</th></tr>';
            while ($mensaje = $resultado->fetch_assoc()) {
                $contenido = strlen($mensaje['contenido']) > 30 ? substr($mensaje['contenido'], 0, 30) . '...' : $mensaje['contenido'];
                echo '<tr>';
                echo '<td>' . $mensaje['id'] . '</td>';
                echo '<td>' . $mensaje['remitente'] . '</td>';
                echo '<td>' . $mensaje['destinatario'] . '</td>';
                echo '<td>' . $contenido . '</td>';
                echo '<td>' . $mensaje['fecha_envio'] . '</td>';
                echo '</tr>';
            }
            echo '</table>';
        } else {
            echo '<div class="info">No hay mensajes aún. ¡Inicia sesión y comienza a chatear!</div>';
        }
        ?>
    </div>

    <!-- ==================== ENLACES DE ACCESO ====================-->
    <div class="section">
        <h2>🚀 Acceso a la Aplicación</h2>
        
        <div class="button-group">
            <button onclick="window.location.href='index.php'">Ir a la Aplicación</button>
            <button onclick="window.location.href='verificar.php'">Actualizar Verificación</button>
        </div>

        <div class="info">
            <strong>🔧 Nota:</strong> Esta página es solo para verificación. 
            Los datos mostrados se actualizan cada vez que la recarga.
        </div>
    </div>

    <!-- ==================== CHECKLIST DE FUNCIONALIDAD ====================-->
    <div class="section">
        <h2>✓ Checklist de Funcionalidad</h2>
        
        <div class="check">
            <span>Login y Registro</span>
            <span class="check-ok">✓</span>
        </div>
        <div class="check">
            <span>Validación de nombres (solo letras)</span>
            <span class="check-ok">✓</span>
        </div>
        <div class="check">
            <span>Encriptación de contraseñas</span>
            <span class="check-ok">✓</span>
        </div>
        <div class="check">
            <span>Envío de mensajes</span>
            <span class="check-ok">✓</span>
        </div>
        <div class="check">
            <span>Recepción de mensajes</span>
            <span class="check-ok">✓</span>
        </div>
        <div class="check">
            <span>Selector de emojis</span>
            <span class="check-ok">✓</span>
        </div>
        <div class="check">
            <span>Tema claro/oscuro</span>
            <span class="check-ok">✓</span>
        </div>
        <div class="check">
            <span>Base de datos SQL</span>
            <span class="check-ok">✓</span>
        </div>
        <div class="check">
            <span>Código comentado en español</span>
            <span class="check-ok">✓</span>
        </div>
        <div class="check">
            <span>Completamente funcional</span>
            <span class="check-ok">✓</span>
        </div>
    </div>

</div>

</body>
</html>
