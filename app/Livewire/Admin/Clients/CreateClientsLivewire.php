<?php

namespace App\Livewire\Admin\Clients;

use App\Mail\Admin\NotificationNewUserMail;
use Livewire\Component;

use Filament\Forms;
use Filament\Forms\Components\Section as Card;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Components\Actions\Action;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

use App\Services\CompaniesService;
use App\Services\UsersService;
use App\Models\CompaniesModel;
use App\Models\User;

use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Filament\Forms\Get;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Services\ServiceRequests;
use Illuminate\Support\Str;

class CreateClientsLivewire extends Component implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    public $companies;
    public $user;

    public $name;
    public $nit;
    public $email;
    public $phone;
    public $country;
    public $city;
    public $address;
    public $status = 1;
    public $type;
    public $billing_time;
    public $payment_days;

    public $user_name;
    public $user_email;
    public $lastname;
    public $password;
    public $Rol;
    public $user_status = 1;
    public $departament;
    public $workstation;
    public $user_city;
    public $mobile;
    public $contract;

    public $payment_immediate;
    public $formats = [];
    public $services = ["type_service" => ""];
    public $type_of_test = [
        "1" => [
            "type_test" => "Preempleo",
            "costs" => "0"
        ],
        "2" => [
            "type_test" => "Rutina",
            "costs" => "0"
        ],
        "3" => [
            "type_test" => "Confirmatorio",
            "costs" => "0"
        ],
        "4" => [
            "type_test" => "Especifica",
            "costs" => "0"
        ],
    ];

    public function mount(): void
    {
        $this->form->fill([
            'nit' => $this->nit,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'country' => $this->country,
            'city' => $this->city,
            'address' => $this->address,
            'status' => $this->status,
            'type' => $this->type,
            'billing_time' => $this->billing_time,
            'payment_days' => $this->payment_days,
            'services' => $this->services,
            'contract' => $this->contract,
            'user_email' => $this->user_email,
            'user_name' => $this->user_name,
            'lastname' => $this->lastname,
            'Rol' => $this->Rol,
            'user_status' => $this->user_status,
            'departament' => $this->departament,
            'workstation' => $this->workstation,
            'mobile' => $this->mobile,
        ]);
    }

    protected function getFormSchema(): array
    {
        return [
            Wizard::make([
                Wizard\Step::make('Empresa')
                    ->description('Información de la empresa')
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
                                    ->rules(['required', 'integer'])
                                    ->numeric()
                                    ->required(),
                                TextInput::make('name')
                                    ->label('Nombre completo o razón social')
                                    ->rules(['required', 'regex:/^[a-zA-Z0-9\s\p{L}]+$/u', 'max:100'])
                                    ->columnSpan(2)
                                    ->required(),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextInput::make('email')
                                    ->label('correo electrónico')
                                    ->required()
                                    ->unique(CompaniesModel::class, 'email')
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
                                    ->rules(['required', 'regex:/^[a-zA-Z0-9\s\p{L}]+$/u', 'max:100'])
                                    ->label('Ciudad')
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
                        Grid::make(1)
                            ->schema([
                                FileUpload::make('formats')
                                    ->label('Formatos por defecto')
                                    ->disk('local')
                                    ->visibility('public')
                                    ->directory(function (Get $get) {
                                        return 'CLIENTES/' . $get('name') . '/Formatos';
                                    })
                                    ->visibility('public')
                                    ->multiple()
                                    ->maxFiles(6)
                                    ->preserveFilenames()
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
                            ])
                    ]),
                Wizard\Step::make('Usuario')
                    ->description('Información del usuario principal')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('user_name')
                                    ->rules(['required', 'regex:/^[a-zA-Z0-9\s\p{L}]+$/u', 'max:100'])
                                    ->label('nombre del usuario')
                                    ->required(),
                                TextInput::make('lastname')
                                    ->rules(['required', 'regex:/^[a-zA-Z0-9\s\p{L}]+$/u', 'max:100'])
                                    ->label('Apellido del usuario')
                                    ->required()
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextInput::make('user_email')
                                    ->label('correo electrónico')
                                    ->required()
                                    ->unique(User::class, 'email')
                                    ->rule('email'),

                                TextInput::make('password')
                                    ->label('Contraseña')
                                    ->password()
                                    ->minLength(8)
                                    ->revealable()
                            ]),

                        Grid::make(2)
                            ->schema([
                                Select::make('Rol')
                                    ->label('Roles')
                                    ->reactive()
                                    ->required()
                                    ->options([
                                        "Standard" => "Estandar",
                                        "Admin" => "Administrador"
                                    ]),
                                Select::make('user_status')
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
                Wizard\Step::make('General')
                    ->description('Información adicional')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('departament')
                                    ->label('Area')
                                    ->rules(['required', 'regex:/^[a-zA-Z0-9\s\p{L}]+$/u', 'max:100'])
                                    ->required()
                                    ->datalist([
                                        'Administrativa',
                                        'RRH',
                                        'Operativa'
                                    ]),
                                TextInput::make('workstation')
                                    ->label('Cargo')
                                    ->rules(['required', 'regex:/^[a-zA-Z0-9\s\p{L}]+$/u', 'max:100'])
                                    ->datalist([
                                        'Analista de RRH',
                                        'Analista de Operaciones',
                                        'Directora de Operaciones',
                                        'Directora de RRH'
                                    ])
                                    ->required(),
                                TextInput::make('mobile')
                                    ->label('Telefono')
                                    ->tel()
                                    ->required()
                            ]),
                        Grid::make(2)
                            ->schema([
                                TextInput::make('billing_time')
                                    ->label('fecha de facturación')
                                    ->minValue(0)
                                    ->maxValue(31)
                                    ->rule('between:0,31')
                                    ->numeric(),
                                TextInput::make('payment_days')
                                    ->reactive()
                                    ->label('Dia de pago')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(31)
                                    ->rule('between:0,31')
                                    ->disabled(function (Get $get) {
                                        return $get('payment_immediate');
                                    })
                                    ->afterStateUpdated(function (callable $set, ?string $state) {
                                        // dd($state);
                                        if ($state == 0) {
                                            $set('payment_immediate', true);
                                        } else {
                                            $set('payment_immediate', false);
                                        }
                                    })
                            ]),
                        Grid::make(1)
                            ->schema([
                                Checkbox::make('payment_immediate')
                                    ->reactive()
                                    ->inline()
                                    ->label('Factura inmediata')
                                    ->afterStateUpdated(function (callable $set, ?string $state) {
                                        if ($state) {
                                            $set('payment_days', 0);
                                        } else {
                                            $set('payment_days', null);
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
                                Repeater::make('services')
                                    ->label('Servicios contratados')
                                    ->schema([
                                        Select::make('type_service')
                                            ->label('Estado')
                                            ->reactive()
                                            ->required()
                                            ->options([
                                                'Debida Diligencia' => 'Debida Diligencia',
                                                'Debida Diligencia Intensificada'       => 'Debida Diligencia Intensificada',
                                            ])
                                            ->disableOptionsWhenSelectedInSiblingRepeaterItems(),

                                        TextInput::make('cost')
                                            ->label('Costo del servicio')
                                            ->required()
                                            ->numeric(),
                                    ])
                                    ->columns(2) // Ajusta el número de columnas según tu diseño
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
                                                'Preempleo' => 'Preempleo',
                                                'Rutina' => 'Rutina',
                                                'Especifica' => 'Especifica',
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
                                    ->reorderable(false)
                                    ->required()
                                    ->maxItems(4)
                                    ->visible(function (Get $get) {
                                        return $this->validateService($get('services'));

                                    })
                            ])
                    ]),
            ])
                ->nextAction(
                    fn(Action $action) => $action->color('primary')->label('siguiente'),
                )
                ->submitAction(new HtmlString('<button class="btn btn-primary" type="submit">Submit</button>'))

        ];
    }

    // ================================
    // validateService() — LEGACY tipos de servicio: Poligrafia
    // ================================
    private function validateService($get)
    {
        $status = false;
        foreach ($get as $item) {
            if ($item['type_service'] == "Poligrafia") {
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
        DB::beginTransaction();
        $this->form->getState();
        $this->save();

        if ($this->formats) {
            $folderPath = 'CLIENTES/' . strtoupper($this->name) . "/Formatos";
            $link = ServiceRequests::uploadFile($this->formats, $folderPath);
            $this->companies->update(['formats' => $link]);
        }


        Mail::queue(new NotificationNewUserMail($this->user_email, $this->password));
        $message = "Cliente creado con éxito.";
        DB::commit();
        return redirect()->route('admin.clients.index')->with('success', $message);
    }

    public function save()
    {
        $this->companies = CompaniesService::createCompanies([
            'type' => $this->type,
            'nit' => $this->nit,
            'name' => strtoupper(preg_replace("/[^a-zA-Z0-9\s]/", "", $this->name)),
            'email' => $this->email,
            'phone' => $this->phone,
            'country' => strtoupper($this->country),
            'city' => strtoupper($this->city),
            'address' => $this->address,
            'billing_time' => $this->billing_time,
            'payment_days' => $this->payment_days,
            'services' => $this->decodeService($this->services, ['type_service', 'cost']),
            'type_of_test' => $this->decodeService($this->type_of_test, ['type_test', 'costs']),
            'formats' => $this->formats,
            'status' => $this->status,
            'contract' => $this->contract
        ])->get();

        if ($this->password === null) {
            $this->password = Str::random(12);
        }

        $this->user = UsersService::createUsers([
            'name' => strtoupper($this->user_name),
            'lastname' => strtoupper($this->lastname),
            'company_id' => $this->companies->id,
            'email' => $this->user_email,
            'operador' => 1,
            'password' => $this->password,
            'status' => $this->user_status
        ])
            ->createProfile([
                'workstation' => strtoupper($this->workstation),
                'department' => strtoupper($this->departament),
                'mobile' => $this->mobile
            ])
            ->assignRoleTo($this->Rol)
            ->get();
    }

    private function decodeService($services, $item)
    {
        $transformedServices = [];
        foreach ($services as $service) {
            $transformedServices[$service[$item[0]]] = $service[$item[1]];
        }
        return $transformedServices;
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
        return view('livewire.admin.clients.create-clients-livewire');
    }
}
