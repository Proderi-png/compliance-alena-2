<?php

namespace App\Livewire\Module\ServiceRequest;

use Livewire\Component;
use App\Services\ServiceRequests;

use Filament\Forms;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
use Filament\Forms\Components\Section as Card;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Filament\Forms\Components\Radio;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\Facades\Storage;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\CheckboxList;
use App\Services\CompaniesService;

use Filament\Forms\Get;

class EditServiceRequestLivewire extends Component implements Forms\Contracts\HasForms
{

    use Forms\Concerns\InteractsWithForms;

    public $serviceRequest;

    public $is_combo_services = false;

    public $uniqid;

    public $type_service = [];
    public $type_combo = "";
    public $name_of_the_evaluated = '';
    public $identification_number = '';
    public $workstation = '';
    public $phone_1 = '';
    public $phone_2 = '';
    public $address = '';
    public $city = '';
    public $type_of_test = '';
    public $cost_center = '';
    public $customer_comment = '';
    public $formats;
    public $financial_state_file = "";
    public $other_file = "";
    public $inspektor_file = "";
    public $knowledge_format_file = "";
    public $bank_certification_file = "";
    public $commercial_references_file = "";
    public $rut_file = "";
    public $Other = "";
    public $identification_document_file = "";
    public $shareholding_composition_file = "";
    public $chamber_commerce_file = "";
    public $statement_income_file = "";
    public $counterparty = "";
    public $type_document = '';
    public $person_type = '';

    public $newServiceRequest;
    public $urlAPI = '';

    public $array = [];

    public function mount($id)
    {
        $this->serviceRequest   = ServiceRequests::getServiceRequest($id);
        $is_combo_services      = ($this->serviceRequest->type_service == "Estudio de seguridad" || $this->serviceRequest->type_service == "Estudio de confiabilidad") ? true : false;
        $this->uniqid           = $this->serviceRequest->code;


        $this->form->fill([
            'is_combo_services'         => $is_combo_services,
            'type_service'              => [$this->serviceRequest->type_service],
            'type_combo'                => $this->serviceRequest->type_service,
            'name_of_the_evaluated'     => $this->serviceRequest->name_of_the_evaluated,
            'identification_number'     => $this->serviceRequest->identification_number,
            'workstation'               => $this->serviceRequest?->workstation,
            'phone_1'                   => $this->serviceRequest?->phone_1,
            'phone_2'                   => $this->serviceRequest?->phone_2,
            'address'                   => $this->serviceRequest?->address,
            'city'                      => $this->serviceRequest?->city,
            'type_of_test'              => $this->serviceRequest?->polygraphRequest?->type_of_test,
            'cost_center'               => $this->serviceRequest?->vettingRequest?->cost_center,
            'customer_comment'          => $this->serviceRequest->customer_comment,
            'type_document'             => $this->serviceRequest->type_document,
            'person_type'               => $this->serviceRequest->person_type,
            'counterparty'              => $this->serviceRequest->counterparty,
        ]);
    }

