# Sistema de Envío de Correos para Firmas de Actas de Reunión

## Descripción General

Este sistema **reemplaza completamente el uso de Power Automate** para el envío de correos electrónicos de solicitud de firma a los participantes de las actas de reunión. Utiliza el sistema nativo de Laravel para enviar correos mediante colas (queues).

## 🎯 Flujo Automático del Sistema

### ✅ Al Crear un Acta Nueva:
1. Usuario completa el formulario y hace clic en "Crear"
2. El acta se guarda en la base de datos
3. **Automáticamente** se envían correos a TODOS los asistentes
4. Estado del acta: "Sin firmar" (estado_id = 1)

### ✅ Al Editar un Acta Existente:
1. Usuario modifica el acta y hace clic en "Actualizar"
2. Los cambios se guardan en la base de datos
3. **Se borran todas las firmas anteriores** (reset a null)
4. Estado del acta vuelve a "Sin firmar" (estado_id = 1)
5. **Automáticamente** se reenvían correos a TODOS los asistentes

### ✅ Al Firmar desde el Correo:
1. Asistente recibe el correo con botones "Aceptar" y "Rechazar"
2. Hace clic en uno de los botones
3. Se registra la firma (aprobado/rechazado + IP, navegador, dispositivo)
4. El estado del acta se actualiza automáticamente según las firmas

## Características Principales

✅ **Envío nativo de Laravel** - Sin dependencia de Power Automate
✅ **Sistema de colas** - Los correos se envían en segundo plano sin bloquear la aplicación
✅ **Plantilla HTML mejorada** - Basada en tu plantilla original pero optimizada con Blade
✅ **Tokens seguros** - Cada enlace es único y está encriptado
✅ **Expiración de tokens** - Los enlaces expiran después de 30 días
✅ **Reintentos automáticos** - Si falla el envío, se reintenta hasta 3 veces
✅ **Información del navegador** - Captura IP, navegador y dispositivo al firmar

## Archivos Creados/Modificados

### 1. Mailable Class
**Archivo:** `app/Mail/MettingDocument/MettingDocumentSignatureRequest.php`
- Define el correo que se envía a cada asistente
- Genera los enlaces de aceptar/rechazar con tokens seguros

### 2. Job (Cola)
**Archivo:** `app/Jobs/SendMettingDocumentSignatureEmail.php`
- Maneja el envío asíncrono de correos
- Incluye reintentos automáticos en caso de fallo
- Genera tokens únicos encriptados

### 3. Plantilla de Correo
**Archivo:** `resources/views/emails/metting-document/signature-request.blade.php`
- Plantilla HTML responsive basada en tu diseño original
- Muestra información del acta (fecha, modalidad, cliente, documento)
- Botones de Aceptar/Rechazar con enlaces únicos

### 4. Componente Livewire - Crear Acta
**Archivo:** `app/Livewire/MettingDocument/NewMettingForm.php`
- ✅ **Modificado:** Comentado código de Power Automate
- ✅ **Agregado:** Envío automático de correos al crear acta
- El método `submit()` ahora envía correos después de guardar

### 5. Componente Livewire - Editar Acta
**Archivo:** `app/Livewire/MettingDocument/EditMettingForm.php`
- ✅ **Modificado:** Limpia las firmas anteriores al editar
- ✅ **Agregado:** Reenvío automático de correos al actualizar
- ✅ **Agregado:** Resetea el estado del acta a "Sin firmar"
- El método `submit()` borra firmas y reenvía correos

### 6. Controlador
**Archivo:** `app/Http/Controllers/MettingDocument/MettingDocumentController.php`

Métodos nuevos:
- `sendSignatureEmails($code)` - Envía correos a TODOS los asistentes (manual)
- `resendPendingSignatures($code)` - **NUEVO:** Reenvía correos SOLO a pendientes (recomendado)
- `processSignatureFromEmail($token)` - Procesa la firma desde el enlace del correo
- `updateMettingDocumentStatus($mettingDocument)` - Actualiza el estado del acta según las firmas

Métodos comentados (Power Automate):
- ~~`httpRequest()`~~ - Ya no se usa
- ~~`httpRequestPA()`~~ - Ya no se usa
- ~~`resendPA()`~~ - Ya no se usa

