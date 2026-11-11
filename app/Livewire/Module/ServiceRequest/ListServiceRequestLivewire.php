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
use App\Services\ServiceRequests;
use App\Mail\Operador\NotificationDdiDocumentsMail;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use Filament\Tables\Actions\Action;

use Filament\Tables\Table;
use Filament\Actions\StaticAction;
use Filament\Tables\Actions\ActionGroup;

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
        // $user_operator = ["9dbd1a4f-92bc-4307-b0c4-b66f5cea5790", "9dbd197c-1d3c-4486-bff5-f1ef217fa630", "9dbd1c11-1074-460f-8f8d-8d8513685259"];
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

            // Filtrar por contrapartes asignadas si existen
            $assignedCounterparties = Auth::user()->getCounterpartiesValues();
            if (!empty($assignedCounterparties)) {
                $query->whereIn('counterparty', $assignedCounterparties);
            }
        } else {
            // Para Operadores: ven solo sus propias solicitudes
            // Para otros roles: ven solo sus propias solicitudes
            if (Auth::user()->hasRole('Operador')) {
                $query->where('user_operador_id', Auth::user()->id);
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
                    TextColumn::make('is_pep')->label('¿Es PEP?')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true)->badge()->color(fn (string $state): string => match ($state) {
                        'Sí' => 'danger',
                        'No' => 'success',
                        default => 'gray'
                    })->default('-'),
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
                ActionGroup::make([
                    Action::make('modal')
                        ->label('Información Relevante ')
                        ->icon('heroicon-o-eye')
                        ->color('success')
                        ->modalWidth('6xl')
                        ->modalContent(fn($record): View => view(
                            'livewire.module.modal.info',
                            ['record' => $record],
                        ))->modalSubmitAction(false)->modalCancelAction(fn(StaticAction $action) => $action->label('Cerrar')),
                    Action::make('edit')
                        ->label('editar')
                        ->icon('heroicon-o-pencil')
                        ->color('primary')
                        ->url(fn($record): string => route('ope.service-request.edit', $record->id))
                        ->hidden(fn($record): bool => !in_array($record->status, ['Pendiente', 'Rechazada'])),
                    Action::make('ddiAdditionalDocs')
                        ->label('Adjuntar documentos adicionales')
                        ->icon('heroicon-o-paper-clip')
                        ->color('warning')
                        ->hidden(fn($record): bool => $record->status !== 'Intensificada'
                            || blank($record->ddi_requested_docs)
                            || $record->ddi_docs_uploaded_at !== null)
                        ->modalHeading('Adjuntar documentos adicionales')
                        ->modalDescription(fn($record): string => 'Documentos solicitados: ' . $record->ddi_requested_docs)
                        ->form([
                            Forms\Components\FileUpload::make('files')
                                ->label('Documentos')
                                ->helperText('Formatos: PDF, Word, Excel, PowerPoint (máx. 20MB cada uno). Solo se puede adjuntar una vez.')
                                ->disk('local')
                                ->visibility('public')
                                ->directory('due_diligences')
                                ->multiple()
                                ->required()
                                ->maxSize(20000)
                                ->acceptedFileTypes(['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/msword', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation', 'image/jpeg', 'image/png', 'application/zip', 'application/x-zip-compressed', 'application/x-rar-compressed', 'application/vnd.rar']),
                        ])
                        ->action(function ($record, array $data) {
                            $record->refresh();
                            if ($record->status !== 'Intensificada' || blank($record->ddi_requested_docs) || $record->ddi_docs_uploaded_at !== null) {
                                return;
                            }

                            $folderPath = 'CONSULTORES/' . $record->user->company->name . '/' . date('Y') . '/' . date('m') . '/' . $record->name_of_the_evaluated . '/Formatos';
                            try {
                                $links = ServiceRequests::uploadFile(array_values($data['files']), $folderPath);
                            } catch (\Throwable $e) {
                                \Log::error('Error subiendo documentos adicionales DDI', ['id' => $record->id, 'error' => $e->getMessage()]);
                                Notification::make()->title('No se pudieron subir los documentos. Intente de nuevo.')->danger()->send();
                                return;
                            }

                            $paths = array_values(array_filter((array) $links, 'is_string'));
                            if (empty($paths)) {
                                Notification::make()->title('No se pudieron guardar los documentos. Intente de nuevo.')->danger()->send();
                                return;
                            }

                            $formats = is_array($record->formats) ? $record->formats : [];
                            $formats['ddi_additional_files'] = $paths;

                            $record->update([
                                'formats'              => $formats,
                                'ddi_docs_uploaded_at' => now(),
                            ]);

                            if ($record->userOperator?->email) {
                                Mail::queue(new NotificationDdiDocumentsMail($record));
                            }

                            Notification::make()->title('Documentos adjuntados correctamente')->success()->send();
                        }),
                    Action::make('cancel')
                        ->label('cancelar')
                        ->requiresConfirmation()
                        ->icon('heroicon-o-x-circle')
                        ->color('primary')
                        ->hidden(fn($record): bool => $record->status !== 'Pendiente')
                        ->action(fn($record) => $record->update(['status' => 'Cancelada por el cliente'])),
                ])
                    ->button()
                    ->label('Acciones')
                    ->hidden(fn(): bool => auth()->user()->hasRole('lider'))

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
     * Define los filtros de la tabla.
     *
     * @return array
     */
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
