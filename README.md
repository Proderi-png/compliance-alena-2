<p align="center">
  <img src="public/img/Logo Alena - 1.svg" width="300" alt="Compliance Alena Logo">
</p>

<h1 align="center">Compliance Alena</h1>

<p align="center">
  <strong>Sistema Integral de Gestión de Debidas Diligencias y Actas de Reunión</strong>
</p>

<p align="center">
  <a href="#características-principales">Características</a> •
  <a href="#tecnologías">Tecnologías</a> •
  <a href="#requisitos-previos">Requisitos</a> •
  <a href="#instalación">Instalación</a> •
  <a href="#configuración">Configuración</a> •
  <a href="#módulos-del-sistema">Módulos</a> •
  <a href="#licencia">Licencia</a>
</p>

---

## 📋 Descripción

**Compliance Alena** es una plataforma empresarial robusta diseñada para la gestión integral de procesos de cumplimiento corporativo, especializada en:

- **Solicitudes de Debida Diligencia**: Sistema completo para gestionar estudios de seguridad, verificación de antecedentes, poligrafía, investigaciones y análisis de riesgo.
- **Actas de Reunión Digitales**: Generación, firma electrónica y distribución automatizada de actas corporativas con trazabilidad completa.

El sistema centraliza la comunicación entre clientes, operadores, proveedores y personal administrativo, proporcionando flujos de trabajo automatizados, reportes en tiempo real y auditoría completa de todas las operaciones.

---

## ✨ Características Principales

### 🔍 Gestión de Debidas Diligencias

- **Solicitudes Multi-Servicio**:
  - Estudios de Seguridad
  - Verificación de Antecedentes (Vetting)
  - Poligrafía
  - Visitas de Campo
  - Investigaciones Especializadas
  - Análisis de Riesgo
  - Debida Diligencia Intensificada

- **Flujo de Trabajo Completo**:
  - Creación y edición de solicitudes por clientes
  - Asignación automática/manual a operadores
  - Estados dinámicos del proceso
  - Carga de documentos y formatos
  - Notificaciones por correo electrónico
  - Generación automática de conceptos en PDF
  - Sistema de comentarios y observaciones

- **Gestión Administrativa**:
  - Módulo de facturación (Contador)
  - Módulo de contabilidad (Administrativo)
  - Control de pagos a proveedores
  - Reportes de rentabilidad

### 📝 Actas de Reunión

- **Creación y Gestión**:
  - Formulario intuitivo con todos los datos de la reunión
  - Vinculación de múltiples asistentes
  - Información detallada: objetivo, agenda, actividades, conclusiones
  - Estados automáticos: Sin firmar → Pendiente → Completado

- **Sistema de Firmas Electrónicas**:
  - Envío masivo de correos con enlaces de firma
  - Tokens encriptados con expiración de 30 días
  - Firma/rechazo con un solo clic
  - Registro de trazabilidad (IP, navegador, dispositivo, timestamp)
  - Detección de bots y protección anti-fraude
  - Reenvío selectivo a pendientes

