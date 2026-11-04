<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\CounterpartyTypesController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\MettingDocument\MettingDocumentController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\User\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\StatisticsController;

/*
|--------------------------------------------------------------------------
| RUTA PRINCIPAL
|--------------------------------------------------------------------------
| Redirige la raíz del sitio al dashboard del usuario autenticado
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
| Panel principal del sistema para usuarios autenticados
|--------------------------------------------------------------------------
*/
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| MÓDULO: PERFIL DE USUARIO
|--------------------------------------------------------------------------
| Gestión del perfil personal del usuario autenticado
| - Ver datos del perfil
| - Actualizar información personal
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| MÓDULO: SOLICITUDES DE SERVICIOS (Debidas Diligencias)
|--------------------------------------------------------------------------
| Gestión de solicitudes de servicios para clientes y oficiales de cumplimiento
| Permisos: service.requests, Oficial de Cumplimiento
|
| Funcionalidades:
| - Listar solicitudes
| - Crear nueva solicitud
| - Editar solicitud existente
| - Importar solicitudes masivas
| - Ver documentos de resultados
| - Cambiar empresa (para oficiales de cumplimiento)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'check.permissions:service.requests,Oficial de Cumplimiento,audit.request'])->group(function () {
    Route::get('/operaciones/service-request', [ServiceRequestController::class, 'index'])->name('ope.service-request.index');
    Route::get('/operaciones/service-request/import', [ServiceRequestController::class, 'import'])->name('ope.service-request.import');
    Route::get('/operaciones/service-request/create',  [ServiceRequestController::class, 'create'])->name('ope.service-request.create');
    Route::get('/operaciones/service-request/{id}/edit',  [ServiceRequestController::class, 'edit'])->name('ope.service-request.edit');
    Route::get('/operaciones/service-request/open-result/{resultDocument}', function ($resultDocument) {
        return redirect()->away($resultDocument);
    })->name('ope.service-request.open-result');
});

// Ruta específica para Oficiales de Cumplimiento: Cambiar empresa activa
Route::middleware(['auth', 'check.permissions:Oficial de Cumplimiento'])->group(function () {
    Route::get('/operaciones/set-company/{company_id}', [ServiceRequestController::class, 'setCompany'])->name('ope.service-request.set-company');
});

/*
|--------------------------------------------------------------------------
| MÓDULO: OPERADOR
|--------------------------------------------------------------------------
| Panel de trabajo para operadores que procesan las solicitudes
| Permiso: operador.service
|
| Funcionalidades:
| - Ver solicitudes sin asignar (pendientes de tomar)
| - Ver mis solicitudes asignadas (en proceso)
| - Ver solicitudes finalizadas
|--------------------------------------------------------------------------
*/
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'can:operador.service'
])->group(function () {
    Route::get('/operador/unattended', [ServiceRequestController::class, 'operador_unattended'])->name('operador.unattended');
    Route::get('/operador/assigned', [ServiceRequestController::class, 'operador_assigned'])->name('operador.assigned');
    Route::get('/operador/finished', [ServiceRequestController::class, 'operador_finished'])->name('operador.finished');
});

/*
|--------------------------------------------------------------------------
| MÓDULO: CONTADOR
|--------------------------------------------------------------------------
| Panel para el área de contabilidad
| Permiso: contador
|
| Funcionalidades:
| - Ver solicitudes por facturar
| - Ver solicitudes facturadas
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'can:contador'])->group(function () {
    Route::get('/accountant/unbilled', [ServiceRequestController::class, 'accountant_unbilled'])->name('accountant.unbilled');
    Route::get('/accountant/billed', [ServiceRequestController::class, 'accountant_billed'])->name('accountant.billed');
});

/*
|--------------------------------------------------------------------------
| MÓDULO: ADMINISTRATIVO
|--------------------------------------------------------------------------
| Panel para el área administrativa (pagos a proveedores)
| Permiso: administrativo
|
| Funcionalidades:
| - Ver solicitudes por facturar a proveedores
| - Ver solicitudes contabilizadas
| - Ver solicitudes pagadas
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'can:administrativo'])->group(function () {
    Route::get('/administrative/unbilled', [ServiceRequestController::class, 'administrative_unbilled'])->name('administrative.unbilled');
    Route::get('/administrative/accounted', [ServiceRequestController::class, 'administrative_accounted'])->name('administrative.accounted');
    Route::get('/administrative/billed', [ServiceRequestController::class, 'administrative_billed'])->name('administrative.billed');
});

/*
|--------------------------------------------------------------------------
| RUTAS PÚBLICAS: NOTIFICACIONES Y DOCUMENTOS
|--------------------------------------------------------------------------
| Rutas para acceder a documentos y notificaciones mediante enlaces
| codificados en base64 (enviados por correo o notificaciones)
|
| Funcionalidades:
| - Ver documentos de polígrafos y visitas
| - Ver conceptos de documentos
| - Enviar comentarios sobre solicitudes
| - Ver formatos y documentos de proveedores
|--------------------------------------------------------------------------
*/
Route::get('/operaciones/service-request/documents/{base64}', [ServiceRequestController::class, 'readDocuments'])->name('ope.service-request.read-documents');
Route::get('/operaciones/service-request/documents/concepts/{base64}', [ServiceRequestController::class, 'readDocumentsConcepts'])->name('ope.service-request.read-documents-concepts');
Route::get('/operaciones/service-request/download-concept/{base64}', [ServiceRequestController::class, 'downloadConceptPdf'])->name('ope.service-request.download-concept');
Route::get('/operations/service-request/send-comments/{base64}', [ServiceRequestController::class, 'sendComments'])->name('ope.service-request.send-comments');
Route::get('/documents/formats/{base64}', [ServiceRequestController::class, 'getformats'])->name('ope.documents.formats');
Route::get('/documents/supplers/{base64}', [ServiceRequestController::class, 'getformats'])->name('ope.documents.supplier');

