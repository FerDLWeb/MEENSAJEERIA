// ==================== EMOJIS DISPONIBLES ====================
const emojis = [
    '😀', '😂', '❤️', '😍', '😢', '😡', '🎉', '👍',
    '👏', '💪', '🤔', '😎', '🥳', '🤗', '😔', '😴',
    '🌟', '✨', '🔥', '💯', '🚀', '💀', '👻', '👽',
    '🎈', '🎁', '🎂', '🍕', '🍔', '🍗', '🍜', '🍷',
    '☕', '🎮', '🎧', '🎵', '📱', '💻', '⚡', '☀️'
];

// ==================== VARIABLES GLOBALES ====================
let usuarioActualId = null;
let usuarioSeleccionadoId = null;
let modoOscuro = localStorage.getItem('modoOscuro') === 'true';

// ==================== INICIALIZAR AL CARGAR LA PÁGINA ====================
document.addEventListener('DOMContentLoaded', function() {
    // Aplicar tema guardado
    if (modoOscuro) {
        document.body.classList.add('dark-mode');
        const botonTema = document.getElementById('themeToggle');
        if (botonTema) {
            botonTema.textContent = '☀️';
        }
    }

    // Verificar si el usuario está logueado
    const mainContent = document.getElementById('mainContent');
    if (mainContent && mainContent.style.display === 'flex') {
        inicializarApp();
    }
});

// ==================== FUNCIÓN ALTERNAR TEMA ====================
function alternarTema() {
    modoOscuro = !modoOscuro;
    localStorage.setItem('modoOscuro', modoOscuro);
    
    document.body.classList.toggle('dark-mode');
    
    // Cambiar texto del botón
    const botonTema = document.getElementById('themeToggle');
    if (botonTema) {
        botonTema.textContent = modoOscuro ? '☀️' : '🌙';
    }
}

// ==================== VALIDAR QUE EL NOMBRE SOLO TENGA LETRAS ====================
function validarSoloLetras(event) {
    const input = event.target;
    // Solo permitir letras, espacios, tildes y ñ
    // Reemplazar cualquier carácter que no sea letra, espacio, tilde o ñ
    let valor = input.value;
    // Primero, dejar que el usuario escriba todo
    // Luego, remover cualquier número o carácter no permitido
    input.value = valor.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
}

// ==================== FUNCIÓN REGISTRO ====================
function registrarse() {
    const nombre = document.getElementById('nombre-registro').value;
    const correo = document.getElementById('correo-registro').value;
    const contrasena = document.getElementById('contrasena-registro').value;
    const confirmarContrasena = document.getElementById('confirmar-contrasena').value;

    const mensajeError = document.getElementById('error-message-registro');
    const mensajeExito = document.getElementById('success-message-registro');

    // Limpiar mensajes
    mensajeError.classList.remove('show');
    mensajeExito.classList.remove('show');

    // Crear FormData para enviar datos
    const formData = new FormData();
    formData.append('accion', 'registro');
    formData.append('nombre', nombre);
    formData.append('correo', correo);
    formData.append('contrasena', contrasena);
    formData.append('confirmar_contrasena', confirmarContrasena);

    // Enviar petición al servidor
    fetch('process.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.exito) {
            mensajeExito.textContent = data.mensaje;
            mensajeExito.classList.add('show');
            // Limpiar formulario
            document.getElementById('nombre-registro').value = '';
            document.getElementById('correo-registro').value = '';
            document.getElementById('contrasena-registro').value = '';
            document.getElementById('confirmar-contrasena').value = '';
            // Cambiar a login después de 2 segundos
            setTimeout(() => {
                cambiarFormulario('login');
            }, 2000);
        } else {
            mensajeError.textContent = data.mensaje;
            mensajeError.classList.add('show');
        }
    })
    .catch(error => {
        mensajeError.textContent = 'Error de conexión: ' + error;
        mensajeError.classList.add('show');
    });
}

