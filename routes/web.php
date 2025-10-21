<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\MettingDocument\MettingDocumentController;
use App\Http\Controllers\proderiController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\User\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\StatisticsController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('module.dashboard.index');
    })->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| Rutas módulo profile/
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class,'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});


Route::get('/prueba', [proderiController::class, 'prueba']);

/*
|--------------------------------------------------------------------------
| Rutas módulo operaciones/service-request/
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'check.permissions:service.requests,Oficial de Cumplimiento'])->group(function () {
    Route::get('/operaciones/service-request', [ServiceRequestController::class, 'index'])->name('ope.service-request.index');
    Route::get('/operaciones/service-request/import', [ServiceRequestController::class, 'import'])->name('ope.service-request.import');
    // Route::post('/operaciones/service-request/import', [ServiceRequestController::class, 'import_store'])->name('ope.service-request.store');
    Route::get('/operaciones/service-request/create',  [ServiceRequestController::class, 'create'])->name('ope.service-request.create');
    Route::get('/operaciones/service-request/{id}/edit',  [ServiceRequestController::class, 'edit'])->name('ope.service-request.edit');
    // Route::get('/operaciones/service-request/create', ServiceRequestLivewire::class)->name('ope.service-request.create');
    Route::get('/operaciones/service-request/open-result/{resultDocument}', function ($resultDocument) {
        return redirect()->away($resultDocument);
    })->name('ope.service-request.open-result');
});

Route::middleware(['auth','check.permissions:Oficial de Cumplimiento'])->group(function () {
    Route::get('/operaciones/set-company/{company_id}', [ServiceRequestController::class, 'setCompany'])->name('ope.service-request.set-company');
});

/*
|--------------------------------------------------------------------------
| Rutas módulo Operador
|--------------------------------------------------------------------------
 */

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'can:operador.service'
    ])->group(function () {
        Route::get('/operador/unattended',[ServiceRequestController::class,'operador_unattended'])->name('operador.unattended');
        Route::get('/operador/assigned',[ServiceRequestController::class,'operador_assigned'])->name('operador.assigned');
        Route::get('/operador/finished',[ServiceRequestController::class,'operador_finished'])->name('operador.finished');
    });

/*
|-------------------------------------------------------------------------
| Ruta modulo del contador
|-------------------------------------------------------------------------
*/
Route::middleware(['auth', 'can:contador'])->group(function () {
    Route::get('/accountant/unbilled', [ServiceRequestController::class, 'accountant_unbilled'])->name('accountant.unbilled');
    Route::get('/accountant/billed', [ServiceRequestController::class, 'accountant_billed'])->name('accountant.billed');
});

/*
|-------------------------------------------------------------------------
| Ruta modulo del administrativo
|-------------------------------------------------------------------------
*/
Route::middleware(['auth', 'can:administrativo'])->group(function () {
    Route::get('/administrative/unbilled', [ServiceRequestController::class, 'administrative_unbilled'])->name('administrative.unbilled');
    Route::get('/administrative/accounted', [ServiceRequestController::class, 'administrative_accounted'])->name('administrative.accounted');
    Route::get('/administrative/billed', [ServiceRequestController::class, 'administrative_billed'])->name('administrative.billed');
});

/*
|--------------------------------------------------------------------------
| Ruta para notificaciones y comentarios de pligrafistas y visitas
|--------------------------------------------------------------------------
 */
Route::get('/operaciones/service-request/documents/{base64}', [ServiceRequestController::class, 'readDocuments'])->name('ope.service-request.read-documents');
Route::get('/operaciones/service-request/documents/concepts/{base64}', [ServiceRequestController::class, 'readDocumentsConcepts'])->name('ope.service-request.read-documents-concepts');
Route::get('/operations/service-request/send-comments/{base64}', [ServiceRequestController::class, 'sendComments'])->name('ope.service-request.send-comments');


/*
|-------------------------------------------------------------------------
| Ruta para mostrar documentos
|--------------------------------------------------------------------------
*/
Route::get('/documents/formats/{base64}', [ServiceRequestController::class, 'getformats'])->name('ope.documents.formats');
Route::get('/documents/supplers/{base64}', [ServiceRequestController::class, 'getformats'])->name('ope.documents.supplier');

/*
|--------------------------------------------------------------------------
| Ruta de estadisticas
|--------------------------------------------------------------------------
 */

Route::middleware(['auth','can:service.statistics'])->group(function () {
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
|-------------------------------------------------------------------------
| Ruta de informes
|-------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::middleware(['check.permissions:root,management'])->get('/operaciones/reports/general', [ReportsController::class, 'general'])->name('ope.reports.general');
    Route::middleware(['check.permissions:operador.service,Oficial de Cumplimiento,admin,service.report'])->get('/operaciones/reports/generar', [ReportsController::class, 'generar'])->name('ope.reports.generar');
    Route::middleware(['can:contador'])->get('/operaciones/reports/accountant', [ReportsController::class, 'accountant'])->name('ope.reports.accountant');
    Route::middleware(['can:administrativo'])->get('/operaciones/reports/administrative', [ReportsController::class, 'administrative'])->name('ope.reports.administrative');
});

/*
|-------------------------------------------------------------------------
| Ruta amdinistrativo
|-------------------------------------------------------------------------
*/
Route::middleware(['auth', 'can:admin'])->group(function(){
    Route::get('/administrator/users',[AdminController::class,'administrator_users'])->name('administrator.users.index');
    Route::get('/administrator/user/create',[AdminController::class,'administrator_users_create'])->name('administrator.users.create');
    Route::get('/administrator/user/{user_id}/edit',[AdminController::class,'administrator_users_edit'])->name('administrator.users.edit');
});

