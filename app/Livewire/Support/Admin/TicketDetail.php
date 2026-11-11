<?php

namespace App\Livewire\Support\Admin;

use App\Enums\Support\CloseReason;
use App\Enums\Support\TicketPriority;
use App\Enums\Support\TicketStatus;
use App\Models\Support\CannedResponse;
use App\Models\Support\Event;
use App\Models\Support\Setting;
use App\Models\Support\Ticket;
use App\Models\User;
use App\Services\Support\TicketAssignmentService;
use App\Services\Support\TicketService;
use App\Services\Support\TicketSlaService;
use App\Services\Support\TicketWorkflowService;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Detalle del ticket para el equipo. El solicitante recibe 403 aunque sea agente
 * (viewInternal se comprueba al montar y en cada acción).
 */
class TicketDetail extends Component implements HasForms
{
    use InteractsWithForms;

    /** Margen para marcar un SLA como "por vencer". */
    private const SLA_WARNING_HOURS = 4;

    /** Tipo de evento => [etiqueta, tono, icono]. */
    private const EVENT_META = [
        'created' => ['Ticket creado', 'indigo', 'plus'],
        'assigned' => ['Asignado', 'indigo', 'user'],
        'unassigned' => ['Liberado', 'gray', 'info'],
        'status_changed' => ['Cambio de estado', 'blue', 'refresh'],
        'priority_changed' => ['Cambio de prioridad', 'amber', 'flag'],
        'replied' => ['Respuesta', 'indigo', 'chat'],
        'internal_note' => ['Nota interna', 'amber', 'lock'],
        'resolved' => ['Resuelto', 'green', 'check'],
        'reopened' => ['Reabierto', 'blue', 'undo'],
        'closed' => ['Cerrado', 'gray', 'x'],
        'rated' => ['Calificación', 'amber', 'star'],
        'permission_removed' => ['Permiso retirado', 'gray', 'info'],
    ];

    #[Locked]
    public int $ticketId;

    /** @var array<string, mixed> */
    public ?array $data = [];

    /** Modo del composer: 'reply' (al solicitante) o 'note' (interna). */
    public string $mode = 'reply';

    public string $newStatus = '';

    public string $newPriority = '';

    public string $resolveNote = '';

    public string $agentId = '';

    public string $closeReason = '';

    public string $duplicateOf = '';

    public function mount(Ticket $ticket): void
    {
        $this->ticketId = $ticket->getKey();
        $this->authorizeAccess();

        // Quien no puede responder en público (p. ej. agente no asignado) arranca en nota interna.
        $this->mode = Gate::forUser(Auth::user())->allows('reply', Ticket::query()->findOrFail($this->ticketId)) ? 'reply' : 'note';
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form->statePath('data')->schema([
            Select::make('canned')->hiddenLabel()->placeholder('Insertar una respuesta rápida…')
                ->options(fn (): array => CannedResponse::query()->where('active', true)->orderBy('title')->pluck('title', 'id')->all())
                ->live()->dehydrated(false)
                ->afterStateUpdated(function ($state, $set, $get): void {
                    $body = $state ? CannedResponse::query()->where('active', true)->find($state)?->body : null;
                    if ($body) {
                        $set('body', trim(($get('body') ? $get('body')."\n" : '').$body));
                    }
                    $set('canned', null);
                }),
            Textarea::make('body')->hiddenLabel()->placeholder('Escribe tu mensaje…')->rows(4)->maxLength(10000),
            FileUpload::make('files')->hiddenLabel()->multiple()->storeFiles(false)
                ->maxFiles((int) Setting::get('attachments_max_files'))
                ->maxSize((int) Setting::get('attachments_max_kb')),
        ]);
    }

    // ---------- Mensajes ----------

    /** Envía según el modo elegido en el composer. */
    public function submit(TicketService $service): void
    {
        $this->send($service, $this->mode === 'note');
    }

    public function sendReply(TicketService $service): void
    {
        $this->send($service, false);
    }

    public function sendNote(TicketService $service): void
    {
        $this->send($service, true);
    }

    private function send(TicketService $service, bool $internal): void
    {
        $this->authorizeAccess();
        $state = $this->form->getState();
        $body = trim((string) ($state['body'] ?? ''));

        if ($body === '') {
            $this->fail('Escribe un mensaje.');

            return;
        }

        $this->run(function () use ($service, $body, $state, $internal) {
            $service->reply($this->ticket(), Auth::user(), $body, array_values($state['files'] ?? []), $internal);
        }, $internal ? 'Nota interna agregada' : 'Respuesta enviada', fn () => $this->form->fill());
    }

    // ---------- Acciones ----------

