<?php

namespace App\Livewire\Support\Admin;

use App\Enums\Support\TicketPriority;
use App\Enums\Support\TicketStatus;
use App\Models\Support\Category;
use App\Models\Support\Ticket;
use App\Models\User;
use App\Policies\Support\TicketPolicy;
use App\Services\Support\TicketAssignmentService;
use App\Services\Support\TicketSlaService;
use Carbon\CarbonInterface;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Support\Enums\ActionSize;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Bandejas del equipo: sin asignar, mis tickets y todos. Nunca incluye los tickets
 * que el propio usuario creó (la policy le impide atenderlos).
 *
 * Los accesos rápidos del panel llegan con ?filtro=... (lista blanca QUICK). Con un acceso
 * rápido el alcance es el mismo que el del panel: el supervisor ve todo; el agente, lo suyo
 * y lo sin asignar.
 */
class TicketInbox extends Component implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    public const MODES = ['unassigned', 'mine', 'all'];

    /** Accesos rápidos válidos (clave de la URL => etiqueta). */
    public const QUICK = [
        'sla_overdue' => 'SLA vencido',
        'sla_soon' => 'SLA por vencer',
        'waiting' => 'Esperando al cliente',
        'closing' => 'Por cerrar (24 h)',
    ];

    /** Horas hacia adelante en las que un SLA cuenta como "por vencer". */
    public const SOON_HOURS = 4;

    /** Horas hacia adelante para "resueltos por cerrar". */
    public const CLOSING_HOURS = 24;

    #[Locked]
    public string $mode = 'unassigned';

    #[Url(as: 'filtro', except: '')]
    public ?string $quick = null;

    public function mount(string $mode = 'unassigned'): void
    {
        abort_unless(in_array($mode, self::MODES, true), 404);
        $this->mode = $mode;
        $this->authorizeMode();
    }

    public function clearQuick(): void
    {
        $this->quick = null;
        $this->resetPage();
    }

    public function table(Table $table): Table
    {
        $this->authorizeMode();

        return $table
            ->query(fn (): Builder => $this->baseQuery())
            ->defaultSort('created_at', 'asc')
            ->columns([
                TextColumn::make('code')->label('Código')->sortable()->searchable()
                    ->placeholder(fn ($record): string => '#'.$record->getKey()),
                TextColumn::make('subject')->label('Asunto')->limit(50)
                    ->description(fn ($record): string => (string) $record->requester?->full_name)
                    ->tooltip(fn ($record): string => $record->subject)
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        $like = '%'.addcslashes($search, '%_\\').'%';

                        return $query->where(fn (Builder $q) => $q
                            ->where('subject', 'like', $like)
                            ->orWhereHas('requester', fn (Builder $r) => $r
                                ->where('name', 'like', $like)->orWhere('lastname', 'like', $like)));
                    }),
                TextColumn::make('category.name')->label('Categoría')->sortable(),
                TextColumn::make('status')->label('Estado')->badge()->sortable()
                    ->formatStateUsing(fn ($state): string => $state->label())
                    ->color(fn ($state): string => $state->color()),
                TextColumn::make('priority')->label('Prioridad')->badge()->placeholder('Sin definir')->sortable()
                    ->formatStateUsing(fn ($state): string => $state?->label() ?? 'Sin definir')
                    ->color(fn ($state): string => $state?->color() ?? 'gray'),
                TextColumn::make('sla')->label('SLA')->badge()
                    ->state(fn ($record): string => $this->slaState($record)['label'])
                    ->color(fn ($record): string => $this->slaState($record)['color'])
                    ->tooltip(fn ($record): ?string => $this->slaState($record)['tooltip']),
                TextColumn::make('agent.full_name')->label('Agente')->placeholder('Sin asignar')
                    ->visible($this->mode !== 'mine'),
                TextColumn::make('created_at')->label('Antigüedad')->sortable()
                    ->state(fn ($record): string => $record->created_at->diffForHumans(null, CarbonInterface::DIFF_ABSOLUTE, true))
                    ->tooltip(fn ($record): string => $record->created_at->format('d/m/Y H:i')),
            ])
            ->filters([
                SelectFilter::make('status')->label('Estado')->multiple()
                    ->options(collect(TicketStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])->all()),
                SelectFilter::make('category_id')->label('Categoría')->multiple()
                    ->options(fn (): array => Category::query()->orderBy('name')->pluck('name', 'id')->all()),
                SelectFilter::make('priority')->label('Prioridad')
                    ->options(collect(TicketPriority::cases())->mapWithKeys(fn ($p) => [$p->value => $p->label()])
                        ->put('none', 'Sin definir')->all())
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['value'] ?? null;

                        return match (true) {
                            $value === null || $value === '' => $query,
                            $value === 'none' => $query->whereNull('priority'),
                            in_array($value, TicketPriority::values(), true) => $query->where('priority', $value),
                            default => $query,
                        };
                    }),
                SelectFilter::make('sla')->label('SLA')
                    ->options(['overdue' => 'Vencido', 'soon' => 'Por vencer'])
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value'] ?? null) {
                            'overdue' => self::applyQuick($query->active(), 'sla_overdue'),
                            'soon' => self::applyQuick($query->active(), 'sla_soon'),
                            default => $query,
                        };
                    }),
            ])
            ->actions([
                Action::make('ver')->label('Ver')->icon('heroicon-o-eye')->iconButton()
                    ->tooltip('Ver ticket')
                    ->url(fn ($record): string => route('support.admin.show', $record)),
                Action::make('tomar')->label('Asignarme')->icon('heroicon-o-hand-raised')->color('success')
                    ->button()->size(ActionSize::Small)
                    ->requiresConfirmation()
                    ->visible(fn ($record): bool => Gate::allows('selfAssign', $record))
                    ->action(fn ($record) => $this->selfAssign($record)),
                Action::make('reasignar')->label('Reasignar')->icon('heroicon-o-arrows-right-left')->color('warning')
                    ->button()->outlined()->size(ActionSize::Small)
                    ->visible(fn ($record): bool => Gate::allows('assign', $record))
                    ->form(fn ($record): array => [
                        Select::make('agent_id')->label('Agente')->required()->searchable()
                            ->options(fn (): array => $this->agentOptions($record)),
                    ])
                    ->action(fn ($record, array $data) => $this->reassign($record, (string) $data['agent_id'])),
            ])
            ->recordUrl(fn ($record): string => route('support.admin.show', $record))
            ->emptyStateHeading('No hay tickets en esta bandeja')
            ->emptyStateDescription($this->activeQuick() ? 'Prueba quitando el filtro rápido.' : 'Cuando haya tickets que atender aparecerán aquí.')
            ->paginated([10, 25, 50]);
    }

    public function render(): View
    {
        $this->authorizeMode();

        return view('livewire.support.admin.ticket-inbox', [
            'quickLabel' => ($quick = $this->activeQuick()) ? self::QUICK[$quick] : null,
        ]);
    }

    /** Acceso rápido válido o null (la URL es entrada del usuario). */
    private function activeQuick(): ?string
    {
        return is_string($this->quick) && array_key_exists($this->quick, self::QUICK) ? $this->quick : null;
    }

    private function baseQuery(): Builder
    {
        $user = Auth::user();

        $query = Ticket::query()
            ->with(['category:id,name', 'agent:id,name,lastname', 'requester:id,name,lastname'])
            ->where('requester_id', '!=', $user->getKey());

        if ($quick = $this->activeQuick()) {
            if (! TicketPolicy::isManager($user)) {
                $query->where(fn (Builder $q) => $q->where('assigned_to', $user->getKey())->orWhereNull('assigned_to'));
            }

            return self::applyQuick($query, $quick);
        }

        return match ($this->mode) {
            'mine' => $query->assignedTo($user),
            'unassigned' => $query->unassigned(),
            default => $query,
        };
    }

    /** Condiciones de cada acceso rápido (las mismas que cuentan las tarjetas del panel). */
    public static function applyQuick(Builder $query, string $quick): Builder
    {
        $now = now();
        $soon = $now->copy()->addHours(self::SOON_HOURS);

        return match ($quick) {
            'sla_overdue' => $query->active()->where(function (Builder $q) use ($now) {
                $q->where(fn (Builder $q) => $q->whereNull('first_response_at')->where('first_response_due_at', '<', $now))
                    ->orWhere('resolution_due_at', '<', $now);
            }),
            'sla_soon' => $query->active()
                ->where(function (Builder $q) use ($now) {
                    // Aún sin vencer: ningún plazo aplicable quedó atrás.
                    $q->where(fn (Builder $q) => $q->whereNotNull('first_response_at')->orWhereNull('first_response_due_at')->orWhere('first_response_due_at', '>=', $now))
                        ->where(fn (Builder $q) => $q->whereNull('resolution_due_at')->orWhere('resolution_due_at', '>=', $now));
                })
                ->where(function (Builder $q) use ($soon) {
                    $q->where(fn (Builder $q) => $q->whereNull('first_response_at')->where('first_response_due_at', '<=', $soon))
                        ->orWhere('resolution_due_at', '<=', $soon);
                }),
            'waiting' => $query->where('status', TicketStatus::WaitingCustomer->value),
            'closing' => $query->where('status', TicketStatus::Resolved->value)
                ->whereNotNull('closes_at')->where('closes_at', '<=', $now->copy()->addHours(self::CLOSING_HOURS)),
            default => $query,
        };
    }

    private function authorizeMode(): void
    {
        $user = Auth::user();
        $allowed = $this->mode === 'all' ? TicketPolicy::isManager($user) : TicketPolicy::isAgent($user);
        abort_unless($allowed, 403);
    }

    private function selfAssign(Ticket $ticket): void
    {
        try {
            app(TicketAssignmentService::class)->selfAssign($ticket, Auth::user());
            Notification::make()->title('Ticket asignado a ti')->success()->send();
        } catch (\DomainException|AuthorizationException $e) {
            $this->fail($e instanceof AuthorizationException ? 'No puedes tomar este ticket.' : $e->getMessage());
        }
    }

    private function reassign(Ticket $ticket, string $agentId): void
    {
        $agent = User::find($agentId);
        if (! $agent) {
            $this->fail('El usuario elegido no existe.');

            return;
        }

        try {
            app(TicketAssignmentService::class)->assign($ticket, $agent, Auth::user());
            Notification::make()->title('Ticket reasignado')->success()->send();
        } catch (\DomainException|AuthorizationException $e) {
            $this->fail($e instanceof AuthorizationException ? 'No puedes reasignar este ticket.' : $e->getMessage());
        }
    }

    /** @return array<string, string> */
    private function agentOptions(Ticket $ticket): array
    {
        return User::permission(['support.agent', 'support.manage'])
            ->where('id', '!=', $ticket->requester_id)
            ->orderBy('name')->orderBy('lastname')->get(['id', 'name', 'lastname'])
            ->mapWithKeys(fn (User $u) => [$u->id => $u->full_name])->all();
    }

    /** @return array{label: string, color: string, tooltip: ?string} */
    private function slaState(Ticket $t): array
    {
        if ($t->isClosed() || $t->isResolved()) {
            return ['label' => '—', 'color' => 'gray', 'tooltip' => null];
        }

        $due = $t->first_response_at === null ? $t->first_response_due_at : $t->resolution_due_at;
        if (! $due) {
            return ['label' => 'Sin plazo', 'color' => 'gray', 'tooltip' => null];
        }

        $now = now();
        $short = $due->diffForHumans($now, CarbonInterface::DIFF_ABSOLUTE, true);
        $tooltip = 'Vence: '.$due->format('d/m/Y H:i');

        if (app(TicketSlaService::class)->isBreached($t)) {
            return ['label' => 'Vencido · '.$short, 'color' => 'danger', 'tooltip' => $tooltip];
        }

        return $due->lte($now->copy()->addHours(self::SOON_HOURS))
            ? ['label' => 'Por vencer · '.$short, 'color' => 'warning', 'tooltip' => $tooltip]
            : ['label' => 'En plazo · '.$short, 'color' => 'success', 'tooltip' => $tooltip];
    }

    private function fail(string $message): void
    {
        Notification::make()->title($message)->danger()->send();
    }
}
