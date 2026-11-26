<?php

namespace App\Livewire\Admin\Suppliers;

use Livewire\Component;

use Filament\Forms;
use Filament\Forms\Components\Section as Card;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Repeater;

use App\Services\SuppliersService;
use Filament\Forms\Get;

class EditSuppliersLivewire extends Component implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    public $provider;
    public $type;
    public $identification_number;
    public $name;
    public $email;
    public $phone;
    public $country;
    public $city;
    public $arl;
    public $contract;
    public $status;
    public $type_of_invoice;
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

    public function mount($provider_id): void
    {
        $this->provider = SuppliersService::getProvider($provider_id);
        $this->form->fill([
            'type'                  => $this->provider->type,
            'identification_number' => $this->provider->identification_number,
            'name'                  => $this->provider->name,
            'email'                 => $this->provider->email,
            'phone'                 => $this->provider->phone,
            'country'               => $this->provider->country,
            'city'                  => $this->provider->city,
            'services'              => $this->encodeService($this->provider->services, ['type_service', 'cost']),
            'type_of_test'          => $this->encodeService($this->provider->type_of_test, ['type_test', 'costs']),
            'type_of_invoice'       => $this->provider->type_of_invoice,
            'arl'                   => $this->provider->arl,
            'contract'              => $this->provider->contract,
            'status'                => $this->provider->status,
        ]);
    }

    // ================================
    // getFormSchema() — LEGACY tipos de servicio: Poligrafia, Visita domiciliaria
    // ================================
    protected function getFormSchema(): array
    {
        return [

            Card::make('Información del proveedor')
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
                        TextInput::make('identification_number')
                            ->columnSpan(1)
                            ->rules('required','integer')
                            ->label('Numero de identificación')
                            ->required(),
                        TextInput::make('name')
                            ->columnSpan(2)
                            ->label('Nombre')
                            ->rules(['required', 'regex:/^[a-zA-Z0-9\s]+$/', 'max:100'])
                            ->required(),
                    ]),

                    Grid::make(2)
                    ->schema([
                        TextInput::make('email')
                            ->label('correo electrónico')
                            ->required()
                            ->rule('unique:provider,email,' . $this->provider->id) // Ignora el usuario actual al validar
                            ->rule('email'),
                        TextInput::make('phone')
                            ->label('Telefono')
                            ->tel()
                            ->required(),
                    ]),

                    Grid::make(3)
                        ->schema([
                            TextInput::make('country')
                            ->label('Departamento')
                            ->rules(['required', 'regex:/^[a-zA-Z0-9\s]+$/', 'max:100'])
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
                            ->rules(['required', 'regex:/^[a-zA-Z0-9\s]+$/', 'max:100'])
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

                ]),

            Card::make('Información adicional')
                ->columns(1)
                ->extraAttributes(['class' => 'bg-white'])
                ->schema([
                    Grid::make(4)
                    ->schema([
                        Select::make('arl')
                            ->columnSpan(1)
                            ->label('ARL')
                            ->reactive()
                            ->required()
                            ->options([
                                "SI" => "SI",
                                "NO" => "NO",
                                "No Aplica" => "No Aplica"
                            ]),
                            Select::make('type_of_invoice')
                            ->columnSpan(1)
                            ->label('Tipo de factura')
                            ->reactive()
                            ->required()
                            ->options([
                                "Factura" => "Factura",
                                "Cuenta de cobro" => "Cuenta de cobro",
                            ]),
                        TextInput::make('contract')
                            ->columnSpan(2)
                            ->prefix('URL')
                            ->label('Link del contrato')
                            ->url()
                            ->rule('url')
                    ]),
                    Grid::make(1)
                    ->schema([
                        Repeater::make('services')
                            ->label('Servicios Prestados')
                            ->schema([
                                Select::make('type_service')
                                ->label('Estado')
                                ->reactive()
                                ->required()
                                ->options([
                                    'Poligrafia'                => 'Poligrafia',
                                    'Visita domiciliaria'       => 'Visita domiciliaria',
                                ])
                                ->disableOptionsWhenSelectedInSiblingRepeaterItems(),
                                TextInput::make('cost')
                                    ->label('Costo del servicio')
                                    ->required()
                                    ->numeric(),
                            ])
                            ->columns(2)
                            ->defaultItems(1)
                            ->deletable(false)
                            ->addActionLabel('Agregar servicio')
                            ->reorderable(false)
                            ->required()
                            ->maxItems(2)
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
    // ================================
    // FIN getFormSchema() — LEGACY
    // ================================
    }

    private function encodeService($services, $item)
    {
        $result = [];
        if($services)
        {
            foreach ($services as $service => $cost) {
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

    public function submit()
    {

        $this->form->getState();
        $this->save();

        $message = "Proveedor actualizado con éxito.";

        return redirect()->route('admin.suppliers.index')->with('success', $message);
    }

    public function save()
    {
        $this->provider->update([
            'type'                  => $this->type,
            'identification_number' => $this->identification_number,
            'name'                  => strtoupper(preg_replace("/[^a-zA-Z0-9\s]/", "",$this->name)),
            'email'                 => $this->email,
            'phone'                 => $this->phone,
            'country'               => strtoupper($this->country),
            'city'                  => strtoupper($this->city),
            'services'              => $this->decodeService($this->services, ['type_service', 'cost']),
            'type_of_test'          => $this->decodeService($this->type_of_test, ['type_test', 'costs']),
            'type_of_invoice'       => $this->type_of_invoice,
            'arl'                   => $this->arl,
            'contract'              => $this->contract,
        ]);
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
        return view('livewire.admin.suppliers.edit-suppliers-livewire');
    }
}
