<?php

namespace App\Livewire\Admin\CounterpartyTypes;

use Livewire\Component;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Contracts\HasTable;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Table;
use App\Models\CounterpartyType;

use Illuminate\Support\Facades\Auth;

class CounterpartyTypesLivewire extends Component implements HasForms, HasTable
{
    use Tables\Concerns\InteractsWithTable;
    use InteractsWithTable;
    use InteractsWithForms;

    public function table(Table $table): Table
    {
        return $table
            ->query(CounterpartyType::query())
            ->defaultSort('sort_order', 'asc')
            ->columns([
                TextColumn::make('sort_order')->label('Orden')->sortable(),
                TextColumn::make('name')->label('Clave interna')->sortable()->searchable(),
                TextColumn::make('label')->label('Nombre visible')->sortable()->searchable(),
                TextColumn::make('active')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Activo' : 'Inactivo')
                    ->color(fn (bool $state): string => $state ? 'success' : 'warning')
                    ->sortable(),
                TextColumn::make('created_at')->sortable()->dateTime()->label('Fecha de creación'),
            ])
            ->filters([
                Filter::make('created_at')
                ->form([
                    Forms\Components\DatePicker::make('created_from')->label('Solicitado desde'),
                    Forms\Components\DatePicker::make('created_until')->label('Solicitado hasta')->default(now()),
                ])
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            $data['created_from'],
                            fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                        )
                        ->when(
                            $data['created_until'],
                            fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                        );
                })
            ])
            ->actions([
                Action::make('edit')
                ->label('editar')
                ->icon('heroicon-o-pencil')
                ->color('primary')
                ->url(fn ($record): string => route('admin.counterparty-types.edit', $record))
                ->visible(fn (): bool => Auth::user()->can('root.counterparty_types.edit')),
            ]);
    }

    protected $queryString = [
        'tableFilters',
        'tableSortColumn'       => ['default' => 'sort_order'],
        'tableSortDirection'    => ['default' => 'asc'],
        'tableSearchQuery'      => ['except' => ''],
    ];

    public function isTableSearchable(): bool
    {
        return true;
    }

    public function placeholder()
    {
        return <<<HTML
            <div>
                <div class="overflow-x-auto bg-white">
                    <table class="table w-full">
                        <thead>
                        <tr>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th><div class="h-4 bg-base-300 rounded animate-pulse"></div></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                        </tr>
                        <tr>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            HTML;
    }

    public function render()
    {
        return view('livewire.admin.counterparty-types.counterparty-types-livewire');
    }
}
