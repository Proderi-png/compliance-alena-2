<?php

namespace App\Http\Controllers;

use App\Services\ServiceRequests;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Mostrar el dashboard principal
     */
    public function index()
    {
        $user = Auth::user();

        // Conteos de solicitudes por estado (SIN filtro de usuario - todas del sistema)
        $pendingRequests = ServiceRequests::countStatusAll('Pendiente');
        $inProcessRequests = ServiceRequests::countwhereNotInAll(['Pendiente', 'Rechazada', 'Intensificada', 'Realizado', 'Cancelada', 'Cancelada por el cliente', 'No se presento']);
        $completedRequests = ServiceRequests::countStatusAll('Realizado');
        $rejectedRequests = ServiceRequests::countStatusAll('Rechazada');
        $intensifiedRequests = ServiceRequests::countStatusAll('Intensificada');
        $canceledRequests = ServiceRequests::countStatusInAll(['Cancelada', 'Cancelada por el cliente']);
        $totalRequests = ServiceRequests::countAll();

        // Determinar si el usuario es operador
        $isOperador = $user->hasPermissionTo('operador.service');

        return view('module.dashboard.index', compact(
            'pendingRequests',
            'inProcessRequests',
            'completedRequests',
            'rejectedRequests',
            'intensifiedRequests',
            'canceledRequests',
            'totalRequests',
            'isOperador'
        ));
    }
}

