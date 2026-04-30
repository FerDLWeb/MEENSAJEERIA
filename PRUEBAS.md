# 🧪 GUÍA DE PRUEBAS Y VALIDACIONES

## Validaciones Implementadas

### 1. Registro de Usuario

#### Validación de Nombre
✅ **Correcto:**
- Juan
- María
- José Luis
- Ángel Rafael

❌ **Incorrecto:**
- Juan123 (contiene números)
- María@gmail (contiene @)
- José_Luis (contiene _)
- 123Juan (comienza con números)

**Cómo probar:**
1. Intenta escribir: "Juan123"
2. Verás que se borra el "123" automáticamente
3. Solo quedarán las letras

#### Validación de Correo
✅ **Correcto:**
- juan@ejemplo.com
- usuario.correo@dominio.co
- nombre_apellido@mail.com

❌ **Incorrecto:**
- juanEjemplo.com (falta @)
- usuario@.com (falta dominio)
- @ejemplo.com (falta usuario)

#### Validación de Contraseña
✅ **Correcto:**
- 123456 (6 caracteres)
- MiContraseña123
- P@ssw0rd!

❌ **Incorrecto:**
- 12345 (menos de 6 caracteres)
- abc (muy corta)

#### Validación de Confirmación
✅ **Correcto:**
- Las dos contraseñas son iguales

❌ **Incorrecto:**
- Las contraseñas NO coinciden
- Falta confirmar la contraseña

### 2. Login

#### Validación de Usuario/Correo
✅ **Funciona con:**
- Usuario registrado
- Correo registrado

❌ **Falla con:**
- Usuario que no existe
- Correo no registrado

#### Validación de Contraseña
✅ **Correcto:**
- La contraseña exacta del usuario

❌ **Incorrecto:**
- Contraseña incorrecta
- Contraseña en blanco

### 3. Envío de Mensajes

#### Validación de Mensaje
✅ **Correcto:**
- Cualquier texto
- Emojis 😊❤️
- Números: 123456
- Caracteres especiales: !@#$%
- Espacios y saltos de línea

❌ **Incorrecto:**
- Campo vacío
- Solo espacios
- Usuario no seleccionado

## 📋 Casos de Prueba

### Caso 1: Crear Cuenta y Enviar Mensaje

**Pasos:**
1. Abre http://localhost/MENSAAJEES/
2. Haz clic en "Regístrate"
3. Completa:
   - Nombre: Juan
   - Correo: juan@test.com
   - Contraseña: 123456
   - Confirmar: 123456
4. Haz clic en "Registrarse"
5. **Resultado esperado:** Mensaje de éxito y redirección a login

### Caso 2: Validación de Nombre con Números

**Pasos:**
1. En el formulario de registro
2. Intenta escribir: "Juan123"
3. **Resultado esperado:** Solo aparecerá "Juan" (se borran los números)

### Caso 3: Iniciar Sesión

**Pasos:**
1. Después del registro anterior
2. Usuario: juan
3. Contraseña: 123456
4. Haz clic en "Iniciar Sesión"
5. **Resultado esperado:** Se abre la interfaz de chat

### Caso 4: Cambiar Tema

**Pasos:**
1. Estando logueado
2. Haz clic en 🌙 (esquina superior derecha)
3. **Resultado esperado:** La interfaz cambia a modo oscuro
4. El botón cambia a ☀️

### Caso 5: Usar Emojis

**Pasos:**
1. Estando logueado
2. Haz clic en el botón 😊
3. Selecciona un emoji (ej: ❤️)
4. **Resultado esperado:** El emoji aparece en el campo de mensaje
5. Envía el mensaje
6. **Resultado esperado:** El emoji aparece en el chat

### Caso 6: Enviar Mensaje

**Pasos:**
1. Selecciona un usuario de la lista
2. Escribe: "Hola, esto es una prueba"
3. Presiona Enter
4. **Resultado esperado:** El mensaje aparece en azul (a la derecha)

### Caso 7: Recibir Mensaje

**Pasos:**
1. Abre dos navegadores o usa modo incógnito
2. Crea dos usuarios diferentes
3. En el navegador 1, selecciona el usuario 2
4. En el navegador 2, selecciona el usuario 1
5. En el navegador 1, envía un mensaje
6. **Resultado esperado:** En el navegador 2 aparece el mensaje en gris (a la izquierda) automáticamente

### Caso 8: Cerrar Sesión

**Pasos:**
1. Haz clic en "Cerrar Sesión"
2. Confirma que deseas cerrar
3. **Resultado esperado:** Regresa a la pantalla de login

## 🔒 Validaciones de Seguridad

### Prueba 1: Inyección SQL
**Intenta:** Registrarte con nombre: `"; DROP TABLE usuarios; --`
**Resultado esperado:** Se rechaza porque contiene caracteres especiales

### Prueba 2: Contraseñas Encriptadas
**Verificar:** Abre phpMyAdmin y mira la tabla usuarios
**Resultado esperado:** Las contraseñas están encriptadas (no legibles)

### Prueba 3: Sesión Segura
**Intenta:** Cambiar la URL manualmente a la aplicación
**Resultado esperado:** Te redirige a login si no estás logueado

## 📊 Checklist de Verificación Funcional

- [ ] Formulario de registro aparece
- [ ] Validación de nombre (sin números)
- [ ] Validación de correo
- [ ] Validación de contraseña (mínimo 6)
- [ ] Confirmación de contraseña funciona
- [ ] Registro exitoso
- [ ] Login funciona
- [ ] Lista de usuarios carga
- [ ] Seleccionar usuario funciona
- [ ] Enviar mensaje funciona
- [ ] Recibir mensaje funciona
- [ ] Emojis se envían correctamente
- [ ] Tema claro/oscuro cambia
- [ ] Tema se guarda al recargar
- [ ] Cerrar sesión funciona
- [ ] Base de datos guarda los datos
- [ ] Mensajes se muestran en orden

## 🎯 Pruebas de Rendimiento

### Prueba de Carga de Mensajes
1. Envía 50 mensajes entre dos usuarios
2. **Resultado esperado:** Todos aparecen sin lag

### Prueba de Actualizaciones
1. Abre dos navegadores
2. Envía mensajes alternadamente
3. **Resultado esperado:** Se actualizan cada 2 segundos sin problemas

### Prueba de Interfaz Responsiva
1. Reduce el tamaño de la ventana
2. Aumenta el tamaño de la ventana
3. **Resultado esperado:** La interfaz se adapta correctamente

## 📝 Notas de Prueba

**Servidor:** XAMPP (Apache + MySQL)
**Navegadores Probados:** Chrome, Firefox, Edge
**Resoluciones:** 1920x1080, 1366x768, 375x667

## ✅ Todo Debe Funcionar

- ✓ Autenticación segura
- ✓ Validaciones en frontend y backend
- ✓ Base de datos sin errores
- ✓ Interfaz responsive
- ✓ Modo oscuro/claro
- ✓ Emojis funcionando
- ✓ Mensajes en tiempo real
- ✓ Código comentado en español

---

Si todas las pruebas pasan, ¡tu sistema de mensajería está completamente funcional! 🎉
