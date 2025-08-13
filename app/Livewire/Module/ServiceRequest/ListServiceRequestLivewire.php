<?php

namespace App\Livewire\Module\ServiceRequest;

use Carbon\Carbon;
use Livewire\Component;

use App\Exports\ServiceRequestExport;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Contracts\HasTable;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Tables\Concerns\InteractsWithTable;

use Filament\Tables\Filters\Filter;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use App\Models\ServiceRequestModel as ServiceRequest;
use App\Models\User;
use Filament\Tables\Actions\Action;

use Filament\Tables\Table;
use Filament\Actions\StaticAction;

class ListServiceRequestLivewire extends Component implements HasForms, HasTable
{
    use Tables\Concerns\InteractsWithTable;
    use InteractsWithTable;
    use InteractsWithForms;


    /**
     * Devuelve la consulta de la tabla para mostrar en la lista.
     *
     * @return Builder
     */
    protected function getTableQuery(): Builder
    {
        $user_operator = ["9dbd1a4f-92bc-4307-b0c4-b66f5cea5790", "9dbd197c-1d3c-4486-bff5-f1ef217fa630", "9dbd1c11-1074-460f-8f8d-8d8513685259"];
        $query = ServiceRequest::query()->whereIn('status', ['Pendiente', 'En proceso', 'Realizada', 'Realizado', 'Cancelada', 'Cancelado', 'Cancelada por el cliente', 'Intensificada', 'Rechazada']);


        $activeCompanyId = session('active_company_id');

        if ($activeCompanyId and Auth::user()->hasRole('Oficial de Cumplimiento')) {
            $usersInCompany = User::whereHas('company', function ($q) use ($activeCompanyId) {
                $q->where('companies.id', $activeCompanyId);
            })->pluck('id');
            $query->whereIn('user_id', $usersInCompany);
        } elseif (Auth::user()->hasRole('Admin')) {
            $usersInCompany = User::whereHas('company', function ($q) {
                $q->where('companies.id', Auth::user()->company_id);
            })->pluck('id');
            $query->whereIn('user_id', $usersInCompany);
        } else {
            if (in_array(Auth::user()->id, $user_operator)) {
                $query->whereIn('user_operador_id', $user_operator);
            } else {
                $query->where('user_id', Auth::user()->id);
            }
        }
        return $query;
    }


