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
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use App\Models\ServiceRequestModel as ServiceRequest;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\SelectFilter;

use Filament\Tables\Table;
use Illuminate\Contracts\View\View;

use Filament\Tables\Actions\ActionGroup;
use Filament\Actions\StaticAction;

use Illuminate\Support\Facades\Mail;
use App\Mail\Operador\NotificationResultMail;
use App\Mail\Operador\NotificationStatusProcessMail;
use Filament\Forms\Get;

use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

use App\Services\ServiceRequests;
use Carbon\Carbon;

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
        $query = ServiceRequest::query()
            ->where('user_operador_id', Auth::user()->id)
            ->whereIn('status', ['Realizado','Cancelada','Cancelada por el cliente','No se presento']);

        // Filtrar por contrapartes asignadas si existen
        $assignedCounterparties = Auth::user()->getCounterpartiesValues();
        if (!empty($assignedCounterparties)) {
            $query->whereIn('counterparty', $assignedCounterparties);
        }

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
                    TextColumn::make('is_pep')->label('¿Es PEP?')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true)->badge()->color(fn (string $state): string => match ($state) {
                        'Sí' => 'danger',
                        'No' => 'success',
                        default => 'gray'
                    })->default('-'),
                    TextColumn::make('result_document')->label('Documento de resultado')->toggleable()->default('-')
                    ->formatStateUsing(fn ($record) => $record->result_document ? 'Ver Informe': '-')
                    ->action(
                        Action::make('modalresultdocument')
                        ->label('Informes de la solicitud')
                        ->icon('heroicon-o-eye')
                        ->color('success')
                        ->modalContent(fn ($record): View => view(
                            'livewire.module.modal.resultdocuments',
                            ['record' => $record],
                        ))->modalSubmitAction(false)->modalCancelAction(fn (StaticAction $action) => $action->label('Cerrar')),
                    ),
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

                    Action::make('Subir Informe')
                    ->icon('heroicon-o-document-arrow-up')
                    ->color('info')
                    ->form(function ($record) {
                        return [
                            FileUpload::make('archivo')
                            ->label('Informes')
                            ->disk('local')
                            ->visibility('public')
                            ->multiple()
                            ->required()
                            ->directory('ope-service-request')
                            ->maxFiles(10)
                            ->maxSize(50000),

                            TextInput::make('queries')
                            ->label('No. consulta')
                            ->required()
                            ->numeric()
                            ->reactive(),

                            textarea::make('comments')
                                ->label('observaciones'),
                        ];
                    })
                    ->action(function (array $data, $record) {
                        $date = $this->dateSeparate($record->created_at);
                        $folderPath = 'CONSULTORES/'.$record->user->company->name."/".$date['Y']."/".$date['m']."/".$record->identification_number;
                        $link = ServiceRequests::uploadFile($data['archivo'], $folderPath);
                        if(count($link) >=2)
                        {
                            $links = json_encode(array_values($link), JSON_UNESCAPED_SLASHES);
                        }else
                        {
                            $links = array_values($link)[0];
                        }
                        $service = $record->update([
                            'result_document'               =>  $links,
                            'operador_to_customer_comment'  => $data['comments'],
                        ]);
                        $this->dispatch('alert', [
                            'title' => 'Gracias!',
                            'text'  => 'Informe enviado exitosamente.',
                            'icon'  => 'success'
                        ]);

                        Mail::queue(new NotificationResultMail($record->code,$record,$data['queries']));
                    }),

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

    private function dateSeparate($created_at)
    {
        $date = Carbon::parse($created_at);

        return array(
            "Y" => $date->format('Y'),
            "m" => $date->format('m'),
            "d" => $date->format('d'),
        );
    }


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
