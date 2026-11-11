<?php

namespace App\Livewire\Support\Admin;

use App\Enums\Support\TicketStatus;
use App\Models\Support\Ticket;
use App\Policies\Support\TicketPolicy;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

/**
 * Panel del equipo. Agente: sus tickets y los sin asignar. Supervisor: todo.
 * En ambos casos se excluyen los tickets que el propio usuario creó.
 */
class Dashboard extends Component
{
    private const LIST_SIZE = 6;

    /** Horas hacia adelante en las que un SLA cuenta como "por vencer". */
    private const SOON_HOURS = 4;

    /** Horas hacia adelante para "resueltos por cerrar". */
    private const CLOSING_HOURS = 24;

    public function mount(): void
    {
        $this->authorizeAccess();
    }

    public function render(): View
    {
        $this->authorizeAccess();

        $user = Auth::user();
        $now = now();
        $soon = $now->copy()->addHours(self::SOON_HOURS);

        $unassigned = $this->scope()->whereNull('assigned_to')
            ->where('status', '!=', TicketStatus::Closed->value);

        $mine = $this->scope()->where('assigned_to', $user->getKey())->active();

        $waiting = $this->scope()->where('status', TicketStatus::WaitingCustomer->value);

        $closing = $this->scope()->where('status', TicketStatus::Resolved->value)
            ->whereNotNull('closes_at')->where('closes_at', '<=', $now->copy()->addHours(self::CLOSING_HOURS));

        $sla = $this->scope()->active()->where(function (Builder $q) use ($soon) {
            $q->where(fn (Builder $q) => $q->whereNull('first_response_at')->where('first_response_due_at', '<=', $soon))
                ->orWhere('resolution_due_at', '<=', $soon);
        });

        $slaTickets = (clone $sla)->with(['requester:id,name,lastname', 'category:id,name'])
            ->orderByRaw('COALESCE(resolution_due_at, first_response_due_at) asc')
            ->limit(50)->get()
            ->map(function (Ticket $t) use ($now) {
                $due = $this->nextDue($t);
                $t->setAttribute('sla_due', $due);
                $t->setAttribute('sla_overdue', $due !== null && $due->lt($now));

                return $t;
            })
            ->sortBy(fn (Ticket $t) => $t->sla_due?->getTimestamp() ?? PHP_INT_MAX)->values();

        $isManager = TicketPolicy::isManager($user);

        $team = $this->scope()->whereNotNull('assigned_to')->where('assigned_to', '!=', $user->getKey())->active();

        // Los accesos rápidos usan la bandeja "Todos" (supervisor) o "Mis tickets" (agente, que ahí ve lo suyo y lo sin asignar).
        $quickRoute = $isManager ? 'support.admin.all' : 'support.admin.mine';
        $quickUrl = fn (string $quick): string => route($quickRoute, ['filtro' => $quick]);

        $lists = [
            ['title' => 'Sin asignar', 'tickets' => $this->short($unassigned, 'created_at'), 'empty' => 'No hay tickets sin asignar. ¡Buen trabajo!', 'url' => route('support.admin.unassigned')],
            ['title' => 'Mis tickets activos', 'tickets' => $this->short($mine, 'last_activity_at', 'desc'), 'empty' => 'No tienes tickets activos.', 'url' => route('support.admin.mine')],
            ['title' => 'SLA vencido o por vencer', 'tickets' => $slaTickets->take(self::LIST_SIZE), 'empty' => 'Ningún SLA en riesgo.', 'sla' => true, 'url' => $quickUrl('sla_overdue')],
            ['title' => 'Esperando al cliente', 'tickets' => $this->short($waiting, 'last_activity_at'), 'empty' => 'Ningún ticket en espera.', 'url' => $quickUrl('waiting')],
            ['title' => 'Resueltos por cerrar pronto', 'tickets' => $this->short($closing, 'closes_at'), 'empty' => 'Ninguno por cerrar en 24 h.', 'url' => $quickUrl('closing')],
        ];

        if ($isManager) {
            $lists[] = ['title' => 'Activos del equipo', 'tickets' => $this->short($team, 'last_activity_at', 'desc'), 'empty' => 'El equipo no tiene tickets activos.', 'url' => route('support.admin.all')];
        }

        return view('livewire.support.admin.dashboard', [
            'isManager' => $isManager,
            'cardGroups' => [
                'Para atender' => [
                    ['label' => 'Sin asignar', 'value' => (clone $unassigned)->count(), 'color' => 'text-amber-600', 'url' => route('support.admin.unassigned')],
                    ['label' => 'Mis tickets activos', 'value' => (clone $mine)->count(), 'color' => 'text-indigo-600', 'url' => route('support.admin.mine')],
                ],
                'Plazos (SLA)' => [
                    ['label' => 'SLA vencido', 'value' => $slaTickets->where('sla_overdue', true)->count(), 'color' => 'text-red-600', 'url' => $quickUrl('sla_overdue')],
                    ['label' => 'SLA por vencer', 'value' => $slaTickets->where('sla_overdue', false)->count(), 'color' => 'text-orange-600', 'url' => $quickUrl('sla_soon')],
                ],
                'Seguimiento' => [
                    ['label' => 'Esperando al cliente', 'value' => (clone $waiting)->count(), 'color' => 'text-gray-600', 'url' => $quickUrl('waiting')],
                    ['label' => 'Por cerrar (24 h)', 'value' => (clone $closing)->count(), 'color' => 'text-green-600', 'url' => $quickUrl('closing')],
                ],
            ],
            'lists' => $lists,
        ]);
    }

    /** Alcance base: nunca tickets propios; el agente solo ve los suyos y los sin asignar. */
    private function scope(): Builder
    {
        $user = Auth::user();
        $query = Ticket::query()->where('requester_id', '!=', $user->getKey());

        if (! TicketPolicy::isManager($user)) {
            $query->where(fn (Builder $q) => $q->where('assigned_to', $user->getKey())->orWhereNull('assigned_to'));
        }

        return $query;
    }

    /** @return Collection<int, Ticket> */
    private function short(Builder $query, string $orderBy, string $dir = 'asc'): Collection
    {
        return (clone $query)->with(['requester:id,name,lastname', 'category:id,name'])
            ->orderBy($orderBy, $dir)->limit(self::LIST_SIZE)->get();
    }

    /** Próximo vencimiento relevante: primera respuesta si aún no hubo, si no la resolución. */
    private function nextDue(Ticket $t): ?\Illuminate\Support\Carbon
    {
        $dues = array_filter([
            $t->first_response_at === null ? $t->first_response_due_at : null,
            $t->resolution_due_at,
        ]);

        return $dues ? collect($dues)->sort()->first() : null;
    }

    private function authorizeAccess(): void
    {
        abort_unless(TicketPolicy::isAgent(Auth::user()), 403);
    }
}
