<?php

namespace App\Services\Support;

use App\Enums\Support\SupportPermission;
use App\Enums\Support\TicketStatus;
use App\Models\Support\AttentionLog;
use App\Models\Support\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Reportes del módulo. Cada método exige el permiso support.reports.
 *
 * Filtros: from / to (Y-m-d), agent_id (uuid), category_id (int), company_id (uuid).
 * - Volumen: tickets creados en el rango.
 * - Tiempos y SLA: filas de la tabla de control (support_attention_log) resueltas en el rango.
 */
class TicketReportService
{
    /** @param array<string, mixed> $filters */
    public function indicators(User $actor, array $filters): array
    {
        $this->authorize($actor);
        $f = $this->normalize($filters);

        $tickets = $this->ticketQuery($f);
        $log = $this->logRows($f);

        $total = (clone $tickets)->count();
        $active = (clone $tickets)->whereIn('status', array_map(fn ($s) => $s->value, TicketStatus::active()))->count();
        $unassigned = (clone $tickets)->whereNull('assigned_to')->where('status', '!=', TicketStatus::Closed->value)->count();

        return [
            'created' => $total,
            'active' => $active,
            'unassigned' => $unassigned,
            'resolved' => $log->count(),
            'avg_first_response_min' => $this->avg($log->pluck('minutes_to_first_response')),
            'avg_resolution_min' => $this->avg($log->pluck('minutes_to_resolution')),
            'first_response_sla_pct' => $this->pct($log->pluck('first_response_sla_met')),
            'resolution_sla_pct' => $this->pct($log->pluck('resolution_sla_met')),
            'avg_rating' => $this->avg($log->pluck('rating'), 2),
            'reopened' => (int) $log->sum('reopened_count'),
        ];
    }

    /** @param array<string, mixed> $filters */
    public function byAgent(User $actor, array $filters): Collection
    {
        $this->authorize($actor);
        $f = $this->normalize($filters);

        $names = $this->userNames();
        $assigned = $this->ticketQuery($f)->whereNotNull('assigned_to')
            ->select('assigned_to', DB::raw('count(*) as total'))->groupBy('assigned_to')->pluck('total', 'assigned_to');

        return $this->logRows($f)->groupBy('agent_id')->map(fn (Collection $rows, $agentId) => $this->summary(
            $agentId ? ($names[$agentId] ?? 'Agente eliminado') : 'Sin agente', $rows
        ) + ['assigned' => (int) ($assigned[$agentId] ?? 0)])->values()->sortBy('name')->values();
    }

    /** @param array<string, mixed> $filters */
    public function byCategory(User $actor, array $filters): Collection
    {
        $this->authorize($actor);
        $f = $this->normalize($filters);

        $names = DB::table('support_categories')->pluck('name', 'id');
        $created = $this->ticketQuery($f)->select('category_id', DB::raw('count(*) as total'))
            ->groupBy('category_id')->pluck('total', 'category_id');

        return $this->logRows($f)->groupBy('category_id')->map(fn (Collection $rows, $id) => $this->summary(
            $names[$id] ?? 'Categoría eliminada', $rows
        ) + ['created' => (int) ($created[$id] ?? 0)])->values()->sortBy('name')->values();
    }

    /** Tickets creados por empresa del solicitante. @param array<string, mixed> $filters */
    public function byCompany(User $actor, array $filters): Collection
    {
        $this->authorize($actor);
        $f = $this->normalize($filters);

        return $this->ticketQuery($f)
            ->join('users as requester', 'requester.id', '=', 'support_tickets.requester_id')
            ->leftJoin('companies', 'companies.id', '=', 'requester.company_id')
            ->select('companies.name as company', DB::raw('count(*) as total'),
                DB::raw("sum(case when support_tickets.status in ('resolved','closed') then 1 else 0 end) as resolved"))
            ->groupBy('requester.company_id', 'companies.name')
            ->orderByDesc('total')->get()
            ->map(fn ($r) => ['name' => $r->company ?: 'Sin empresa', 'created' => (int) $r->total, 'resolved' => (int) $r->resolved]);
    }

    /**
     * Tabla de control de atención, lista para mostrar o exportar.
     *
     * @param  array<string, mixed>  $filters
     */
    public function controlTable(User $actor, array $filters, ?int $limit = null): Collection
    {
        $this->authorize($actor);
        $f = $this->normalize($filters);

        $names = $this->userNames();
        $cats = DB::table('support_categories')->pluck('name', 'id');
        $codes = Ticket::query()->whereIn('id', $this->logQuery($f)->select('ticket_id'))->pluck('code', 'id');

        $query = $this->logQuery($f)->orderByDesc('resolved_at')->orderByDesc('id');
        if ($limit) {
            $query->limit($limit);
        }

        return $query->get()->map(fn (AttentionLog $r) => [
            'ticket' => $codes[$r->ticket_id] ?? '#'.$r->ticket_id,
            'agent' => $r->agent_id ? ($names[$r->agent_id] ?? 'Agente eliminado') : 'Sin agente',
            'category' => $cats[$r->category_id] ?? '—',
            'priority' => $r->priority ?: 'Sin definir',
            'first_response_min' => $r->minutes_to_first_response,
            'resolution_min' => $r->minutes_to_resolution,
            'first_response_sla' => $r->first_response_sla_met,
            'resolution_sla' => $r->resolution_sla_met,
            'reopened' => (int) $r->reopened_count,
            'rating' => $r->rating,
            'resolved_at' => $r->resolved_at?->format('Y-m-d H:i'),
        ]);
    }