/**
 * -----------------------------------------------------------------------
 * RUTAS modulo admin/operaciones
 * -----------------------------------------------------------------------
 */

Route::middleware(['auth'])
->prefix('admin')
->group(function () {

    Route::middleware(['can:root.user.index'])->get('/users',[AdminController::class,'index'])->name('admin.users.index');
    Route::middleware(['can:root.user.create'])->get('/users/create',[AdminController::class,'user_create'])->name('admin.users.create');
    Route::middleware(['can:root.user.edit'])->get('/users/{id}/edit',[AdminController::class,'user_edit'])->name('admin.users.edit');

    Route::middleware(['can:operador.client.index'])->get('/clients',[AdminController::class,'clients'])->name('admin.clients.index');
    Route::middleware(['can:operador.client.create'])->get('/clients/create',[AdminController::class,'client_create'])->name('admin.clients.create');
    Route::middleware(['can:operador.client.index'])->get('/clients/{id}',[AdminController::class,'client'])->name('admin.clients.show');
    Route::middleware(['can:operador.provider.edit'])->get('/clients/{id}/edit',[AdminController::class,'client_edit'])->name('admin.clients.edit');
    Route::middleware(['can:operador.client.create'])->get('/clients/{id}/user/create',[AdminController::class,'client_user_create'])->name('admin.clients.user.create');
    Route::middleware(['can:operador.provider.edit'])->get('/clients/{id}/user/{user_id}/edit',[AdminController::class,'client_user_edit'])->name('admin.clients.user.edit');

    Route::middleware(['can:operador.provider.index'])->get('/suppliers',[AdminController::class,'suppliers'])->name('admin.suppliers.index');
    Route::middleware(['can:operador.provider.create'])->get('/suppliers/create',[AdminController::class,'supplier_create'])->name('admin.suppliers.create');
    Route::middleware(['can:operador.provider.edit'])->get('/suppliers/{id}/edit',[AdminController::class,'supplier_edit'])->name('admin.suppliers.edit');

    // Gestión de Roles y Permisos
    Route::middleware(['can:root'])->get('/roles/permissions',[AdminController::class,'role_permissions'])->name('admin.roles.permissions');
});

/**
 * -----------------------------------------------------------------------
 * RUTAS modulo oficial de cumplimiento
 * -----------------------------------------------------------------------
 */
Route::middleware(['auth', 'can:Oficial de Cumplimiento'])
->prefix('oficial')
->group(function () {
    // Listado de clientes asignados
    Route::get('/clients', [AdminController::class, 'oficial_clients'])->name('oficial.clients.index');
    // Ver usuarios de un cliente específico
    Route::get('/clients/{id}', [AdminController::class, 'oficial_client_show'])->name('oficial.clients.show');
    // Crear usuario para un cliente asignado
    Route::get('/clients/{id}/user/create', [AdminController::class, 'oficial_client_user_create'])->name('oficial.clients.user.create');
});


/*
|--------------------------------------------------------------------------
| Rutas módulo metting-documents/
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/metting-documents', [MettingDocumentController::class, 'index'])->name('metting-documents.index');
    Route::get('/metting-documents/create', [MettingDocumentController::class,'create'])->name('metting-documents.create');
    // Enviar correos de firma a los asistentes (manual)
    Route::get('/metting-documents/{code}/send-emails', [MettingDocumentController::class, 'sendSignatureEmails'])->name('metting-documents.send-emails');
    // Reenviar recordatorio SOLO a asistentes pendientes de firma
    Route::get('/metting-documents/{code}/resend-pending', [MettingDocumentController::class, 'resendPendingSignatures'])->name('metting-documents.resend-pending');
    // Enviar PDF del acta firmada a todos los participantes
    Route::get('/metting-documents/{code}/send-pdf', [MettingDocumentController::class, 'sendSignedActaPDF'])->name('metting-documents.send-pdf');
    // Eliminar acta de reunión
    Route::delete('/metting-documents/{code}', [MettingDocumentController::class, 'destroy'])->name('metting-documents.destroy');
});
// Procesar firma desde el enlace del correo (nuevo sistema sin Power Automate)
Route::get('/metting-documents/signature/process/{token}', [MettingDocumentController::class, 'processSignatureFromEmail'])->name('metting-documents.signature.process');

// ============================================================
// RUTAS ANTIGUAS DE POWER AUTOMATE (COMENTADAS)
// ============================================================
// Procesar firma antigua (sistema con Power Automate)
// Route::get('/metting-documents/signature/{dataBase64}', [MettingDocumentController::class, 'processSignature'])->name('metting-documents.signature');
// Route::get('/metting-documents/resend/{code}', [MettingDocumentController::class, 'resendPA'])->name('metting-documents.resend');

Route::get('/open-metting-documents/{code}', function ($code) {
    return redirect()->away("https://teslaconsultingg.sharepoint.com/sites/consultores1/Lists/Actas_De_Reuniones/AllItems.aspx?FilterField1=IDDB&FilterValue1=$code&FilterType1=Text&viewid=942b1988%2D1a44%2D4aa9%2D8374%2D354225ad9ede");
})->name('metting-documents.open');

Route::get('/metting-documents/{code}', [MettingDocumentController::class, 'show'])->name('metting-documents.show');
Route::get('/metting-documents/test/{code}', [MettingDocumentController::class, 'testfirmas'])->name('metting-documents.test');
Route::get('/metting-documents/{code}/edit', [MettingDocumentController::class, 'edit'])->name('metting-documents.edit');

