<?php

namespace App\Livewire\Module\Operador;

use Livewire\Component;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Contracts\HasTable;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Tables\Concerns\InteractsWithTable;

use Filament\Tables\Filters\Filter;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use App\Models\ServiceRequestModel as ServiceRequest;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\SelectFilter;

use Filament\Tables\Table;
use Illuminate\Contracts\View\View;

use Filament\Forms\Components\RichEditor;
use Filament\Tables\Actions\ActionGroup;
use Filament\Actions\StaticAction;
// use GuzzleHttp\Psr7\ServerRequest;
use App\Mail\Operador\NotificationStatusProcessMail;
use Illuminate\Support\Facades\Mail;

class ListServiceRequestFinishedLivewire extends Component implements HasForms, HasTable
{
    use Tables\Concerns\InteractsWithTable;
    use InteractsWithTable;
    use InteractsWithForms;

    protected $listeners = ['refreshTable'];

    public function refreshTable()
    {
        $this->table = null;
    }

    protected function getTableQuery(): Builder
    {
        // return ServiceRequest::query()
        // ->where(function (Builder $query) {
        //     $query->where('status', 'Pendiente')
        //         ->whereNull('user_operador_id');
        // });

        $user_vettings = [
            "66ac9af0-e55e-434f-aab4-bf3ed13e5d2c",
            "9d114ce6-5c6e-4f76-98f7-87f1923ad91f"
        ];
        $query = ServiceRequest::query()
            //->where('user_operador_id', Auth::user()->id)
            ->whereIn('status', ['Realizado','Cancelada','Cancelada por el cliente','No se presento']);

        return $query;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())
            ->poll('5s')
            ->heading('SOLICITUDES REALIZADAS')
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
                    TextColumn::make('workstation')->label('Cargo')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('phone_1')->label('Celular 1')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('phone_2')->label('Celular 2')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('address')->label('Dirección')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('city')->label('Ciudad')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('status')->label('Estado')->badge()->sortable()->searchable()->toggleable()
                                            ->color(fn (string $state): string => match ($state) {
                                                'Pendiente'                         => 'info',
                                                'En proceso'                        => 'warning',
                                                'Realizada'                         => 'success',
                                                'Realizado'                         => 'success',
                                                'Cancelada'                         => 'danger',
                                                'Cancelado'                         => 'danger',
                                                'Cancelada por el cliente'          => 'danger',
                                                'Visita domiciliaria agendada'      => 'success',
                                                'Visita domiciliaria cancelada'     => 'danger',
                                                'Visita domiciliaria reprogramada'  => 'warning',
                                                'Poligrafia agendada'               => 'gray',
                                                'Poligrafia realizada'              => 'success',
                                                'Poligrafia reprogramada'           => 'warning',
                                                'Vetting realizado'                 => 'success',
                                                'No se presento'                    => 'gray',
                                            }),
                    TextColumn::make('result')->label('Resultado')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true)->default('-'),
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
                SelectFilter::make('user_id')
                ->label('Cliente')
                ->multiple()
                ->options(
                    ServiceRequest::where('status', 'Pendiente')
                    ->with('user')
                    ->get()
                    ->pluck('user.company.name','user_id')
                ),
            ])
            ->actions([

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
        return view('livewire.module.operador.list-service-request-finished-livewire');
    }
}
