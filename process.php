<?php
// Archivo de procesamiento backend
// Maneja: registro, login, envío de mensajes, logout

require_once 'config.php';

// Variable para almacenar respuestas
$respuesta = array(
    'exito' => false,
    'mensaje' => '',
    'datos' => array()
);

// Obtener el tipo de acción solicitada
$accion = isset($_POST['accion']) ? $_POST['accion'] : '';

// ==================== REGISTRO DE USUARIO ====================
if ($accion == 'registro') {
    // Obtener datos del formulario
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
    $contrasena = isset($_POST['contrasena']) ? $_POST['contrasena'] : '';
    $confirmar_contrasena = isset($_POST['confirmar_contrasena']) ? $_POST['confirmar_contrasena'] : '';

    // Validar que no estén vacíos
    if (empty($nombre) || empty($correo) || empty($contrasena) || empty($confirmar_contrasena)) {
        $respuesta['mensaje'] = 'Todos los campos son obligatorios';
        echo json_encode($respuesta);
        exit;
    }

    // Validar que el nombre solo contenga letras
    if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $nombre)) {
        $respuesta['mensaje'] = 'El nombre solo debe contener letras';
        echo json_encode($respuesta);
        exit;
    }

    // Validar que el nombre tenga entre 3 y 50 caracteres
    if (strlen($nombre) < 3 || strlen($nombre) > 50) {
        $respuesta['mensaje'] = 'El nombre debe tener entre 3 y 50 caracteres';
        echo json_encode($respuesta);
        exit;
    }

    // Validar formato de correo
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $respuesta['mensaje'] = 'El correo no es válido';
        echo json_encode($respuesta);
        exit;
    }

    // Validar que las contraseñas coincidan
    if ($contrasena !== $confirmar_contrasena) {
        $respuesta['mensaje'] = 'Las contraseñas no coinciden';
        echo json_encode($respuesta);
        exit;
    }

    // Validar que la contraseña tenga mínimo 6 caracteres
    if (strlen($contrasena) < 6) {
        $respuesta['mensaje'] = 'La contraseña debe tener mínimo 6 caracteres';
        echo json_encode($respuesta);
        exit;
    }

    // Preparar la consulta para verificar si el usuario ya existe
    $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE nombre = ? OR correo = ?");
    $stmt->bind_param("ss", $nombre, $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    // Si el usuario ya existe
    if ($resultado->num_rows > 0) {
        $respuesta['mensaje'] = 'El usuario o correo ya está registrado';
        echo json_encode($respuesta);
        exit;
    }

    // Encriptar la contraseña
    $contrasena_encriptada = password_hash($contrasena, PASSWORD_BCRYPT);

    // Insertar el nuevo usuario
    $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, correo, contrasena) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombre, $correo, $contrasena_encriptada);

    if ($stmt->execute()) {
        $respuesta['exito'] = true;
        $respuesta['mensaje'] = 'Registro exitoso. Por favor inicia sesión';
    } else {
        $respuesta['mensaje'] = 'Error al registrar: ' . $conexion->error;
    }

    $stmt->close();
    echo json_encode($respuesta);
    exit;
}

