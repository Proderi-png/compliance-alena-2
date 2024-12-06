<?php

namespace App\Livewire\Module\ServiceRequest;

use App\Jobs\SaveFormatsStorage;
use App\Mail\Operador\NotificationNewMail;
use Livewire\Component;

use Closure;
use Illuminate\Support\Carbon;
use Illuminate\Contracts\View\View;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Checkbox;

use Filament\Forms;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
use Filament\Forms\Components\Section as Card;
use Filament\Forms\Components\Radio;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\Facades\Storage;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Filament\Forms\Components\CheckboxList;

use Filament\Forms\Get;

use App\Models\ServiceRequestModel as ServiceRequest;
use App\Services\ServiceRequests;
use Filament\Forms\Components\Component as ComponentForm;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Services\CompaniesService;


class CreateServiceRequestLivewire extends Component implements Forms\Contracts\HasForms
{

    use Forms\Concerns\InteractsWithForms;

    public $is_combo_services = false;
    public $workstation = "";
    public $uniqid;
    public $address = "";
    public $city = "";
    public $financial_state_file = "";
    public $other_file = "";
    public $inspektor_file = "";
    public $knowledge_format_file = "";
    public $bank_certification_file = "";
    public $commercial_references_file = "";
    public $rut_file = "";
    public $Other = "";
    public $phone_1 = "";
    public $phone_2 = "";
    public $identification_document_file = "";
    public $shareholding_composition_file = "";
    public $chamber_commerce_file = "";
    public $statement_income_file = "";
    public $counterparty = "";
    public $type_document = '';
    public $person_type = '';
    public $type_service = [];
    public $type_combo = "";
    public $name_of_the_evaluated = '';
    public $identification_number = '';
    public $customer_comment = '';
    public $formats = [];

    public $newServiceRequest;
    public $urlAPI = '';

    public $array = [];

    public function mount(): void
    {
        $this->uniqid = uniqid('OSR');
        $this->form->fill([]);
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
                        ->options(['Cedula de Ciudadania' => 'Cedula de Ciudadania', 'NIT' => 'NIT', 'Permiso de Permanencia' => 'Permiso de Permanencia', 'Personas expuestas políticamente' => 'Personas expuestas políticamente'])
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
                        ->options(['Proveedor' => 'Proveedor', 'Cliente' => 'Cliente', 'Empleado' => 'Empleado', 'Accionista ' => 'Accionista', 'Otros' => 'Otros'])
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
        $folderPath = 'CONSULTORES/' . $this->newServiceRequest->user->company->name . "/" . date('Y') . "/" . date('m') . "/" . $this->name_of_the_evaluated . "/Formatos";
        $link = ServiceRequests::uploadFile($file, $folderPath);
        return $link;
    }


    public function submit()
    {
        DB::beginTransaction();
        $this->form->getState();
        $this->save();
        $fotmatos = $this->createjson();
        $this->newServiceRequest->update(['formats' => $fotmatos]);
        Mail::queue(new NotificationNewMail($this->uniqid, $this->newServiceRequest));
        DB::commit();

        $message = "Solicitud de servicio enviada con éxito.";

        return redirect()->route('ope.service-request.index')->with('success', $message);
    }

    private function save(): void
    {

        $value = $this->type_service;

        $this->create($value);
        $this->insertFormats();

        switch ($value) {
            case 'Poligrafia':

                $this->newServiceRequest->polygraphRequest()->create([
                    'type_of_test' => $this->type_of_test
                ]);
                break;
            case 'Vetting':
                $this->newServiceRequest->vettingRequest()->create([
                    'cost_center' => $this->cost_center
                ]);
                break;

            case 'Estudio de seguridad':
                $this->newServiceRequest->vettingRequest()->create([
                    'cost_center' => $this->cost_center
                ]);
                break;
            case 'Estudio de confiabilidad':
                $this->newServiceRequest->polygraphRequest()->create([
                    'type_of_test' => $this->type_of_test
                ]);

                $this->newServiceRequest->vettingRequest()->create([
                    'cost_center' => $this->cost_center
                ]);
                break;

        }

    }


    private function create($type_service)
    {

        if ($this->counterparty != 'otros') {

            $contraparte = $this->counterparty;

        } else {
            $contraparte = $this->Other;
        }

        $this->newServiceRequest = ServiceRequest::create([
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

    private function insertFormats()
    {
        $this->newServiceRequest->update([
            'formats' => $this->formats
        ]);
    }


    private function validatesHidden(array $types_services, Get $get)
    {
        return !in_array($get('type_service'), $types_services);
    }

    private function validatesRequired(array $types_services, Get $get)
    {
        return in_array($get('type_service'), $types_services);
    }

    private function validateRequired($type_service, Get $get)
    {
        return in_array($type_service, $get('type_service'));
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
        return view('livewire.service-request-livewire');
    }
}
