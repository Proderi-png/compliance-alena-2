<?php

namespace App\Livewire\Support\Client;

use App\Enums\Support\TicketPriority;
use App\Enums\Support\TicketStatus;
use App\Models\Support\Category;
use App\Models\Support\Ticket;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Lista de tickets del cliente. El alcance (requester_id) se fija en la consulta base,
 * por lo que ningún filtro ni búsqueda puede mostrar tickets ajenos.
 */
class TicketList extends Component implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Ticket::query()
                ->ownedBy(Auth::user())
                ->with(['category:id,name']))
            ->defaultSort('last_activity_at', 'desc')
            ->columns([
                TextColumn::make('code')->label('Código')->sortable()->searchable()
                    ->placeholder(fn (Ticket $record): string => '#'.$record->getKey()),
                TextColumn::make('subject')->label('Asunto')->searchable()->limit(60)
                    ->tooltip(fn (Ticket $record): string => $record->subject),
                TextColumn::make('category.name')->label('Categoría')->sortable(),
                TextColumn::make('status')->label('Estado')->badge()->sortable()
                    ->formatStateUsing(fn (TicketStatus $state): string => $state->label())
                    ->color(fn (TicketStatus $state): string => $state->color()),
                TextColumn::make('priority')->label('Prioridad')->badge()->placeholder('Sin definir')->sortable()
                    ->formatStateUsing(fn (?TicketPriority $state): string => $state?->label() ?? 'Sin definir')
                    ->color(fn (?TicketPriority $state): string => $state?->color() ?? 'gray'),
                TextColumn::make('assigned_to')->label('Atención')
                    ->formatStateUsing(fn ($state): string => $state ? 'Asignado' : 'Sin asignar')
                    ->placeholder('Sin asignar'),
                TextColumn::make('created_at')->label('Creado')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Estado')->multiple()
                    ->options(collect(TicketStatus::cases())->mapWithKeys(fn (TicketStatus $s) => [$s->value => $s->label()])->all()),
                SelectFilter::make('category_id')->label('Categoría')->multiple()
                    ->options(fn (): array => Category::query()->orderBy('name')->pluck('name', 'id')->all()),
            ])
            ->actions([
                Action::make('ver')->label('Ver')->icon('heroicon-o-eye')
                    ->url(fn (Ticket $record): string => route('support.client.show', $record)),
            ])
            ->recordUrl(fn (Ticket $record): string => route('support.client.show', $record))
            ->emptyStateHeading('Aún no tienes tickets')
            ->emptyStateDescription('Usa el botón flotante de soporte para crear tu primera solicitud.')
            ->paginated([10, 25, 50]);
    }

    /** Al crear un ticket desde el botón flotante la lista se vuelve a cargar sola. */
    #[On('support-ticket-created')]
    public function refreshList(): void
    {
    }

    public function render(): View
    {
        return view('livewire.support.client.ticket-list');
    }
}