    protected function getFormSchema(): array
    {
        return [

            Card::make()
            ->schema([
                Radio::make('type_service')
                    ->label('Tipo de servicio')
                    ->reactive()
                    ->options(function () {
                        return Auth::user()->hasRole('Oficial de Cumplimiento')
                            ? array('Debida Diligencia' => 'Debida Diligencia')
                            : CompaniesService::pluckService(Auth::user()->company->id);
                    })
                    ->hint('Escoja los servicios necesarios, de forma individual.')
                    ->hintIcon('heroicon-s-information-circle')
                    ->required()
            ]),
        Fieldset::make('Información del evaluado')
            ->columns(2)
            ->extraAttributes(['class' => 'bg-white'])
            ->schema([
                TextInput::make('name_of_the_evaluated')
                    ->label('Nombre del evaluado')
                    ->rules(['required', 'regex:/^[a-zA-Z0-9\s\p{L}]+$/u', 'max:100'])
                    ->required()
                    ->reactive()
                    ->dehydrateStateUsing(function ($state) {
                        $this->name_of_the_evaluated = Str::title($state);
                    }),

                TextInput::make('identification_number')
                    ->label('Número de identificación')
                    ->required()
                    ->numeric()
                    ->reactive(),

                Select::make('type_document')
                    ->label('Tipo de documento')
                    ->options(['Cedula De Ciudadania' => 'Cedula de Ciudadania', 'NIT' => 'NIT', 'Permiso De Permanencia' => 'Permiso de Permanencia', 'Personas Expuestas Políticamente' => 'Personas expuestas políticamente'])
                    ->hidden(
                        fn(Get $get) =>
                        $this->validatesHidden([
                            'Debida Diligencia',
                        ], $get)
                    )
                    ->reactive()
                    ->dehydrateStateUsing(function ($state) {
                        $this->type_document = Str::title($state);
                    }),
                Select::make('person_type')
                    ->label('Tipo de Persona')
                    ->options(['Natural' => 'Natural', 'Juridica' => 'Juridica'])
                    ->hidden(
                        fn(Get $get) =>
                        $this->validatesHidden([
                            'Debida Diligencia',
                        ], $get)
                    )
                    ->reactive()
                    ->dehydrateStateUsing(function ($state) {
                        $this->person_type = Str::title($state);
                    }),
                Select::make('counterparty')
                    ->label('Contra Parte')
                    ->options(['Proveedor' => 'proveedor', 'Cliente' => 'cliente', 'Empleado' => 'empleado', 'Accionista ' => 'accionista', 'Otros' => 'Otros'])
                    ->hidden(
                        fn(Get $get) =>
                        $this->validatesHidden([
                            'Debida Diligencia',
                        ], $get)
                    )
                    ->reactive()
                    ->dehydrateStateUsing(function ($state) {
                        $this->counterparty = Str::title($state);
                    }),

                TextInput::make('Other')
                    ->label('Otros')
                    ->reactive()
                    ->hidden(
                        fn(Get $get) =>
                        $get('counterparty') != 'Otros'
                    ),

                TextInput::make('workstation')
                    ->label('Cargo')
                    ->rules(['regex:/^[a-zA-Z0-9\s\p{L}]+$/u', 'max:100'])
                    ->hidden(
                        fn(Get $get) =>
                        $this->validatesHidden([
                            'Poligrafia',
                            'Visita domiciliaria',
                            'Investigaciones',
                            'Estudio de confiabilidad',
                            'Estudio de seguridad',
                        ], $get)
                    )
                    ->reactive()
                    ->dehydrateStateUsing(function ($state) {
                        $this->workstation = Str::title($state);
                    }),

                TextInput::make('phone_1')
                    ->label('Celular')
                    ->prefix('+57')
                    ->numeric()
                    ->required(
                        fn(Get $get) =>
                        $this->validatesRequired([
                            'Poligrafia',
                            'Visita domiciliaria',
                            'Estudio de confiabilidad',
                            'Estudio de seguridad'
                        ], $get)
                    )
                    ->hidden(
                        fn(Get $get) =>
                        $this->validatesHidden([
                            'Poligrafia',
                            'Visita domiciliaria',
                            'Investigaciones',
                            'Estudio de confiabilidad',
                            'Estudio de seguridad',
                        ], $get)
                    )
                    ->reactive(),

                TextInput::make('phone_2')
                    ->label('Teléfono')
                    ->prefix('60x')
                    ->tel()
                    ->numeric()
                    ->hidden(
                        fn(Get $get) =>
                        $this->validatesHidden([
                            'Poligrafia',
                            'Visita domiciliaria',
                            'Investigaciones',
                            'Estudio de confiabilidad',
                            'Estudio de seguridad',
                        ], $get)
                    )
                    ->reactive(),

                TextInput::make('address')
                    ->label('Dirección')
                    ->required(
                        fn(Get $get) =>
                        $this->validatesRequired([
                            'Visita domiciliaria',
                            'Estudio de confiabilidad',
                            'Estudio de seguridad'
                        ], $get)
                    )
                    ->hidden(
                        fn(Get $get) =>
                        $this->validatesHidden([
                            'Poligrafia',
                            'Visita domiciliaria',
                            'Investigaciones',
                            'Estudio de confiabilidad',
                            'Estudio de seguridad',
                        ], $get)
                    )
                    ->reactive()
                    ->dehydrateStateUsing(function ($state) {
                        $this->address = Str::title($state);
                    }),

                TextInput::make('city')
                    ->label('Ciudad')
                    ->rules(['required', 'regex:/^[a-zA-Z0-9\s\p{L}]+$/u', 'max:100'])
                    ->datalist([
                        'Barranquilla',
                        'Santa Marta',
                        'Valledupar',
                        'Cartagena',
                        'Medellin',
                        'Bogóta',
                    ])
                    ->required(
                        fn(Get $get) =>
                        $this->validatesRequired([
                            'Poligrafia',
                            'Visita domiciliaria',
                            'Estudio de confiabilidad',
                            'Estudio de seguridad'
                        ], $get)
                    )
                    ->hidden(
                        fn(Get $get) =>
                        $this->validatesHidden([
                            'Poligrafia',
                            'Visita domiciliaria',
                            'Investigaciones',
                            'Estudio de confiabilidad',
                            'Estudio de seguridad',
                        ], $get)
                    )
                    ->reactive()
                    ->dehydrateStateUsing(function ($state) {
                        $this->city = Str::title($state);
                    }),

            ]),


       Card::make()
            ->schema([
                Fieldset::make('Documentos')
                    ->columns(3)
                    ->extraAttributes(['class' => 'bg-white'])
                    ->schema([
                        FileUpload::make('identification_document_file')
                            ->label('Documento de identidad')
                            ->disk('local')
                            ->required()
                            ->visibility('public')
                            ->directory('due_diligences')
                            ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                return (string) str($this->uniqid . '-' . rand(1, 10) . '.' . $file->getClientOriginalExtension())->prepend('formato-');
                            })
                            ->maxSize(5024)
                            ->acceptedFileTypes([
                                'application/pdf',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'application/msword',
                                'application/vnd.ms-excel',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'application/vnd.ms-powerpoint',
                                'application/vnd.openxmlformats-officedocument.presentationml.presentation'
                            ])
                            ,
                        FileUpload::make('rut_file')
                            ->label('RUT')
                            ->disk('local')
                            ->required()
                            ->visibility('public')
                            ->directory('due_diligences')
                            ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                return (string) str($this->uniqid . '-' . rand(1, 10) . '.' . $file->getClientOriginalExtension())->prepend('formato-');
                            })
                            ->maxSize(5024)
                            ->acceptedFileTypes([
                                'application/pdf',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'application/msword',
                                'application/vnd.ms-excel',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'application/vnd.ms-powerpoint',
                                'application/vnd.openxmlformats-officedocument.presentationml.presentation'
                            ])
                           ,
                        FileUpload::make('chamber_commerce_file')
                            ->label('Archivo de cámara de comercio')
                            ->disk('local')
                            ->visibility('public')
                            ->directory('due_diligences')
                            ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                return (string) str($this->uniqid . '-' . rand(1, 10) . '.' . $file->getClientOriginalExtension())->prepend('formato-');
                            })
                            ->reactive()
                            ->required(
                                fn(Get $get) =>
                                $get('person_type') == 'Juridica'
                            )
                            ->maxSize(5024)
                            ->acceptedFileTypes([
                                'application/pdf',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'application/msword',
                                'application/vnd.ms-excel',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'application/vnd.ms-powerpoint',
                                'application/vnd.openxmlformats-officedocument.presentationml.presentation'
                            ])
                            ,