    public function selfAssign(TicketAssignmentService $service): void
    {
        $this->authorizeAccess();
        $this->run(fn () => $service->selfAssign($this->ticket(), Auth::user()), 'Ticket asignado a ti');
    }

    public function reassign(TicketAssignmentService $service): void
    {
        $this->authorizeAccess();
        $agent = $this->agentId !== '' ? User::find($this->agentId) : null;
        if (! $agent) {
            $this->fail('Elige un agente.');

            return;
        }
        $this->run(fn () => $service->assign($this->ticket(), $agent, Auth::user()), 'Ticket reasignado', fn () => $this->reset('agentId'));
    }

    public function changeStatus(TicketWorkflowService $service): void
    {
        $this->authorizeAccess();
        $to = TicketStatus::tryFrom($this->newStatus);
        if (! $to) {
            $this->fail('Elige un estado.');

            return;
        }
        $this->run(fn () => $service->setStatus($this->ticket(), $to, Auth::user()), 'Estado actualizado', fn () => $this->reset('newStatus'));
    }

    public function changePriority(TicketWorkflowService $service): void
    {
        $this->authorizeAccess();
        $priority = TicketPriority::tryFrom($this->newPriority);
        if (! $priority) {
            $this->fail('Elige una prioridad.');

            return;
        }
        $this->run(fn () => $service->setPriority($this->ticket(), $priority, Auth::user()), 'Prioridad actualizada', fn () => $this->reset('newPriority'));
    }

    public function resolve(TicketWorkflowService $service): void
    {
        $this->authorizeAccess();
        $this->run(fn () => $service->resolve($this->ticket(), Auth::user(), $this->resolveNote), 'Ticket resuelto', fn () => $this->reset('resolveNote'));
    }

    public function closeManually(TicketWorkflowService $service): void
    {
        $this->authorizeAccess();
        $reason = CloseReason::tryFrom($this->closeReason);
        if (! in_array($reason, [CloseReason::Spam, CloseReason::Duplicate], true)) {
            $this->fail('Elige el motivo: spam o duplicado.');

            return;
        }
        $duplicate = $reason === CloseReason::Duplicate ? (int) $this->duplicateOf : null;
        $this->run(
            fn () => $service->closeManually($this->ticket(), Auth::user(), $reason, $duplicate),
            'Ticket cerrado',
            fn () => $this->reset('closeReason', 'duplicateOf'),
        );
    }

    public function reopen(TicketWorkflowService $service): void
    {
        $this->authorizeAccess();
        $this->run(fn () => $service->reopen($this->ticket(), Auth::user()), 'Ticket reabierto');
    }

    // ---------- Render ----------

    public function render(): View
    {
        $this->authorizeAccess();
        $ticket = $this->ticket();
        $gate = Gate::forUser(Auth::user());

        $agents = $gate->allows('assign', $ticket)
            ? User::permission(\Spatie\Permission\Models\Permission::query()
                ->whereIn('name', ['support.agent', 'support.manage'])->where('guard_name', 'web')->get())
                ->where('id', '!=', $ticket->requester_id)
                ->orderBy('name')->orderBy('lastname')->get(['id', 'name', 'lastname'])
                ->mapWithKeys(fn (User $u) => [$u->id => $u->full_name])->all()
            : [];

        $can = [
            'reply' => $gate->allows('reply', $ticket),
            'note' => $gate->allows('addInternalNote', $ticket),
            'selfAssign' => $gate->allows('selfAssign', $ticket),
            'assign' => $gate->allows('assign', $ticket),
            'work' => $gate->allows('work', $ticket),
            'close' => $gate->allows('close', $ticket),
            'reopen' => $gate->allows('reopen', $ticket),
        ];

        return view('livewire.support.admin.ticket-detail', [
            'ticket' => $ticket,
            'messages' => $ticket->messages()->with(['author:id,name,lastname', 'attachments'])->oldest()->get(),
            'timeline' => $ticket->events()->with('actor:id,name,lastname')->oldest()->get()
                ->map(fn (Event $e): array => $this->timelineItem($e))->all(),
            'sla' => $this->slaInfo($ticket),
            'fieldLabels' => collect((array) ($ticket->category?->form_fields ?? []))->pluck('label', 'key')->all(),
            'can' => $can,
            'composerMode' => $this->effectiveMode($can),
            'agents' => $agents,
            'statuses' => collect([TicketStatus::InProgress, TicketStatus::WaitingCustomer])
                ->mapWithKeys(fn (TicketStatus $s) => [$s->value => $s->label()])->all(),
            'priorities' => collect(TicketPriority::cases())->mapWithKeys(fn (TicketPriority $p) => [$p->value => $p->label()])->all(),
        ]);
    }

