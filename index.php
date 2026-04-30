<?php
// Incluir el archivo de configuración
require_once 'config.php';

// Verificar si el usuario está logueado
$usuarioLogueado = isset($_SESSION['usuario_id']);
$usuarioId = isset($_SESSION['usuario_id']) ? $_SESSION['usuario_id'] : null;
$usuarioNombre = isset($_SESSION['usuario_nombre']) ? $_SESSION['usuario_nombre'] : null;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensajería</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
// Si no hay usuario logueado, mostrar formularios de login y registro
if (!$usuarioLogueado) {
?>

<!-- ==================== CONTENEDOR AUTENTICACIÓN ==================== -->
<div class="auth-container">
    
    <!-- ==================== FORMULARIO LOGIN ==================== -->
    <div class="form-container" id="login-form" style="display: block;">
        <h1>Iniciar Sesión</h1>
        <p>Ingresa a tu cuenta</p>
        
        <!-- Mostrar mensajes de error -->
        <div class="error-message" id="error-message-login"></div>
        
        <div class="form-group">
            <label for="usuario-login">Usuario o Correo</label>
            <input type="text" id="usuario-login" placeholder="tu_usuario o correo@ejemplo.com">
        </div>
        
        <div class="form-group">
            <label for="contrasena-login">Contraseña</label>
            <input type="password" id="contrasena-login" placeholder="Contraseña">
        </div>
        
        <button class="submit-btn" onclick="iniciarSesion()">Iniciar Sesión</button>
        
        <div class="form-switch">
            ¿No tienes cuenta? <a onclick="cambiarFormulario('registro')">Regístrate</a>
        </div>
    </div>

    <!-- ==================== FORMULARIO REGISTRO ==================== -->
    <div class="form-container" id="registro-form" style="display: none;">
        <h1>Registrarse</h1>
        <p>Crea una nueva cuenta</p>
        
        <!-- Mostrar mensajes de error -->
        <div class="error-message" id="error-message-registro"></div>
        <!-- Mostrar mensajes de éxito -->
        <div class="success-message" id="success-message-registro"></div>
        
        <div class="form-group">
            <label for="nombre-registro">Nombre Completo</label>
            <input type="text" id="nombre-registro" placeholder="Tu nombre completo" oninput="validarSoloLetras(event)">
        </div>
        
        <div class="form-group">
            <label for="correo-registro">Correo</label>
            <input type="email" id="correo-registro" placeholder="tu_correo@ejemplo.com">
        </div>
        
        <div class="form-group">
            <label for="contrasena-registro">Contraseña</label>
            <input type="password" id="contrasena-registro" placeholder="Contraseña (mínimo 6 caracteres)">
        </div>
        
        <div class="form-group">
            <label for="confirmar-contrasena">Confirmar Contraseña</label>
            <input type="password" id="confirmar-contrasena" placeholder="Confirma la contraseña">
        </div>
        
        <button class="submit-btn" onclick="registrarse()">Registrarse</button>
        
        <div class="form-switch">
            ¿Ya tienes cuenta? <a onclick="cambiarFormulario('login')">Inicia Sesión</a>
        </div>
    </div>

</div>

<?php
} else {
// Si hay usuario logueado, mostrar la interfaz de chat
?>

<!-- ==================== CONTENEDOR PRINCIPAL ==================== -->
<div class="container" id="mainContent" style="display: flex;">
    
    <!-- ==================== BARRA LATERAL - LISTA DE USUARIOS ==================== -->
    <div class="sidebar">
        
        <!-- ==================== ENCABEZADO SIDEBAR ==================== -->
        <div class="sidebar-header">
            <h2>Mensajes</h2>
            <button id="themeToggle" class="theme-toggle">🌙</button>
        </div>
        
        <!-- ==================== LISTA DE USUARIOS ==================== -->
        <div class="user-list" id="userList">
            <!-- Los usuarios se cargarán aquí dinámicamente -->
        </div>
        
        <!-- ==================== BOTÓN LOGOUT ==================== -->
        <button class="logout-btn" id="logoutBtn">Cerrar Sesión</button>
    </div>
    
    <!-- ==================== ÁREA PRINCIPAL - CHAT ==================== -->
    <div class="main-content">
        
        <!-- ==================== ENCABEZADO CHAT ==================== -->
        <div class="chat-header" id="chatHeader">
            <h3 class="no-chat-selected">Selecciona un usuario para comenzar</h3>
        </div>
        
        <!-- ==================== ÁREA DE MENSAJES ==================== -->
        <div class="messages-container" id="messagesContainer">
            <!-- Los mensajes se cargarán aquí dinámicamente -->
        </div>
        
        <!-- ==================== ÁREA DE ENTRADA ==================== -->
        <div class="input-area">
            <button class="emoji-btn" id="emojiBtn">😊</button>
            <textarea class="message-input" id="messageInput" placeholder="Escribe un mensaje..."></textarea>
            <button class="send-btn" id="sendBtn">➤</button>
        </div>
        
        <!-- ==================== SELECTOR DE EMOJIS ==================== -->
        <div class="emoji-picker" id="emojiPicker"></div>
    </div>
</div>

<!-- Script para pasar el ID del usuario a JavaScript -->
<script>
    usuarioActualId = <?php echo $usuarioId; ?>;
</script>

<?php
}
?>

<!-- ==================== ARCHIVO JAVASCRIPT ====================-->
<script src="script.js"></script>

</body>
</html>
