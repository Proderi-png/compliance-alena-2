<?php

namespace App\Livewire\Admin\Clients;

use Livewire\Component;
use Filament\Forms;
use Filament\Forms\Components\Section as Card;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Filament\Forms\Get;

use Filament\Forms\Components\Wizard;
use Filament\Forms\Components\Actions\Action;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

use App\Services\CompaniesService;
use App\Models\CompaniesModel;
use App\Services\StorageService;
use App\Services\ServiceRequests;
use Illuminate\Support\Facades\Storage;
use Filament\Forms\Components\Checkbox;

class EditClientsLivewire extends Component implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    public $companies;
    public $name;
    public $nit;
    public $email;
    public $phone;
    public $country;
    public $city;
    public $address;
    public $status;
    public $type;
    public $billing_time;
    public $payment_days;
    public $contract;
    public $payment_immediate;
    public $formats = [];
    public $services = ["type_service" => ""];
    public $type_of_test = [
        "1"=> [
            "type_test" => "Preempleo", "costs" => "0"
        ],
        "2"=> [
            "type_test" => "Rutina", "costs" => "0"
        ],
        "3"=> [
            "type_test" => "Confirmatorio", "costs" => "0"
        ],
        "4"=> [
            "type_test" => "Especifica", "costs" => "0"
        ],
    ];


    public function mount($id): void
    {
        $this->companies = CompaniesService::getCompany($id);

        $this->form->fill([
            'nit'               => $this->companies->nit,
            'name'              => $this->companies->name,
            'email'             => $this->companies->email,
            'phone'             => $this->companies->phone,
            'country'           => $this->companies->country,
            'city'              => $this->companies->city,
            'address'           => $this->companies->address,
            'contract'          => $this->contract,
            'status'            => $this->companies->status,
            'type'              => $this->companies->type,
            'billing_time'      => $this->companies->billing_time,
            'payment_days'      => $this->companies->payment_days,
            'payment_immediate' => ($this->companies->payment_days == 0) ? true : false,
            'services'          => $this->encodeService($this->companies->services, ['type_service', 'cost']),
            'type_of_test'      => $this->encodeService($this->companies->type_of_test, ['type_test', 'costs']),
            'formats'           => $this->companies->formats,
        ]);
    }


    protected function getFormSchema(): array
    {
        return [
            Card::make('Información de la empresa')
            ->columns(1)
            ->extraAttributes(['class' => 'bg-white'])
            ->schema([
                Grid::make(4)
                    ->schema([
                        Select::make('type')
                        ->columnSpan(1)
                        ->label('Identificación')
                        ->reactive()
                        ->required()
                        ->options([
                            "cc" => "Cedula de Ciudadanía",
                            "ce" => "Cedula de Extranjeria",
                            "nit" => "NIT",
                            "pp" => "Pasaporte",
                            "pep" => "PEP",
                            "ppt" => "PPT",
                        ]),
                        TextInput::make('nit')
                        ->label('Numero de identificación')
                        ->columnSpan(1)
                        ->rules('required','integer')
                        ->numeric()
                        ->required(),
                        TextInput::make('name')
                        ->rules(['required', 'regex:/^[a-zA-Z0-9\s\p{L}]+$/u', 'max:100'])
                        ->label('Nombre')
                        ->columnSpan(2)
                        ->required(),
                    ]),

                Grid::make(2)
                    ->schema([
                        TextInput::make('email')
                        ->label('correo electrónico')
                        ->required()
                        ->rule('unique:companies,email,' . $this->companies->id)
                        ->rule('email'),

                        TextInput::make('phone')
                        ->label('Telefono')
                        ->tel()
                        ->required(),
                    ]),

                Grid::make(1)
                    ->schema([
                        TextInput::make('address')
                        ->label('Dirección')
                        ->rules(['required', 'max:200'])
                        ->required(),
                    ]),

                Grid::make(3)
                    ->schema([
                        TextInput::make('country')
                        ->label('Departamento')
                        ->rules(['required', 'regex:/^[a-zA-Z0-9\s\p{L}]+$/u', 'max:100'])
                        ->required()
                        ->datalist([
                            'Atlantico',
                            'Bolivar',
                            'Boyaca',
                            'Caldas',
                            'Caqueta',
                        ]),
                        TextInput::make('city')
                        ->label('Ciudad')
                        ->rules(['required', 'regex:/^[a-zA-Z0-9\s\p{L}]+$/u', 'max:100'])
                        ->datalist([
                            'Barranquilla',
                            'Cartagena',
                            'Bogota',
                            'Valledupar'
                        ])
                        ->required(),

                        Select::make('status')
                            ->label('Estado')
                            ->reactive()
                            ->required()
                            ->options([
                                "1" => "Activo",
                                "0" => "Inactivo"
                            ])
                            ->default('1')
                    ]),
                Grid::make(2)
                    ->schema([
                        TextInput::make('billing_time')
                        ->label('Fecha de facturación')
                        ->minValue(0)
                        ->maxValue(31)
                        ->rule('between:0,31')
                        ->numeric(),
                        TextInput::make('payment_days')
                        ->label('Dia de pago')
                        ->minValue(0)
                        ->maxValue(31)
                        ->rule('between:0,31')
                        ->numeric()
                        ->disabled(function(Get $get){
                            return $get('payment_immediate');
                        })
                        ->afterStateUpdated(function(callable $set, ?string $state){
                            if($state == 0)
                            {
                                $set('payment_immediate',true);
                            }else
                            {
                                $set('payment_immediate',false);
                            }
                        })
                    ]),
                Grid::make(1)
                    ->schema([
                        Checkbox::make('payment_immediate')
                        ->reactive()
                        ->inline()
                        ->label('Factura inmediata')
                        ->afterStateUpdated(function(callable $set, ?string $state){
                            if($state)
                            {
                                $set('payment_days',0);
                            }else
                            {
                                $set('payment_days',null);
                            }
                        })
                    ]),
                Grid::make(1)
                        ->schema([
                            TextInput::make('contract')
                            ->prefix('URL')
                            ->label('Link del contrato')
                            ->url()
                            ->rule('url')
                        ]),
                Grid::make(1)
                    ->schema([
                        FileUpload::make('formats')
                            ->label('Formatos por defecto')
                            ->disk('s3')
                            // ->disk('local')
                            ->directory(function(Get $get)
                            {
                                return 'CLIENTES/'.strtoupper($get('name')).'/Formatos';
                            })
                            ->visibility('public')
                            ->preserveFilenames()
                            ->multiple()
                            ->maxFiles(6)
                            ->maxSize(5024)
                            ->acceptedFileTypes([
                                'application/pdf',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'application/msword',
                                'application/vnd.ms-excel',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'application/vnd.ms-powerpoint',
                                'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                                'image/jpeg',
                                'image/png',
                                'application/zip',
                                'application/x-zip-compressed',
                                'application/x-rar-compressed',
                                'application/vnd.rar'
                            ])
                            ->afterStateUpdated(function ($state, callable $set) {
                                $existingFiles = $this->companies->formats;

                                $validFiles = [];
                                foreach ($state as $file) {

                                    if ($file instanceof \Illuminate\Http\UploadedFile) {
                                        $validFiles[] = $file;
                                    } else {
                                        $service = ServiceRequests::existsFile($file);

                                        if (in_array($file, $existingFiles) || $service) {
                                            $validFiles[] = $file;
                                        }
                                    }
                                }
                                $set('state', $validFiles);
                            })
                            ->dehydrateStateUsing(function ($state) {
                                return array_filter($state, function ($file) {
                                    // return Storage::disk('s3')->exists($file);
                                    $service = ServiceRequests::existsFile($file);
                                    return $service;
                                });
                            }),

                        Repeater::make('services')
                            ->label('Servicios contratados')
                            ->schema([
                                Select::make('type_service')
                                ->label('Estado')
                                ->reactive()
                                ->required()
                                ->options([
                                    // 'Poligrafia'                => 'Poligrafia',
                                    // 'Estudio de seguridad'      => 'Estudio de seguridad',
                                    // 'Vetting'                   => 'Vetting',
                                    // 'Visita domiciliaria'       => 'Visita domiciliaria',
                                    // 'Estudio de confiabilidad'  => 'Estudio de confiabilidad',
                                    // 'Investigaciones'           => 'Investigaciones',
                                    'Debida Diligencia'         => 'Debida Diligencia',
                                    'Debida Diligencia Intensificada' => 'Debida Diligencia Intensificada',
                                ])
                                ->disableOptionsWhenSelectedInSiblingRepeaterItems(),
                                TextInput::make('cost')
                                    ->label('Costo del servicio')
                                    ->numeric(),
                            ])
                            ->columns(2)
                            ->defaultItems(1)
                            ->addActionLabel('Agregar servicio')
                            ->reorderable(false)
                            ->required()
                            ->maxItems(7)
                            ]),
                Grid::make(1)
                    ->schema([
                        Repeater::make('type_of_test')
                            ->label('tipo de prueba')
                            ->reactive()
                            ->schema([
                                Select::make('type_test')
                                ->label('Estado')
                                ->reactive()
                                ->required()
                                ->options([
                                    'Preempleo'     => 'Preempleo',
                                    'Rutina'        => 'Rutina',
                                    'Especifica'    => 'Especifica',
                                    'Confirmatorio' => 'Confirmatorio'
                                ])
                                ->disableOptionsWhenSelectedInSiblingRepeaterItems(),
                                TextInput::make('costs')
                                    ->label('Costo del servicio')
                                    ->required()
                                    ->numeric(),
                            ])
                            ->columns(2)
                            ->defaultItems(4)
                            ->deletable(false)
                            // ->addActionLabel('Agregar servicio')
                            ->reorderable(false)
                            ->required()
                            ->maxItems(4)
                            ->visible(function(Get $get){
                                return $this->validateService($get('services'));

                            })
                    ])
            ]),
        ];
    }


    public function submit()
    {

        $this->form->getState();
        $this->save();

        $message = "Cliente actualizado con éxito.";

        return redirect()->route('admin.clients.index')->with('success', $message);
    }

    public function save()
    {
        $this->deleteFormats();

        $this->companies->update([
            'type'          => $this->type,
            'nit'           => $this->nit,
            'name'          => strtoupper(preg_replace("/[^a-zA-Z0-9\s]/", "",$this->name)),
            'email'         => $this->email,
            'phone'         => $this->phone,
            'country'       => strtoupper($this->country),
            'city'          => strtoupper($this->city),
            'address'       => $this->address,
            'billing_time'  => $this->billing_time,
            'payment_days'  => $this->payment_days,
            'contract'      => $this->contract,
            'services'      => $this->decodeService($this->services, ['type_service', 'cost']),
            'type_of_test'  => $this->decodeService($this->type_of_test, ['type_test', 'costs']),
            'formats'       => $this->formats,
            'status'        => $this->status,
        ]);

    }

    public function deleteFormats()
    {
        $existingFiles  = $this->companies->formats;
        if($this->companies->formats)
        {
            $deletedFiles   = array_diff($existingFiles, $this->formats);
            foreach ($deletedFiles as $file) {
                Storage::disk('s3')->delete($file);
            }
        }

    }

    private function encodeService($services, $item)
    {
        $result = [];
        if($services)
        {
            foreach ($services as $service => $cost) {
                // dd($cost);
                $result[uniqid()] = [
                    $item[0]    => $service,
                    $item[1]    => $cost
                ];
            }
        }

        return $result;
    }

    private function decodeService($services, $item)
    {
        $transformedServices = [];
        if($services)
        {
            foreach ($services as $service) {
                $transformedServices[$service[$item[0]]] = $service[$item[1]];
            }
        }
        return $transformedServices;
    }

    // ================================
    // validateService() — LEGACY tipos de servicio: Poligrafia
    // ================================
    private function validateService($get)
    {
        $status = false;
        foreach ($get as $item) {
            if($item['type_service'] == "Poligrafia")
            {
                $status = true;
            }
        }
        return $status;
    // ================================
    // FIN validateService() — LEGACY
    // ================================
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
        return view('livewire.admin.clients.edit-clients-livewire');
    }
}