                        FileUpload::make('financial_state_file')
                            ->label('Archivo de estado financiero')
                            ->disk('local')
                            ->visibility('public')
                            ->directory('due_diligences')
                            ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                return (string) str($this->uniqid . '-' . rand(1, 10) . '.' . $file->getClientOriginalExtension())->prepend('formato-');
                            })
                            ->reactive()
                            ->required(
                                fn(Get $get) =>
                                $get('person_type') == 'Juridica'
                            )
                            ->maxSize(5024)
                            ->acceptedFileTypes([
                                'application/pdf',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'application/msword',
                                'application/vnd.ms-excel',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'application/vnd.ms-powerpoint',
                                'application/vnd.openxmlformats-officedocument.presentationml.presentation'
                            ])
                           ,
                        FileUpload::make('shareholding_composition_file')
                            ->label('Archivo de composición accionaria')
                            ->disk('local')
                            ->visibility('public')
                            ->directory('due_diligences')
                            ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                return (string) str($this->uniqid . '-' . rand(1, 10) . '.' . $file->getClientOriginalExtension())->prepend('formato-');
                            })
                            ->maxSize(5024)
                            ->acceptedFileTypes([
                                'application/pdf',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'application/msword',
                                'application/vnd.ms-excel',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'application/vnd.ms-powerpoint',
                                'application/vnd.openxmlformats-officedocument.presentationml.presentation'
                            ])
                            ->reactive()
                            ->required(
                                fn(Get $get) =>
                                $get('person_type') == 'Juridica'
                            ),
                        FileUpload::make('statement_income_file')
                            ->label('Archivo de declaración de renta')
                            ->disk('local')
                            ->required()
                            ->visibility('public')
                            ->directory('due_diligences')
                            ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                return (string) str($this->uniqid . '-' . rand(1, 10) . '.' . $file->getClientOriginalExtension())->prepend('formato-');
                            })
                            ->maxSize(5024)
                            ->acceptedFileTypes([
                                'application/pdf',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'application/msword',
                                'application/vnd.ms-excel',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'application/vnd.ms-powerpoint',
                                'application/vnd.openxmlformats-officedocument.presentationml.presentation'
                            ])
                            ->reactive()
                            ->required(
                                fn(Get $get) =>
                                $get('person_type') == 'Juridica'
                            ),
                        FileUpload::make('commercial_references_file')
                            ->label('Archivo de referencias comerciales')
                            ->disk('local')
                            ->visibility('public')
                            ->directory('due_diligences')
                            ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                return (string) str($this->uniqid . '-' . rand(1, 10) . '.' . $file->getClientOriginalExtension())->prepend('formato-');
                            })
                            ->maxSize(5024)
                            ->acceptedFileTypes([
                                'application/pdf',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'application/msword',
                                'application/vnd.ms-excel',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'application/vnd.ms-powerpoint',
                                'application/vnd.openxmlformats-officedocument.presentationml.presentation'
                            ])
                            ->reactive()
                            ->required(
                                fn(Get $get) =>
                                $get('person_type') == 'Juridica'
                            ),
                        FileUpload::make('bank_certification_file')
                            ->label('Archivo de certificación bancaria')
                            ->disk('local')
                            ->visibility('public')
                            ->directory('due_diligences')
                            ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                return (string) str($this->uniqid . '-' . rand(1, 10) . '.' . $file->getClientOriginalExtension())->prepend('formato-');
                            })
                            ->maxSize(5024)
                            ->acceptedFileTypes([
                                'application/pdf',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'application/msword',
                                'application/vnd.ms-excel',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'application/vnd.ms-powerpoint',
                                'application/vnd.openxmlformats-officedocument.presentationml.presentation'
                            ])
                            ->reactive()
                            ->required(
                                fn(Get $get) =>
                                $get('person_type') == 'Juridica'
                            ),
                        FileUpload::make('knowledge_format_file')
                            ->label('Archivo de formato de conocimiento')
                            ->disk('local')
                            ->reactive()
                           ->required()
                            ->visibility('public')
                            ->directory('due_diligences')
                            ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                return (string) str($this->uniqid . '-' . rand(1, 10) . '.' . $file->getClientOriginalExtension())->prepend('formato-');
                            })
                            ->maxSize(5024)
                            ->acceptedFileTypes([
                                'application/pdf',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'application/msword',
                                'application/vnd.ms-excel',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'application/vnd.ms-powerpoint',
                                'application/vnd.openxmlformats-officedocument.presentationml.presentation'
                            ])
                            ,

                        FileUpload::make('other_file')
                            ->label('Otros Archivos')
                            ->disk('local')
                            ->visibility('public')
                            ->directory('due_diligences')
                            ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                                return (string) str($this->uniqid . '-' . rand(1, 10) . '.' . $file->getClientOriginalExtension())->prepend('formato-');
                            })
                            ->maxSize(5024)
                            ->acceptedFileTypes([
                                'application/pdf',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'application/msword',
                                'application/vnd.ms-excel',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'application/vnd.ms-powerpoint',
                                'application/vnd.openxmlformats-officedocument.presentationml.presentation'
                            ])
                            ,


                    ]),


                Fieldset::make('Comentarios')
                    ->columns(1)
                    ->extraAttributes(['class' => 'bg-white'])
                    ->schema([
                        Textarea::make('customer_comment')
                            ->label('Escriba su Comentario')
                            ->rows(3)
                            ->cols(3)
                            ->minLength(2)
                            ->maxLength(255)
                            ->reactive(),
                    ]),

            ])->hidden(
                fn(Get $get) =>
                $get('type_service') == [] &&
                $get('type_combo') == ''
            ),

        ];
    }

    public function createjson()
    {
        $array = [];
        if ($this->chamber_commerce_file != "") {
            $array['chamber_commerce_file'] = $this->savefile($this->chamber_commerce_file);
        }
        if ($this->financial_state_file != "") {
            $array['financial_state_file'] = $this->savefile($this->financial_state_file);
        }
        if ($this->shareholding_composition_file != "") {
            $array['shareholding_composition_file'] = $this->savefile($this->shareholding_composition_file);
        }
        if ($this->statement_income_file != "") {
            $array['statement_income_file'] = $this->savefile($this->statement_income_file);
        }
        if ($this->identification_document_file != "") {
            $array['identification_document_file'] = $this->savefile($this->identification_document_file);
        }
        if ($this->rut_file != "") {
            $array['rut_file'] = $this->savefile($this->rut_file);
        }
        if ($this->commercial_references_file != "") {
            $array['commercial_references_file'] = $this->savefile($this->commercial_references_file);
        }
        if ($this->bank_certification_file != "") {
            $array['bank_certification_file'] = $this->savefile($this->bank_certification_file);
        }
        if ($this->knowledge_format_file != "") {
            $array['knowledge_format_file'] = $this->savefile($this->knowledge_format_file);
        }
        if ($this->inspektor_file != "") {
            $array['inspektor_file'] = $this->savefile($this->inspektor_file);
        }
        if ($this->other_file != "") {
            $array['other_file'] = $this->savefile($this->other_file);
        }

        return $array;
    }

    public function savefile($file)
    {
        $folderPath = 'CONSULTORES/' . $this->serviceRequest->user->company->name . "/" . date('Y') . "/" . date('m') . "/" . $this->name_of_the_evaluated . "/Formatos";
        $link = ServiceRequests::uploadFile($file, $folderPath);
        return $link;
    }

    public function submit()
    {
        $this->form->getState();
        $this->save();
        $fotmatos = $this->createjson();
        $this->serviceRequest->update(['formats' => $fotmatos]);

        if ($this->is_combo_services == true) {
            $message = "Solicitud de servicio actualizada con éxito.";
        } else {
            $countServices = count($this->type_service);
            if ($countServices == 1) {
                $message = "Solicitud de servicio actualizada con éxito.";
            } else {
                $message = "$countServices solicitudes actualizadas con éxito.";
            }
        }
        return redirect()->route('ope.service-request.index')->with('success', $message);
    }

    private function save(): void
    {
        if ($this->is_combo_services == true) {

            if ($this->type_combo == "Estudio de seguridad") {

                // Crear registro en la DB
                $this->create($this->type_combo);


                $this->serviceRequest->vettingRequest()->update([
                    'cost_center' => $this->cost_center
                ]);

            } else if ($this->type_combo == "Estudio de confiabilidad") {
                // Crear registro en la DB
                $this->create($this->type_combo);


                $this->serviceRequest->polygraphRequest()->update([
                    'type_of_test' => $this->type_of_test
                ]);

                $this->serviceRequest->vettingRequest()->update([
                    'cost_center' => $this->cost_center
                ]);

            }
        }else {
            $mapped = Arr::map($this->type_service, function ($value, $key) {
                if ($value == "Poligrafia") {
                    // Crear registro en la DB
                    $this->create($value);


                    $this->serviceRequest->polygraphRequest()->update([
                        'type_of_test' => $this->type_of_test
                    ]);

                } else if ($value == "Vetting") {
                    // Crear registro en la DB
                    $this->serviceRequest->update([
                        'type_service'              => $value,
                        'name_of_the_evaluated'     => $this->name_of_the_evaluated,
                        'identification_number'     => $this->identification_number,
                        'customer_comment'          => $this->customer_comment,
                    ]);

                    $this->serviceRequest->vettingRequest()->update([
                        'cost_center' => $this->cost_center
                    ]);

                } else if ($value == "Visita domiciliaria") {

                    // Crear registro en la DB
                    $this->create($value);


                } else if ($value == "Análisis financiero") {

                    // Crear registro en la DB
                    $this->serviceRequest->update([
                        'type_service'              => $value,
                        'name_of_the_evaluated'     => $this->name_of_the_evaluated,
                        'identification_number'     => $this->identification_number,
                        'customer_comment'          => $this->customer_comment,
                    ]);

                } else if ($value == "Investigaciones") {
                    // Crear registro en la DB
                    $this->create($value);
                }
            });
        };
    }


    /**
     * Insertar registros en la base de datos
     */
    private function create($type_service)
    {
        if ($this->counterparty != 'otros') {

            $contraparte = $this->counterparty;

        } else {
            $contraparte = $this->Other;
        }

        $this->serviceRequest->update([
           'type_service' => $type_service,
            'code' => $this->uniqid,
            'counterparty' => $contraparte,
            'name_of_the_evaluated' => $this->name_of_the_evaluated,
            'identification_number' => $this->identification_number,
            'type_document' => $this->type_document,
            'person_type' => $this->person_type,
            'workstation' => $this->workstation,
            'phone_1' => $this->phone_1,
            'phone_2' => $this->phone_2,
            'address' => $this->address,
            'city' => $this->city,
            'customer_comment' => $this->customer_comment,
            'status' => 'Pendiente',
            'user_id' => Auth::user()->id
        ]);
    }

    /**
     *
     * $types_services es el conjunto de servicios en los que
     * una pregunta se debe mostrar, si un servicio no está
     * en esté array, entonces se entiende que dicha pregunta
     * se debe ocultar.
     *
     * $get es para obtener el array de servicios que el usuario
     * selecciono
     */
    private function validatesHidden($types_services, Get $get)
    {
        $hide = 0;
        $notHide = 0;

        foreach ($types_services as $key => $value) {

            if ($this->is_combo_services == false) {
                /**
                 * Verificar si existe el servicio en el array de servicios
                 * seleccionados por el cliente
                 */
                if (in_array($value, $get('type_service'))) {
                    // Aumentar la variable no_ocultar
                    $notHide++;
                } else {
                    // Automentar la variable ocultar
                    $hide++;
                }
            } else {

                if ($value == $get('type_combo')) {
                    // Aumentar la variable no_ocultar
                    $notHide++;
                } else {
                    // Automentar la variable ocultar
                    $hide++;
                }
            }
        }

        // Validamos cual variable es mayor.
        if ($notHide >= 1) {
            return false;
        } else {
            return true;
        }
    }

    private function validatesRequired($types_services = [], Get $get)
    {
        $required = 0;
        $notRequired = 0;

        foreach ($types_services as $key => $value) {

            if ($this->is_combo_services == false) {
                /**
                 * Verificar si existe el servicio en el array de servicios
                 * seleccionados por el cliente
                 */
                if (in_array($value, $get('type_service'))) {
                    // Aumentar la variable no_ocultar
                    $required++;
                } else {
                    // Automentar la variable ocultar
                    $notRequired++;
                }
            } else {

                if ($value == $get('type_combo')) {
                    // Aumentar la variable no_ocultar
                    $required++;
                } else {
                    // Automentar la variable ocultar
                    $notRequired++;
                }
            }
        }

        // Validamos cual variable es mayor.
        if ($required >= 1) {
            return true;
        } else {
            return false;
        }
    }

    // Validar si un campo es requerido
    private function validateRequired($type_service, Get $get)
    {
        if (in_array($type_service, $get('type_service'))) {
            return true;
        }

        return false;
    }

    public function placeholder()
    {
        return <<<HTML
            <div class="xl:px-10 2xl:px-20">


                    <div class="w-full mx-auto p-6 bg-white rounded-lg shadow-md">
                    <!-- Título del formulario -->
                    <div class="h-8 bg-gray-200 rounded w-3/4 mb-6 animate-pulse"></div>

                    <!-- Campo de entrada grande -->
                    <div class="h-10 bg-gray-200 rounded w-full mb-6 animate-pulse"></div>

                    <!-- Casillas de verificación o opciones -->
                    <div class="space-y-4 mb-6">
                        <div class="h-5 bg-gray-200 rounded w-full animate-pulse"></div>
                        <div class="h-5 bg-gray-200 rounded w-full animate-pulse"></div>
                        <div class="h-5 bg-gray-200 rounded w-full animate-pulse"></div>
                        <div class="h-5 bg-gray-200 rounded w-full animate-pulse"></div>
                        <div class="h-5 bg-gray-200 rounded w-full animate-pulse"></div>
                    </div>

                    <!-- Botones -->
                    <div class="flex space-x-4">
                        <div class="h-10 bg-gray-200 rounded w-20 flex-auto animate-pulse"></div>
                        <div class="h-10 bg-gray-200 rounded w-20 flex-auto animate-pulse"></div>
                    </div>
                    </div>

            </div>
            HTML;
    }
    public function render()
    {
        return view('livewire.module.servicerequest.edit-service-request-livewire');
    }
}