### 7. Rutas
**Archivo:** `routes/web.php`

Rutas activas:
```php
// Enviar correos manualmente a TODOS (desde el botón en show)
GET /metting-documents/{code}/send-emails

// ⭐ NUEVO: Reenviar recordatorio SOLO a pendientes (recomendado)
GET /metting-documents/{code}/resend-pending

// Procesar firma desde correo
GET /metting-documents/signature/process/{token}
```

Rutas comentadas (Power Automate):
```php
// GET /metting-documents/signature/{dataBase64}  // Ya no se usa
// GET /metting-documents/resend/{code}           // Ya no se usa
```

### 8. Vista Show (Botón de Envío Manual)
**Archivo:** `resources/views/metting-document/show.blade.php`
- Agregado botón "Enviar Correos de Firma" (opcional, para reenvíos manuales)
- Script JavaScript para envío asíncrono

## Configuración Requerida

### 1. Configurar el Servidor de Correo

Edita tu archivo `.env`:

```env
# Opción 1: SMTP (Gmail, Outlook, etc.)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=tu-email@gmail.com
MAIL_PASSWORD=tu-contraseña-de-aplicacion
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=tu-email@gmail.com
MAIL_FROM_NAME="PRODERI S.A.S"

# Opción 2: Mailtrap (para pruebas)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=tu-usuario-mailtrap
MAIL_PASSWORD=tu-password-mailtrap
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@proderi.com
MAIL_FROM_NAME="PRODERI S.A.S"
```

### 2. Configurar la Cola de Trabajos

Edita `.env` para usar la base de datos como cola:

```env
QUEUE_CONNECTION=database
```

### 3. Crear las Tablas de Cola

Ejecuta en PowerShell:

```powershell
php artisan queue:table
php artisan migrate
```

### 4. Iniciar el Worker de Cola

Para que los correos se envíen, debes tener el worker activo:

```powershell
# En desarrollo (ejecutar en una terminal separada)
php artisan queue:work

# En producción (usar Supervisor o similar)
php artisan queue:work --tries=3
```

## Uso del Sistema

### 1. Recordar a Asistentes Pendientes ⭐ (RECOMENDADO)

**Botón:** "Recordar Pendientes" (amarillo - warning)

1. Ve a la vista de detalle de un acta: `/metting-documents/{code}`
2. Haz clic en el botón amarillo **"Recordar Pendientes"**
3. El sistema envía correos SOLO a quienes:
   - No han firmado (`approved = null`)
   - Rechazaron (`approved = 0`)
4. Mensaje de confirmación con número de correos enviados

**¿Cuándo usar?**
- ✅ Recordatorios periódicos
- ✅ Cuando solo algunos no han firmado
- ✅ Para no molestar a quienes ya firmaron

### 2. Enviar a Todos los Asistentes

**Botón:** "Enviar a Todos" (verde - success)

1. Ve a la vista de detalle de un acta: `/metting-documents/{code}`
2. Haz clic en el botón verde **"Enviar a Todos"**
3. Confirma el envío en el popup
4. El sistema encolará correos para TODOS los asistentes (incluso los que ya firmaron)

**¿Cuándo usar?**
- Primera vez que se envían los correos
- Cuando hay cambios importantes en el acta
- Cuando se requiere una nueva ronda completa de firmas

### 3. Proceso de Firma (Usuario)

1. El asistente recibe un correo con dos botones: **Aceptar** y **Rechazar**
2. Al hacer clic en cualquiera de los botones:
   - Se valida el token (debe ser válido y no expirado)
   - Se registra la firma con información del navegador
   - Se actualiza el estado del acta automáticamente
   - Se muestra una página de confirmación

### 3. Estados del Acta

El sistema actualiza automáticamente el estado:
- **Estado 1**: Ningún asistente ha firmado
- **Estado 2**: Algunos asistentes han firmado (pendiente)
- **Estado 3**: Todos los asistentes han firmado (completado)

## Ventajas sobre Power Automate