    public function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())
            ->poll('10s')
            ->defaultSort('created_at', 'desc')
            ->columns(
                [
                    TextColumn::make('code')->label('Código')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('user.company.name')
                        ->visible(fn() => auth()->user()->hasRole('Oficial de Cumplimiento') || auth()->user()->hasRole('Admin'))
                        ->description(fn($record): string => $record->user->name . " " . $record->user->lastname)
                        ->label('Usuario')->sortable()->searchable()->toggleable(),
                    TextColumn::make('type_service')->label('Tipo de servicio')->sortable()->searchable()->toggleable(),
                    TextColumn::make('type_document')->label('Tipo de documento')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('name_of_the_evaluated')->label('Nombre del evaluado')->sortable()->searchable()->toggleable(),
                    TextColumn::make('counterparty')->label('Contraparte')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('person_type')->label('Tipo de Persona')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('identification_number')->label('Num. de identificación')->sortable()->searchable()->toggleable(),
                    TextColumn::make('workstation')->label('Cargo')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('phone_1')->label('Celular 1')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('phone_2')->label('Celular 2')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('address')->label('Dirección')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('city')->label('Ciudad')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('status')->label('Estado')->badge()->sortable()->searchable()->toggleable()
                        ->color(fn(string $state): string => match ($state) {
                            'Pendiente' => 'info',
                            'En proceso' => 'warning',
                            'Realizada' => 'success',
                            'Realizado' => 'success',
                            'Cancelada' => 'danger',
                            'Cancelado' => 'danger',
                            'Cancelada por el cliente' => 'danger',
                            'Rechazada' => 'danger',
                            'Intensificada' => 'warning'
                        }),
                    TextColumn::make('result')->label('Resultado')->sortable()->searchable()->toggleable()->default('-'),
                    TextColumn::make('result_document')->label('Documento de resultado')->toggleable()->default('-')
                        ->formatStateUsing(fn($record) => $record->result_document ? 'Ver Informe' : '-')
                        ->action(
                            Action::make('modalresultdocument')
                                ->label('Informes de la solicitud')
                                ->icon('heroicon-o-eye')
                                ->color('success')

                                ->modalContent(fn($record): View => view(
                                    'livewire.module.modal.resultdocuments',
                                    ['record' => $record, 'concept_document' => $record->concept_document],
                                ))->modalSubmitAction(false)->modalCancelAction(fn(StaticAction $action) => $action->label('Cerrar')),
                        ),
                    TextColumn::make('operador_to_customer_comment')->label('Observaciones')->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('created_at')->sortable()->dateTime()->label('Fecha de solicitud'),
                    TextColumn::make('updated_at')
                        ->label('Vencimiento')
                        ->badge() // Habilitar el diseño tipo badge
                        ->formatStateUsing(function ($record) {
                            if (!$record->created_at) {
                                return 'Sin información'; // Estado por defecto si `created_at` es nulo
                            }

                            $fechaCreacion = Carbon::parse($record->created_at);
                            $fechaActual = Carbon::now();
                            $diferenciaMeses = $fechaCreacion->diffInMonths($fechaActual);

                            if ($diferenciaMeses >= 12) {
                                return 'Vencido';
                            } elseif ($diferenciaMeses >= 9) {
                                return 'Próximo a vencer';
                            }

                            return 'Vigente';
                        })
                        ->colors([
                            'danger' => fn($state) => $state === 'Vencido',
                            'warning' => fn($state) => $state === 'Próximo a vencer',
                            'success' => fn($state) => $state === 'Vigente',
                            'secondary' => fn($state) => $state === 'Sin información',
                        ])
                ]
            )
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
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    })
            ])
            ->bulkActions([
                BulkAction::make('export')
                    ->label('Exportar en Excel')
                    ->color('gray')
                    ->action(function (Collection $records) {
                        return Excel::download(new ServiceRequestExport($records), 'Solicitudes de servicio - ' . now() . '.xlsx');
                    })
                    ->icon('heroicon-o-arrow-down-tray')
            ])
            ->actions([
                Action::make('edit')
                    ->label('editar')
                    ->icon('heroicon-o-pencil')
                    ->color('primary')
                    ->url(fn($record): string => route('ope.service-request.edit', $record->id))
                    ->hidden(fn($record): bool => !in_array($record->status, ['Pendiente', 'Rechazada'])),
                Action::make('cancel')
                    ->label('cancelar')
                    ->requiresConfirmation()
                    ->icon('heroicon-o-x-circle')
                    ->color('primary')
                    ->hidden(fn($record): bool => $record->status !== 'Pendiente')
                    ->action(fn($record) => $record->update(['status' => 'Cancelada por el cliente'])),
                Action::make('modal')
                    ->label('ver información')
                    ->icon('heroicon-o-eye')
                    ->color('success')
                    ->modalContent(fn($record): View => view(
                        'livewire.module.modal.info',
                        ['record' => $record],
                    ))->modalSubmitAction(false)->modalCancelAction(fn(StaticAction $action) => $action->label('Cerrar')),
            ]);
    }


    /**
     * Define las opciones de la barra de búsqueda.
     *
     * @return array
     */
    protected $queryString = [
        'tableFilters',
        'tableSortColumn' => ['default' => 'created_at'],
        'tableSortDirection' => ['default' => 'desc'],
        'tableSearchQuery' => ['except' => ''],
    ];

    /**
     * Define las acciones masivas disponibles en la tabla.
     *
     * @return array
     */
    // protected function getTableBulkActions(): array
    // {
    //     return [
    //         BulkAction::make('export')
    //             ->label('Exportar en Excel')
    //             ->color('success')
    //             ->action(function (Collection $records) {
    //                 return Excel::download(new ServiceRequestExport($records), 'Solicitudes de servicio - ' . now() . '.xlsx');
    //             })
    //             ->icon('heroicon-o-arrow-down-tray')
    //     ];
    // }

    /**
     * Define los filtros de la tabla.
     *
     * @return array
     */
    // protected function getTableFilters(): array
    // {
    //     return [
    //         Filter::make('created_at')
    //             ->form([
    //                 Forms\Components\DatePicker::make('created_from')->label('Solicitado desde'),
    //                 Forms\Components\DatePicker::make('created_until')->label('Solicitado hasta')->default(now()),
    //             ])
    //             ->query(function (Builder $query, array $data): Builder {
    //                 return $query
    //                     ->when(
    //                         $data['created_from'],
    //                         fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
    //                     )
    //                     ->when(
    //                         $data['created_until'],
    //                         fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
    //                     );
    //             }),

    //         // MultiSelectFilter::make('Estado')
    //         //     ->options([
    //         //         'Pendiente' => 'Pendiente',
    //         //         'Realizada' => 'Realizada',
    //         //         'Cancelada' => 'Cancelada',
    //         //     ])->column('status'),

    //         // MultiSelectFilter::make('Tipo de servicio')
    //         //     ->options([
    //         //         'Poligrafia'                => 'Poligrafia',
    //         //         'Vetting'                   => 'Vetting',
    //         //         'Visita domiciliaria'       => 'Visita domiciliaria',
    //         //         'Análisis financiero'       => 'Análisis financiero',
    //         //         'Investigaciones'           => 'Investigaciones',
    //         //         'Estudio de seguridad'      => 'Estudio de seguridad',
    //         //         'Estudio de confiabilidad'  => 'Estudio de confiabilidad',
    //         //     ])->column('type_service')
    //     ];
    // }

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

    /**
     * Renderiza la vista del componente.
     *
     * @return View
     */
    public function render()
    {
        return view('livewire.module.servicerequest.list-service-request-livewire');
    }
}
