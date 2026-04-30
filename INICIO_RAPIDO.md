# INSTRUCCIONES DE INICIO RÁPIDO

## 🚀 Pasos Rápidos para Empezar

### 1. Iniciar XAMPP
- Abre XAMPP Control Panel
- Haz clic en "Start" para Apache y MySQL

### 2. Acceder a la Aplicación
Abre tu navegador y ve a:
```
http://localhost/MENSAAJEES/
```

### 3. Crear Tu Primera Cuenta
1. Haz clic en "Regístrate"
2. Completa el formulario:
   - **Nombre:** Solo letras (ej: Juan, María)
   - **Correo:** Tu email (ej: juan@ejemplo.com)
   - **Contraseña:** Mínimo 6 caracteres
   - **Confirmar:** Repite la contraseña
3. Haz clic en "Registrarse"

### 4. Inicia Sesión
1. Usa tu usuario o correo y contraseña
2. Haz clic en "Iniciar Sesión"

### 5. Envía tu Primer Mensaje
1. Selecciona un usuario de la lista lateral
2. Escribe un mensaje en el campo de texto
3. Presiona Enter o haz clic en el botón enviar (➤)

## 🎨 Características Disponibles

### Cambiar Tema
- Haz clic en el botón 🌙 (luna) en la esquina superior derecha
- Cambiará a modo oscuro
- Haz clic en ☀️ (sol) para volver al modo claro

### Usar Emojis
- Haz clic en el botón 😊
- Selecciona un emoji de la galería
- Se agregará automáticamente a tu mensaje

### Cerrar Sesión
- Haz clic en el botón "Cerrar Sesión" en la parte inferior de la barra lateral
- Confirma tu decisión

## 📱 Estructura del Chat

```
┌─────────────────────────────────────────────┐
│         BARRA LATERAL      │    CHAT        │
│  - Lista de usuarios       │  - Mensajes    │
│  - Botón tema              │  - Input       │
│  - Botón logout            │  - Emojis      │
└─────────────────────────────────────────────┘
```

## ✅ Validaciones Automáticas

| Campo | Validación |
|-------|-----------|
| Nombre | Solo letras, 3-50 caracteres |
| Correo | Formato válido de email |
| Contraseña | Mínimo 6 caracteres |
| Mensaje | No puede estar vacío |

## 🔍 Verificar que Todo Funciona

Accede a:
```
http://localhost/MENSAAJEES/verificar.php
```

Esta página mostrará:
- ✓ Estado de PHP y MySQL
- ✓ Archivos cargados
- ✓ Usuarios registrados
- ✓ Mensajes guardados
- ✓ Checklist de funcionalidad

## 💡 Consejos

1. **Para probar mensajes:** Crea dos cuentas diferentes y usa dos navegadores (o modo incógnito)
2. **Emojis:** Hay 40 emojis diferentes disponibles
3. **Tema:** Tu preferencia de tema se guarda automáticamente
4. **Mensajes en tiempo real:** Se actualizan automáticamente cada 2 segundos

## 🐛 Problemas Comunes

**P: "No puedo conectarme a la base de datos"**
- R: Verifica que MySQL esté ejecutándose en XAMPP

**P: "No veo la lista de usuarios"**
- R: Debes tener al menos otro usuario registrado

**P: "Los mensajes no aparecen"**
- R: Espera 2 segundos para que se actualicen

**P: "No puedo registrarme"**
- R: Verifica que el nombre solo tenga letras

## 📞 Archivos Importantes

| Archivo | Descripción |
|---------|-----------|
| index.php | Aplicación principal |
| process.php | Lógica del servidor |
| config.php | Configuración de BD |
| style.css | Estilos CSS |
| script.js | JavaScript |
| verificar.php | Panel de verificación |

## 🔐 Seguridad

- Las contraseñas están encriptadas
- Las sesiones son seguras
- Se previenen ataques SQL
- Validaciones en frontend y backend

---

¡Listo! Ahora ya puedes disfrutar tu sistema de mensajería. 😊
