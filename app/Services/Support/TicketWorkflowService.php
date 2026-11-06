<?php

namespace App\Services\Support;

use App\Enums\Support\TicketStatus;
use App\Models\Support\Setting;
use App\Models\Support\Ticket;
use App\Models\User;
use App\Policies\Support\TicketPolicy;
use App\Services\Support\Concerns\NotifiesAfterCommit;

/**
 * Flujo de estados del ticket. En el bloque 4 solo está la reapertura (la usa TicketService
 * cuando el cliente responde dentro de la ventana); el bloque 5 agrega el resto.
 */
class TicketWorkflowService
{
    use NotifiesAfterCommit;

    public function __construct(
        private readonly TicketEventRecorder $events,
        private readonly TicketNotificationService $notifications,
    ) {}

    /**
     * Reabre un ticket resuelto/cerrado SIN autorizar (quien llama ya validó permisos y ventana).
     * Conserva al agente si aún tiene permiso y no es el solicitante; si no, vuelve a "sin asignar".
     * Debe llamarse dentro de la transacción que ya bloqueó el ticket.
     */
    public function applyReopen(Ticket $ticket, ?User $actor): Ticket
    {
        $from = $ticket->status;

        $agent = $ticket->assigned_to ? User::find($ticket->assigned_to) : null;
        $keepAgent = $agent && TicketPolicy::isAgent($agent) && ! $ticket->isRequester($agent);

        $ticket->forceFill([
            'status' => $keepAgent ? TicketStatus::Assigned : TicketStatus::Open,
            'assigned_to' => $keepAgent ? $agent->getKey() : null,
            'reopened_count' => $ticket->reopened_count + 1,
            'resolved_at' => null,
            'closes_at' => null,
            'closed_at' => null,
            'closed_by' => null,
            'close_reason' => null,
            'close_reminder_sent_at' => null,
            'unassigned_alert_sent_at' => null,
            'escalated_at' => null,
            'last_activity_at' => now(),
        ])->save();

        $this->events->record($ticket, $actor, 'reopened', $from->value, $ticket->status->value, [
            'reopened_count' => $ticket->reopened_count,
        ]);

        $this->notify(fn ($n) => $n->ticketReopened($ticket));

        if ($ticket->reopened_count > (int) Setting::get('max_reopens')) {
            $this->notify(fn ($n) => $n->tooManyReopens($ticket));
        }

        return $ticket;
    }
}
