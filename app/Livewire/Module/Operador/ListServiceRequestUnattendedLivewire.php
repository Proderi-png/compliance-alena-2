<?php

namespace App\Livewire\Module\Operador;

use App\Mail\Operador\NotificationRejected;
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
use App\Mail\Operador\NotificationStatusProcessMail;
use Illuminate\Support\Facades\Mail;

class ListServiceRequestUnattendedLivewire extends Component implements HasForms, HasTable
{
    use Tables\Concerns\InteractsWithTable;
    use InteractsWithTable;
    use InteractsWithForms;

    protected $listeners = ['refreshTable'];

    public function refreshTable()
    {
        $this->table = null; // Esto forzará a que la tabla se vuelva a renderizar
    }

    protected function getTableQuery(): Builder
    {
        return ServiceRequest::query()
            ->where(function (Builder $query) {
                $query->whereIn('status', ['Pendiente', 'Rechazada'])
                    ->whereNull('user_operador_id');
            });
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())
            ->poll('5s')
            ->heading('SOLICITUDES SIN ATENDER')
            ->defaultSort('updated_at', 'desc')
            ->columns(
                [
                    TextColumn::make('code')->label('Código')->sortable()->searchable()->toggleable(),
                    TextColumn::make('user.company.name')
                        ->description(fn($record): string => $record->user->name . " " . $record->user->lastname)
                        ->label('Cliente')->sortable()->searchable()->toggleable(),
                    TextColumn::make('type_service')->label('Tipo de servicio')->sortable()->searchable()->toggleable(),
                    TextColumn::make('type_document')->label('Tipo de documento')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('name_of_the_evaluated')->label('Nombre del evaluado')->sortable()->searchable()->toggleable(),
                    TextColumn::make('identification_number')->label('Num. de identificación')->sortable()->searchable()->toggleable(),
                    TextColumn::make('counterparty')->label('Contraparte')->sortable()->searchable(),
                    TextColumn::make('person_type')->label('Tipo de Persona')->sortable()->searchable(),
                    TextColumn::make('workstation')->label('Cargo')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('phone_1')->label('Celular 1')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('phone_2')->label('Celular 2')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('address')->label('Dirección')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('city')->label('Ciudad')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('status')->label('Estado')->badge()->sortable()->searchable()->toggleable()
                        ->color(fn(string $state): string => match ($state) {
                            'Pendiente'                         => 'info',
                            'En proceso'                        => 'warning',
                            'Realizada'                         => 'success',
                            'Realizado'                         => 'success',
                            'Cancelada'                         => 'danger',
                            'Rechazada'                         => 'danger',
                            'Cancelada por el cliente'          => 'danger',
                        }),
                    TextColumn::make('created_at')->sortable()->dateTime('d/m/y g:i A')->label('Fecha de solicitud'),
                    TextColumn::make('updated_at')->sortable()->dateTime('d/m/y g:i A')->label('Fecha de Actualización'),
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
                    }),
                SelectFilter::make('user_id')
                    ->label('Cliente')
                    ->multiple()
                    ->options(
                        ServiceRequest::where('status', 'Pendiente')
                            ->with('user')
                            ->get()
                            ->pluck('user.company.name', 'user_id')
                    ),
            ])
            ->actions([

                Action::make('assign')
                    ->label('Asignarme')
                    ->icon('heroicon-o-check')
                    ->button()
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Confirmar Asignación')
                    ->modalDescription('¿Desea asignarse esta solicitud?')
                    ->action(function ($record) {
                        $record->update(['status' => 'En proceso', 'user_operador_id' => Auth::user()->id]);
                        Mail::queue(new NotificationStatusProcessMail($record->code, $record));
                        session()->flash('success', 'Solicitud asignada exitosamente.');
                    }),

                ActionGroup::make([
                    Action::make('modal')
                        ->label('ver información')
                        ->icon('heroicon-o-eye')
                        ->color('success')
                        ->modalContent(fn($record): View => view(
                            'livewire.module.modal.info',
                            ['record' => $record],
                        ))->modalSubmitAction(false)->modalCancelAction(fn(StaticAction $action) => $action->label('Cerrar')),

                    Action::make('reset')
                        ->label('Devolver al Inicio')
                        ->icon('heroicon-o-arrow-uturn-left')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->modalHeading('Devolver solicitud al estado inicial')
                        ->modalDescription('¿Está seguro que desea devolver esta solicitud al estado inicial? Se reiniciarán todos los cambios.')
                        ->action(function ($record) {
                            $record->update([
                                'status' => 'Pendiente',
                                'user_operador_id' => null,
                                'operador_to_customer_comment' => null,
                            ]);
                            Mail::queue(new NotificationStatusProcessMail($record->code, $record));
                            session()->flash('success', 'Solicitud devuelta al estado inicial exitosamente.');
                        }),

                    Action::make('cancel')
                        ->label('cancelar')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->form([
                            RichEditor::make('comments')
                                ->toolbarButtons([])
                                ->required()
                                ->label('Motivo de cancelación')
                        ])
                        ->action(function (array $data, $record) {
                            $record->update(
                                [
                                    'status' => 'Cancelada',
                                    'operador_to_customer_comment' => $data['comments'],
                                    'user_operador_id' => Auth::user()->id
                                ]
                            );
                            Mail::queue(new NotificationStatusProcessMail($record->code, $record));
                        }),
                    Action::make('Rechazar')
                        ->label('Rechazar solicitud')
                        ->hidden(
                            fn($record) => $record->status !== 'Pendiente'
                        )
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->form([
                            RichEditor::make('comments')
                                ->toolbarButtons([])
                                ->required()
                                ->label('Motivo del Rechazo')
                        ])
                        ->action(function (array $data, $record) {

                            $record->update(
                                [
                                    'status' => 'Rechazada',
                                    'operador_to_customer_comment' => strip_tags($data['comments']),
                                ]
                            );
                            Mail::queue(new NotificationRejected($record->code, $record));
                        })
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
        return view('livewire.module.operador.list-service-request-unattended-livewire');
    }
}
