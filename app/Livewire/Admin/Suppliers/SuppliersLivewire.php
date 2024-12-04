<?php

namespace App\Livewire\Admin\Suppliers;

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
use App\Models\ProviderModel;

use Filament\Tables\Actions\BulkAction;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class SuppliersLivewire extends Component implements HasForms, HasTable
{
    use Tables\Concerns\InteractsWithTable;
    use InteractsWithTable;
    use InteractsWithForms;


    public function table(Table $table): Table
    {
        return $table
            ->query(ProviderModel::query())
            ->defaultSort('created_at', 'desc')
            ->columns([
                    TextColumn::make('type')->label('Tipo de identificación')->sortable()->searchable()->toggleable(),
                    TextColumn::make('identification_number')->label('Numero de identificación')->sortable()->searchable()->toggleable(),
                    TextColumn::make('name')->label('Nombre')->sortable()->searchable()->toggleable(),
                    TextColumn::make('email')->label('correo')->sortable()->searchable()->toggleable(),
                    TextColumn::make('phone')->label('Teléfono')->sortable()->searchable()->toggleable(),
                    TextColumn::make('country')->label('Departamento')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('city')->label('Ciudad')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('services')->label('Servicios')->sortable()->searchable()->toggleable()
                    ->formatStateUsing(function ($state, $record) {
                        // Obtener el valor de 'services' desde el modelo para aplicar correctamente el cast
                        $servicesArray = $record->getAttribute('services');

                        // Verificar si es un array y obtener solo las claves
                        if (is_array($servicesArray)) {
                            return implode(', ', array_keys($servicesArray));
                        }

                        // Retornar un string vacío si no es un array
                        return '';
                    }),
                    TextColumn::make('arl')->label('ARL')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('contract')->copyable()->limit(10)->label('Url Contrato')->sortable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('status')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        '1' => 'Activo',
                        '2' => 'Inactivo',
                        default => 'Inactivo',
                    })
                    ->label('Estado')->badge()->sortable()->searchable()->toggleable()
                        ->color(fn (string $state): string => match ($state) {
                            '1' => 'success',
                            '0' => 'warning',
                        }),
                    TextColumn::make('created_at')->sortable()->dateTime()->label('Fecha de creación')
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
                ->url(fn ($record): string => route('admin.suppliers.edit', $record))
                ->visible(fn (): bool => Auth::user()->can('operador.provider.edit')),
            ]);
    }


    /**
     * Define las opciones de la barra de búsqueda.
     *
     * @return array
     */
    protected $queryString = [
        'tableFilters',
        'tableSortColumn'       => ['default' => 'created_at'],
        'tableSortDirection'    => ['default' => 'desc'],
        'tableSearchQuery'      => ['except' => ''],
    ];

    /**
     * Indica si la tabla es buscable.
     *
     * @return bool
     */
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
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                        </tr>
                        <tr>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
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
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                        </tr>
                        <tr>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                        </tr>
                        <tr>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td></td>
                            <td></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        </tbody>
                    </table>
                </div>

            </div>
            HTML;
    }
    public function render()
    {
        return view('livewire.admin.suppliers.suppliers-livewire');
    }
}
