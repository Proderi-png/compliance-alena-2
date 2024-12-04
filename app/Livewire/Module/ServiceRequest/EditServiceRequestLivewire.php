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

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\CheckboxList;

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
        ]);
    }

    protected function getFormSchema(): array
    {
        return [

            Card::make()
                ->schema([
                    Toggle::make('is_combo_services')
                        ->inline(true)
                        ->label('Ver parquetes de servicios')
                        ->onIcon('heroicon-s-rectangle-stack')
                        ->offIcon('heroicon-s-view-columns')
                        ->reactive()
                        ->afterStateUpdated(function (Get $get, $set, $state) {
                            $set('type_service', []);
                            $set('type_combo', '');
                        }),
                ]),


            Card::make()
                ->schema([
                    CheckboxList::make('type_service')
                        ->label('Tipo de servicio')
                        ->reactive()
                        ->options([
                            'Poligrafia' => 'Poligrafia',
                            'Vetting' => 'Vetting',
                            'Visita domiciliaria' => 'Visita domiciliaria',
                            'Análisis financiero' => 'Análisis financiero',
                            'Investigaciones' => 'Investigaciones',
                        ])
                        ->hint('Escoja los servicios necesarios, de forma individual.')
                        ->hintIcon('heroicon-s-information-circle')
                        ->hidden(
                            fn (Get $get) =>
                            $get('is_combo_services') === true
                        )
                        ->required(
                            fn (Get $get) =>
                            $get('is_combo_services') == false
                        )
                    // ->afterStateUpdated(function (Get $get) {
                    // })
                    ,
                    Radio::make('type_combo')
                        ->label('Tipo de servicio')
                        ->reactive()
                        ->hint('Escoja un paquete de servicios.')
                        ->hintIcon('heroicon-s-information-circle')
                        ->options([
                            'Estudio de seguridad' => 'Estudio de seguridad',
                            'Estudio de confiabilidad' => 'Estudio de confiabilidad',
                        ])
                        ->descriptions([
                            'Estudio de seguridad' => 'Vetting - Visita domiciliaria.',
                            'Estudio de confiabilidad' => 'Vetting - Visita domiciliaria - Poligrafia.',
                        ])
                        ->hidden(
                            fn (Get $get) =>
                            $get('is_combo_services') === false
                        )
                        ->required(
                            fn (Get $get) =>
                            $get('is_combo_services') == true

                        )

                ]),


            Fieldset::make('Información del evaluado')
                ->columns(1)
                ->extraAttributes(['class' => 'bg-white'])
                ->schema([
                    TextInput::make('name_of_the_evaluated')
                        ->label('Nombre del evaluado')
                        ->rules(['required', 'regex:/^[a-zA-Z0-9\s]+$/', 'max:100'])
                        ->required()
                        ->reactive()
                        ->dehydrateStateUsing(function ($state) {
                            $this->name_of_the_evaluated = Str::title($state);
                        }),
                    // Esto se ejecuta en cada actualización del campo
                    // ->afterStateUpdated(function (TextInput $component, $state) {
                    //     $component->state(Str::title($state));
                    // }),

                    TextInput::make('identification_number')
                        ->label('Número de identificación')
                        ->required()
                        ->numeric()
                        ->reactive(),

                    TextInput::make('workstation')
                        ->label('Cargo')
                        ->rules(['required', 'regex:/^[a-zA-Z0-9\s]+$/', 'max:100'])
                        ->required(
                            fn (Get $get) =>
                            $this->validatesRequired([
                                'Poligrafia',
                                'Visita domiciliaria',
                                'Estudio de confiabilidad',
                                'Estudio de seguridad'
                            ], $get)
                        )
                        ->hidden(
                            fn (Get $get) =>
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
                            fn (Get $get) =>
                            $this->validatesRequired([
                                'Poligrafia',
                                'Visita domiciliaria',
                                'Estudio de confiabilidad',
                                'Estudio de seguridad'
                            ], $get)
                        )
                        ->hidden(
                            fn (Get $get) =>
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
                            fn (Get $get) =>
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
                            fn (Get $get) =>
                            $this->validatesRequired([
                                'Visita domiciliaria',
                                'Estudio de confiabilidad',
                                'Estudio de seguridad'
                            ], $get)
                        )
                        ->hidden(
                            fn (Get $get) =>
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
                        ->rules(['required', 'regex:/^[a-zA-Z0-9\s]+$/', 'max:100'])
                        ->datalist([
                            'Barranquilla',
                            'Santa Marta',
                            'Valledupar',
                            'Cartagena',
                            'Medellin',
                            'Bogóta',
                        ])
                        ->required(
                            fn (Get $get) =>
                            $this->validatesRequired([
                                'Poligrafia',
                                'Visita domiciliaria',
                                'Estudio de confiabilidad',
                                'Estudio de seguridad'
                            ], $get)
                        )
                        ->hidden(
                            fn (Get $get) =>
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

                ])->hidden(
                    fn (Get $get) =>
                    $get('type_service') == []  &&
                        $get('type_combo') == ''
                ),


            Card::make()
                ->schema([
                    Radio::make('type_of_test')
                        ->label('Tipo de prueba de poligrafia')
                        ->options([
                            'Preempleo'     => 'Preempleo',
                            'Rutina'        => 'Rutina',
                            'Especifica'    => 'Especifica',
                            'Confirmatorio' => 'Confirmatorio'
                        ])
                        ->required(
                            fn (Get $get) =>
                            $this->validatesRequired([
                                'Poligrafia',
                                'Estudio de confiabilidad',
                            ], $get)
                        )
                        ->hidden(
                            fn (Get $get) =>
                            $this->validatesHidden([
                                'Poligrafia',
                                'Estudio de confiabilidad'
                            ], $get)
                        )
                        ->reactive(),

                    TextInput::make('cost_center')
                        ->label('Centro de costo')
                        ->hidden(
                            fn (Get $get) =>
                            $this->validatesHidden([
                                'Vetting',
                                'Estudio de seguridad',
                                'Estudio de confiabilidad'
                            ], $get)
                        )
                        ->numeric()
                        ->reactive(),

                    FileUpload::make('formats')
                        ->label('Formatos')
                        ->disk('local')
                        // ->visibility('public')
                        ->multiple()
                        ->directory('ope-service-request')
                        ->maxFiles(6)
                        ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                            return (string) str($this->uniqid.'-'. rand(1,10). '.' . $file->getClientOriginalExtension())->prepend('formato-');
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
                        ->hidden(
                            fn (Get $get) =>
                            $this->validatesHidden([
                                'Poligrafia',
                                'Visita domiciliaria',
                                'Estudio de seguridad',
                                'Estudio de confiabilidad'
                            ], $get)
                        ),


                    Textarea::make('customer_comment')
                        ->label('Comentarios')
                        ->rows(3)
                        ->cols(3)
                        ->reactive(),
                ])->hidden(
                    fn (Get $get) =>
                    $get('type_service') == []  &&
                        $get('type_combo') == ''
                ),

        ];
    }

    public function submit()
    {
        // dd($this->formats);
        $this->form->getState();
        $this->save();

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
                $this->insertFormats();

                $this->serviceRequest->vettingRequest()->update([
                    'cost_center' => $this->cost_center
                ]);

            } else if ($this->type_combo == "Estudio de confiabilidad") {
                // Crear registro en la DB
                $this->create($this->type_combo);
                $this->insertFormats();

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
                    $this->insertFormats();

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
                    $this->insertFormats();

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

        $this->serviceRequest->update([
            'type_service'              => $type_service,
            'name_of_the_evaluated'     => $this->name_of_the_evaluated,
            'identification_number'     => $this->identification_number,
            'workstation'               => $this->workstation,
            'phone_1'                   => $this->phone_1,
            'phone_2'                   => $this->phone_2,
            'address'                   => $this->address,
            'city'                      => $this->city,
            'customer_comment'          => $this->customer_comment,
        ]);
    }

    private function insertFormats()
    {
        if(count($this->formats) > 0)
        {
            $this->newServiceRequest->update([
                'formats' => $this->formats
            ]);
        }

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