    /** Opciones para los filtros (también exigen el permiso). */
    public function filterOptions(User $actor): array
    {
        $this->authorize($actor);

        $agentIds = DB::table('support_attention_log')->whereNotNull('agent_id')->distinct()->pluck('agent_id')
            ->merge(DB::table('support_tickets')->whereNotNull('assigned_to')->distinct()->pluck('assigned_to'))->unique();
        $names = $this->userNames();

        return [
            'agents' => $agentIds->mapWithKeys(fn ($id) => [$id => $names[$id] ?? $id])->sort()->all(),
            'categories' => DB::table('support_categories')->orderBy('name')->pluck('name', 'id')->all(),
            'companies' => DB::table('companies')->orderBy('name')->pluck('name', 'id')->all(),
        ];
    }

    /** Evita la inyección de fórmulas en Excel: prefija con ' lo que empiece por = + - @ tab o CR. */
    public static function safeCell(mixed $value): mixed
    {
        if (! is_string($value) || $value === '') {
            return $value;
        }

        return preg_match('/^[=+\-@\t\r]/', $value) === 1 ? "'".$value : $value;
    }

    // ---------------------------------------------------------------

    private function authorize(User $actor): void
    {
        if (! $actor->can(SupportPermission::REPORTS)) {
            throw new AuthorizationException('No tienes permiso para ver los reportes de soporte.');
        }
    }

    /** @return array{from: Carbon, to: Carbon, agent_id: ?string, category_id: ?int, company_id: ?string} */
    private function normalize(array $filters): array
    {
        $from = $this->date($filters['from'] ?? null) ?? now()->startOfMonth();
        $to = $this->date($filters['to'] ?? null) ?? now();

        if ($to->lt($from)) {
            [$from, $to] = [$to, $from];
        }

        return [
            'from' => $from->copy()->startOfDay(),
            'to' => $to->copy()->endOfDay(),
            'agent_id' => ($filters['agent_id'] ?? null) ? (string) $filters['agent_id'] : null,
            'category_id' => ($filters['category_id'] ?? null) ? (int) $filters['category_id'] : null,
            'company_id' => ($filters['company_id'] ?? null) ? (string) $filters['company_id'] : null,
        ];
    }

    private function date(mixed $value): ?Carbon
    {
        try {
            return $value ? Carbon::createFromFormat('Y-m-d', (string) $value) ?: null : null;
        } catch (\Throwable) {
            return null;
        }
    }

    private function ticketQuery(array $f): Builder
    {
        return Ticket::query()
            ->whereBetween('support_tickets.created_at', [$f['from'], $f['to']])
            ->when($f['agent_id'], fn ($q, $v) => $q->where('support_tickets.assigned_to', $v))
            ->when($f['category_id'], fn ($q, $v) => $q->where('support_tickets.category_id', $v))
            ->when($f['company_id'], fn ($q, $v) => $q->whereIn('support_tickets.requester_id',
                DB::table('users')->where('company_id', $v)->select('id')));
    }

    private function logQuery(array $f): Builder
    {
        return AttentionLog::query()
            ->whereBetween('resolved_at', [$f['from'], $f['to']])
            ->when($f['agent_id'], fn ($q, $v) => $q->where('agent_id', $v))
            ->when($f['category_id'], fn ($q, $v) => $q->where('category_id', $v))
            ->when($f['company_id'], fn ($q, $v) => $q->whereIn('ticket_id',
                DB::table('support_tickets')->whereIn('requester_id',
                    DB::table('users')->where('company_id', $v)->select('id'))->select('id')));
    }

    private function logRows(array $f): Collection
    {
        return $this->logQuery($f)->get();
    }

    private function summary(string $name, Collection $rows): array
    {
        return [
            'name' => $name,
            'resolved' => $rows->count(),
            'avg_first_response_min' => $this->avg($rows->pluck('minutes_to_first_response')),
            'avg_resolution_min' => $this->avg($rows->pluck('minutes_to_resolution')),
            'first_response_sla_pct' => $this->pct($rows->pluck('first_response_sla_met')),
            'resolution_sla_pct' => $this->pct($rows->pluck('resolution_sla_met')),
            'avg_rating' => $this->avg($rows->pluck('rating'), 2),
        ];
    }

    private function avg(Collection $values, int $precision = 0): ?float
    {
        $values = $values->filter(fn ($v) => $v !== null);

        return $values->isEmpty() ? null : round((float) $values->avg(), $precision);
    }

    private function pct(Collection $flags): ?float
    {
        $flags = $flags->filter(fn ($v) => $v !== null);

        return $flags->isEmpty() ? null : round($flags->filter()->count() * 100 / $flags->count(), 1);
    }

    /** @return array<string, string> */
    private function userNames(): array
    {
        return User::query()->get(['id', 'name', 'lastname'])
            ->mapWithKeys(fn (User $u) => [(string) $u->id => trim($u->name.' '.$u->lastname)])->all();
    }
}
