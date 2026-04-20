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

        // Solicitudes Pendientes - TODAS del sistema (sin operador asignado)
        $pendingRequests = ServiceRequests::countStatusAll('Pendiente');
        
        // Las demás solicitudes - solo del usuario actual
        $inProcessRequests = ServiceRequests::countwhereNotIn(['Pendiente', 'Rechazada', 'Intensificada', 'Realizado', 'Cancelada', 'Cancelada por el cliente', 'No se presento']);
        $completedRequests = ServiceRequests::countStatus('Realizado');
        $rejectedRequests = ServiceRequests::countStatus('Rechazada');
        $intensifiedRequests = ServiceRequests::countStatus('Intensificada');
        $canceledRequests = ServiceRequests::countStatusIn(['Cancelada', 'Cancelada por el cliente']);
        $totalRequests = ServiceRequests::count();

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

