# Sistema de Mensajería Tipo Instagram

## 📋 Descripción
Sistema completo de mensajería desarrollado con PHP, HTML, CSS y MySQL. Incluye:
- ✅ Autenticación (Login y Registro)
- ✅ Envío de mensajes en tiempo real
- ✅ Selector de emojis
- ✅ Tema claro y oscuro
- ✅ Validaciones completas
- ✅ Campo de nombre solo con letras (sin números)
- ✅ Base de datos segura con contraseñas encriptadas

## 🚀 Requisitos
- PHP 7.0 o superior
- MySQL 5.7 o superior
- XAMPP o servidor web local
- Navegador web moderno

## 📁 Estructura de Archivos
```
MENSAAJEES/
├── index.php           # Archivo principal (login, registro y chat)
├── config.php          # Configuración de base de datos
├── process.php         # Procesamiento backend (lógica del servidor)
├── style.css           # Estilos CSS con tema claro/oscuro
├── script.js           # Lógica del frontend en JavaScript
├── database.sql        # Script SQL para crear base de datos
└── README.md           # Este archivo
```

## 🔧 Instalación

### Paso 1: Descargar y preparar archivos
1. Descarga todos los archivos en: `C:\xampp\htdocs\MENSAAJEES\`

### Paso 2: Crear la base de datos
**Opción A: Usando phpMyAdmin**
1. Abre phpMyAdmin: `http://localhost/phpmyadmin`
2. Crea una nueva base de datos llamada `mensajeria_app`
3. Selecciona la base de datos
4. Ve a la pestaña "SQL"
5. Copia y pega el contenido del archivo `database.sql`
6. Ejecuta el script

**Opción B: Automático (al acceder a index.php)**
- El archivo `config.php` crea automáticamente la base de datos y tablas si no existen

### Paso 3: Acceder a la aplicación
1. Abre tu navegador
2. Ve a: `http://localhost/MENSAAJEES/`

## 👤 Primer Usuario (Ejemplo)
Para probar la aplicación, crea dos cuentas:

**Usuario 1:**
- Nombre: Juan
- Correo: juan@example.com
- Contraseña: 123456

**Usuario 2:**
- Nombre: María
- Correo: maria@example.com
- Contraseña: 123456

## ✨ Características Principales

### 1. Sistema de Autenticación
- **Registro:** Crear nueva cuenta con validaciones
  - Nombre: Solo letras (sin números)
  - Correo: Validación de formato
  - Contraseña: Mínimo 6 caracteres
  - Las contraseñas se guardan encriptadas con BCRYPT

- **Login:** Iniciar sesión con usuario/correo y contraseña
  - Las contraseñas se verifican de forma segura

### 2. Interfaz de Chat
- **Barra lateral:** Lista de usuarios disponibles
  - Haz clic en un usuario para seleccionarlo
- **Área de chat:** Visualiza mensajes
  - Mensajes propios a la derecha (azul)
  - Mensajes recibidos a la izquierda (gris)
  - Hora de envío de cada mensaje

### 3. Envío de Mensajes
- Escribe tu mensaje en el campo de texto
- Presiona Enter o haz clic en el botón enviar (➤)
- Los mensajes se envían en tiempo real
- Se actualizan automáticamente cada 2 segundos

### 4. Selector de Emojis
- Haz clic en el botón 😊 para abrir el selector
- Selecciona un emoji para agregarlo al mensaje
- Se cierra automáticamente al hacer clic fuera

### 5. Tema Claro/Oscuro
- Haz clic en el botón 🌙 (Luna) para activar modo oscuro
- Haz clic en el botón ☀️ (Sol) para volver a modo claro
- La preferencia se guarda en el navegador

### 6. Cierre de Sesión
- Haz clic en "Cerrar Sesión" para salir
- Se solicita confirmación antes de cerrar

## 🔒 Seguridad

### Validaciones Implementadas
✅ **Frontend:**
- Validación de campos vacíos
- Solo letras en campo de nombre (sin números)
- Validación de correo
- Confirmación de contraseñas

✅ **Backend:**
- Prepared Statements (previenen SQL Injection)
- Contraseñas encriptadas con BCRYPT
- Validación de sesión
- Verificación de usuario logueado
- No permitir enviar mensajes a uno mismo

### Características de Seguridad
- Las contraseñas nunca se almacenan en texto plano
- Las peticiones se validan en el servidor
- Las sesiones se manejan correctamente
- Se previenen ataques comunes de seguridad

## 🐛 Solución de Problemas

### "Error de conexión a base de datos"
- Verifica que MySQL está ejecutándose
- Verifica que XAMPP está iniciado
- Comprueba los datos en `config.php`

### "La base de datos no se crea"
- Dale permisos a la carpeta MENSAAJEES
- Abre el archivo `config.php` desde el navegador para inicializar

### "Los mensajes no se envían"
- Verifica que estés logueado
- Comprueba la consola del navegador (F12)
- Asegúrate de tener un usuario seleccionado

### "El tema no se guarda"
- Verifica que localStorage está habilitado en el navegador
- Limpiar caché del navegador

## 📝 Notas Técnicas

### Base de Datos
- **Motor:** InnoDB
- **Charset:** UTF8MB4 (soporta emojis)
- **Relaciones:** Foreign Keys para integridad referencial

### Seguridad de Contraseñas
- Algoritmo: BCRYPT (password_hash de PHP)
- Verificación: password_verify
- Costo: 10 (default)

### Validación de Nombres
- Solo acepta letras (a-z, A-Z)
- Soporta caracteres acentuados (á, é, í, ó, ú)
- Soporta ñ y Ñ
- Rechaza números y caracteres especiales

### Autorefresh de Mensajes
- Se actualiza cada 2 segundos automáticamente
- No afecta el rendimiento
- Se puede ajustar modificando el intervalo en `script.js`

## 🎨 Personalización

### Cambiar colores
Edita el archivo `style.css`:
- Color primario: `#0084ff` (azul)
- Color de error: `#ff4458` (rojo)
- Color de fondo oscuro: `#0a0a0a`

### Cambiar emojis
Edita el array `emojis` en `script.js`:
```javascript
const emojis = [
    '😀', '😂', '❤️', ... // Añade o quita emojis aquí
];
```

### Cambiar intervalo de actualización
En `script.js`, cambia el valor 2000 (2 segundos):
```javascript
setInterval(function() {
    if (usuarioSeleccionadoId) {
        cargarMensajes();
    }
}, 2000); // Cambia este valor a 1000 para 1 segundo, etc.
```

## 📞 Soporte
Si encuentras problemas:
1. Verifica que todos los archivos estén en la carpeta correcta
2. Comprueba que PHP y MySQL están funcionando
3. Revisa la consola del navegador (F12) para ver errores
4. Comprueba los logs de PHP/MySQL

## 📜 Licencia
Este proyecto es de código abierto y libre de usar.

## ✅ Checklist de Funcionalidad

- ✅ Login y Registro funcionando
- ✅ Validación: nombre solo con letras
- ✅ Validación: correo válido
- ✅ Validación: contraseña mínimo 6 caracteres
- ✅ Envío de mensajes en tiempo real
- ✅ Recepción de mensajes automática
- ✅ Selector de emojis (40 emojis)
- ✅ Tema claro y oscuro
- ✅ Almacenamiento de preferencia de tema
- ✅ Encriptación de contraseñas
- ✅ Sesiones seguras
- ✅ Base de datos sin errores
- ✅ Interfaz tipo Instagram
- ✅ Código comentado en español
- ✅ Sin números en campos de nombre
- ✅ Completamente funcional

---

¡Disfruta tu sistema de mensajería!