// ==================== LOGIN DE USUARIO ====================
if ($accion == 'login') {
    // Obtener datos del formulario
    $nombre_o_correo = isset($_POST['nombre_o_correo']) ? trim($_POST['nombre_o_correo']) : '';
    $contrasena = isset($_POST['contrasena']) ? $_POST['contrasena'] : '';

    // Validar que no estén vacíos
    if (empty($nombre_o_correo) || empty($contrasena)) {
        $respuesta['mensaje'] = 'Ingresa usuario/correo y contraseña';
        echo json_encode($respuesta);
        exit;
    }

    // Buscar el usuario por nombre o correo
    $stmt = $conexion->prepare("SELECT id, nombre, contrasena FROM usuarios WHERE nombre = ? OR correo = ?");
    $stmt->bind_param("ss", $nombre_o_correo, $nombre_o_correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    // Verificar si el usuario existe
    if ($resultado->num_rows == 0) {
        $respuesta['mensaje'] = 'Usuario no encontrado';
        echo json_encode($respuesta);
        exit;
    }

    // Obtener los datos del usuario
    $usuario = $resultado->fetch_assoc();

    // Verificar la contraseña
    if (!password_verify($contrasena, $usuario['contrasena'])) {
        $respuesta['mensaje'] = 'Contraseña incorrecta';
        echo json_encode($respuesta);
        exit;
    }

    // Login exitoso: guardar datos en sesión
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nombre'] = $usuario['nombre'];

    $respuesta['exito'] = true;
    $respuesta['mensaje'] = 'Login exitoso';

    $stmt->close();
    echo json_encode($respuesta);
    exit;
}

// ==================== ENVIAR MENSAJE ====================
if ($accion == 'enviar_mensaje') {
    // Verificar que el usuario esté logueado
    if (!isset($_SESSION['usuario_id'])) {
        $respuesta['mensaje'] = 'Debes estar logueado';
        echo json_encode($respuesta);
        exit;
    }

    // Obtener datos del formulario
    $destinatario_id = isset($_POST['destinatario_id']) ? intval($_POST['destinatario_id']) : 0;
    $contenido = isset($_POST['contenido']) ? trim($_POST['contenido']) : '';

    // Validar que no estén vacíos
    if (empty($contenido)) {
        $respuesta['mensaje'] = 'El mensaje no puede estar vacío';
        echo json_encode($respuesta);
        exit;
    }

    if ($destinatario_id == 0) {
        $respuesta['mensaje'] = 'Debes seleccionar un destinatario';
        echo json_encode($respuesta);
        exit;
    }

    // No permitir enviar mensajes a uno mismo
    if ($destinatario_id == $_SESSION['usuario_id']) {
        $respuesta['mensaje'] = 'No puedes enviarte mensajes a ti mismo';
        echo json_encode($respuesta);
        exit;
    }

    // Verificar que el destinatario existe
    $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $destinatario_id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 0) {
        $respuesta['mensaje'] = 'El usuario destinatario no existe';
        echo json_encode($respuesta);
        exit;
    }

    // Preparar la consulta para insertar el mensaje
    $remitente_id = $_SESSION['usuario_id'];
    $stmt = $conexion->prepare("INSERT INTO mensajes (remitente_id, destinatario_id, contenido) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $remitente_id, $destinatario_id, $contenido);

    if ($stmt->execute()) {
        $respuesta['exito'] = true;
        $respuesta['mensaje'] = 'Mensaje enviado correctamente';
    } else {
        $respuesta['mensaje'] = 'Error al enviar el mensaje: ' . $conexion->error;
    }

    $stmt->close();
    echo json_encode($respuesta);
    exit;
}

// ==================== OBTENER USUARIOS ====================
if ($accion == 'obtener_usuarios') {
    // Verificar que el usuario esté logueado
    if (!isset($_SESSION['usuario_id'])) {
        $respuesta['mensaje'] = 'Debes estar logueado';
        echo json_encode($respuesta);
        exit;
    }

    // Obtener todos los usuarios excepto el actual
    $usuario_id_actual = $_SESSION['usuario_id'];
    $stmt = $conexion->prepare("SELECT id, nombre FROM usuarios WHERE id != ? ORDER BY nombre");
    $stmt->bind_param("i", $usuario_id_actual);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $usuarios = array();
    while ($usuario = $resultado->fetch_assoc()) {
        $usuarios[] = $usuario;
    }

    $respuesta['exito'] = true;
    $respuesta['datos'] = $usuarios;

    $stmt->close();
    echo json_encode($respuesta);
    exit;
}

// ==================== OBTENER MENSAJES ====================
if ($accion == 'obtener_mensajes') {
    // Verificar que el usuario esté logueado
    if (!isset($_SESSION['usuario_id'])) {
        $respuesta['mensaje'] = 'Debes estar logueado';
        echo json_encode($respuesta);
        exit;
    }

    // Obtener el ID del otro usuario
    $otro_usuario_id = isset($_POST['otro_usuario_id']) ? intval($_POST['otro_usuario_id']) : 0;

    if ($otro_usuario_id == 0) {
        $respuesta['mensaje'] = 'Debes especificar un usuario';
        echo json_encode($respuesta);
        exit;
    }

    // Obtener los mensajes entre los dos usuarios
    $usuario_id = $_SESSION['usuario_id'];
    $stmt = $conexion->prepare("
        SELECT m.id, m.remitente_id, m.contenido, m.fecha_envio, u.nombre 
        FROM mensajes m 
        JOIN usuarios u ON m.remitente_id = u.id 
        WHERE (m.remitente_id = ? AND m.destinatario_id = ?) 
           OR (m.remitente_id = ? AND m.destinatario_id = ?)
        ORDER BY m.fecha_envio ASC
    ");
    $stmt->bind_param("iiii", $usuario_id, $otro_usuario_id, $otro_usuario_id, $usuario_id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $mensajes = array();
    while ($mensaje = $resultado->fetch_assoc()) {
        // Convertir timestamp a formato legible
        $fecha = new DateTime($mensaje['fecha_envio']);
        $mensaje['fecha_envio'] = $fecha->format('H:i');
        $mensajes[] = $mensaje;
    }

    $respuesta['exito'] = true;
    $respuesta['datos'] = $mensajes;

    $stmt->close();
    echo json_encode($respuesta);
    exit;
}

// ==================== LOGOUT ====================
if ($accion == 'logout') {
    session_destroy();
    $respuesta['exito'] = true;
    $respuesta['mensaje'] = 'Sesión cerrada correctamente';
    echo json_encode($respuesta);
    exit;
}

// Si no hay acción válida
$respuesta['mensaje'] = 'Acción no válida';
echo json_encode($respuesta);
?>
