<?php

use App\Http\Controllers\Support\SupportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| MÓDULO: SOPORTE (tickets)
|--------------------------------------------------------------------------
| Módulo autónomo.
| - Cliente: cualquier usuario autenticado; solo ve lo suyo (se valida en TicketPolicy).
| - Equipo: permisos support.agent / support.manage / support.reports / support.settings.
|
| Los enlaces de los correos (TicketNotificationService) usan estas rutas:
|   cliente  /soporte/{id}              -> support.client.show
|   equipo   /soporte/admin/ticket/{id} -> support.admin.show
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])
    ->prefix('soporte')
    ->group(function () {
        // Cliente
        Route::get('/', [SupportController::class, 'index'])->name('support.client.index');
        Route::get('/nuevo', [SupportController::class, 'create'])->name('support.client.create');

        // Equipo. Va ANTES de /{ticket} para que "admin" no se interprete como un id.
        Route::middleware('check.permissions:support.agent,support.manage')
            ->prefix('admin')
            ->group(function () {
                Route::get('/', [SupportController::class, 'dashboard'])->name('support.admin.dashboard');
                Route::get('/sin-asignar', [SupportController::class, 'unassigned'])->name('support.admin.unassigned');
                Route::get('/mis-tickets', [SupportController::class, 'mine'])->name('support.admin.mine');
                Route::get('/ticket/{ticket}', [SupportController::class, 'adminShow'])
                    ->whereNumber('ticket')->name('support.admin.show');

                Route::get('/todos', [SupportController::class, 'all'])
                    ->middleware('check.permissions:support.manage')->name('support.admin.all');
            });

        // Reportes y configuración tienen permiso propio, independiente de agent/manage.
        Route::get('/admin/reportes', [SupportController::class, 'reports'])
            ->middleware('check.permissions:support.reports')->name('support.admin.reports');
        Route::get('/admin/configuracion', [SupportController::class, 'settings'])
            ->middleware('check.permissions:support.settings')->name('support.admin.settings');

        Route::get('/adjuntos/{attachment}', [SupportController::class, 'downloadAttachment'])
            ->whereNumber('attachment')->name('support.attachments.download');

        Route::get('/{ticket}', [SupportController::class, 'show'])
            ->whereNumber('ticket')->name('support.client.show');

        // Exportación de reportes (permiso propio, igual que la pantalla).
        Route::get('/admin/reportes/exportar', [SupportController::class, 'exportReports'])
            ->middleware('check.permissions:support.reports')->name('support.admin.reports.export');
    });
