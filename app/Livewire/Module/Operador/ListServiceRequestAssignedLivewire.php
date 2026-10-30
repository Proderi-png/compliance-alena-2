<?php

namespace App\Livewire\Module\Operador;

use Livewire\Component;
use App\Services\ServiceRequests;
use App\Models\ServiceRequestModel as ServiceRequest;
use App\Mail\Operador\NotificationResultMail;
use App\Mail\Operador\NotificationStatusProcessMail;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Textarea;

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
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

use Filament\Actions\StaticAction;
use Illuminate\Support\Facades\Mail;
use App\Traits\FormCustomTrait;
use Carbon\Carbon;


class ListServiceRequestAssignedLivewire extends Component implements HasForms, HasTable
{
    use Tables\Concerns\InteractsWithTable;
    use InteractsWithTable;
    use InteractsWithForms;
    use FormCustomTrait;

    protected function getTableQuery(): Builder
    {
        $query = ServiceRequest::query()
            ->where('user_operador_id', Auth::user()->id)
            ->whereIn('status', ['En proceso', 'Intensificada', 'Pendiente']);

        return $query;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())
            ->heading('SOLICITUDES ASIGNADOS')
            ->poll('5s')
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
                    TextColumn::make('status')->label('Estado')->badge()->sortable()->searchable()->toggleable()
                        ->color(fn(string $state): string => match ($state) {
                            'Pendiente' => 'info',
                            'En proceso' => 'warning',
                            'Intensificada' => 'warning',
                        }),
                    TextColumn::make('ai_response_status')
                        ->label('Respuesta IA')
                        ->badge()
                        ->formatStateUsing(fn(?string $state): string => $state ?? 'Sin respuesta')
                        ->color(fn(?string $state): string => match ($state) {
                            'Pendiente' => 'warning',
                            'Aprobada' => 'success',
                            'Rechazada' => 'danger',
                            default => 'gray',
                        })
                        ->sortable()
                        ->toggleable(),
                    TextColumn::make('customer_comment')->label('Comentario del cliente')->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('operador_to_customer_comment')->label('Comentario del operador')->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('created_at')->sortable()->dateTime('d/m/y g:i A')->label('Fecha de solicitud'),
                    TextColumn::make('updated_at')->sortable()->dateTime('d/m/y g:i A')->label('Fecha de Actualización'),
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
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),
                SelectFilter::make('status')
                    ->label('Estado')
                    ->multiple()
                    ->options([
                        'En proceso' => 'En proceso',
                        'Realizado' => 'Realizado',
                        'Intensificada' => 'Intensificada',
                        'Cancelada' => 'Cancelada',
                    ]),

                SelectFilter::make('type_service')
                    ->label('Tipo de servicio')
                    ->multiple()
                    ->options([
                        'Debida Diligencia' => 'Debida Diligenia'
                    ]),
            ])
            ->actions([
                $this->actionGestion(),
                Action::make('aiResponse')
                    ->label('Respuesta IA')
                    ->icon('heroicon-o-cpu-chip')
                    ->color('warning')
                    ->visible(fn($record): bool => $record->hasPendingAiResponse())
                    ->modalHeading('Respuesta del agente IA')
                    ->modalContent(fn($record): View => view(
                        'livewire.module.modal.ai-response',
                        ['record' => $record],
                    ))
                    ->modalSubmitAction(false)
                    ->modalCancelAction(false)
                    ->modalFooterActions([
                        Action::make('approveAiResponse')
                            ->label('Aprobar')
                            ->icon('heroicon-o-check-circle')
                            ->color('success')
                            ->fillForm(fn($record): array => [
                                'observacion' => $record->aiDefaultObservacion(),
                            ])
                            ->form([
                                Select::make('is_pep')
                                    ->label('¿Es la contraparte PEP? (Persona Expuesta Políticamente)')
                                    ->options([
                                        'Sí' => 'Sí',
                                        'No' => 'No',
                                    ])
                                    ->required(),

                                Group::make([
                                    TextInput::make('contact_person_name')
                                        ->label('Nombre de la persona de contacto')
                                        ->helperText('Ejemplo: Juan Pérez')
                                        ->required(),

                                    TextInput::make('contact_person_position')
                                        ->label('Cargo de la persona de contacto')
                                        ->helperText('Ejemplo: Gerente de Cumplimiento')
                                        ->required(),

                                    TextInput::make('contact_person_email')
                                        ->label('Correo de la persona de contacto')
                                        ->email()
                                        ->helperText('Ejemplo: juan.perez@empresa.com')
                                        ->required(),
                                ])->columns(3),

                                textarea::make('observacion')
                                    ->label('Observaciones')
                                    ->helperText('Ejemplo: Las observaciones del informe')
                                    ->required(),
                            ])
                            ->action(function ($record, array $data) {
                                $record->approveAiResponse($data);
                                Mail::queue(new NotificationResultMail($record->code, $record, $record->num_consult));
                                $this->dispatch('alert', [
                                    'title' => 'Gracias!',
                                    'text'  => 'Solicitud cerrada con la respuesta de IA.',
                                    'icon'  => 'success'
                                ]);
                            }),
                        Action::make('rejectAiResponse')
                            ->label('Rechazar')
                            ->icon('heroicon-o-x-circle')
                            ->color('danger')
                            ->action(function ($record) {
                                $record->rejectAiResponse();
                                $this->dispatch('alert', [
                                    'title' => 'Respuesta rechazada',
                                    'text'  => 'La respuesta de IA fue rechazada. La solicitud no fue modificada.',
                                    'icon'  => 'info'
                                ]);
                            }),
                        Action::make('closeAiResponse')
                            ->label('Cerrar')
                            ->color('gray')
                            ->close(),
                    ]),
                ActionGroup::make([
                    Action::make('modal')
                        ->label('ver información')
                        ->icon('heroicon-o-eye')
                        ->color('success')
                        ->modalContent(fn($record): View => view(
                            'livewire.module.modal.info',
                            ['record' => $record],
                        ))->modalSubmitAction(false)->modalCancelAction(fn(StaticAction $action) => $action->label('Cerrar')),

                    Action::make('edit')
                        ->label('editar')
                        ->icon('heroicon-o-pencil')
                        ->color('primary')
                        ->url(fn($record): string => route('ope.service-request.edit', $record->id))
                        ->hidden(fn($record): bool => $record->status !== 'Pendiente'),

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
                                ->required()
                                ->label('Motivo de cancelación')
                        ])
                        ->action(function (array $data, $record) {
                            $record->update(
                                [
                                    'status' => 'Cancelada',
                                    'operador_to_customer_comment' => $data['comments']
                                ]
                            );
                            Mail::queue(new NotificationStatusProcessMail($record->code, $record));
                        })
                        ->hidden(fn($record) => $record->status === 'Cancelada' || $record->status === 'Cancelada por el cliente' || $record->status === 'Realizado' || $record->status === 'No se presento'),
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
                    case 'Debida Diligencia':
                    case 'Debida Diligencia Intensificada':
                        return $this->formDebida($record->status);
                    default:
                        # code...
                        break;
                }
            })
            ->action(function (array $data, $record) {
                switch ($record->type_service) {

                    case 'Debida Diligencia':
                    case 'Debida Diligencia Intensificada':
                        return $this->saveDebida($record, $data);

                    default:
                        # code...
                        break;
                }

            })->visible(function ($record) {
                $estadosExcluidos = ['Cancelada', 'Cancelada por el cliente', 'Realizado', 'No se presento'];
                return !in_array($record->status, $estadosExcluidos);
            });
    }



    /**
     * gestion de Debida Diligencia
     */
    private function formDebida($status)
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
                            "Intensificada" => "Intensificada"
                        ])
                        ->default('Realizado')
                        ->required(),

                    $this->SelectTypeFile(
                        [
                            "make" => "vinculo",
                            "label" => "forma de subir el informe"
                        ],
                        visible: true,
                        visibilityCondition: fn(Get $get) => $get('status') === 'Realizado'
                    ),

                    Select::make('concepto')
                        ->label('Emitir concepto')
                        ->reactive()
                        ->options([
                            'Favorable' => 'Favorable',
                            'Desfavorable' => 'Desfavorable',
                            'Favorable con observación' => 'Favorable con observación',
                        ])->required(fn(Get $get) => $get('status') === 'Realizado')
                        ->visible(function (Get $get) {
                            return $get('status') === 'Realizado';
                        }),

                    Select::make('is_pep')
                        ->label('¿Es la contraparte PEP? (Persona Expuesta Políticamente)')
                        ->options([
                            'Sí' => 'Sí',
                            'No' => 'No',
                        ])
                        ->required(fn(Get $get) => $get('status') === 'Realizado')
                        ->reactive()
                        ->visible(function (Get $get) {
                            return $get('status') === 'Realizado';
                        }),

                    Group::make([
                        TextInput::make('contact_person_name')
                            ->label('Nombre de la persona de contacto')
                            ->helperText('Ejemplo: Juan Pérez')
                            ->required(fn(Get $get) => $get('status') === 'Realizado'),

                        TextInput::make('contact_person_position')
                            ->label('Cargo de la persona de contacto')
                            ->helperText('Ejemplo: Gerente de Cumplimiento')
                            ->required(fn(Get $get) => $get('status') === 'Realizado'),

                        TextInput::make('contact_person_email')
                            ->label('Correo de la persona de contacto')
                            ->email()
                            ->helperText('Ejemplo: juan.perez@empresa.com')
                            ->required(fn(Get $get) => $get('status') === 'Realizado'),
                    ])
                        ->visible(function (Get $get) {
                            return $get('status') === 'Realizado';
                        })
                        ->columns(3),

                    TextInput::make('url')
                        ->url()
                        ->label('Link del informe')
                        ->prefix('Link')
                        ->required(fn(Get $get) => $get('status') === 'Realizado')
                        ->reactive()
                        ->live(onBlur: true)
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'url' && $get('status') === 'Realizado';
                        }),

                    FileUpload::make('archivo')
                        ->label('Informes')
                        ->disk('local')
                        ->visibility('public')
                        ->multiple()
                        ->required(fn(Get $get) => $get('status') === 'Realizado')
                        ->directory('ope-service-request')
                        ->maxSize(25000)
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' && $get('status') === 'Realizado';
                        }),

                    TextInput::make('queries')
                        ->label('No. consulta')
                        ->required()
                        ->numeric()
                        ->reactive()
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' || $get('vinculo') === 'url' && $get('status') === 'Realizado' || $get('status') === 'Intensificada';
                        }),

                    textarea::make('comments')
                        ->label('observaciones')
                        ->helperText('Ejemplo: Las observaciones del informe')
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' || $get('vinculo') === 'url' && $get('status') === 'Realizado' || $get('status') === 'Intensificada';
                        })
                        ->required(function(Get $get){
                            return $get('concepto') == "Desfavorable";
                        }),

                    textarea::make('intensified_reason')
                        ->label('Motivo del paso a Debida Diligencia Intensificada (opcional)')
                        ->visible(fn(Get $get) => $get('status') === 'Intensificada'),

                    textarea::make('ddi_requested_docs')
                        ->label('Documentos adicionales que se solicitan al cliente (opcional)')
                        ->helperText('El cliente verá este texto y podrá adjuntar los documentos una sola vez.')
                        ->visible(fn(Get $get) => $get('status') === 'Intensificada'),

                    //cancelacion
                    textarea::make('comments')
                        ->label('motivo de cancelación')
                        ->helperText('Ejemplo: El informe no cumple con los requisitos')
                        ->required(fn(Get $get) => $get('status') === 'Cancelada')
                        ->visible(function (Get $get) {
                            return $get('status') === 'Cancelada';
                        })
                ];
            case 'Intensificada':
                return [
                    Select::make('status')
                        ->label('Cambio de estado')
                        ->reactive()
                        ->options([
                            "Realizado" => "Realizado",
                            "Cancelada" => "Cancelada",
                            "Intensificada" => "Intensificada"
                        ])->required(),

                    $this->SelectTypeFile(
                        [
                            "make" => "vinculo",
                            "label" => "forma de subir el informe"
                        ],
                        visible: true,
                        visibilityCondition: fn(Get $get) => $get('status') === 'Realizado'
                    ),

                    Select::make('concepto')
                        ->label('Emitir concepto')
                        ->reactive()
                        ->options([
                            'Favorable' => 'Favorable',
                            'Desfavorable' => 'Desfavorable',
                            'Favorable con observación' => 'Favorable con observación',
                        ])->required(fn(Get $get) => $get('status') === 'Realizado')
                        ->visible(function (Get $get) {
                            return $get('status') === 'Realizado';
                        }),

                    Select::make('is_pep')
                        ->label('¿Es la contraparte PEP? (Persona Expuesta Políticamente)')
                        ->options([
                            'Sí' => 'Sí',
                            'No' => 'No',
                        ])
                        ->required(fn(Get $get) => $get('status') === 'Realizado')
                        ->reactive()
                        ->visible(function (Get $get) {
                            return $get('status') === 'Realizado';
                        }),

                    Group::make([
                        TextInput::make('contact_person_name')
                            ->label('Nombre de la persona de contacto')
                            ->helperText('Ejemplo: Juan Pérez')
                            ->required(fn(Get $get) => $get('status') === 'Realizado'),

                        TextInput::make('contact_person_position')
                            ->label('Cargo de la persona de contacto')
                            ->helperText('Ejemplo: Gerente de Cumplimiento')
                            ->required(fn(Get $get) => $get('status') === 'Realizado'),

                        TextInput::make('contact_person_email')
                            ->label('Correo de la persona de contacto')
                            ->email()
                            ->helperText('Ejemplo: juan.perez@empresa.com')
                            ->required(fn(Get $get) => $get('status') === 'Realizado'),
                    ])
                        ->visible(function (Get $get) {
                            return $get('status') === 'Realizado';
                        })
                        ->columns(3),

                    TextInput::make('url')
                        ->url()
                        ->label('Link del informe')
                        ->prefix('Link')
                        ->required(fn(Get $get) => $get('status') === 'Realizado')
                        ->reactive()
                        ->live(onBlur: true)
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'url' && $get('status') === 'Realizado';
                        }),

                    FileUpload::make('archivo')
                        ->label('Informes')
                        ->disk('local')
                        ->visibility('public')
                        ->multiple()
                        ->required(fn(Get $get) => $get('status') === 'Realizado')
                        ->directory('ope-service-request')
                        ->maxSize(25000)
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' && $get('status') === 'Realizado';
                        }),

                    TextInput::make('queries')
                        ->label('No. consulta')
                        ->required()
                        ->numeric()
                        ->reactive()
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' || $get('vinculo') === 'url' && $get('status') === 'Realizado' || $get('status') === 'Intensificada';
                        }),
                    textarea::make('observacion')
                        ->label('observaciones')
                        ->visible(function (Get $get) {
                            return $get('vinculo') === 'archivo' || $get('vinculo') === 'url' && $get('status') === 'Realizado' || $get('status') === 'Intensificada';
                        })
                        ->required(),

                    textarea::make('intensified_reason')
                        ->label('Motivo del paso a Debida Diligencia Intensificada (opcional)')
                        ->visible(fn(Get $get) => $get('status') === 'Intensificada'),

                    textarea::make('ddi_requested_docs')
                        ->label('Documentos adicionales que se solicitan al cliente (opcional)')
                        ->helperText('El cliente verá este texto y podrá adjuntar los documentos una sola vez.')
                        ->visible(fn(Get $get) => $get('status') === 'Intensificada'),

                    //cancelacion
                    textarea::make('comments')
                        ->label('motivo de cancelación')
                        ->required(fn(Get $get) => $get('status') === 'Cancelada')
                        ->visible(function (Get $get) {
                            return $get('status') === 'Cancelada';
                        })
                ];
        }
    }

    private function saveDebida($record, $data)
    {
        switch ($record->status) {
            case 'En proceso':
                if ($data['status'] == 'Realizado') {
                    if ($data['vinculo'] == 'url') {
                        $link = $data['url'];
                        $record->update([
                            'status'                        => 'Realizado',
                            'result'                        => $data['concepto'],
                            'is_pep'                        => $data['is_pep'],
                            'observacion'                   => $data['observacion'] ?? null,
                            'operador_to_customer_comment'  => $data['comments'] ?? null,
                            'result_document'               => $link,
                            'status_accounting'             => 'Por facturar',
                            'date_end_service'              => now(),
                            'contact_person_name'           => $data['contact_person_name'],
                            'contact_person_position'       => $data['contact_person_position'],
                            'contact_person_email'          => $data['contact_person_email'],
                            'num_consult'                   => $data['queries'],
                        ]);

                        $this->dispatch('alert', [
                            'title'=> 'Gracias!',
                            'text' => 'Cambio guardado exitosamente.',
                            'icon' => 'success'
                        ]);

                    } else {
                        $date = $this->dateSeparate($record->created_at);
                        $folderPath = 'CONSULTORES/'.$record->user->company->name."/".$date['Y']."/".$date['m']."/".$record->identification_number;
                        $link = ServiceRequests::uploadFile($data['archivo'], $folderPath);
                        $links = count($link) >= 2 ? json_encode(array_values($link), JSON_UNESCAPED_SLASHES) : array_values($link)[0];

                        $record->update([
                            'status'                        => 'Realizado',
                            'result'                        => $data['concepto'],
                            'is_pep'                        => $data['is_pep'],
                            'result_document'               => $links,
                            'observacion'                   => $data['observacion'] ?? null,
                            'operador_to_customer_comment'  => $data['comments'] ?? null,
                            'status_accounting'             => 'Por facturar',
                            'date_end_service'              => now(),
                            'contact_person_name'           => $data['contact_person_name'],
                            'contact_person_position'       => $data['contact_person_position'],
                            'contact_person_email'          => $data['contact_person_email'],
                            'num_consult'                   => $data['queries'],
                        ]);
                        $this->dispatch('alert', [
                            'title'=> 'Gracias!',
                            'text' => 'Cambio guardado exitosamente.',
                            'icon' => 'success'
                        ]);
                    }
                    Mail::queue(new NotificationResultMail($record->code, $record, $record->num_consult));
                } elseif ($data['status'] == "Cancelada") {
                    $record->update([
                        'status'                       => 'Cancelada',
                        'operador_to_customer_comment' => $data['comments']
                    ]);
                    $this->dispatch('alert', [
                        'title'=> 'Gracias!',
                        'text' => 'Cambio guardado exitosamente.',
                        'icon' => 'success'
                    ]);
                    Mail::queue(new NotificationStatusProcessMail($record->code, $record));

                } elseif ($data['status'] == "Intensificada") {
                    $record->update([
                        'status'                       => 'Intensificada',
                        'operador_to_customer_comment' => $data['comments'],
                        'intensified_at'               => $record->intensified_at ?? now(),
                        'intensified_reason'           => $data['intensified_reason'] ?? $record->intensified_reason,
                        'ddi_requested_docs'           => $data['ddi_requested_docs'] ?? $record->ddi_requested_docs,
                    ]);
                    $this->dispatch('alert', [
                        'title'=> 'Gracias!',
                        'text' => 'Cambio guardado exitosamente.',
                        'icon' => 'success'
                    ]);
                    Mail::queue(new NotificationStatusProcessMail($record->code, $record));

                }
                break;
            case 'Intensificada':
                if ($data['status'] == 'Realizado') {
                    if ($data['vinculo'] == 'url') {
                        $link = $data['url'];
                        $record->update([
                            'status'                       => 'Realizado',
                            'result'                       => $data['concepto'],
                            'is_pep'                       => $data['is_pep'],
                            'observacion'                  => $data['observacion'] ?? null,
                            'operador_to_customer_comment' => $data['comments'] ?? null,
                            'result_document'              => $link,
                            'status_accounting'            => 'Por facturar',
                            'date_end_service'             => now(),
                            'contact_person_name'          => $data['contact_person_name'],
                            'contact_person_position'      => $data['contact_person_position'],
                            'contact_person_email'         => $data['contact_person_email'],
                            'num_consult'                  => $data['queries'],
                        ]);

                        $this->dispatch('alert', [
                            'title'=> 'Gracias!',
                            'text' => 'Cambio guardado exitosamente.',
                            'icon' => 'success'
                        ]);

                    } else {
                        $date = $this->dateSeparate($record->created_at);
                        $folderPath = 'CONSULTORES/'.$record->user->company->name."/".$date['Y']."/".$date['m']."/".$record->identification_number;
                        $link = ServiceRequests::uploadFile($data['archivo'], $folderPath);
                        $links = count($link) >= 2 ? json_encode(array_values($link), JSON_UNESCAPED_SLASHES) : array_values($link)[0];
                        $record->update([
                            'status'                       => 'Realizado',
                            'result'                       => $data['concepto'],
                            'is_pep'                       => $data['is_pep'],
                            'result_document'              => $links,
                            'status_accounting'            => 'Por facturar',
                            'observacion'                  => $data['observacion'] ?? null,
                            'operador_to_customer_comment' => $data['comments'] ?? null,
                            'date_end_service'             => now(),
                            'contact_person_name'          => $data['contact_person_name'],
                            'contact_person_position'      => $data['contact_person_position'],
                            'contact_person_email'         => $data['contact_person_email'],
                            'num_consult'                  => $data['queries'],
                        ]);
                        $this->dispatch('alert', [
                            'title'=> 'Gracias!',
                            'text' => 'Cambio guardado exitosamente.',
                            'icon' => 'success'
                        ]);
                    }
                    Mail::queue(new NotificationResultMail($record->code, $record, $record->num_consult));
                } elseif ($data['status'] == "Cancelada") {
                    $record->update([
                        'status'                       => 'Cancelada',
                        'operador_to_customer_comment' => $data['comments']
                    ]);
                    $this->dispatch('alert', [
                        'title'=> 'Gracias!',
                        'text' => 'Cambio guardado exitosamente.',
                        'icon' => 'success'
                    ]);
                    Mail::queue(new NotificationStatusProcessMail($record->code, $record));

                } elseif ($data['status'] == "Intensificada") {
                    $record->update([
                        'status'                       => 'Intensificada',
                        'operador_to_customer_comment' => $data['comments'],
                        'intensified_at'               => $record->intensified_at ?? now(),
                        'intensified_reason'           => $data['intensified_reason'] ?? $record->intensified_reason,
                        'ddi_requested_docs'           => $data['ddi_requested_docs'] ?? $record->ddi_requested_docs,
                    ]);
                    $this->dispatch('alert', [
                        'title'=> 'Gracias!',
                        'text' => 'Cambio guardado exitosamente.',
                        'icon' => 'success'
                    ]);
                    Mail::queue(new NotificationStatusProcessMail($record->code, $record));

                }
                break;

            default:

                break;
        }
    }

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
     * Define las opciones de la barra de búsqueda.
     *
     * @return array
     */
    protected $queryString = [
        'tableFilters',
        'tableSortColumn' => ['default' => 'created_at'],
        'tableSortDirection' => ['default' => 'asc'],
        'tableSearchQuery' => ['except' => ''],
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