// ==================== FUNCIÓN LOGIN ====================
function iniciarSesion() {
    const nombreOCorreo = document.getElementById('usuario-login').value;
    const contrasena = document.getElementById('contrasena-login').value;

    const mensajeError = document.getElementById('error-message-login');

    // Limpiar mensajes
    mensajeError.classList.remove('show');

    // Crear FormData para enviar datos
    const formData = new FormData();
    formData.append('accion', 'login');
    formData.append('nombre_o_correo', nombreOCorreo);
    formData.append('contrasena', contrasena);

    // Enviar petición al servidor
    fetch('process.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.exito) {
            // Recargar la página para mostrar el chat
            location.reload();
        } else {
            mensajeError.textContent = data.mensaje;
            mensajeError.classList.add('show');
        }
    })
    .catch(error => {
        mensajeError.textContent = 'Error de conexión: ' + error;
        mensajeError.classList.add('show');
    });
}

// ==================== CAMBIAR ENTRE FORMULARIOS ====================
function cambiarFormulario(tipo) {
    const loginForm = document.getElementById('login-form');
    const registroForm = document.getElementById('registro-form');

    if (tipo === 'login') {
        loginForm.style.display = 'block';
        registroForm.style.display = 'none';
    } else {
        loginForm.style.display = 'none';
        registroForm.style.display = 'block';
    }
}

// ==================== INICIALIZAR APP DE CHAT ====================
function inicializarApp() {
    cargarUsuarios();
    
    // Event listener para el botón de tema
    const botonTema = document.getElementById('themeToggle');
    if (botonTema) {
        botonTema.addEventListener('click', alternarTema);
    }

    // Event listener para el botón de emoji
    const botonEmoji = document.getElementById('emojiBtn');
    if (botonEmoji) {
        botonEmoji.addEventListener('click', mostrarSelectorEmojis);
    }

    // Event listener para el botón de enviar
    const botonEnviar = document.getElementById('sendBtn');
    if (botonEnviar) {
        botonEnviar.addEventListener('click', enviarMensaje);
    }

    // Event listener para el campo de texto (Enter para enviar)
    const campoMensaje = document.getElementById('messageInput');
    if (campoMensaje) {
        campoMensaje.addEventListener('keypress', function(event) {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                enviarMensaje();
            }
        });
    }

    // Event listener para el botón logout
    const botonLogout = document.getElementById('logoutBtn');
    if (botonLogout) {
        botonLogout.addEventListener('click', cerrarSesion);
    }

    // Cargar mensajes cada 2 segundos si hay un usuario seleccionado
    setInterval(function() {
        if (usuarioSeleccionadoId) {
            cargarMensajes();
        }
    }, 2000);
}

// ==================== CARGAR LISTA DE USUARIOS ====================
function cargarUsuarios() {
    const formData = new FormData();
    formData.append('accion', 'obtener_usuarios');

    fetch('process.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.exito) {
            const listaUsuarios = document.getElementById('userList');
            listaUsuarios.innerHTML = '';

            // Crear elemento para cada usuario
            data.datos.forEach(usuario => {
                const elementoUsuario = document.createElement('div');
                elementoUsuario.className = 'user-item';
                elementoUsuario.textContent = usuario.nombre;
                elementoUsuario.onclick = () => seleccionarUsuario(usuario.id, usuario.nombre, elementoUsuario);
                listaUsuarios.appendChild(elementoUsuario);
            });
        }
    })
    .catch(error => console.error('Error:', error));
}

// ==================== SELECCIONAR USUARIO ====================
function seleccionarUsuario(usuarioId, nombreUsuario, elemento) {
    usuarioSeleccionadoId = usuarioId;

    // Remover clase active de todos los usuarios
    document.querySelectorAll('.user-item').forEach(item => {
        item.classList.remove('active');
    });

    // Añadir clase active al usuario seleccionado
    elemento.classList.add('active');

    // Mostrar nombre del usuario en el encabezado
    const chatHeader = document.getElementById('chatHeader');
    chatHeader.innerHTML = '<h3>' + nombreUsuario + '</h3>';

    // Limpiar contenedor de mensajes
    const contenedorMensajes = document.getElementById('messagesContainer');
    contenedorMensajes.innerHTML = '';

    // Cargar mensajes
    cargarMensajes();
}

