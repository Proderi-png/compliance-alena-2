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
        $showSecurityPopup = false;

        if (! session()->has('dashboard_security_popup_seen')) {
            session()->put('dashboard_security_popup_seen', true);
            $showSecurityPopup = true;
        }

        // Verificar si el usuario tiene el rol 'root'
        $isRoot = $user->hasRole('Root');
        // Verificar si el usuario tiene el rol 'Oficial de Cumplimiento'
        $isOficial = $user->hasRole('Oficial de Cumplimiento');
         // verificar si el usuario tiene el rol 'Operador'
        $isOperador = $user->hasRole('Operador');

        if ($isRoot) {
            // Si es ROOT: mostrar TODAS las solicitudes del sistema
            $pendingRequests = ServiceRequests::countStatusAll('Pendiente');
            $inProcessRequests = ServiceRequests::countwhereNotInAll(['Pendiente', 'Rechazada', 'Intensificada', 'Realizado', 'Cancelada', 'Cancelada por el cliente', 'No se presento']);
            $completedRequests = ServiceRequests::countStatusAll('Realizado');
            $rejectedRequests = ServiceRequests::countStatusAll('Rechazada');
            $intensifiedRequests = ServiceRequests::countType_serviceAll('Debida Diligencia Intensificada');
            $canceledRequests = ServiceRequests::countStatusInAll(['Cancelada', 'Cancelada por el cliente']);
            $totalRequests = ServiceRequests::countAll();

        }
        else if ($isOperador) {
            // Si es Operador: mostrar solo solicitudes del usuario conectado
            // EXCEPTO Pendientes que siempre muestra todas (sin asignar)
            $pendingRequests = ServiceRequests::countStatusAll('Pendiente');
            $inProcessRequests = ServiceRequests::countwhereNotIn(['Pendiente', 'Rechazada', 'Intensificada', 'Realizado', 'Cancelada', 'Cancelada por el cliente', 'No se presento']);
            $completedRequests = ServiceRequests::countStatus('Realizado');
            $rejectedRequests = ServiceRequests::countStatus('Rechazada');
            $intensifiedRequests = ServiceRequests::countType_service('Debida Diligencia Intensificada');
            $canceledRequests = ServiceRequests::countStatusIn(['Cancelada', 'Cancelada por el cliente']);
            $totalRequests = ServiceRequests::count();
        }
        else {
            $pendingRequests = ServiceRequests::countStatus('Pendiente');
            $inProcessRequests = ServiceRequests::countwhereNotIn(['Pendiente', 'Rechazada', 'Intensificada', 'Realizado', 'Cancelada', 'Cancelada por el cliente', 'No se presento']);
            $completedRequests = ServiceRequests::countStatus('Realizado');
            $rejectedRequests = ServiceRequests::countStatus('Rechazada');
            $intensifiedRequests = ServiceRequests::countType_service('Debida Diligencia Intensificada');
            $canceledRequests = ServiceRequests::countStatusIn(['Cancelada', 'Cancelada por el cliente']);
            $totalRequests = ServiceRequests::count();
        }




        return view('module.dashboard.index', compact(
            'pendingRequests',
            'inProcessRequests',
            'completedRequests',
            'rejectedRequests',
            'intensifiedRequests',
            'canceledRequests',
            'totalRequests',
            'isOperador',
            'isRoot',
            'showSecurityPopup'
        ));
    }
}

