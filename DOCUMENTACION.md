# 📱 SISTEMA DE MENSAJERÍA TIPO INSTAGRAM - DOCUMENTACIÓN COMPLETA

## 📦 Archivos Creados

```
MENSAAJEES/
├── 📄 index.php              - Aplicación principal (Auth + Chat)
├── 📄 config.php             - Configuración y conexión a BD
├── 📄 process.php            - Lógica del backend
├── 🎨 style.css              - Estilos CSS (tema claro/oscuro)
├── 📝 script.js              - Lógica JavaScript frontend
├── 🗄️ database.sql           - Script SQL para crear BD
├── 📄 verificar.php          - Panel de verificación
├── 📖 README.md              - Documentación completa
├── 🚀 INICIO_RAPIDO.md       - Guía rápida de inicio
└── 🧪 PRUEBAS.md             - Guía de pruebas y validaciones
```

## ✨ Características Implementadas

### ✅ Autenticación Completa
- **Sistema de Registro:**
  - Validación de nombre: solo letras
  - Validación de correo: formato correcto
  - Validación de contraseña: mínimo 6 caracteres
  - Confirmación de contraseña
  - Contraseñas encriptadas con BCRYPT
  - Prevención de usuarios duplicados

- **Sistema de Login:**
  - Iniciar con usuario o correo
  - Verificación segura de contraseña
  - Gestión de sesiones
  - Cierre de sesión seguro

### ✅ Sistema de Mensajería
- **Envío de Mensajes:**
  - Envío en tiempo real
  - Validación de mensajes no vacíos
  - Historial de conversaciones
  - Marcas de tiempo de cada mensaje

- **Recepción de Mensajes:**
  - Actualización automática cada 2 segundos
  - Visualización de mensajes propios y ajenos
  - Scroll automático al último mensaje
  - Animación de aparición de mensajes

### ✅ Interfaz Visual
- **Tema Claro/Oscuro:**
  - Cambio de tema en tiempo real
  - Persistencia de preferencia en navegador
  - Colores optimizados para ambos temas
  - Transiciones suaves

- **Diseño Responsive:**
  - Interfaz tipo Instagram
  - Barra lateral con lista de usuarios
  - Área de chat principal
  - Entrada de mensajes con emojis
  - Adapta a diferentes resoluciones

### ✅ Selector de Emojis
- 40 emojis diferentes
- Interfaz de galería
- Se cierra al hacer clic fuera
- Se agrega al mensaje al seleccionar

### ✅ Base de Datos
- **Estructura segura:**
  - Tabla de usuarios con campos completos
  - Tabla de mensajes con relaciones
  - Foreign keys para integridad
  - Índices para rendimiento
  - Soporte para emojis (UTF8MB4)

- **Seguridad:**
  - Prepared statements
  - Encriptación de contraseñas
  - Prevención de SQL injection

## 🔍 Validaciones Implementadas

### Frontend (JavaScript)
✓ Validación de nombres: solo letras en tiempo real
✓ Validación de campos vacíos
✓ Validación de coincidencia de contraseñas
✓ Confirmación antes de cerrar sesión

### Backend (PHP)
✓ Validación de nombre: regex para solo letras
✓ Validación de longitud de nombre: 3-50 caracteres
✓ Validación de formato de correo
✓ Validación de contraseña: mínimo 6 caracteres
✓ Verificación de usuario duplicado
✓ Verificación de usuario logueado
✓ Prevención de envío a uno mismo

### Base de Datos
✓ Unique constraints en nombre y correo
✓ Foreign keys para integridad referencial
✓ Default values para campos
✓ Timestamps automáticos

## 🔐 Características de Seguridad

1. **Encriptación de Contraseñas**
   - Algoritmo: BCRYPT
   - Costo: 10
   - Verificación: password_verify

2. **Sesiones Seguras**
   - session_start() al iniciar
   - Verificación en cada acción
   - Destrucción al logout

3. **Prepared Statements**
   - Prevención de SQL injection
   - Bind parameters para todos los valores

4. **Validación en Dos Capas**
   - Frontend: prevención inmediata
   - Backend: seguridad contra peticiones maliciosas

5. **CORS y XSS Protection**
   - Escape de HTML en salidas
   - Validación de entrada

## 📊 Base de Datos

### Tabla: usuarios
```sql
id (INT, PK, AUTO_INCREMENT)
nombre (VARCHAR 50, UNIQUE)
correo (VARCHAR 100, UNIQUE)
contrasena (VARCHAR 255)
foto_perfil (VARCHAR 255)
fecha_registro (TIMESTAMP)
```

### Tabla: mensajes
```sql
id (INT, PK, AUTO_INCREMENT)
remitente_id (INT, FK)
destinatario_id (INT, FK)
contenido (TEXT)
fecha_envio (TIMESTAMP)
leido (INT)
```

## 🚀 Instrucciones de Uso

