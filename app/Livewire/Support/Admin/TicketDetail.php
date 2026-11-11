<?php

namespace App\Livewire\Support\Admin;

use App\Enums\Support\CloseReason;
use App\Enums\Support\TicketPriority;
use App\Enums\Support\TicketStatus;
use App\Models\Support\CannedResponse;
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
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Concerns\InteractsWithInfolists;
use Filament\Infolists\Contracts\HasInfolists;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Detalle del ticket para el equipo. El solicitante recibe 403 aunque sea agente
 * (viewInternal se comprueba al montar y en cada acción).
 */
class TicketDetail extends Component implements HasForms, HasInfolists
{
    use InteractsWithForms;
    use InteractsWithInfolists;

    #[Locked]
    public int $ticketId;

    /** @var array<string, mixed> */
    public ?array $data = [];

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
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form->statePath('data')->schema([
            Select::make('canned')->label('Respuesta rápida')->placeholder('Insertar una respuesta rápida…')
                ->options(fn (): array => CannedResponse::query()->where('active', true)->orderBy('title')->pluck('title', 'id')->all())
                ->live()->dehydrated(false)
                ->afterStateUpdated(function ($state, $set, $get): void {
                    $body = $state ? CannedResponse::query()->where('active', true)->find($state)?->body : null;
                    if ($body) {
                        $set('body', trim(($get('body') ? $get('body')."\n" : '').$body));
                    }
                    $set('canned', null);
                }),
            Textarea::make('body')->label('Mensaje')->rows(4)->maxLength(10000),
            FileUpload::make('files')->label('Adjuntos')->multiple()->storeFiles(false)
                ->maxFiles((int) Setting::get('attachments_max_files'))
                ->maxSize((int) Setting::get('attachments_max_kb')),
        ]);
    }

    public function infolist(Infolist $infolist): Infolist
    {
        $sla = app(TicketSlaService::class);

        return $infolist->record($this->ticket())->schema([
            Section::make('Ticket')->schema([
                Grid::make(['default' => 2, 'md' => 4])->schema([
                    TextEntry::make('code')->label('Código')->placeholder('—'),
                    TextEntry::make('status')->label('Estado')->badge()
                        ->formatStateUsing(fn (TicketStatus $state): string => $state->label())
                        ->color(fn (TicketStatus $state): string => $state->color()),
                    TextEntry::make('priority')->label('Prioridad')->badge()->placeholder('Sin definir')
                        ->formatStateUsing(fn (?TicketPriority $state): string => $state?->label() ?? 'Sin definir')
                        ->color(fn (?TicketPriority $state): string => $state?->color() ?? 'gray'),
                    TextEntry::make('category.name')->label('Categoría'),
                    TextEntry::make('agent.full_name')->label('Agente')->placeholder('Sin asignar'),
                    TextEntry::make('related.code')->label('Relacionado')->placeholder('—')
                        ->url(fn (Ticket $record): ?string => $record->related_ticket_id
                            ? route('support.admin.show', $record->related_ticket_id) : null),
                    TextEntry::make('close_reason')->label('Motivo de cierre')->placeholder('—')
                        ->formatStateUsing(fn ($state): string => CloseReason::tryFrom((string) ($state?->value ?? $state))?->label() ?? (string) $state),
                    TextEntry::make('rating')->label('Calificación')->placeholder('—')
                        ->formatStateUsing(fn ($state): string => $state ? "{$state} / 5" : '—'),
                ]),
            ]),
            Section::make('Solicitante')->schema([
                Grid::make(['default' => 2, 'md' => 3])->schema([
                    TextEntry::make('requester.full_name')->label('Nombre'),
                    TextEntry::make('requester.email')->label('Correo')->placeholder('—'),
                    TextEntry::make('created_at')->label('Creado')->dateTime('d/m/Y H:i'),
                ]),
            ]),
            Section::make('Seguimiento')->schema([
                Grid::make(['default' => 2, 'md' => 4])->schema([
                    TextEntry::make('first_response_due_at')->label('1ª respuesta límite')->dateTime('d/m/Y H:i')->placeholder('—'),
                    TextEntry::make('first_response_at')->label('1ª respuesta')->dateTime('d/m/Y H:i')->placeholder('Pendiente'),
                    TextEntry::make('resolution_due_at')->label('Resolución límite')->dateTime('d/m/Y H:i')->placeholder('Sin prioridad'),
                    TextEntry::make('resolved_at')->label('Resuelto')->dateTime('d/m/Y H:i')->placeholder('—'),
                    TextEntry::make('closes_at')->label('Cierre automático')->dateTime('d/m/Y H:i')->placeholder('—'),
                    TextEntry::make('closed_at')->label('Cerrado')->dateTime('d/m/Y H:i')->placeholder('—'),
                    TextEntry::make('reopened_count')->label('Reaperturas'),
                    TextEntry::make('sla')->label('SLA')->badge()
                        ->state(fn (Ticket $record): string => $sla->isBreached($record) ? 'Vencido' : 'En plazo')
                        ->color(fn (string $state): string => $state === 'Vencido' ? 'danger' : 'success'),
                ]),
            ]),
        ]);
    }

    // ---------- Mensajes ----------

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

        return view('livewire.support.admin.ticket-detail', [
            'ticket' => $ticket,
            'messages' => $ticket->messages()->with(['author:id,name,lastname', 'attachments'])->oldest()->get(),
            'events' => $ticket->events()->with('actor:id,name,lastname')->oldest()->get(),
            'can' => [
                'reply' => $gate->allows('reply', $ticket),
                'note' => $gate->allows('addInternalNote', $ticket),
                'selfAssign' => $gate->allows('selfAssign', $ticket),
                'assign' => $gate->allows('assign', $ticket),
                'work' => $gate->allows('work', $ticket),
                'close' => $gate->allows('close', $ticket),
                'reopen' => $gate->allows('reopen', $ticket),
            ],
            'agents' => $agents,
            'statuses' => collect([TicketStatus::InProgress, TicketStatus::WaitingCustomer])
                ->mapWithKeys(fn (TicketStatus $s) => [$s->value => $s->label()])->all(),
            'priorities' => collect(TicketPriority::cases())->mapWithKeys(fn (TicketPriority $p) => [$p->value => $p->label()])->all(),
        ]);
    }

    // ---------- Internos ----------

    private function ticket(): Ticket
    {
        return Ticket::query()->with(['category:id,name', 'agent:id,name,lastname', 'requester:id,name,lastname,email', 'related:id,code'])
            ->findOrFail($this->ticketId);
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