/*
|--------------------------------------------------------------------------
| MÓDULO: AYUDA (Instructivo para clientes)
|--------------------------------------------------------------------------
| Video para usar la plataforma en Debidas Diligencias.
| Mismos permisos que el módulo de solicitudes de servicio.
|
| Funcionalidades:
| - Página con el reproductor del video
| - Archivo servido solo con sesión iniciada
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'check.permissions:service.requests,audit.request,Oficial de Cumplimiento,admin'])->group(function () {
    Route::get('/ayuda/instructivo', [HelpController::class, 'index'])->name('help.guide.index');
    Route::get('/ayuda/instructivo/video', [HelpController::class, 'video'])->name('help.guide.video');
});

/*
|--------------------------------------------------------------------------
| MÓDULO: ESTADÍSTICAS
|--------------------------------------------------------------------------
| Gráficos y reportes estadísticos según el rol del usuario
| Permiso base: service.statistics
|
| Vistas disponibles:
| - General: KPIs generales del sistema (root, management)
| - Por tipo de servicio: Vetting, Visitas, Poligrafía, Estudios, etc. (operadores)
| - Debidas Diligencias: Gráficos filtrados por rol (todos los roles autenticados)
| - Admin: Estadísticas administrativas
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'can:service.statistics'])->group(function () {
    Route::middleware(['check.permissions:root,management'])->get('/operaciones/statistics/general', [StatisticsController::class, 'general'])->name('ope.statistics.general');
    Route::middleware(['can:operador.service'])->get('/operaciones/statistics/vetting', [StatisticsController::class, 'vetting'])->name('ope.statistics.vetting');
    Route::middleware(['can:operador.service'])->get('/operaciones/statistics/visit', [StatisticsController::class, 'visit'])->name('ope.statistics.visit');
    Route::middleware(['can:operador.service'])->get('/operaciones/statistics/polygraphy', [StatisticsController::class, 'polygraphy'])->name('ope.statistics.polygraphy');
    Route::middleware(['can:operador.service'])->get('/operaciones/statistics/study', [StatisticsController::class, 'study'])->name('ope.statistics.study');
    Route::middleware(['can:operador.service'])->get('/operaciones/statistics/analisis', [StatisticsController::class, 'analisis'])->name('ope.statistics.analisis');
    Route::middleware(['can:operador.service'])->get('/operaciones/statistics/investigations', [StatisticsController::class, 'investigations'])->name('ope.statistics.investigations');
    Route::middleware(['auth'])->get('/operaciones/statistics/duediligences', [StatisticsController::class, 'duediligences'])->name('ope.statistics.duediligences');
    Route::middleware(['can:admin'])->get('/operaciones/statistics/admin', [StatisticsController::class, 'administrativo'])->name('ope.statistics.admin');
});

/*
|--------------------------------------------------------------------------
| MÓDULO: INFORMES Y REPORTES
|--------------------------------------------------------------------------
| Generación de informes y reportes en diferentes formatos (PDF, Excel)
|
| Tipos de informes:
| - General: Informes generales del sistema (root, management)
| - Generar: Generador de informes personalizado (varios roles)
| - Contador: Informes de facturación
| - Administrativo: Informes de pagos a proveedores
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::middleware(['check.permissions:root,management'])->get('/operaciones/reports/general', [ReportsController::class, 'general'])->name('ope.reports.general');
    Route::middleware(['check.permissions:operador.service,Oficial de Cumplimiento,admin,service.report'])->get('/operaciones/reports/generar', [ReportsController::class, 'generar'])->name('ope.reports.generar');
    Route::middleware(['can:contador'])->get('/operaciones/reports/accountant', [ReportsController::class, 'accountant'])->name('ope.reports.accountant');
    Route::middleware(['can:administrativo'])->get('/operaciones/reports/administrative', [ReportsController::class, 'administrative'])->name('ope.reports.administrative');
});

/*
|--------------------------------------------------------------------------
| MÓDULO: ADMINISTRADOR (Legacy)
|--------------------------------------------------------------------------
| Rutas antiguas de administración de usuarios
| Permiso: admin
| NOTA: Estas rutas están en proceso de migración al módulo admin/
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::get('/administrator/users', [AdminController::class, 'administrator_users'])->name('administrator.users.index');
    Route::get('/administrator/user/create', [AdminController::class, 'administrator_users_create'])->name('administrator.users.create');
    Route::get('/administrator/user/{user_id}/edit', [AdminController::class, 'administrator_users_edit'])->name('administrator.users.edit');
});

/*
|--------------------------------------------------------------------------
| MÓDULO: ADMINISTRACIÓN (Nuevo Sistema)
|--------------------------------------------------------------------------
| Panel de administración completo del sistema
| Prefijo: /admin
|
| Sub-módulos:
| 1. USUARIOS: Gestión completa de usuarios del sistema
| 2. CLIENTES: Gestión de empresas clientes y sus usuarios
| 3. ROLES Y PERMISOS: Asignación de permisos a roles
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])
    ->prefix('admin')
    ->group(function () {

        /*
        |----------------------------------------------------------------------
        | SUB-MÓDULO: USUARIOS
        |----------------------------------------------------------------------
        | Gestión de usuarios del sistema (operadores, admins, etc.)
        | Permisos: root.user.*
        |----------------------------------------------------------------------
        */
        Route::middleware(['can:root.user.index'])->get('/users', [AdminController::class, 'index'])->name('admin.users.index');
        Route::middleware(['can:root.user.create'])->get('/users/create', [AdminController::class, 'user_create'])->name('admin.users.create');
        Route::middleware(['can:root.user.edit'])->get('/users/{id}/edit', [AdminController::class, 'user_edit'])->name('admin.users.edit');

        /*
        |----------------------------------------------------------------------
        | SUB-MÓDULO: CLIENTES
        |----------------------------------------------------------------------
        | Gestión de empresas clientes y usuarios asociados a cada cliente
        | Permisos: operador.client.*, operador.provider.*
        |
        | Funcionalidades:
        | - Listar todos los clientes
        | - Crear nuevo cliente
        | - Ver usuarios de un cliente específico
        | - Editar datos del cliente
        | - Crear usuario para un cliente
        | - Editar usuario de un cliente
        |----------------------------------------------------------------------
        */
        Route::middleware(['can:operador.client.index'])->get('/clients', [AdminController::class, 'clients'])->name('admin.clients.index');
        Route::middleware(['can:operador.client.create'])->get('/clients/create', [AdminController::class, 'client_create'])->name('admin.clients.create');
        Route::middleware(['can:operador.client.index'])->get('/clients/{id}', [AdminController::class, 'client'])->name('admin.clients.show');
        Route::middleware(['can:operador.provider.edit'])->get('/clients/{id}/edit', [AdminController::class, 'client_edit'])->name('admin.clients.edit');
        Route::middleware(['can:operador.client.create'])->get('/clients/{id}/user/create', [AdminController::class, 'client_user_create'])->name('admin.clients.user.create');
        Route::middleware(['can:operador.provider.edit'])->get('/clients/{id}/user/{user_id}/edit', [AdminController::class, 'client_user_edit'])->name('admin.clients.user.edit');

        /*
        |----------------------------------------------------------------------
        | SUB-MÓDULO: ROLES Y PERMISOS
        |----------------------------------------------------------------------
        | Gestión de roles y asignación de permisos
        | Permiso: root (solo super administrador)
        |
        | Funcionalidades:
        | - Ver todos los roles del sistema
        | - Asignar/quitar permisos a roles existentes
        | - Sistema de búsqueda y filtrado por categoría
        |----------------------------------------------------------------------
        */
        Route::middleware(['can:root'])->get('/roles/permissions', [AdminController::class, 'role_permissions'])->name('admin.roles.permissions');

        /*
        |----------------------------------------------------------------------
        | SUB-MÓDULO: TIPOS DE CONTRAPARTE
        |----------------------------------------------------------------------
        | Catálogo configurable de tipos de contraparte y sus requisitos de
        | documentos (por tipo de persona), usado en solicitudes de servicio
        | y en la asignación de contrapartes a usuarios de clientes.
        | Permisos: root.counterparty_types.*
        |----------------------------------------------------------------------
        */
        Route::middleware(['can:root.counterparty_types.index'])->get('/counterparty-types', [CounterpartyTypesController::class, 'index'])->name('admin.counterparty-types.index');
        Route::middleware(['can:root.counterparty_types.create'])->get('/counterparty-types/create', [CounterpartyTypesController::class, 'create'])->name('admin.counterparty-types.create');
        Route::middleware(['can:root.counterparty_types.edit'])->get('/counterparty-types/{id}/edit', [CounterpartyTypesController::class, 'edit'])->name('admin.counterparty-types.edit');
    });