// ==================== CARGAR MENSAJES ====================
function cargarMensajes() {
    if (!usuarioSeleccionadoId) return;

    const formData = new FormData();
    formData.append('accion', 'obtener_mensajes');
    formData.append('otro_usuario_id', usuarioSeleccionadoId);

    fetch('process.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.exito) {
            const contenedorMensajes = document.getElementById('messagesContainer');
            
            // Limpiar solo si hay nuevos mensajes
            const mensajesActuales = contenedorMensajes.querySelectorAll('.message').length;
            
            if (data.datos.length !== mensajesActuales) {
                contenedorMensajes.innerHTML = '';
                
                // Crear elemento para cada mensaje
                data.datos.forEach(mensaje => {
                    const elementoMensaje = document.createElement('div');
                    elementoMensaje.className = 'message';
                    
                    // Determinar si es enviado o recibido
                    if (mensaje.remitente_id == usuarioActualId) {
                        elementoMensaje.classList.add('sent');
                    } else {
                        elementoMensaje.classList.add('received');
                    }

                    const contenido = `
                        <div>
                            <div class="message-bubble">${mensaje.contenido}</div>
                            <div class="message-time">${mensaje.fecha_envio}</div>
                        </div>
                    `;

                    elementoMensaje.innerHTML = contenido;
                    contenedorMensajes.appendChild(elementoMensaje);
                });

                // Desplazar al último mensaje
                contenedorMensajes.scrollTop = contenedorMensajes.scrollHeight;
            }
        }
    })
    .catch(error => console.error('Error:', error));
}

// ==================== ENVIAR MENSAJE ====================
function enviarMensaje() {
    if (!usuarioSeleccionadoId) {
        alert('Por favor selecciona un usuario');
        return;
    }

    const campoMensaje = document.getElementById('messageInput');
    const contenido = campoMensaje.value.trim();

    if (!contenido) {
        alert('El mensaje no puede estar vacío');
        return;
    }

    const formData = new FormData();
    formData.append('accion', 'enviar_mensaje');
    formData.append('destinatario_id', usuarioSeleccionadoId);
    formData.append('contenido', contenido);

    fetch('process.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.exito) {
            // Limpiar campo de entrada
            campoMensaje.value = '';
            // Cargar mensajes nuevamente
            cargarMensajes();
        } else {
            alert('Error: ' + data.mensaje);
        }
    })
    .catch(error => {
        alert('Error de conexión: ' + error);
    });
}

// ==================== MOSTRAR SELECTOR DE EMOJIS ====================
function mostrarSelectorEmojis() {
    const selectorEmojis = document.getElementById('emojiPicker');
    
    if (selectorEmojis.classList.contains('active')) {
        selectorEmojis.classList.remove('active');
    } else {
        selectorEmojis.classList.add('active');
        
        // Limpiar y llenar el selector con emojis
        selectorEmojis.innerHTML = '';
        emojis.forEach(emoji => {
            const elementoEmoji = document.createElement('div');
            elementoEmoji.className = 'emoji-item';
            elementoEmoji.textContent = emoji;
            elementoEmoji.onclick = () => agregarEmoji(emoji);
            selectorEmojis.appendChild(elementoEmoji);
        });
    }
}

// ==================== AGREGAR EMOJI AL MENSAJE ====================
function agregarEmoji(emoji) {
    const campoMensaje = document.getElementById('messageInput');
    campoMensaje.value += emoji;
    campoMensaje.focus();
    document.getElementById('emojiPicker').classList.remove('active');
}

// ==================== CERRAR SESIÓN ====================
function cerrarSesion() {
    if (confirm('¿Estás seguro de que deseas cerrar sesión?')) {
        const formData = new FormData();
        formData.append('accion', 'logout');

        fetch('process.php', {
            method: 'POST',
            body: formData
        })
        .then(() => {
            location.reload();
        })
        .catch(error => console.error('Error:', error));
    }
}

// ==================== CERRAR SELECTOR DE EMOJIS AL HACER CLIC FUERA ====================
document.addEventListener('click', function(event) {
    const selectorEmojis = document.getElementById('emojiPicker');
    const botonEmoji = document.getElementById('emojiBtn');
    
    if (selectorEmojis && botonEmoji && !selectorEmojis.contains(event.target) && !botonEmoji.contains(event.target)) {
        selectorEmojis.classList.remove('active');
    }
});