| Característica | Power Automate | Sistema Laravel |
|----------------|----------------|-----------------|
| **Costo** | Requiere suscripción | Gratis |
| **Control** | Limitado | Total |
| **Personalización** | Básica | Completa |
| **Debugging** | Difícil | Fácil (logs de Laravel) |
| **Mantenimiento** | Depende de Microsoft | Interno |
| **Velocidad** | Variable | Rápido |
| **Seguridad** | Externa | Controlada |

## Seguridad

- **Tokens encriptados**: Cada enlace contiene datos encriptados con la clave de la aplicación
- **Expiración**: Los enlaces expiran después de 30 días
- **Un solo uso**: Se puede validar si ya fue firmado (comentado en el código)
- **Validación de bots**: Se rechaza el acceso de bots
- **Información del navegador**: Se registra IP, navegador y dispositivo

## Monitoring y Logs

### Ver trabajos en cola
```powershell
php artisan queue:monitor
```

### Ver trabajos fallidos
```powershell
php artisan queue:failed
```

### Reintentar trabajos fallidos
```powershell
php artisan queue:retry all
```

### Limpiar trabajos fallidos
```powershell
php artisan queue:flush
```

## Testing

### Probar envío de correo en local

1. Usa Mailtrap (https://mailtrap.io) para pruebas
2. Configura las credenciales en `.env`
3. Envía un correo de prueba
4. Revisa en Mailtrap que llegó correctamente

### Comando de prueba (opcional)

Puedes crear un comando artisan para probar:

```powershell
php artisan tinker
```

Luego en tinker:

```php
$meeting = App\Models\MettingDocument\MettingDocument::first();
$assistant = $meeting->assistants->first();
App\Jobs\SendMettingDocumentSignatureEmail::dispatch($meeting, $assistant);
```

## Solución de Problemas

### Los correos no se envían

1. Verifica que el worker esté corriendo: `php artisan queue:work`
2. Revisa los logs: `storage/logs/laravel.log`
3. Verifica las credenciales SMTP en `.env`

### Error de conexión SMTP

- Verifica que el puerto y host sean correctos
- Si usas Gmail, necesitas una "App Password", no tu contraseña normal
- Verifica que `MAIL_ENCRYPTION` sea `tls` o `ssl` según el proveedor

### Los enlaces no funcionan

- Verifica que `APP_URL` en `.env` sea correcto
- Asegúrate de que la encriptación funcione (clave `APP_KEY` válida)

## Migración desde Power Automate

El sistema antiguo (`processSignature()`) sigue funcionando para compatibilidad hacia atrás. Puedes:

1. **Uso paralelo**: Mantener ambos sistemas activos
2. **Migración gradual**: Usar el nuevo sistema para actas nuevas
3. **Migración completa**: Desactivar Power Automate completamente

Para desactivar Power Automate:
- Elimina o comenta las llamadas a `httpRequest()` y `httpRequestPA()`
- Elimina o comenta la ruta antigua de firma

## Personalización

### Cambiar el diseño del correo

Edita: `resources/views/emails/metting-document/signature-request.blade.php`

### Cambiar tiempo de expiración

En `MettingDocumentController::processSignatureFromEmail()`:

```php
// Cambiar de 30 días a lo que necesites
if ($tokenAge > (30 * 24 * 60 * 60)) { // 30 días
```

### Cambiar número de reintentos

En `SendMettingDocumentSignatureEmail.php`:

```php
public int $tries = 3; // Cambiar número de reintentos
public int $backoff = 60; // Cambiar segundos entre reintentos
```

## Próximos Pasos Sugeridos

1. ✅ Configurar servidor SMTP en producción
2. ✅ Configurar Supervisor para el queue worker en producción
3. ⚠️ Agregar adjunto PDF del acta al correo (opcional)
4. ⚠️ Crear notificaciones cuando todos firmen
5. ⚠️ Dashboard de estadísticas de firmas
6. ⚠️ Recordatorios automáticos a pendientes de firmar

## Soporte

Para dudas o problemas, revisa:
- Logs de Laravel: `storage/logs/laravel.log`
- Cola de trabajos: `php artisan queue:monitor`
- Documentación de Laravel Mail: https://laravel.com/docs/mail
- Documentación de Laravel Queues: https://laravel.com/docs/queues
