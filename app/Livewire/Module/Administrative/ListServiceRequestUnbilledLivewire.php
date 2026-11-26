<?php

namespace App\Livewire\Module\Administrative;

use Livewire\Component;

use App\Models\ServiceRequestModel as ServiceRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;

use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Components\TextInput;
use Filament\Actions\StaticAction;

class ListServiceRequestUnbilledLivewire extends Component implements HasForms, HasTable
{
    use Tables\Concerns\InteractsWithTable;
    use InteractsWithTable;
    use InteractsWithForms;


    protected function getTableQuery(): Builder
    {
        return ServiceRequest::query()
        ->where(function (Builder $query) {
            $query->where('status', 'Realizado')
            ->where('status_payment_supplier', 'Pendiente por pagar');
        });
    }

    // ================================
    // table() — LEGACY tipos de servicio: Poligrafia, Visita domiciliaria, Estudio de seguridad, Estudio de confiabilidad, Vetting, Investigaciones, Análisis financiero
    // ================================
    public function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())
            ->heading('SOLICITUDES SIN GESTIONAR')
            ->poll('5s')
            ->defaultSort('created_at', 'desc')
            ->columns(
                [
                    TextColumn::make('code')->label('Código')->sortable()->searchable()->toggleable(),
                    TextColumn::make('user.company.name')
                    ->description(fn ($record): string => $record->user->name." ".$record->user->lastname)
                    ->label('Cliente')->sortable()->searchable()->toggleable(),
                    TextColumn::make('type_service')->label('Tipo de servicio')->sortable()->searchable()->toggleable(),
                    TextColumn::make('name_of_the_evaluated')->label('Nombre del evaluado')->sortable()->searchable()->toggleable(),
                    TextColumn::make('identification_number')->label('Num. de identificación')->sortable()->searchable()->toggleable(),
                    TextColumn::make('date_end_service')->label('Fecha de finalización del servicio')->sortable()->searchable()->toggleable()->default('-'),
                    TextColumn::make('provider_visit.name')->label('proveedor de visita')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('date_of_visit')->label('Fecha de visita')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('date_of_visit_finalized')->label('Fecha de visita finalizado')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('provider_polygraphy.name')->label('proveedor de Poligrafia')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('date_of_polygraphy')->label('Fecha de poligrafia')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('date_of_polygraphy_finalized')->label('Fecha de poligrafia finalizado')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('workstation')->label('Cargo')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('phone_1')->label('Celular 1')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('phone_2')->label('Celular 2')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('address')->label('Dirección')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('city')->label('Ciudad')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('status_payment_supplier')->label('Estado')->badge()->sortable()->searchable()->toggleable()
                        ->color(fn (string $state): string => match ($state) {
                            'Pendiente por pagar'   => 'warning',
                            'Pagado'                => 'success',
                            'Contabilizado'         => 'info'
                        }),
                    TextColumn::make('result')->label('Resultado')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true)->default('-'),
                    TextColumn::make('is_pep')->label('¿Es PEP?')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true)->badge()->color(fn (string $state): string => match ($state) {
                        'Sí' => 'danger',
                        'No' => 'success',
                        default => 'gray'
                    })->default('-'),
                    TextColumn::make('result_document')->label('Documento de resultado')->toggleable(isToggledHiddenByDefault: true)->default('-')
                    ->formatStateUsing(fn ($record) => $record->result_document ? 'Ver Informe': '-')
                    ->url(fn( $record) => $record->result_document ? $record->result_document : null),
                    TextColumn::make('created_at')->sortable()->dateTime()->label('Fecha de solicitud')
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
                            fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                        )
                        ->when(
                            $data['created_until'],
                            fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                        );
                }),
                Filter::make('end_service_at')
                ->form([
                    Forms\Components\DatePicker::make('date_end_service_from')->label('Finalizado desde'),
                    Forms\Components\DatePicker::make('date_end_service_until')->label('Finalizado hasta'),
                ])
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            $data['date_end_service_from'],
                            fn (Builder $query, $date): Builder => $query->whereDate('date_end_service', '>=', $date),
                        )
                        ->when(
                            $data['date_end_service_until'],
                            fn (Builder $query, $date): Builder => $query->whereDate('date_end_service', '<=', $date),
                        );
                }),
                SelectFilter::make('type_service')
                    ->label('Tipo de servicio')
                    ->multiple()
                    ->options([
                        'Análisis financiero'       => 'Análisis financiero',
                        'Estudio de confiabilidad'  => 'Estudio de confiabilidad',
                        'Estudio de seguridad'      => 'Estudio de seguridad',
                        'Investigaciones'           => 'Investigaciones',
                        'Poligrafia'                => 'Poligrafia',
                        'Vetting'                   => 'Vetting',
                        'Visita domiciliaria'       => 'Visita domiciliaria',
                    ]),
                SelectFilter::make('user_id')
                    ->label('Cliente')
                    ->multiple()
                    ->options(
                        ServiceRequest::where('status_payment_supplier', 'Pendiente por pagar')
                        ->with('user')
                        ->get()
                        ->pluck('user.company.name','user_id')
                    ),
            ])
            ->actions([
                $this->actionGestion(),
                ActionGroup::make([
                    Action::make('modal')
                    ->label('ver información')
                    ->icon('heroicon-o-eye')
                    ->color('success')
                    ->modalContent(fn ($record): View => view(
                        'livewire.module.modal.info',
                        ['record' => $record],
                    ))->modalSubmitAction(false)->modalCancelAction(fn (StaticAction $action) => $action->label('Cerrar')),
                ])

            ]);
    // ================================
    // FIN table() — LEGACY
    // ================================
    }

    private function actionGestion()
    {
        return Action::make('Gestionar')
            ->label('Contabilizar')
            ->icon('heroicon-o-cog')
            ->color('info')
            ->form([
                TextInput::make('num_fact_supplier')
                ->label('Número de factura o cuenta de cobro del proveedor')
                ->numeric()
                ->required(),
                TextInput::make("num_siigo")
                ->label('Consecutivo de SIIGO')
                ->numeric()
                ->required(),
            ])
            ->action(function (array $data, $record) {
                $record->update([
                    'status_payment_supplier'     => 'Contabilizado',
                    'num_fact_supplier'           => $data['num_fact_supplier'],
                    'num_siigo'                   => $data['num_siigo'],
                    'date_modify_num_siigo'  => now(),
                ]);

            })->visible(function ($record){
                $estadosExcluidos = ['Pagado','Contabilizado'];
                return !in_array($record->status_payment_supplier, $estadosExcluidos);
            });
    }

    /**
     * Define las opciones de la barra de búsqueda.
     *
     * @return array
     */
    protected $queryString = [
        'tableFilters',
        'tableSortColumn'       => ['default' => 'created_at'],
        'tableSortDirection'    => ['default' => 'asc'],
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
        return view('livewire.module.administrative.list-service-request-unbilled-livewire');
    }
}