### 1. Instalación
1. Coloca los archivos en `C:\xampp\htdocs\MENSAAJEES\`
2. Inicia Apache y MySQL en XAMPP
3. Abre `http://localhost/MENSAAJEES/`

### 2. Crear Cuenta
1. Haz clic en "Regístrate"
2. Completa el formulario con:
   - Nombre completo (solo letras)
   - Correo válido
   - Contraseña (mínimo 6 caracteres)
3. Haz clic en "Registrarse"

### 3. Iniciar Sesión
1. Completa los campos con tu usuario/correo y contraseña
2. Haz clic en "Iniciar Sesión"

### 4. Enviar Mensajes
1. Selecciona un usuario de la lista
2. Escribe tu mensaje
3. Presiona Enter o haz clic en el botón enviar

### 5. Usar Emojis
1. Haz clic en el botón 😊
2. Selecciona un emoji
3. Se agregará a tu mensaje

### 6. Cambiar Tema
1. Haz clic en el botón 🌙 para modo oscuro
2. Haz clic en ☀️ para modo claro

## 📱 Flujo de Funcionamiento

```
Usuario Nuevo
    ↓
Página de Registro
    ↓
Validación (Frontend + Backend)
    ↓
Datos guardados en BD (contraseña encriptada)
    ↓
Confirmación de éxito
    ↓
Login
    ↓
Sesión iniciada
    ↓
Interfaz de Chat
    ↓
Seleccionar usuario + Escribir mensaje
    ↓
Validación + Almacenamiento en BD
    ↓
Visualización del mensaje
    ↓
Auto-actualización cada 2 segundos
```

## 💻 Tecnologías Utilizadas

**Backend:**
- PHP 7.0+
- MySQL 5.7+
- MySQLi (procedural)

**Frontend:**
- HTML5
- CSS3 (con variables y flexbox)
- JavaScript vanilla (sin frameworks)

**Seguridad:**
- BCRYPT para encriptación
- Prepared Statements
- Session management

## 📈 Rendimiento

- **Actualización de mensajes:** 2 segundos
- **Base de datos:** Indexada para búsquedas rápidas
- **Interfaz:** Animaciones suaves (CSS3 transitions)
- **Escalabilidad:** Preparada para miles de usuarios

## 🎯 Casos de Uso

1. **Chat Privado:** Mensajería 1-a-1 entre usuarios
2. **Emojis:** Expresión con 40 emojis diferentes
3. **Tema:** Comodidad visual en cualquier momento del día
4. **Seguridad:** Garantía de contraseñas encriptadas
5. **Sincronización:** Actualización automática de mensajes

## 📞 Archivos de Referencia

- **INICIO_RAPIDO.md:** Comienza aquí
- **README.md:** Documentación completa
- **PRUEBAS.md:** Casos de prueba
- **verificar.php:** Verificación del sistema

## ✅ Checklist de Funcionalidad

- ✓ Sistema de registro completo
- ✓ Sistema de login seguro
- ✓ Validación de nombres (solo letras)
- ✓ Encriptación de contraseñas
- ✓ Envío de mensajes
- ✓ Recepción de mensajes
- ✓ Selector de emojis (40 emojis)
- ✓ Tema claro y oscuro
- ✓ Persistencia de tema
- ✓ Interfaz tipo Instagram
- ✓ Base de datos funcional
- ✓ Código comentado en español
- ✓ Validaciones en frontend y backend
- ✓ Seguridad implementada
- ✓ Completamente funcional

## 🎓 Aprendizajes Clave

Este proyecto implementa:
- Autenticación segura
- Gestión de bases de datos
- AJAX para actualizaciones sin recargar
- DOM manipulation dinámico
- Almacenamiento en navegador (localStorage)
- Diseño responsive
- Interfaz amigable

## 📝 Notas Importantes

1. **Base de datos:** Se crea automáticamente en el primer acceso
2. **Tema:** Se guarda en localStorage del navegador
3. **Mensajes:** Se actualizan cada 2 segundos
4. **Seguridad:** Implementada en dos capas (frontend + backend)
5. **Emojis:** Soportados en todos los navegadores modernos

## 🚀 Próximas Mejoras (Opcionales)

- Notificaciones en tiempo real con WebSocket
- Búsqueda de usuarios
- Perfiles de usuario
- Bloques de usuarios
- Borrado de mensajes
- Edición de mensajes
- Mensajes de grupo
- Archivos compartidos

## 📧 Soporte

Si tienes problemas:
1. Abre el archivo verificar.php
2. Revisa la consola del navegador (F12)
3. Consulta la guía de PRUEBAS.md
4. Verifica que MySQL está ejecutándose

---

## 🎉 ¡Listo para Usar!

Tu sistema de mensajería está completamente funcional y listo para usar.

Características principales:
✓ Seguro
✓ Funcional
✓ Fácil de usar
✓ Bien documentado
✓ Totalmente comentado

¡Disfruta tu sistema de mensajería! 😊