/*
|--------------------------------------------------------------------------
| MÓDULO: OFICIAL DE CUMPLIMIENTO
|--------------------------------------------------------------------------
| Panel exclusivo para Oficiales de Cumplimiento
| Permiso: Oficial de Cumplimiento
| Prefijo: /oficial
|
| Funcionalidades:
| - Ver solo los clientes asignados al oficial
| - Ver usuarios de clientes asignados
| - Crear usuarios para sus clientes asignados
| - Validación de seguridad: Solo puede acceder a sus clientes
| - Segmentaciones de contrapartes de los clientes asignados al oficial de cumplimiento
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'can:Oficial de Cumplimiento'])
    ->prefix('oficial')
    ->group(function () {
        // Listado de clientes asignados al oficial autenticado
        Route::get('/clients', [AdminController::class, 'oficial_clients'])->name('oficial.clients.index');
        // Ver usuarios de un cliente específico (con validación de asignación)
        Route::get('/clients/{id}', [AdminController::class, 'oficial_client_show'])->name('oficial.clients.show');
        // Crear usuario para un cliente asignado (con validación de asignación)
        Route::get('/clients/{id}/user/create', [AdminController::class, 'oficial_client_user_create'])->name('oficial.clients.user.create');
        // Segmentaciones de contrapartes de los clientes asignados al oficial de cumplimiento
        Route::get('/clients/segmentations', [AdminController::class, 'oficial_segmentations'])->name('oficial.clients.segmentations');
    });

/*
|--------------------------------------------------------------------------
| MÓDULO: ACTAS DE REUNIONES
|--------------------------------------------------------------------------
| Sistema de gestión de actas de reunión con firma digital
| Prefijo: /metting-documents
|
| Flujo del sistema:
| 1. Crear acta de reunión con lista de asistentes
| 2. Enviar correos con enlaces de firma digital
| 3. Asistentes firman mediante enlace único (token)
| 4. Reenviar recordatorios solo a pendientes
| 5. Generar y enviar PDF firmado completo
|
| NOTA: Sistema independiente sin Power Automate
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // Listar todas las actas de reunión
    Route::get('/metting-documents', [MettingDocumentController::class, 'index'])->name('metting-documents.index');
    // Crear nueva acta de reunión
    Route::get('/metting-documents/create', [MettingDocumentController::class, 'create'])->name('metting-documents.create');
    // Enviar correos de firma a los asistentes (acción manual)
    Route::get('/metting-documents/{code}/send-emails', [MettingDocumentController::class, 'sendSignatureEmails'])->name('metting-documents.send-emails');
    // Reenviar recordatorio SOLO a asistentes pendientes de firma
    Route::get('/metting-documents/{code}/resend-pending', [MettingDocumentController::class, 'resendPendingSignatures'])->name('metting-documents.resend-pending');
    // Enviar PDF del acta firmada a todos los participantes
    Route::get('/metting-documents/{code}/send-pdf', [MettingDocumentController::class, 'sendSignedActaPDF'])->name('metting-documents.send-pdf');
    // Descargar el PDF del acta (disponible aunque falten firmas, se marca como borrador)
    Route::get('/metting-documents/{code}/download-pdf', [MettingDocumentController::class, 'downloadActaPDF'])->name('metting-documents.download-pdf');
    // Eliminar acta de reunión
    Route::delete('/metting-documents/{code}', [MettingDocumentController::class, 'destroy'])->name('metting-documents.destroy');
    // Ver detalle de acta de reunión
    Route::get('/metting-documents/{code}', [MettingDocumentController::class, 'show'])->name('metting-documents.show');
    // Ruta de prueba para firmas (testing)
    Route::get('/metting-documents/test/{code}', [MettingDocumentController::class, 'testfirmas'])->name('metting-documents.test');
    // Editar acta de reunión existente
    Route::get('/metting-documents/{code}/edit', [MettingDocumentController::class, 'edit'])->name('metting-documents.edit');
});

/*
|--------------------------------------------------------------------------
| RUTA PÚBLICA: FIRMA DIGITAL DE ACTAS
|--------------------------------------------------------------------------
| Procesar firma desde el enlace del correo electrónico
| Token único por asistente para seguridad
| NO requiere autenticación (acceso mediante token)
|--------------------------------------------------------------------------
*/
Route::get('/metting-documents/signature/process/{token}', [MettingDocumentController::class, 'processSignatureFromEmail'])->name('metting-documents.signature.process');
