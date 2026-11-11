<?php

namespace App\Http\Controllers\Support;

use App\Http\Controllers\Controller;
use App\Models\Support\Attachment;
use App\Models\Support\Ticket;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Controlador delgado: autoriza y entrega las vistas que montan los componentes de cada pantalla.
 * La lógica de negocio vive en App\Services\Support.
 */
class SupportController extends Controller
{
    // ---------- Cliente ----------

    public function index(): View
    {
        return view('support.client.index');
    }

    public function create(): View
    {
        return view('support.client.create');
    }

    public function show(Request $request, Ticket $ticket): View
    {
        // Vista de cliente: solo el solicitante. Para el resto el ticket "no existe" (no revela ids).
        abort_unless($ticket->isRequester($request->user()), 404);

        Gate::authorize('view', $ticket);

        return view('support.client.show', ['ticket' => $ticket]);
    }

    // ---------- Equipo ----------

    public function dashboard(): View
    {
        return view('support.admin.dashboard');
    }

    public function unassigned(): View
    {
        return view('support.admin.unassigned');
    }

    public function mine(): View
    {
        return view('support.admin.mine');
    }

    public function all(): View
    {
        return view('support.admin.all');
    }

    public function adminShow(Ticket $ticket): View
    {
        // Notas internas y bitácora: nunca para el solicitante, aunque sea agente.
        Gate::authorize('viewInternal', $ticket);

        return view('support.admin.show', ['ticket' => $ticket]);
    }

    public function reports(): View
    {
        return view('support.admin.reports');
    }

    public function settings(): View
    {
        return view('support.admin.settings');
    }

    public function exportReports(Request $request): \Symfony\Component\HttpFoundation\BinaryFileResponse|\Symfony\Component\HttpFoundation\Response
    {
        abort_unless($request->user()->can(\App\Enums\Support\SupportPermission::REPORTS), 403);

        $filters = $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
            'agent_id' => ['nullable', 'uuid'],
            'category_id' => ['nullable', 'integer'],
            'company_id' => ['nullable', 'uuid'],
        ]);

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\Support\TicketReportExport($request->user(), $filters),
            'reporte-soporte-'.now()->format('Ymd-His').'.xlsx'
        );
    }

    // ---------- Adjuntos ----------

    public function downloadAttachment(Request $request, Attachment $attachment): StreamedResponse
    {
        $ticket = $attachment->ticket;
        $gate = Gate::forUser($request->user());

        // Sin relación con el ticket, o adjunto de una nota interna que no puede ver: 404 (no revela que existe).
        abort_unless($gate->allows('downloadAttachment', $ticket), 404);
        abort_if($attachment->message?->is_internal && ! $gate->allows('viewInternal', $ticket), 404);

        $disk = Storage::disk($attachment->disk);
        abort_unless($disk->exists($attachment->path), 404);

        return $disk->download($attachment->path, $attachment->original_name, ['X-Content-Type-Options' => 'nosniff']);
    }
}