- **Generación de PDFs**:
  - Plantilla corporativa profesional (DomPDF)
  - Logo de empresa incluido
  - Diseño responsive con colores corporativos (#003E72)
  - Visualización de todas las firmas con estado
  - Envío automático por correo al completarse

- **Auditoría Completa**:
  - Historial de todas las firmas
  - Metadatos de seguridad (IP, browser, device)
  - Fecha y hora exacta de cada acción
  - Eliminación en cascada de relaciones

### 📊 Estadísticas y Reportes

- **Dashboard Ejecutivo**:
  - Métricas en tiempo real por tipo de servicio
  - Gráficos interactivos (Livewire Charts)
  - Indicadores de rendimiento (KPIs)
  - Filtros por fecha, cliente, operador, estado

- **Reportes Especializados**:
  - Reporte general de operaciones
  - Reportes por operador individual
  - Reportes contables y administrativos
  - Exportación a Excel (Maatwebsite/Excel)
  - Gráficos de tendencias y comparativos

### 👥 Gestión de Usuarios y Permisos

- **Sistema de Roles** (Spatie Permission):
  - **Root**: Acceso total al sistema
  - **Management**: Gestión y supervisión
  - **Oficial de Cumplimiento**: Creación de solicitudes
  - **Operador**: Procesamiento de servicios
  - **Contador**: Facturación
  - **Administrativo**: Contabilidad
  - **Cliente**: Solo sus propias solicitudes

- **Permisos Granulares**:
  - Control de acceso por módulo
  - Permisos por acción (ver, crear, editar, eliminar)
  - Middleware personalizado para verificación

- **Multi-empresa**:
  - Clientes con múltiples empresas
  - Cambio dinámico de contexto empresarial
  - Proveedores externos vinculados

---

## 🛠️ Tecnologías

### Backend
- **Framework**: Laravel 11.9 (PHP 8.2+)
- **Autenticación**: Laravel Jetstream + Sanctum
- **Base de Datos**: MySQL/MariaDB con Eloquent ORM
- **Permisos**: Spatie Laravel Permission
- **PDF**: DomPDF 3.1
- **Excel**: Maatwebsite Excel 3.1
- **Colas**: Laravel Queue (Database Driver)
- **Logging**: Spatie Activity Log

### Frontend
- **UI Framework**: Livewire 3.0
- **Tablas Dinámicas**: Filament Tables 3.2
- **Formularios**: Filament Forms 3.2
- **Gráficos**: Livewire Charts
- **CSS**: Tailwind CSS
- **Build Tool**: Vite

### Almacenamiento
- **Local**: Storage de Laravel
- **Cloud**: AWS S3 (Flysystem)
- **Archivos**: Documentos, PDFs, imágenes

### Herramientas de Desarrollo
- **Testing**: MailPit (SMTP local)
- **Queue Worker**: PM2 (gestión de procesos)
- **Detección**: Browser Detect, Device Detector

---

## 📦 Requisitos Previos

Antes de instalar Compliance Alena, asegúrate de tener:

- **PHP**: >= 8.2
- **Composer**: >= 2.0
- **Node.js**: >= 18.x
- **NPM**: >= 9.x
- **MySQL**: >= 8.0 o **MariaDB**: >= 10.6
- **PM2**: Para gestión de queue workers (opcional pero recomendado)

### Extensiones PHP Requeridas
```bash
php-mbstring
php-xml
php-bcmath
php-gd
php-zip
php-curl
php-pdo
php-mysql
```

---

## 🚀 Instalación

### 1. Clonar el Repositorio

```bash
git clone https://github.com/Skgrendel/compliance-alena.git
cd compliance-alena
```

### 2. Instalar Dependencias

```bash
# Dependencias de PHP
composer install

# Dependencias de Node.js
npm install
```

### 3. Configurar Variables de Entorno

```bash
# Copiar el archivo de ejemplo (si no existe)
cp .env.example .env

# Generar clave de aplicación
php artisan key:generate
```

### 4. Configurar Base de Datos

Edita el archivo `.env` con tus credenciales:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=compliance_alena
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

### 5. Ejecutar Migraciones y Seeders

```bash
php artisan migrate --seed
```

Esto creará:
- Todas las tablas necesarias
- Roles y permisos del sistema
- Estados de actas de reunión
- Usuario administrador inicial

### 6. Crear Enlace Simbólico de Storage

```bash
php artisan storage:link
```

### 7. Compilar Assets

```bash
# Desarrollo
npm run dev

# Producción
npm run build
```

---

## ⚙️ Configuración

### Configuración de Correo Electrónico

El sistema envía correos para:
- Solicitudes de firma de actas
- Notificaciones de resultados de debida diligencia
- PDFs de actas firmadas
- Comentarios y observaciones

**Desarrollo (MailPit)**:
```env
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@compliance-alena.com"
MAIL_FROM_NAME="${APP_NAME}"
```

**Producción (SMTP real)**:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.tuservidor.com
MAIL_PORT=587
MAIL_USERNAME=tu_usuario
MAIL_PASSWORD=tu_contraseña
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@tuempresa.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### Configuración de Colas (Queue)

Las colas gestionan el envío asíncrono de correos y generación de PDFs.

**Configurar en `.env`**:
```env
QUEUE_CONNECTION=database
```

**Iniciar el worker con PM2** (recomendado para producción):
```bash
# Instalar PM2 globalmente
npm install -g pm2

# Iniciar el queue worker
pm2 start "php artisan queue:work --tries=5 --timeout=300" --name compliance-queue

# Ver logs
pm2 logs compliance-queue

# Reiniciar
pm2 restart compliance-queue

# Detener
pm2 stop compliance-queue
```

**Alternativamente** (desarrollo):
```bash
php artisan queue:work
```

### Configuración de Storage

**Local** (por defecto):
```env
FILESYSTEM_DISK=local
```

**AWS S3**:
```env
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=tu_access_key
AWS_SECRET_ACCESS_KEY=tu_secret_key
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=tu_bucket
AWS_USE_PATH_STYLE_ENDPOINT=false
```

---

## 📱 Módulos del Sistema

### 1. Dashboard

**Ruta**: `/dashboard`

Vista principal con métricas generales:
- Total de solicitudes activas
- Solicitudes por estado
- Indicadores por tipo de servicio
- Accesos rápidos

### 2. Debidas Diligencias

#### 2.1 Módulo Cliente

**Rutas**:
- `/operaciones/service-request` - Listado de solicitudes
- `/operaciones/service-request/create` - Nueva solicitud
- `/operaciones/service-request/{id}/edit` - Editar solicitud

**Funcionalidades**:
- Crear solicitudes de servicio
- Ver estado en tiempo real
- Recibir notificaciones de resultados
- Descargar PDFs de conceptos

#### 2.2 Módulo Operador

**Rutas**:
- `/operador/unattended` - Solicitudes sin asignar
- `/operador/assigned` - Solicitudes asignadas a mí
- `/operador/finished` - Solicitudes completadas

**Funcionalidades**:
- Tomar solicitudes pendientes
- Actualizar estados del proceso
- Cargar documentos de resultados
- Generar conceptos automáticos
- Enviar comentarios al cliente

#### 2.3 Módulo Contador

**Rutas**:
- `/accountant/unbilled` - Por facturar
- `/accountant/billed` - Facturadas

**Funcionalidades**:
- Marcar servicios como facturados
- Control de ingresos
- Reportes contables

#### 2.4 Módulo Administrativo

**Rutas**:
- `/administrative/unbilled` - Pendientes
- `/administrative/accounted` - Contabilizadas
- `/administrative/billed` - Facturadas

**Funcionalidades**:
- Registrar pagos a proveedores
- Control de gastos
- Conciliación contable

### 3. Actas de Reunión

**Rutas Principales**:
- `/metting-documents` - Listado (Livewire Table)
- `/metting-documents/create` - Crear acta
- `/metting-documents/{code}` - Ver detalle
- `/metting-documents/{code}/edit` - Editar

**Acciones Disponibles**:
- `/metting-documents/{code}/send-emails` - Enviar solicitudes de firma
- `/metting-documents/{code}/resend-pending` - Reenviar a pendientes
- `/metting-documents/{code}/send-pdf` - Enviar PDF firmado
- `/metting-documents/signature/process/{token}` - Procesar firma

**Flujo de Trabajo**:

1. **Creación**: Usuario crea acta con datos de reunión
2. **Asistentes**: Agrega participantes con email
3. **Envío**: Sistema envía correos con enlaces únicos
4. **Firma**: Asistentes firman/rechazan con un clic
5. **Actualización**: Estado cambia automáticamente
6. **PDF**: Al completar, se genera y envía PDF

### 4. Estadísticas

**Rutas**:
- `/operaciones/statistics/general` - Vista general
- `/operaciones/statistics/vetting` - Estudios de seguridad
- `/operaciones/statistics/polygraphy` - Poligrafía
- `/operaciones/statistics/investigations` - Investigaciones
- `/operaciones/statistics/duediligences` - Debidas diligencias

**Métricas Disponibles**:
- Total de servicios por tipo
- Porcentaje de estados
- Tiempo promedio de procesamiento
- Resultados favorables vs desfavorables
- Rentabilidad por servicio

### 5. Reportes

**Rutas**:
- `/operaciones/reports/general` - Reporte general
- `/operaciones/reports/generar` - Generador personalizado
- `/operaciones/reports/accountant` - Reporte contable
- `/operaciones/reports/administrative` - Reporte administrativo

**Formatos**:
- Vista en pantalla con tablas interactivas
- Exportación a Excel
- Filtros avanzados (fecha, cliente, operador, estado, tipo)

### 6. Administración

#### 6.1 Gestión de Usuarios

**Rutas**:
- `/admin/users` - Listado de usuarios del sistema
- `/admin/users/create` - Crear usuario
- `/admin/users/{id}/edit` - Editar usuario

**Capacidades**:
- Asignar roles y permisos
- Activar/desactivar cuentas
- Gestionar contraseñas

#### 6.2 Gestión de Clientes

**Rutas**:
- `/admin/clients` - Listado de empresas cliente
- `/admin/clients/create` - Registrar cliente
- `/admin/clients/{id}` - Detalle del cliente
- `/admin/clients/{id}/edit` - Editar cliente
- `/admin/clients/{id}/user/create` - Crear usuario de cliente

#### 6.3 Gestión de Proveedores

**Rutas**:
- `/admin/suppliers` - Listado de proveedores
- `/admin/suppliers/create` - Registrar proveedor
- `/admin/suppliers/{id}/edit` - Editar proveedor

---

## 🔒 Seguridad

### Características de Seguridad Implementadas

✅ **Autenticación y Autorización**:
- Laravel Sanctum para API tokens
- Jetstream para autenticación web
- Verificación de email obligatoria
- Middleware de permisos en todas las rutas

✅ **Firma Digital**:
- Tokens encriptados con clave de Laravel
- Expiración automática (30 días)
- Detección de bots (DeviceDetector)
- Registro de IP, navegador, dispositivo
- Prevención de replay attacks

✅ **Protección de Datos**:
- CSRF protection en formularios
- SQL injection prevention (Eloquent ORM)
- XSS protection (Blade templates)
- Mass assignment protection ($guarded)

✅ **Auditoría**:
- Activity Log (Spatie) para acciones críticas
- Registro completo de firmas digitales
- Timestamps en todas las tablas
- Soft deletes cuando aplica

### Recomendaciones de Seguridad

1. **Producción**:
   - Cambiar `APP_DEBUG=false`
   - Usar HTTPS siempre
   - Configurar firewall en servidor
   - Limitar intentos de login

2. **Base de Datos**:
   - Usuario con privilegios mínimos
   - Backups automáticos diarios
   - Encriptar datos sensibles

3. **Archivos**:
   - Storage fuera del document root
   - Validar uploads (tipo, tamaño)
   - Sanitizar nombres de archivo

---

## 📊 Base de Datos

### Tablas Principales

#### Sistema de Usuarios
- `users` - Usuarios del sistema
- `roles` - Roles definidos
- `permissions` - Permisos granulares
- `model_has_roles` - Asignación de roles
- `model_has_permissions` - Permisos directos
- `role_has_permissions` - Permisos por rol

#### Debidas Diligencias
- `service_requests` - Solicitudes de servicio
- `companies_models` - Empresas cliente
- `provider_models` - Proveedores externos
- `read_documents_models` - Seguimiento de notificaciones

#### Actas de Reunión
- `metting_documents` - Actas de reunión
- `assistants` - Asistentes/participantes
- `assistant_metting_document` - Tabla pivot con firmas
- `metting_document_statuses` - Estados posibles

#### Colas y Jobs
- `jobs` - Cola de trabajos pendientes
- `failed_jobs` - Trabajos fallidos

---

## 🔧 Comandos Artisan Útiles

```bash
# Limpiar caché
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Optimizar para producción
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Ver rutas disponibles
php artisan route:list

# Ver trabajos en cola
php artisan queue:monitor

# Procesar trabajos fallidos
php artisan queue:retry all

# Crear enlace storage
php artisan storage:link

# Ejecutar migraciones
php artisan migrate

# Rollback última migración
php artisan migrate:rollback

# Refrescar base de datos completa
php artisan migrate:fresh --seed
```

---

## 🧪 Testing

### MailPit (Testing de Correos)

MailPit captura todos los correos enviados sin enviarlos realmente.

**Instalación**:
```bash
# Windows (con Chocolatey)
choco install mailpit

# Linux/Mac
brew install mailpit
```

**Uso**:
```bash
# Iniciar MailPit
mailpit

# Acceder a la interfaz web
http://localhost:8025
```

### Testing de Funcionalidades

El proyecto incluye scripts de prueba en la raíz:

- `test-pdf-generation.php` - Prueba generación de PDFs
- `test-email-logo.php` - Verifica logos en correos
- `test-delete-cascade.php` - Prueba eliminación en cascada
- `test-approval-date.php` - Verifica campo de fecha de firma

**Ejecutar tests**:
```bash
php test-pdf-generation.php
```

### Eliminación automática de PDFs enviados

El sistema ahora elimina automáticamente los archivos PDF de las actas después de que
se envían correctamente a los asistentes (esto evita acumular archivos temporales en
`storage/app/pdfs`). El comportamiento se implementó en el job `app/Jobs/SendSignedMettingDocumentPDF.php`.

- Dónde sucede: `SendSignedMettingDocumentPDF::handle()` envía el correo y, si no ocurre
  ninguna excepción, intenta eliminar el fichero (soporta rutas dentro de `storage/app` y
  rutas absolutas).
- Seguridad: la eliminación está envuelta en un `try/catch` para no interrumpir el flujo
  si la eliminación falla. Los errores se registran en logs.

Si quieres conservar los PDFs en disco, puedes modificar el job y comentar la sección de
eliminación o cambiar la lógica para mover los PDFs a un bucket S3 en lugar de borrarlos.

### Controlar la eliminación automática con .env

Se añadió una variable de entorno para controlar el comportamiento de eliminación automática:

- `DELETE_PDFS_AFTER_SEND` (boolean)

Comportamiento:
- `true` (valor por defecto): el job `SendSignedMettingDocumentPDF` eliminará el archivo PDF local
  una vez que el correo se haya enviado correctamente.
- `false`: el job NO eliminará el PDF y el archivo permanecerá en el disco. Esto es útil para
  entornos de desarrollo o si prefieres archivar manualmente los PDFs.

Configura la variable en tu archivo `.env` o en `.env.example` (ya incluida en este repositorio):

```
DELETE_PDFS_AFTER_SEND=true
```

Si quieres implementar un flujo de archivado (por ejemplo: subir a S3 antes de borrar localmente),
puedes extender el job para subir el archivo vía `Storage::disk('s3')->putFileAs(...)` y luego
eliminar el original local.

### Archivado automático a S3 antes de borrado

Se añadió soporte para archivar automáticamente los PDFs a un almacenamiento en la nube
antes de borrar la copia local. Esto evita la pérdida de archivos si necesitas conservarlos
para auditoría.

Variables relacionadas (.env):

- `ARCHIVE_PDFS_TO_S3` (boolean): si `true`, el job `SendSignedMettingDocumentPDF` intentará
  subir el PDF al disco configurado en `ARCHIVE_PDFS_TO_S3_DISK` antes de eliminarlo.
- `ARCHIVE_PDFS_TO_S3_DISK` (string): nombre del disk de Laravel a usar (por defecto `s3`).

Comportamiento:

- Si `ARCHIVE_PDFS_TO_S3=true` y la subida a S3 es exitosa, el job borrará la copia local
  sólo si `DELETE_PDFS_AFTER_SEND=true`.
- Si la subida falla, el job NO borrará la copia local (para evitar pérdida de datos) y
  registrará un error en los logs.

Ejemplo en `.env`:

```
ARCHIVE_PDFS_TO_S3=true
ARCHIVE_PDFS_TO_S3_DISK=s3
DELETE_PDFS_AFTER_SEND=true
```

Nota: Para que S3 funcione asegúrate de configurar correctamente las variables `AWS_*`
en tu `.env` y que `FILESYSTEM_DISK` o `ARCHIVE_PDFS_TO_S3_DISK` apunten al disk configurado.

#### Verificar el archivado a S3

El proyecto incluye scripts de verificación para comprobar que el archivado funciona:

```bash
# 1. Configurar el bucket en MinIO (solo la primera vez)
php setup-minio-bucket.php

# 2. Verificar que el archivado funciona correctamente
php test-s3-archive-verification.php

# 3. Limpiar archivos de prueba de S3 (opcional)
php cleanup-s3-test-files.php
```

El script de verificación:
- Crea un PDF de prueba
- Ejecuta el job de envío y archivado
- Confirma que el archivo se subió a S3
- Verifica que el archivo local fue eliminado
- Muestra un resumen detallado del proceso


---

## 📈 Optimización y Rendimiento

### Caché

Laravel cachea automáticamente:
- Configuración (`config:cache`)
- Rutas (`route:cache`)
- Vistas compiladas
- Queries repetitivos

### Colas (Queue)

Operaciones asíncronas con colas:
- Envío de correos masivos
- Generación de PDFs pesados
- Procesamiento de imports

### Lazy Loading vs Eager Loading

El sistema usa `with()` para evitar problema N+1:

```php
// ✅ Bueno - Eager loading
$actas = MettingDocument::with(['assistants', 'company', 'status'])->get();

// ❌ Malo - Lazy loading (N+1 queries)
$actas = MettingDocument::all();
foreach ($actas as $acta) {
    $acta->assistants; // Query adicional por cada acta
}
```

---

## 🐛 Troubleshooting

### Problema: Queue worker no procesa trabajos

**Solución**:
```bash
# Verificar que el worker esté corriendo
pm2 list

# Reiniciar el worker
pm2 restart compliance-queue

# Ver logs de errores
pm2 logs compliance-queue --lines 100
```

### Problema: Correos no se envían

**Verificar**:
1. Queue worker está activo
2. Configuración de mail en `.env` correcta
3. MailPit está corriendo (desarrollo)
4. Revisar tabla `failed_jobs`

**Debug**:
```bash
# Ver trabajos fallidos
php artisan queue:failed

# Reintentar trabajo específico
php artisan queue:retry {job_id}

# Reintentar todos
php artisan queue:retry all
```

### Problema: Error de permisos en storage

**Solución** (Linux/Mac):
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

**Solución** (Windows):
- Ejecutar PowerShell como Administrador
- Dar permisos completos a las carpetas `storage` y `bootstrap/cache`

### Problema: PDFs no se generan correctamente

**Verificar**:
1. Extensión `php-gd` instalada
2. Memoria PHP suficiente (mínimo 256M)
3. Rutas de imágenes correctas (usar `public_path()`)

**Configurar en `php.ini`**:
```ini
memory_limit = 256M
max_execution_time = 300
```

### Problema: "Class not found" después de instalar

**Solución**:
```bash
composer dump-autoload
php artisan clear-compiled
php artisan cache:clear
```

---

## 📚 Documentación Adicional

### Archivos de Documentación del Proyecto

- `CAMBIOS_POWER_AUTOMATE.md` - Historial de cambios del sistema antiguo
- `CONFIGURACION_HERD.md` - Configuración con Laravel Herd
- `SISTEMA_CORREOS_FIRMAS.md` - Detalles del sistema de firmas electrónicas
- `TROUBLESHOOTING_CORREOS.md` - Solución de problemas de correo

### Recursos Externos

- [Documentación Laravel 11](https://laravel.com/docs/11.x)
- [Livewire 3 Docs](https://livewire.laravel.com/docs)
- [Filament Tables](https://filamentphp.com/docs/3.x/tables)
- [Spatie Permission](https://spatie.be/docs/laravel-permission)
- [DomPDF](https://github.com/barryvdh/laravel-dompdf)

---

## 🤝 Contribución

Este proyecto es privado y propiedad de **PRODERI / Compliance Alena**.

Para reportar bugs o sugerir mejoras, contacta al equipo de desarrollo.

---

## 📄 Licencia

Este software es propiedad privada de **Compliance Alena** y **PRODERI**.

Todos los derechos reservados © 2025.

El uso, copia, modificación o distribución no autorizada de este software está estrictamente prohibido.

---

## 👨‍💻 Equipo de Desarrollo

**Desarrollado por**: Equipo Compliance Alena  
**Empresa**: PRODERI  
**Año**: 2025

---

## 📞 Soporte

Para soporte técnico o consultas:

- **Email**: soporte@compliance-alena.com
- **Sistema de Tickets**: [Portal interno]

---

<p align="center">
  <strong>Compliance Alena</strong> - Sistema Integral de Gestión de Cumplimiento Corporativo
</p>

