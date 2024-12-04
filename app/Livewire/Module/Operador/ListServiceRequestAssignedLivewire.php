<?php

namespace App\Livewire\Module\Operador;

use Livewire\Component;
use App\Services\ServiceRequests;
use App\Models\ProviderModel;
use App\Models\ServiceRequestModel as ServiceRequest;
use App\Mail\Operador\NotificationPolygraphyMail;
use App\Mail\Operador\NotificationResultMail;
use App\Mail\Operador\NotificationStatusProcessMail;
use App\Mail\Operador\NotificationVisitMail;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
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
use Filament\Forms\Get;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

use Filament\Actions\StaticAction;
use Illuminate\Support\Facades\Mail;
use App\Traits\FormCustomTrait;


class ListServiceRequestAssignedLivewire extends Component implements HasForms, HasTable
{
    use Tables\Concerns\InteractsWithTable;
    use InteractsWithTable;
    use InteractsWithForms;
    use FormCustomTrait;

    protected function getTableQuery(): Builder
    {
        $user_vettings = [
            "66ac9af0-e55e-434f-aab4-bf3ed13e5d2c",
            "9d114ce6-5c6e-4f76-98f7-87f1923ad91f"
        ];
        $query = ServiceRequest::query()
            //->where('user_operador_id', Auth::user()->id)
            ->whereIn('status', ['En proceso','Visita domiciliaria agendada','Visita domiciliaria cancelada','Visita domiciliaria reprogramada','Poligrafia agendada','Poligrafia realizada','Poligrafia reprogramada','Vetting realizado']);

        return $query;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())
            ->heading('SOLICITUDES ASIGNADOS')
            ->poll('5s')
            ->defaultSort('created_at', 'desc')
            ->columns(
                [
                    TextColumn::make('code')->label('Código')->sortable()->searchable()->toggleable(),
                    TextColumn::make('user.company.name')
                    ->description(fn ($record): string => $record->user->name." ".$record->user->lastname)
                    ->label('Cliente')->sortable()->searchable()->toggleable(),
                    TextColumn::make('type_service')->label('Tipo de servicio')->sortable()->searchable()->toggleable(),
                    TextColumn::make('type_document')->label('Tipo de documento')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('name_of_the_evaluated')->label('Nombre del evaluado')->sortable()->searchable()->toggleable(),
                    TextColumn::make('identification_number')->label('Num. de identificación')->sortable()->searchable()->toggleable(),
                    TextColumn::make('counterparty')->label('Contra Parte')->sortable()->searchable(),
                    TextColumn::make('person_type')->label('Tipo de Persona')->sortable()->searchable(),
                    TextColumn::make('provider_visit.name')->label('proveedor de visita')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('date_of_visit')->label('Fecha de visita')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('provider_polygraphy.name')->label('proveedor de Poligrafia')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('date_of_polygraphy')->label('Fecha de poligrafia')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('workstation')->label('Cargo')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('phone_1')->label('Celular 1')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('phone_2')->label('Celular 2')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('address')->label('Dirección')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('city')->label('Ciudad')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('vettingRequest.cost_center')->label('Centro de costo')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('status')->label('Estado')->badge()->sortable()->searchable()->toggleable()
                                            ->color(fn (string $state): string => match ($state) {
                                                'Pendiente'                         => 'info',
                                                'En proceso'                        => 'warning',
                                                'Realizado'                         => 'success',
                                                'Realizada'                         => 'success',
                                                'Cancelada'                         => 'danger',
                                                'Cancelado'                         => 'danger',
                                                'Cancelada por el cliente'          => 'danger',
                                                'Visita domiciliaria agendada'      => 'success',
                                                'Visita domiciliaria cancelada'     => 'danger',
                                                'Visita domiciliaria reprogramada'  => 'warning',
                                                'Poligrafia agendada'               => 'success',
                                                'Poligrafia realizada'              => 'success',
                                                'Poligrafia reprogramada'           => 'warning',
                                                'Vetting realizado'                 => 'success',
                                                'No se presento'                    => 'danger',
                                            }),
                    TextColumn::make('result')->label('Resultado')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true)->default('-'),
                    TextColumn::make('customer_comment')->label('Comentario del cliente')->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('date_end_service')->label('Fecha de terminado el servicio')->toggleable(isToggledHiddenByDefault: true),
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
                    Forms\Components\DatePicker::make('created_until')->label('Solicitado hasta'),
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
                SelectFilter::make('status')
                    ->label('Estado')
                    ->multiple()
                    ->options([
                        'En proceso'                        => 'En proceso',
                        'Realizado'                         => 'Realizado',
                        'Visita domiciliaria agendada'      => 'Visita domiciliaria agendada',
                        'Visita domiciliaria cancelada'     => 'Visita domiciliaria cancelada',
                        'Visita domiciliaria reprogramada'  => 'Visita domiciliaria reprogramada',
                        'Poligrafia agendada'               => 'Poligrafia agendada',
                        'Poligrafia realizada'              => 'Poligrafia realizada',
                        'Poligrafia reprogramada'           => 'Poligrafia reprogramada',
                        'Cancelada'                         => 'Cancelada',
                        'Cancelada por el cliente'          => 'Cancelada por el cliente',
                        'Vetting realizado'                 => 'Vetting realizado',
                        'No se presento'                    => 'No se presento',
                    ]),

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

                    Action::make('edit')
                        ->label('editar')
                        ->icon('heroicon-o-pencil')
                        ->color('primary')
                        ->url(fn ($record): string  => route('ope.service-request.edit', $record->id))
                        ->hidden(fn ($record): bool => $record->status !== 'Pendiente'),

                    Action::make('cancel')
                        ->label('cancelar')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->form([
                            RichEditor::make('comments')
                            ->required()
                            ->label('Motivo de cancelación')
                        ])
                        ->action(function(array $data, $record){
                            $record->update(
                                ['status'                       => 'Cancelada',
                                'operador_to_customer_comment'  => $data['comments']
                            ]);
                            Mail::queue(new NotificationStatusProcessMail($record->code,$record));
                        })
                        ->hidden(fn ($record) => $record->status === 'Cancelada' || $record->status === 'Cancelada por el cliente' || $record->status === 'Realizado' || $record->status === 'No se presento'),
                ])

            ]);
    }

    private function actionGestion()
    {
        return Action::make('Gestionar')
                    ->icon('heroicon-o-cog')
                    ->color('info')
                    ->form(function ($record) {
                        switch ($record->type_service) {
                            case 'Poligrafia':
                                return $this->formPolygraphy($record->status);
                            break;

                            case 'Vetting':
                                return $this->formVetting($record->status);
                            break;
                            case 'Debida Diligencia':
                                return $this->formVetting($record->status);
                            break;

                            case 'Visita domiciliaria':
                                return $this->formVisitaDomiciliaria($record->status);
                            break;

                            case 'Análisis financiero':
                                return $this->formAnalisisFinanciero($record->status);
                            break;

                            case 'Estudio de confiabilidad':
                                return $this->formEstudioConfiabilidad($record->status);
                            break;

                            case 'Estudio de seguridad':
                                return $this->formEstudioSeguridad($record->status);
                            break;

                            case 'Investigaciones':
                                return $this->formInvestigaciones($record->status);
                            break;

                            default:
                                # code...
                                break;
                        }
                    })
                    ->action(function (array $data, $record) {
                        switch ($record->type_service) {
                            case 'Poligrafia':
                                return $this->savePolygraphy($record, $data);
                            break;

                            case 'Vetting':
                                return $this->saveVetting($record, $data);
                            break;

                            case 'Visita domiciliaria':
                                return $this->saveVisitaDomiciliaria($record, $data);
                            break;

                            case 'Análisis financiero':
                                return $this->saveAnalisisFinanciero($record, $data);
                            break;
                            case 'Estudio de confiabilidad':
                                return $this->saveEstudioConfiabilidad($record, $data);
                            break;
                            case 'Estudio de seguridad':
                                return $this->saveEstudioSeguridad($record, $data);
                            break;
                            case 'Investigaciones':
                                return $this->saveInvestigaciones($record, $data);
                            break;

                            default:
                                # code...
                                break;
                        }

                    })->visible(function ($record){
                        $estadosExcluidos = ['Cancelada', 'Cancelada por el cliente', 'Realizado', 'No se presento'];
                        return !in_array($record->status, $estadosExcluidos);

                        // if($record->status !== 'Cancelada' AND $record->status !== 'Cancelada por el cliente' AND $record->status !== 'Realizado' AND $record->status !== 'No se presento')
                        // {
                        // return true;
                        // } else {
                        // return false;
                        // }
                    });
    }

    /**
     * gestion de poligrafia
     */
    private function formPolygraphy($status)
    {
        switch ($status) {
            case 'En proceso':
                return [
                    $this->SelectProvider(),
                    $this->DateTimePicker([
                        'make'  => 'date_of_polygraphy',
                        'label' => 'Fecha de poligrafia'
                    ]),
                    $this->FileUpload([
                        "make"      => "formats",
                        "label"     => "Formatos",
                        "prepend"   => "formato-",
                        "maxfile"   => 6
                    ]),
                    $this->RichEditor(),


                ];
            break;

            default:
                return [
                    $this->SelectOptions([
                        "make"      => "status",
                        "label"     => "Cambio de estado",
                        "options"   => [
                            "No se presento"            => "No se presento",
                            "Poligrafia reprogramada"   => "Poligrafia reprogramada",
                            "Realizado"                 => "Realizado",
                        ]
                    ]),
                    $this->SelectOptions([
                        "make"      => "vinculo",
                        "label"     => "forma de subir el informe",
                        "options"   => [
                            "url"       => "url",
                            "archivo"   => "archivo"
                        ],
                        "visible"   => true,
                        "visibilityCondition" => fn(Get $get) => $get('status') === 'Realizado'
                    ]),
                    $this->SelectOptions([
                        "make"      => "concepto",
                        "label"     => "Emitir concepto",
                        "options"   => [
                            'No reacción significativa de engaño'   => 'No reacción significativa de engaño',
                            'Reacción significativa de engaño'      => 'Reacción significativa de engaño',
                            'No opinion'                            => 'No opinion'
                        ],
                        "visible"   => true,
                        "visibilityCondition" => fn(Get $get) => $get('status') === 'Realizado'
                    ]),

                    $this->InputUrl([
                        "make" => "url",
                        "label" => "Link del informe",
                        "visible"   => true,
                        "visibilityCondition" => fn(Get $get) => $get('vinculo') === 'url' && $get('status') === 'Realizado'
                    ]),
                    $this->FileUpload([
                        "make"                  => "archivo",
                        "label"                 => "Informe",
                        "prepend"               => "informe-",
                        "visible"               => true,
                        "visibilityCondition"   => fn (Get $get) => $get('vinculo') === 'archivo' && $get('status') === 'Realizado'
                    ]),
                    $this->RichEditor([
                        "visible"               => true,
                        "visibilityCondition"   => fn(Get $get) => $get('vinculo') === 'archivo' || $get('vinculo') === 'url' && $get('status') === 'Realizado'
                    ]),

                    //reporamado
                    $this->SelectProvider([
                        "visible"               => true,
                        "visibilityCondition"   => fn(Get $get) => $get('status') === 'Poligrafia reprogramada'
                    ]),
                    $this->DateTimePicker([
                        "make"                  => "date_of_polygraphy_reprogram",
                        "label"                 => "Nueva fecha de poligrafia",
                        "visible"               => true,
                        "visibilityCondition"   => fn(Get $get) => $get('status') === 'Poligrafia reprogramada'
                    ]),
                    $this->FileUpload([
                        "make"                  => "formats",
                        "label"                 => "Formatos",
                        "prepend"               => "formato-",
                        "maxfile"               => 6,
                        "visible"               => true,
                        "visibilityCondition"   => fn(Get $get) => $get('status') === 'Poligrafia reprogramada'
                    ]),

                    //no se presento
                    $this->RichEditor([
                        "make"                  => "comments",
                        "label"                 => "motivo de cancelación",
                        "visible"               => true,
                        "visibilityCondition"   => fn(Get $get) => $get('status') === 'No se presento'
                    ])
                ];
            break;
        }

    }

    private function savePolygraphy($record, $data)
    {
        switch ($record->status) {
            case 'En proceso':

                $arrayItems = [
                    "status"                        => 'Poligrafia agendada',
                    "operador_to_supplier_comment"  => $data['comments'] ?? null,
                    'provider_polygraphy_id'        => $data['proveedor'],
                    'date_of_polygraphy'            => $data['date_of_polygraphy'],
                    'supplier_status'               => 'Pendiente'
                ];

                if(isset($data['formats']))
                {
                    $folderPath = 'CLIENTES/'.$record->user->company->name."/".date('Y')."/".date('m')."/".$record->name_of_the_evaluated."/Formatos";
                    $link = ServiceRequests::uploadFile($data['formats'], $folderPath);
                    $arrayItems['formats'] = $link;
                }

                $record->update($arrayItems);
                Mail::queue(new NotificationPolygraphyMail($record->code,$record));
                Mail::queue(new NotificationStatusProcessMail($record->code,$record));
                $this->dispatch('alert', [
                    'title' => 'Gracias!',
                    'text'  => 'Cambio guardado exitosamente.',
                    'icon'  => 'success'
                ]);
            break;

            default:
                if($data['status'] == 'Realizado')
                {
                    if($data['vinculo'] == 'url')
                    {
                        $link = $data['url'];
                        $service = $record->update([
                            'status'                        => 'Realizado',
                            'result'                        => $data['concepto'],
                            'operador_to_customer_comment'  => $data['comments'],
                            'result_document'               => $link,
                            'status_accounting'             => 'Por facturar',
                            'status_payment_supplier'       => 'Pendiente por pagar',
                            'date_end_service'              => now()
                        ]);

                        $this->dispatch('alert', [
                            'title' => 'Gracias!',
                            'text'  => 'Cambio guardado exitosamente.',
                            'icon'  => 'success'
                        ]);

                    } else{
                        $folderPath = 'CLIENTES/'.$record->user->company->name."/".date('Y')."/".date('m')."/".$record->name_of_the_evaluated;
                        // $link = ServiceRequests::storage($data['archivo'], $folderPath);
                        $link = ServiceRequests::uploadFile($data['archivo'], $folderPath);
                        $service = $record->update([
                            'status'                    =>  'Realizado',
                            'result'                    =>  $data['concepto'],
                            'result_document'           =>  array_values($link)[0],
                            'status_accounting'         => 'Por facturar',
                            'status_payment_supplier'   => 'Pendiente por pagar',
                            'date_end_service'          => now()
                        ]);
                            $this->dispatch('alert', [
                                'title' => 'Gracias!',
                                'text'  => 'Cambio guardado exitosamente.',
                                'icon'  => 'success'
                            ]);
                    }
                    Mail::queue(new NotificationResultMail($record->code,$record));
                }elseif($data['status'] == 'Poligrafia reprogramada')
                {
                    $arrayItems =[
                        'status'                => 'Poligrafia reprogramada',
                        'date_of_polygraphy'    => $data['date_of_polygraphy_reprogram']
                    ];

                    if($data['proveedor'])
                    {
                        $arrayItems['provider_polygraphy_id'] =  $data['proveedor'];
                    }
                    $service = $record->update($arrayItems);
                    $this->dispatch('alert', [
                        'title' => 'Gracias!',
                        'text'  => 'Cambio guardado exitosamente.',
                        'icon'  => 'success'
                    ]);
                    Mail::queue(new NotificationPolygraphyMail($record->code,$record));
                    Mail::queue(new NotificationStatusProcessMail($record->code,$record));
                }else{
                    $service = $record->update([
                        'status'                        => 'No se presento',
                        'operador_to_customer_comment'  => $data['comments']
                    ]);
                    $this->dispatch('alert', [
                        'title' => 'Gracias!',
                        'text'  => 'Cambio guardado exitosamente.',
                        'icon'  => 'success'
                    ]);
                    Mail::queue(new NotificationStatusProcessMail($record->code,$record));
                }
                //mandar email de los cambios
            break;
        }

    }

    /**
     * gestion de vetting
     */
    private function formVetting($status)
    {
        switch ($status) {
            case 'En proceso':
                return [
                    Select::make('status')
                        ->label('Cambio de estado')
                        ->reactive()
                        ->options([
                            "Realizado" => "Realizado",
                            "Cancelada" => "Cancelada",
                        ])->required(),

                    $this->SelectTypeFile([
                        "make"  => "vinculo",
                        "label" => "forma de subir el informe"
                        ],
                        visible: true,
                        visibilityCondition: fn(Get $get) => $get('status') === 'Realizado'
                    ),

                    Select::make('concepto')
                        ->label('Emitir concepto')
                        ->reactive()
                        ->options([
                            'Favorable'     => 'Favorable',
                            'Desfavorable'   => 'Desfavorable',
                            "Para revisión" => "Para revisión",
                        ])->required()
                        ->visible(function (Get $get) {
                            return $get('status') === 'Realizado';
                        }),

                    TextInput::make('url')
                        ->url()
                        ->label('Link del informe')
                        ->prefix('Link')
                        ->required()
                        ->reactive()
                        ->live(onBlur: true)
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'url' && $get('status') === 'Realizado';
                        }),

                    FileUpload::make('archivo')
                        ->label('Informe')
                        ->disk('local')
                        ->visibility('public')
                        ->multiple()
                        ->required()
                        ->directory('ope-service-request')
                        ->maxFiles(1)
                        ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file, $record): string {
                            return (string) str($record->code.'-'. rand(1,10). '.' . $file->getClientOriginalExtension())->prepend('informe-');
                        })
                        ->maxSize(10024)
                        ->acceptedFileTypes([
                            'application/pdf',
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                            'application/msword',
                            'application/vnd.ms-excel',
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-powerpoint',
                            'application/vnd.openxmlformats-officedocument.presentationml.presentation'
                        ])
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' && $get('status') === 'Realizado';
                        }),

                    RichEditor::make('comments')
                        ->label('observaciones')
                        ->toolbarButtons([])
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' || $get('vinculo') === 'url' && $get('status') === 'Realizado';
                        }),

                    //cancelacion
                    RichEditor::make('comments')
                        ->label('motivo de cancelación')
                        ->toolbarButtons([])
                        ->required()
                        ->visible(function (Get $get) {
                            return $get('status') === 'Cancelada';
                        })
                ];
            break;
        }
    }

    private function saveVetting($record, $data)
    {
        switch ($record->status) {
            case 'En proceso':
                if($data['status'] == 'Realizado')
                {
                    if($data['vinculo'] == 'url')
                    {
                        $link = $data['url'];
                        $service = $record->update([
                            'status'                        => 'Realizado',
                            'result'                        => $data['concepto'],
                            'operador_to_customer_comment'  => $data['comments'],
                            'result_document'               => $link,
                            'status_accounting'         => 'Por facturar',
                            'date_end_service'          => now()
                        ]);

                        $this->dispatch('alert', [
                            'title' => 'Gracias!',
                            'text'  => 'Cambio guardado exitosamente.',
                            'icon'  => 'success'
                        ]);

                    }else
                    {
                        $folderPath = 'CLIENTES/'.$record->user->company->name."/".date('Y')."/".date('m')."/".$record->name_of_the_evaluated;
                        $link = ServiceRequests::uploadFile($data['archivo'], $folderPath);
                        $service = $record->update([
                            'status'            =>  'Realizado',
                            'result'            =>  $data['concepto'],
                            'result_document'   =>  array_values($link)[0],
                            'status_accounting'         => 'Por facturar',
                            'date_end_service'          => now()
                        ]);
                            $this->dispatch('alert', [
                                'title' => 'Gracias!',
                                'text'  => 'Cambio guardado exitosamente.',
                                'icon'  => 'success'
                            ]);
                    }
                    Mail::queue(new NotificationResultMail($record->code,$record));
                }elseif($data['status'] == "Cancelada")
                {
                    $service = $record->update([
                        'status'                        => 'Cancelada',
                        'operador_to_customer_comment'  => $data['comments']
                    ]);
                    $this->dispatch('alert', [
                        'title' => 'Gracias!',
                        'text'  => 'Cambio guardado exitosamente.',
                        'icon'  => 'success'
                    ]);
                    Mail::queue(new NotificationStatusProcessMail($record->code,$record));

                }
            break;

            default:

            break;
        }
    }

    /**
     * gestion de visita domiciliaria
     */
    private function formVisitaDomiciliaria($status)
    {
        switch ($status) {
            case 'En proceso':
                return [
                    Select::make('proveedor')
                        ->label('Seleccione proveedor')
                        ->options(
                            ProviderModel::select('id','name')->where('status', ProviderModel::ACTIVE)->whereRaw("services REGEXP '.*\"Visita domiciliaria\".*'")->get()->pluck('name','id')
                        )
                        ->required(),
                    DateTimePicker::make('date_of_visit')
                        ->label('Fecha de visita')
                        ->required()
                        ->default(now())
                        ->seconds(false),
                    FileUpload::make('formats')
                        ->label('Formatos')
                        ->disk('local')
                        ->visibility('public')
                        ->multiple()
                        ->directory('ope-service-request')
                        ->maxFiles(6)
                        ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                            return (string) str( pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME). rand(1,10). '.' . $file->getClientOriginalExtension())->prepend('formato-');
                        })
                        ->maxSize(10024)
                        ->acceptedFileTypes([
                            'application/pdf',
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                            'application/msword',
                            'application/vnd.ms-excel',
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-powerpoint',
                            'application/vnd.openxmlformats-officedocument.presentationml.presentation'
                        ]),
                    RichEditor::make('comments')
                        ->toolbarButtons([])
                        ->label('observaciones hacia el visitador')

                ];
            break;

            default:
                return [
                    Select::make('status')
                        ->label('Cambio de estado')
                        ->reactive()
                        ->options([
                            "Visita domiciliaria reprogramada"  => "Visita domiciliaria reprogramada",
                            "Realizado"                         => "Realizado",
                        ])->required(),

                    Select::make('vinculo')
                        ->label('forma de subir el informe')
                        ->reactive()
                        ->options([
                            "url"       => "url",
                            "archivo"   => "archivo"
                        ])->required()
                        ->visible(function (Get $get) {
                            return $get('status') === 'Realizado';
                        }),

                    Select::make('concepto')
                        ->label('Emitir concepto')
                        ->reactive()
                        ->options([
                            'Favorable'     => 'Favorable',
                            'Desfavorable'   => 'Desfavorable',
                        ])->required()
                        ->visible(function (Get $get) {
                            return $get('status') === 'Realizado';
                        }),

                    TextInput::make('url')
                        ->url()
                        ->label('Link del informe')
                        ->prefix('Link')
                        ->required()
                        ->reactive()
                        ->live(onBlur: true)
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'url' && $get('status') === 'Realizado';
                        }),

                    FileUpload::make('archivo')
                        ->label('Informe')
                        ->disk('local')
                        ->visibility('public')
                        ->multiple()
                        ->required()
                        ->directory('ope-service-request')
                        ->maxFiles(1)
                        ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file, $record): string {
                            return (string) str($record->code.'-'. rand(1,10). '.' . $file->getClientOriginalExtension())->prepend('informe-');
                        })
                        ->maxSize(10024)
                        ->acceptedFileTypes([
                            'application/pdf',
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                            'application/msword',
                            'application/vnd.ms-excel',
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-powerpoint',
                            'application/vnd.openxmlformats-officedocument.presentationml.presentation'
                        ])
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' && $get('status') === 'Realizado';
                        }),

                    RichEditor::make('comments')
                        ->label('observaciones')
                        ->toolbarButtons([])
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' || $get('vinculo') === 'url' && $get('status') === 'Realizado';
                        }),

                    DateTimePicker::make('date_of_visit_reprogram')
                        ->label('Nueva fecha de visita')
                        ->required()
                        ->default(now())
                        ->seconds(false)
                        ->visible(function (Get $get) {
                            return $get('status') === 'Visita domiciliaria reprogramada';
                        }),
                ];
            break;
        }
    }

    private function saveVisitaDomiciliaria($record,$data)
    {
        switch ($record->status) {
            case 'En proceso':

                $arrayItems = [
                    "status"                        => 'Visita domiciliaria agendada',
                    "operador_to_supplier_comment"  => $data['comments'] ?? null,
                    'provider_visit_id'             => $data['proveedor'],
                    'date_of_visit'                 => $data['date_of_visit']
                ];

                if(isset($data['formats']))
                {
                    $folderPath = 'CLIENTES/'.$record->user->company->name."/".date('Y')."/".date('m')."/".$record->name_of_the_evaluated."/Formatos";
                    $link = ServiceRequests::uploadFile($data['formats'], $folderPath);
                    $arrayItems['formats'] = $link;
                }
                $record->update($arrayItems);
                Mail::queue(new NotificationVisitMail($record->code,$record));
                Mail::queue(new NotificationStatusProcessMail($record->code,$record));
                $this->dispatch('alert', [
                    'title' => 'Gracias!',
                    'text'  => 'Cambio guardado exitosamente.',
                    'icon'  => 'success'
                ]);
            break;

            default:
                if($data['status'] == 'Realizado')
                {
                    if($data['vinculo'] == 'url')
                    {
                        $link = $data['url'];
                        $service = $record->update([
                            'status'                        => 'Realizado',
                            'result'                        => $data['concepto'],
                            'operador_to_customer_comment'  => $data['comments'],
                            'status_accounting'             => 'Por facturar',
                            'status_payment_supplier'       => 'Pendiente por pagar',
                            'date_end_service'              => now(),
                            'result_document'               => $link
                        ]);

                        $this->dispatch('alert', [
                            'title' => 'Gracias!',
                            'text'  => 'Cambio guardado exitosamente.',
                            'icon'  => 'success'
                        ]);

                    } else{
                        $folderPath = 'CLIENTES/'.$record->user->company->name."/".date('Y')."/".date('m')."/".$record->name_of_the_evaluated;
                        $link = ServiceRequests::uploadFile($data['archivo'], $folderPath);
                        $service = $record->update([
                            'status'                    =>  'Realizado',
                            'result'                    =>  $data['concepto'],
                            'result_document'           =>  array_values($link)[0],
                            'status_accounting'         => 'Por facturar',
                            'status_payment_supplier'   => 'Pendiente por pagar',
                            'date_end_service'          => now()
                        ]);
                            $this->dispatch('alert', [
                                'title' => 'Gracias!',
                                'text'  => 'Cambio guardado exitosamente.',
                                'icon'  => 'success'
                            ]);
                    }
                    Mail::queue(new NotificationResultMail($record->code,$record));
                }elseif($data['status'] == 'Visita domiciliaria reprogramada')
                {
                    $service = $record->update([
                        'status'                => 'Visita domiciliaria reprogramada',
                        'date_of_visit'         => $data['date_of_visit_reprogram']
                    ]);
                    $this->dispatch('alert', [
                        'title' => 'Gracias!',
                        'text'  => 'Cambio guardado exitosamente.',
                        'icon'  => 'success'
                    ]);
                    Mail::queue(new NotificationVisitMail($record->code,$record));
                    Mail::queue(new NotificationStatusProcessMail($record->code,$record));
                }
            break;
        }
    }

    /**
     * gestion de análisis financiero
     */
    private function formAnalisisFinanciero($status)
    {
        switch ($status) {
            case 'En proceso':
                return [
                    Select::make('status')
                        ->label('Cambio de estado')
                        ->reactive()
                        ->options([
                            "Realizado" => "Realizado",
                            "Cancelada" => "Cancelada",
                        ])->required(),

                    Select::make('vinculo')
                        ->label('forma de subir el informe')
                        ->reactive()
                        ->options([
                            "url"       => "url",
                            "archivo"   => "archivo"
                        ])->required()
                        ->visible(function (Get $get) {
                            return $get('status') === 'Realizado';
                        }),

                    Select::make('concepto')
                        ->label('Emitir concepto')
                        ->reactive()
                        ->options([
                            'Favorable'     => 'Favorable',
                            'Desfavorable'   => 'Desfavorable',
                        ])->required()
                        ->visible(function (Get $get) {
                            return $get('status') === 'Realizado';
                        }),

                    TextInput::make('url')
                        ->url()
                        ->label('Link del informe')
                        ->prefix('Link')
                        ->required()
                        ->reactive()
                        ->live(onBlur: true)
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'url' && $get('status') === 'Realizado';
                        }),

                    FileUpload::make('archivo')
                        ->label('Informe')
                        ->disk('local')
                        ->visibility('public')
                        ->multiple()
                        ->required()
                        ->directory('ope-service-request')
                        ->maxFiles(1)
                        ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file, $record): string {
                            return (string) str($record->code.'-'. rand(1,10). '.' . $file->getClientOriginalExtension())->prepend('informe-');
                        })
                        ->maxSize(10024)
                        ->acceptedFileTypes([
                            'application/pdf',
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                            'application/msword',
                            'application/vnd.ms-excel',
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-powerpoint',
                            'application/vnd.openxmlformats-officedocument.presentationml.presentation'
                        ])
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' && $get('status') === 'Realizado';
                        }),

                    RichEditor::make('comments')
                        ->label('observaciones')
                        ->toolbarButtons([])
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' || $get('vinculo') === 'url' && $get('status') === 'Realizado';
                        }),

                    //cancelacion
                    RichEditor::make('comments')
                        ->label('motivo de cancelación')
                        ->toolbarButtons([])
                        ->required()
                        ->visible(function (Get $get) {
                            return $get('status') === 'Cancelada';
                        })
                ];
            break;
        }
    }

    private function saveAnalisisFinanciero($record, $data)
    {
        switch ($record->status) {
            case 'En proceso':
                if($data['status'] == 'Realizado')
                {
                    if($data['vinculo'] == 'url')
                    {
                        $link = $data['url'];
                        $service = $record->update([
                            'status'                        => 'Realizado',
                            'result'                        => $data['concepto'],
                            'operador_to_customer_comment'  => $data['comments'],
                            'result_document'               => $link,
                            'status_accounting'             => 'Por facturar',
                            'date_end_service'              => now()
                        ]);

                        $this->dispatch('alert', [
                            'title' => 'Gracias!',
                            'text'  => 'Cambio guardado exitosamente.',
                            'icon'  => 'success'
                        ]);

                    }else
                    {
                        $folderPath = 'CLIENTES/'.$record->user->company->name."/".date('Y')."/".date('m')."/".$record->name_of_the_evaluated;
                        $link = ServiceRequests::uploadFile($data['archivo'], $folderPath);
                        $service = $record->update([
                            'status'            =>  'Realizado',
                            'result'            =>  $data['concepto'],
                            'result_document'   =>  array_values($link)[0],
                            'status_accounting' => 'Por facturar',
                            'date_end_service'  => now()
                        ]);
                            $this->dispatch('alert', [
                                'title' => 'Gracias!',
                                'text'  => 'Cambio guardado exitosamente.',
                                'icon'  => 'success'
                            ]);
                    }
                    Mail::queue(new NotificationResultMail($record->code,$record));
                }elseif($data['status'] == "Cancelada")
                {
                    $service = $record->update([
                        'status'                        => 'Cancelada',
                        'operador_to_customer_comment'  => $data['comments']
                    ]);
                    $this->dispatch('alert', [
                        'title' => 'Gracias!',
                        'text'  => 'Cambio guardado exitosamente.',
                        'icon'  => 'success'
                    ]);
                    Mail::queue(new NotificationStatusProcessMail($record->code,$record));

                }
            break;

            default:

            break;
        }
    }

    /**
     * gestion de investigaciones
     */
    private function formInvestigaciones($status)
    {
        switch ($status) {
            case 'En proceso':
                return [
                    Select::make('status')
                        ->label('Cambio de estado')
                        ->reactive()
                        ->options([
                            "Realizado" => "Realizado",
                            "Cancelada" => "Cancelada",
                        ])->required(),

                    Select::make('vinculo')
                        ->label('forma de subir el informe')
                        ->reactive()
                        ->options([
                            "url"       => "url",
                            "archivo"   => "archivo"
                        ])->required()
                        ->visible(function (Get $get) {
                            return $get('status') === 'Realizado';
                        }),

                    Select::make('concepto')
                        ->label('Emitir concepto')
                        ->reactive()
                        ->options([
                            'Favorable'     => 'Favorable',
                            'Desfavorable'   => 'Desfavorable',
                        ])->required()
                        ->visible(function (Get $get) {
                            return $get('status') === 'Realizado';
                        }),

                    TextInput::make('url')
                        ->url()
                        ->label('Link del informe')
                        ->prefix('Link')
                        ->required()
                        ->reactive()
                        ->live(onBlur: true)
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'url' && $get('status') === 'Realizado';
                        }),

                    FileUpload::make('archivo')
                        ->label('Informe')
                        ->disk('local')
                        ->visibility('public')
                        ->multiple()
                        ->required()
                        ->directory('ope-service-request')
                        ->maxFiles(1)
                        ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file, $record): string {
                            return (string) str($record->code.'-'. rand(1,10). '.' . $file->getClientOriginalExtension())->prepend('informe-');
                        })
                        ->maxSize(10024)
                        ->acceptedFileTypes([
                            'application/pdf',
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                            'application/msword',
                            'application/vnd.ms-excel',
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-powerpoint',
                            'application/vnd.openxmlformats-officedocument.presentationml.presentation'
                        ])
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' && $get('status') === 'Realizado';
                        }),

                    RichEditor::make('comments')
                        ->label('observaciones')
                        ->toolbarButtons([])
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' || $get('vinculo') === 'url' && $get('status') === 'Realizado';
                        }),

                    //cancelacion
                    RichEditor::make('comments')
                        ->label('motivo de cancelación')
                        ->toolbarButtons([])
                        ->required()
                        ->visible(function (Get $get) {
                            return $get('status') === 'Cancelada';
                        })
                ];
            break;
        }
    }

    private function saveInvestigaciones($record, $data)
    {
        switch ($record->status) {
            case 'En proceso':
                if($data['status'] == 'Realizado')
                {
                    if($data['vinculo'] == 'url')
                    {
                        $link = $data['url'];
                        $service = $record->update([
                            'status'                        => 'Realizado',
                            'result'                        => $data['concepto'],
                            'operador_to_customer_comment'  => $data['comments'],
                            'result_document'               => $link,
                            'status_accounting'             => 'Por facturar',
                            'date_end_service'              => now()
                        ]);

                        $this->dispatch('alert', [
                            'title' => 'Gracias!',
                            'text'  => 'Cambio guardado exitosamente.',
                            'icon'  => 'success'
                        ]);

                    }else
                    {
                        $folderPath = 'CLIENTES/'.$record->user->company->name."/".date('Y')."/".date('m')."/".$record->name_of_the_evaluated;
                        $link = ServiceRequests::uploadFile($data['archivo'], $folderPath);
                        $service = $record->update([
                            'status'            =>  'Realizado',
                            'result'            =>  $data['concepto'],
                            'result_document'   =>  array_values($link)[0],
                            'status_accounting' => 'Por facturar',
                            'date_end_service'  => now()
                        ]);
                            $this->dispatch('alert', [
                                'title' => 'Gracias!',
                                'text'  => 'Cambio guardado exitosamente.',
                                'icon'  => 'success'
                            ]);
                    }
                    Mail::queue(new NotificationResultMail($record->code,$record));
                }elseif($data['status'] == "Cancelada")
                {
                    $service = $record->update([
                        'status'                        => 'Cancelada',
                        'operador_to_customer_comment'  => $data['comments']
                    ]);
                    $this->dispatch('alert', [
                        'title' => 'Gracias!',
                        'text' => 'Cambio guardado exitosamente.',
                        'icon' => 'success'
                    ]);
                    Mail::queue(new NotificationStatusProcessMail($record->code,$record));

                }
            break;

            default:

            break;
        }
    }

    /**
     * gestion de estudio de confiabilidad
     */
    private function formEstudioConfiabilidad($status)
    {
        switch ($status) {
            case 'En proceso':
                return [

                    //poligrafia
                    Select::make('proveedor')
                        ->label('Seleccione proveedor')
                        ->options(
                            ProviderModel::select('id','name')->where('status', ProviderModel::ACTIVE)->whereRaw("services REGEXP '.*\"Poligrafia\".*'")->get()->pluck('name','id')
                        )
                        ->required(),
                    DateTimePicker::make('date_of_polygraphy')
                        ->label('Fecha de poligrafia')
                        ->required()
                        ->default(now())
                        ->seconds(false),
                    RichEditor::make('comments')
                        ->toolbarButtons([])
                        ->label('observaciones hacia el poligrafista'),
                ];
            break;

            case 'Poligrafia agendada':
                return [
                    Select::make('status')
                        ->label('Cambio de estado')
                        ->reactive()
                        ->options([
                            "No se presento"            => "No se presento",
                            "Poligrafia reprogramada"   => "Poligrafia reprogramada",
                            "Realizado"                 => "Realizado",
                        ])->required(),

                    Select::make('vinculo')
                        ->label('forma de subir el informe')
                        ->reactive()
                        ->options([
                            "url"       => "url",
                            "archivo"   => "archivo"
                        ])->required()
                        ->visible(function (Get $get) {
                            return $get('status') === 'Realizado';
                        }),

                    Select::make('concepto')
                        ->label('Emitir concepto')
                        ->reactive()
                        ->options([
                            'No reacción significativa de engaño'   => 'No reacción significativa de engaño',
                            'Reacción significativa de engaño'      => 'Reacción significativa de engaño',
                            'No opinion'                            => 'No opinion'
                        ])->required()
                        ->visible(function (Get $get) {
                            return $get('status') === 'Realizado';
                        }),

                    TextInput::make('url')
                        ->url()
                        ->label('Link del informe')
                        ->prefix('Link')
                        ->required()
                        ->reactive()
                        ->live(onBlur: true)
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'url' && $get('status') === 'Realizado';
                        }),

                    FileUpload::make('archivo')
                        ->label('Informe')
                        ->disk('local')
                        ->visibility('public')
                        ->multiple()
                        ->required()
                        ->directory('ope-service-request')
                        ->maxFiles(1)
                        ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file, $record): string {
                            return (string) str($record->code.'-'. rand(1,10). '.' . $file->getClientOriginalExtension())->prepend('poligrafia-');
                        })
                        ->maxSize(10024)
                        ->acceptedFileTypes([
                            'application/pdf',
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                            'application/msword',
                            'application/vnd.ms-excel',
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-powerpoint',
                            'application/vnd.openxmlformats-officedocument.presentationml.presentation'
                        ])
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' && $get('status') === 'Realizado';
                        }),

                    RichEditor::make('comments')
                        ->label('observaciones')
                        ->toolbarButtons([])
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' || $get('vinculo') === 'url' && $get('status') === 'Realizado';
                        }),

                    DateTimePicker::make('date_of_polygraphy_reprogram')
                        ->label('Nueva fecha de poligrafia')
                        ->required()
                        ->default(now())
                        ->seconds(false)
                        ->visible(function (Get $get) {
                            return $get('status') === 'Poligrafia reprogramada';
                        }),

                    RichEditor::make('comments')
                        ->label('motivo de cancelación')
                        ->toolbarButtons([])
                        ->required()
                        ->visible(function (Get $get) {
                            return $get('status') === 'No se presento';
                        })

                ];
            break;

            case 'Poligrafia realizada':
                return [
                    Select::make('proveedor')
                        ->label('Seleccione proveedor visita')
                        ->options(
                            ProviderModel::select('id','name')->where('status', ProviderModel::ACTIVE)->whereRaw("services REGEXP '.*\"Visita domiciliaria\".*'")->get()->pluck('name','id')
                        )
                        ->required(),

                    DateTimePicker::make('date_of_visit')
                        ->label('Fecha de visita')
                        ->required()
                        ->default(now())
                        ->seconds(false),

                    RichEditor::make('comments')
                        ->toolbarButtons([])
                        ->label('observaciones hacia el visitador')
                ];
            break;

            case 'Visita domiciliaria agendada':
                return [
                    Select::make('status')
                        ->label('Cambio de estado')
                        ->reactive()
                        ->options([
                            "Visita domiciliaria reprogramada"  => "Visita domiciliaria reprogramada",
                            "Realizado"                         => "Realizado",
                        ])->required(),

                    Select::make('vinculo')
                        ->label('forma de subir el informe')
                        ->reactive()
                        ->options([
                            "url"       => "url",
                            "archivo"   => "archivo"
                        ])->required()
                        ->visible(function (Get $get) {
                            return $get('status') === 'Realizado';
                        }),

                    Select::make('concepto')
                        ->label('Emitir concepto')
                        ->reactive()
                        ->options([
                            'Favorable'     => 'Favorable',
                            'Desfavorable'   => 'Desfavorable',
                        ])->required()
                        ->visible(function (Get $get) {
                            return $get('status') === 'Realizado';
                        }),

                    TextInput::make('url')
                        ->url()
                        ->label('Link del informe')
                        ->prefix('Link')
                        ->required()
                        ->reactive()
                        ->live(onBlur: true)
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'url' && $get('status') === 'Realizado';
                        }),

                    FileUpload::make('archivo')
                        ->label('Informe')
                        ->disk('local')
                        ->visibility('public')
                        ->multiple()
                        ->required()
                        ->directory('ope-service-request')
                        ->maxFiles(1)
                        ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file, $record): string {
                            return (string) str($record->code.'-'. rand(1,10). '.' . $file->getClientOriginalExtension())->prepend('informe-');
                        })
                        ->maxSize(10024)
                        ->acceptedFileTypes([
                            'application/pdf',
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                            'application/msword',
                            'application/vnd.ms-excel',
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-powerpoint',
                            'application/vnd.openxmlformats-officedocument.presentationml.presentation'
                        ])
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' && $get('status') === 'Realizado';
                        }),

                    RichEditor::make('comments')
                        ->label('observaciones')
                        ->toolbarButtons([])
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' || $get('vinculo') === 'url' && $get('status') === 'Realizado';
                        }),

                    DateTimePicker::make('date_of_visit_reprogram')
                        ->label('Nueva fecha de visita')
                        ->required()
                        ->default(now())
                        ->seconds(false)
                        ->visible(function (Get $get) {
                            return $get('status') === 'Visita domiciliaria reprogramada';
                        }),
                ];
            break;
        }
    }

    private function saveEstudioConfiabilidad($record, $data)
    {
        switch ($record->status) {
            case 'En proceso':
                $record->update([
                    "status"                        => 'Poligrafia agendada',
                    "operador_to_supplier_comment"  => $data['comments'] ?? null,
                    'provider_polygraphy_id'        => $data['proveedor'],
                    'date_of_polygraphy'            => $data['date_of_polygraphy']
                ]);
                Mail::queue(new NotificationPolygraphyMail($record->code,$record));
                Mail::queue(new NotificationStatusProcessMail($record->code,$record));
                $this->dispatch('alert', [
                    'title' => 'Gracias!',
                    'text'  => 'Cambio guardado exitosamente.',
                    'icon'  => 'success'
                ]);
            break;

            case 'Poligrafia agendada':
                if($data['status'] == 'Realizado')
                {
                    if($data['vinculo'] == 'url')
                    {
                        $link = $data['url'];
                        $service = $record->update([
                            'status'                        => 'Poligrafia realizada',
                            'result'                        => $data['concepto'],
                            'operador_to_customer_comment'  => $data['comments'],
                            'result_document'               => $link
                        ]);

                        $this->dispatch('alert', [
                            'title' => 'Gracias!',
                            'text'  => 'Cambio guardado exitosamente.',
                            'icon'  => 'success'
                        ]);

                    } else{
                        $folderPath = 'CLIENTES/'.$record->user->company->name."/".date('Y')."/".date('m')."/".$record->name_of_the_evaluated;
                        $link = ServiceRequests::uploadFile($data['archivo'], $folderPath);
                        $service = $record->update([
                            'status'            =>  'Poligrafia realizada',
                            'result'            =>  $data['concepto'],
                            'result_document'   =>  array_values($link)[0]
                        ]);
                            $this->dispatch('alert', [
                                'title' => 'Gracias!',
                                'text'  => 'Cambio guardado exitosamente.',
                                'icon'  => 'success'
                            ]);
                    }
                    Mail::queue(new NotificationResultMail($record->code,$record));
                    Mail::queue(new NotificationStatusProcessMail($record->code,$record));
                }elseif($data['status'] == 'Poligrafia reprogramada')
                {
                    $service = $record->update([
                        'status'                => 'Poligrafia reprogramada',
                        'date_of_polygraphy'    => $data['date_of_polygraphy_reprogram']
                    ]);
                    $this->dispatch('alert', [
                        'title' => 'Gracias!',
                        'text'  => 'Cambio guardado exitosamente.',
                        'icon'  => 'success'
                    ]);
                    Mail::queue(new NotificationPolygraphyMail($record->code,$record));
                    Mail::queue(new NotificationStatusProcessMail($record->code,$record));
                }else
                {
                    $service = $record->update([
                        'status'                        => 'No se presento',
                        'operador_to_customer_comment'  => $data['comments']
                    ]);
                    $this->dispatch('alert', [
                        'title' => 'Gracias!',
                        'text' => 'Cambio guardado exitosamente.',
                        'icon' => 'success'
                    ]);
                    Mail::queue(new NotificationStatusProcessMail($record->code,$record));
                }
            break;

            case 'Poligrafia realizada':
                $record->update([
                    "status"                        => 'Visita domiciliaria agendada',
                    "operador_to_supplier_comment"  => $data['comments'] ?? null,
                    'provider_visit_id'             => $data['proveedor'],
                    'date_of_visit'                 => $data['date_of_visit']
                ]);
                Mail::queue(new NotificationVisitMail($record->code,$record));
                Mail::queue(new NotificationStatusProcessMail($record->code,$record));
                $this->dispatch('alert', [
                    'title' => 'Gracias!',
                    'text'  => 'Cambio guardado exitosamente.',
                    'icon'  => 'success'
                ]);
            break;

            case 'Visita domiciliaria agendada':
                if($data['status'] == 'Realizado')
                {
                    if($data['vinculo'] == 'url')
                    {
                        $link = $data['url'];
                        $service = $record->update([
                            'status'                        => 'Realizado',
                            'result'                        => $data['concepto'],
                            'operador_to_customer_comment'  => $data['comments'],
                            'status_accounting'             => 'Por facturar',
                            'status_payment_supplier'       => 'Pendiente por pagar',
                            'date_end_service'              => now(),
                            'result_document'               => $link
                        ]);

                        $this->dispatch('alert', [
                            'title' => 'Gracias!',
                            'text'  => 'Cambio guardado exitosamente.',
                            'icon'  => 'success'
                        ]);

                    } else{
                        $folderPath = 'CLIENTES/'.$record->user->company->name."/".date('Y')."/".date('m')."/".$record->name_of_the_evaluated;
                        $link = ServiceRequests::uploadFile($data['archivo'], $folderPath);
                        $service = $record->update([
                            'status'                    =>  'Realizado',
                            'result'                    =>  $data['concepto'],
                            'result_document'           =>  array_values($link)[0],
                            'status_accounting'         => 'Por facturar',
                            'status_payment_supplier'   => 'Pendiente por pagar',
                            'date_end_service'          => now()
                        ]);
                            $this->dispatch('alert', [
                                'title' => 'Gracias!',
                                'text'  => 'Cambio guardado exitosamente.',
                                'icon'  => 'success'
                            ]);
                    }
                    Mail::queue(new NotificationResultMail($record->code,$record));
                }elseif($data['status'] == 'Visita domiciliaria reprogramada')
                {
                    $service = $record->update([
                        'status'                => 'Visita domiciliaria reprogramada',
                        'date_of_visit'         => $data['date_of_visit_reprogram']
                    ]);
                    $this->dispatch('alert', [
                        'title' => 'Gracias!',
                        'text'  => 'Cambio guardado exitosamente.',
                        'icon'  => 'success'
                    ]);
                    Mail::queue(new NotificationVisitMail($record->code,$record));
                    Mail::queue(new NotificationStatusProcessMail($record->code,$record));
                }
            break;

        }
    }

    /**
     * gestion de estudio de seguridad
     */

    private function formEstudioSeguridad($status)
    {
        switch ($status) {
            case 'En proceso':
                return [
                    Select::make('status')
                        ->label('Cambio de estado')
                        ->reactive()
                        ->options([
                            "Realizado" => "Realizado",
                            "Cancelada" => "Cancelada",
                        ])->required(),

                    Select::make('vinculo')
                        ->label('forma de subir el informe')
                        ->reactive()
                        ->options([
                            "url" => "url",
                            "archivo" => "archivo"
                        ])->required()
                        ->visible(function (Get $get) {
                            return $get('status') === 'Realizado';
                        }),

                    Select::make('concepto')
                        ->label('Emitir concepto')
                        ->reactive()
                        ->options([
                            'Favorable'     => 'Favorable',
                            'Desfavorable'   => 'Desfavorable',
                            "Para revisión" => "Para revisión",
                        ])->required()
                        ->visible(function (Get $get) {
                            return $get('status') === 'Realizado';
                        }),

                    TextInput::make('url')
                        ->url()
                        ->label('Link del informe')
                        ->prefix('Link')
                        ->required()
                        ->reactive()
                        ->live(onBlur: true)
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'url' && $get('status') === 'Realizado';
                        }),

                    FileUpload::make('archivo')
                        ->label('Informe')
                        ->disk('local')
                        ->visibility('public')
                        ->multiple()
                        ->required()
                        ->directory('ope-service-request')
                        ->maxFiles(1)
                        ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file, $record): string {
                            return (string) str($record->code.'-'. rand(1,10). '.' . $file->getClientOriginalExtension())->prepend('vetting-');
                        })
                        ->maxSize(10024)
                        ->acceptedFileTypes([
                            'application/pdf',
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                            'application/msword',
                            'application/vnd.ms-excel',
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-powerpoint',
                            'application/vnd.openxmlformats-officedocument.presentationml.presentation'
                        ])
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' && $get('status') === 'Realizado';
                        }),

                    RichEditor::make('comments')
                        ->label('observaciones')
                        ->toolbarButtons([])
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' || $get('vinculo') === 'url' && $get('status') === 'Realizado';
                        }),

                    //cancelacion
                    RichEditor::make('comments')
                        ->label('motivo de cancelación')
                        ->toolbarButtons([])
                        ->required()
                        ->visible(function (Get $get) {
                            return $get('status') === 'Cancelada';
                        })
                ];
            break;
            case 'Vetting realizado':
                return [
                    Select::make('proveedor')
                        ->label('Seleccione proveedor visita')
                        ->options(
                            ProviderModel::select('id','name')->where('status', ProviderModel::ACTIVE)->whereRaw("services REGEXP '.*\"Visita domiciliaria\".*'")->get()->pluck('name','id')
                        )
                        ->required(),

                    DateTimePicker::make('date_of_visit')
                        ->label('Fecha de visita')
                        ->required()
                        ->default(now())
                        ->seconds(false),

                    RichEditor::make('comments')
                        ->toolbarButtons([])
                        ->label('observaciones hacia el visitador')
                ];
            break;

            case 'Visita domiciliaria agendada':
                return [
                    Select::make('status')
                        ->label('Cambio de estado')
                        ->reactive()
                        ->options([
                            "Visita domiciliaria reprogramada"  => "Visita domiciliaria reprogramada",
                            "Realizado"                         => "Realizado",
                        ])->required(),

                    Select::make('vinculo')
                        ->label('forma de subir el informe')
                        ->reactive()
                        ->options([
                            "url"       => "url",
                            "archivo"   => "archivo"
                        ])->required()
                        ->visible(function (Get $get) {
                            return $get('status') === 'Realizado';
                        }),

                    Select::make('concepto')
                        ->label('Emitir concepto')
                        ->reactive()
                        ->options([
                            'Favorable'     => 'Favorable',
                            'Desfavorable'   => 'Desfavorable',
                        ])->required()
                        ->visible(function (Get $get) {
                            return $get('status') === 'Realizado';
                        }),

                    TextInput::make('url')
                        ->url()
                        ->label('Link del informe')
                        ->prefix('Link')
                        ->required()
                        ->reactive()
                        ->live(onBlur: true)
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'url' && $get('status') === 'Realizado';
                        }),

                    FileUpload::make('archivo')
                        ->label('Informe')
                        ->disk('local')
                        ->visibility('public')
                        ->multiple()
                        ->required()
                        ->directory('ope-service-request')
                        ->maxFiles(1)
                        ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file, $record): string {
                            return (string) str($record->code.'-'. rand(1,10). '.' . $file->getClientOriginalExtension())->prepend('informe-');
                        })
                        ->maxSize(10024)
                        ->acceptedFileTypes([
                            'application/pdf',
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                            'application/msword',
                            'application/vnd.ms-excel',
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-powerpoint',
                            'application/vnd.openxmlformats-officedocument.presentationml.presentation'
                        ])
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' && $get('status') === 'Realizado';
                        }),

                    RichEditor::make('comments')
                        ->label('observaciones')
                        ->toolbarButtons([])
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' || $get('vinculo') === 'url' && $get('status') === 'Realizado';
                        }),

                    DateTimePicker::make('date_of_visit_reprogram')
                        ->label('Nueva fecha de visita')
                        ->required()
                        ->default(now())
                        ->seconds(false)
                        ->visible(function (Get $get) {
                            return $get('status') === 'Visita domiciliaria reprogramada';
                        }),
                ];
            break;
        }
    }

    private function saveEstudioSeguridad($record, $data)
    {
        switch ($record->status) {
            case 'En proceso':
                if($data['status'] == 'Realizado')
                {
                    if($data['vinculo'] == 'url')
                    {
                        $link = $data['url'];
                        $service = $record->update([
                            'status'                        => 'Vetting realizado',
                            'result'                        => $data['concepto'],
                            'operador_to_customer_comment'  => $data['comments'],
                            'result_document'               => $link,
                            'status_accounting'             => 'Por facturar',
                        ]);

                        $this->dispatch('alert', [
                            'title' => 'Gracias!',
                            'text'  => 'Cambio guardado exitosamente.',
                            'icon'  => 'success'
                        ]);

                    }else
                    {
                        $folderPath = 'CLIENTES/'.$record->user->company->name."/".date('Y')."/".date('m')."/".$record->name_of_the_evaluated;
                        $link = ServiceRequests::uploadFile($data['archivo'], $folderPath);
                        $service = $record->update([
                            'status'                    =>  'Vetting realizado',
                            'result'                    =>  $data['concepto'],
                            'result_document'           =>  array_values($link)[0],
                            'status_accounting'         => 'Por facturar',
                        ]);
                            $this->dispatch('alert', [
                                'title' => 'Gracias!',
                                'text'  => 'Cambio guardado exitosamente.',
                                'icon'  => 'success'
                            ]);
                    }
                    Mail::queue(new NotificationResultMail($record->code,$record));
                    Mail::queue(new NotificationStatusProcessMail($record->code,$record));
                }elseif($data['status'] == "Cancelada")
                {
                    $service = $record->update([
                        'status'                        => 'Cancelada',
                        'operador_to_customer_comment'  => $data['comments']
                    ]);
                    $this->dispatch('alert', [
                        'title' => 'Gracias!',
                        'text'  => 'Cambio guardado exitosamente.',
                        'icon'  => 'success'
                    ]);
                    Mail::queue(new NotificationStatusProcessMail($record->code,$record));

                }
            break;

            case 'Vetting realizado':
                $record->update([
                    "status"                        => 'Visita domiciliaria agendada',
                    "operador_to_supplier_comment"  => $data['comments'] ?? null,
                    'provider_visit_id'             => $data['proveedor'],
                    'date_of_visit'                 => $data['date_of_visit']
                ]);
                Mail::queue(new NotificationVisitMail($record->code,$record));
                Mail::queue(new NotificationStatusProcessMail($record->code,$record));
                $this->dispatch('alert', [
                    'title' => 'Gracias!',
                    'text'  => 'Cambio guardado exitosamente.',
                    'icon'  => 'success'
                ]);
            break;

            case 'Visita domiciliaria agendada':
                if($data['status'] == 'Realizado')
                {
                    if($data['vinculo'] == 'url')
                    {
                        $link = $data['url'];
                        $service = $record->update([
                            'status'                        => 'Realizado',
                            'result'                        => $data['concepto'],
                            'operador_to_customer_comment'  => $data['comments'],
                            'status_accounting'             => 'Por facturar',
                            'status_payment_supplier'       => 'Pendiente por pagar',
                            'date_end_service'              => now(),
                            'result_document'               => $link
                        ]);

                        $this->dispatch('alert', [
                            'title' => 'Gracias!',
                            'text'  => 'Cambio guardado exitosamente.',
                            'icon'  => 'success'
                        ]);

                    } else{
                        $folderPath = 'CLIENTES/'.$record->user->company->name."/".date('Y')."/".date('m')."/".$record->name_of_the_evaluated;
                        $link = ServiceRequests::uploadFile($data['archivo'], $folderPath);
                        $service = $record->update([
                            'status'                    =>  'Realizado',
                            'result'                    =>  $data['concepto'],
                            'result_document'           =>  array_values($link)[0],
                            'status_accounting'         => 'Por facturar',
                            'status_payment_supplier'   => 'Pendiente por pagar',
                            'date_end_service'          => now()
                        ]);
                            $this->dispatch('alert', [
                                'title' => 'Gracias!',
                                'text'  => 'Cambio guardado exitosamente.',
                                'icon'  => 'success'
                            ]);
                    }
                    Mail::queue(new NotificationResultMail($record->code,$record));
                }elseif($data['status'] == 'Visita domiciliaria reprogramada')
                {
                    $service = $record->update([
                        'status'                => 'Visita domiciliaria reprogramada',
                        'date_of_visit'         => $data['date_of_visit_reprogram']
                    ]);
                    $this->dispatch('alert', [
                        'title' => 'Gracias!',
                        'text'  => 'Cambio guardado exitosamente.',
                        'icon'  => 'success'
                    ]);
                    Mail::queue(new NotificationVisitMail($record->code,$record));
                    Mail::queue(new NotificationStatusProcessMail($record->code,$record));
                }
            break;
        }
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
        return view('livewire.module.operador.list-service-request-assigned-livewire');
    }
}
