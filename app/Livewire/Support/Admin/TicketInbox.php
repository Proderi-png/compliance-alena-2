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
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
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
use Livewire\Component;

/**
 * Bandejas del equipo: sin asignar, mis tickets y todos. Nunca incluye los tickets
 * que el propio usuario creó (la policy le impide atenderlos).
 */
class TicketInbox extends Component implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    public const MODES = ['unassigned', 'mine', 'all'];

    #[Locked]
    public string $mode = 'unassigned';

    public function mount(string $mode = 'unassigned'): void
    {
        abort_unless(in_array($mode, self::MODES, true), 404);
        $this->mode = $mode;
        $this->authorizeMode();
    }

    public function table(Table $table): Table
    {
        $this->authorizeMode();

        return $table
            ->query(fn (): Builder => $this->baseQuery())
            ->defaultSort('created_at', 'asc')
            ->columns([
                TextColumn::make('code')->label('Código')->sortable()->searchable()
                    ->placeholder(fn (Ticket $record): string => '#'.$record->getKey()),
                TextColumn::make('subject')->label('Asunto')->searchable()->limit(50)
                    ->tooltip(fn (Ticket $record): string => $record->subject),
                TextColumn::make('requester.full_name')->label('Solicitante'),
                TextColumn::make('category.name')->label('Categoría')->sortable(),
                TextColumn::make('status')->label('Estado')->badge()->sortable()
                    ->formatStateUsing(fn (TicketStatus $state): string => $state->label())
                    ->color(fn (TicketStatus $state): string => $state->color()),
                TextColumn::make('priority')->label('Prioridad')->badge()->placeholder('Sin definir')->sortable()
                    ->formatStateUsing(fn (?TicketPriority $state): string => $state?->label() ?? 'Sin definir')
                    ->color(fn (?TicketPriority $state): string => $state?->color() ?? 'gray'),
                TextColumn::make('agent.full_name')->label('Agente')->placeholder('Sin asignar')
                    ->visible($this->mode !== 'mine'),
                TextColumn::make('sla')->label('SLA')->badge()
                    ->state(fn (Ticket $record): string => $this->slaState($record)['label'])
                    ->color(fn (Ticket $record): string => $this->slaState($record)['color'])
                    ->tooltip(fn (Ticket $record): ?string => $this->slaState($record)['tooltip']),
                TextColumn::make('created_at')->label('Creado')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Estado')->multiple()
                    ->options(collect(TicketStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])->all()),
                SelectFilter::make('category_id')->label('Categoría')->multiple()
                    ->options(fn (): array => Category::query()->orderBy('name')->pluck('name', 'id')->all()),
            ])
            ->actions([
                Action::make('ver')->label('Ver')->icon('heroicon-o-eye')
                    ->url(fn (Ticket $record): string => route('support.admin.show', $record)),
                Action::make('tomar')->label('Asignarme')->icon('heroicon-o-hand-raised')->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Ticket $record): bool => Gate::allows('selfAssign', $record))
                    ->action(fn (Ticket $record) => $this->selfAssign($record)),
                Action::make('reasignar')->label('Reasignar')->icon('heroicon-o-arrows-right-left')->color('warning')
                    ->visible(fn (Ticket $record): bool => Gate::allows('assign', $record))
                    ->form(fn (Ticket $record): array => [
                        Select::make('agent_id')->label('Agente')->required()->searchable()
                            ->options(fn (): array => $this->agentOptions($record)),
                    ])
                    ->action(fn (Ticket $record, array $data) => $this->reassign($record, (string) $data['agent_id'])),
            ])
            ->recordUrl(fn (Ticket $record): string => route('support.admin.show', $record))
            ->emptyStateHeading('No hay tickets en esta bandeja')
            ->paginated([10, 25, 50]);
    }

    public function render(): View
    {
        return view('livewire.support.admin.ticket-inbox');
    }

    private function baseQuery(): Builder
    {
        $user = Auth::user();

        $query = Ticket::query()
            ->with(['category:id,name', 'agent:id,name,lastname', 'requester:id,name,lastname'])
            ->where('requester_id', '!=', $user->getKey());

        return match ($this->mode) {
            'mine' => $query->assignedTo($user),
            'unassigned' => $query->unassigned(),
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
        if ($t->isClosed()) {
            return ['label' => '—', 'color' => 'gray', 'tooltip' => null];
        }

        $breached = app(TicketSlaService::class)->isBreached($t);
        $due = $t->first_response_at === null ? $t->first_response_due_at : $t->resolution_due_at;
        $tooltip = $due ? 'Vence: '.$due->format('d/m/Y H:i') : null;

        return $breached
            ? ['label' => 'Vencido', 'color' => 'danger', 'tooltip' => $tooltip]
            : ($due ? ['label' => 'En plazo', 'color' => 'success', 'tooltip' => $tooltip]
                : ['label' => 'Sin plazo', 'color' => 'gray', 'tooltip' => null]);
    }

    private function fail(string $message): void
    {
        Notification::make()->title($message)->danger()->send();
    }
}