    // ---------- Internos ----------

    private function ticket(): Ticket
    {
        return Ticket::query()->with(['category:id,name,form_fields', 'agent:id,name,lastname', 'requester:id,name,lastname,email', 'related:id,code'])
            ->findOrFail($this->ticketId);
    }

    /** El modo solo es válido si el usuario puede usarlo; si no, cae al que sí puede. */
    private function effectiveMode(array $can): string
    {
        $wantsNote = $this->mode === 'note';

        if ($wantsNote && $can['note']) {
            return 'note';
        }
        if (! $wantsNote && $can['reply']) {
            return 'reply';
        }

        return $can['reply'] ? 'reply' : 'note';
    }

    /**
     * Estado del SLA para la cabecera y la tarjeta de seguimiento.
     *
     * @return array{label: string, tone: string, detail: string}
     */
    private function slaInfo(Ticket $ticket): array
    {
        $breached = app(TicketSlaService::class)->isBreached($ticket);

        if ($ticket->isResolved() || $ticket->isClosed()) {
            return $breached
                ? ['label' => 'Incumplido', 'tone' => 'red', 'detail' => 'El ticket terminó fuera del plazo']
                : ['label' => 'Cumplido', 'tone' => 'green', 'detail' => 'El ticket terminó dentro del plazo'];
        }

        // Plazo vigente: primera respuesta mientras no haya, después la resolución.
        $pending = $ticket->first_response_at === null && $ticket->first_response_due_at;
        $due = $pending ? $ticket->first_response_due_at : $ticket->resolution_due_at;
        $what = $pending ? 'la primera respuesta' : 'la resolución';

        if ($breached) {
            return ['label' => 'Vencido', 'tone' => 'red', 'detail' => $due ? 'Venció '.$due->diffForHumans() : 'Plazo vencido'];
        }
        if (! $due) {
            return ['label' => 'Sin plazo', 'tone' => 'gray', 'detail' => 'Define la prioridad para calcular el plazo de resolución'];
        }
        if (Carbon::now()->addHours(self::SLA_WARNING_HOURS)->greaterThanOrEqualTo($due)) {
            return ['label' => 'Por vencer', 'tone' => 'amber', 'detail' => 'Plazo de '.$what.': '.$due->diffForHumans()];
        }

        return ['label' => 'En plazo', 'tone' => 'green', 'detail' => 'Plazo de '.$what.': '.$due->diffForHumans()];
    }

    /** @return array{label: string, detail: ?string, actor: string, at: Carbon, tone: string, icon: string} */
    private function timelineItem(Event $event): array
    {
        [$label, $tone, $icon] = self::EVENT_META[$event->type] ?? [ucfirst(str_replace('_', ' ', $event->type)), 'gray', 'info'];

        $detail = match ($event->type) {
            'status_changed' => $this->transition($event, fn (?string $v) => $v ? (TicketStatus::tryFrom($v)?->label() ?? $v) : null),
            'priority_changed' => $this->transition($event, fn (?string $v) => $v ? (TicketPriority::tryFrom($v)?->label() ?? $v) : null),
            'rated' => $event->to_value ? $event->to_value.' / 5' : null,
            'closed' => $this->closeDetail($event),
            default => null,
        };

        return [
            'label' => $label,
            'detail' => $detail,
            'actor' => $event->actor?->full_name ?? 'Sistema',
            'at' => $event->created_at,
            'tone' => $tone,
            'icon' => $icon,
        ];
    }

    private function transition(Event $event, \Closure $name): ?string
    {
        $from = $name($event->from_value);
        $to = $name($event->to_value);

        return $from || $to ? ($from ?? '—').' → '.($to ?? '—') : null;
    }

    private function closeDetail(Event $event): ?string
    {
        $reason = CloseReason::tryFrom((string) ($event->meta['reason'] ?? ''))?->label();

        return $reason ? 'Motivo: '.$reason : null;
    }

    private function authorizeAccess(): void
    {
        Gate::authorize('viewInternal', Ticket::query()->findOrFail($this->ticketId));
    }

    private function run(\Closure $action, string $okMessage, ?\Closure $after = null): void
    {
        try {
            $action();
        } catch (\DomainException $e) {
            $this->fail($e->getMessage());

            return;
        } catch (AuthorizationException) {
            $this->fail('No tienes permiso para esta acción.');

            return;
        }

        if ($after) {
            $after();
        }
        Notification::make()->title($okMessage)->success()->send();
    }

    private function fail(string $message): void
    {
        Notification::make()->title($message)->danger()->send();
    }
}
