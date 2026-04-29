<?php

namespace App\Livewire\Admin\Clients;

use Livewire\Component;
use Filament\Forms;
use Filament\Forms\Components\Section as Card;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Grid;

use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\Admin\NotificationNewUserMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ClientsUsersCreateLivewire extends Component implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    public $companyid;

    public $uniqid;
    public $name;
    public $lastname;
    public $email;
    public $password;
    public $Rol;
    public $status;
    public $departament;
    public $workstation;
    public $city;
    public $mobile;
    public $counterparties = [];

    public $array = [];

    public function mount($id)
    {
        $this->companyid = $id;
        $this->form->fill([
            'email'         => $this->email,
            'name'          => $this->name,
            'lastname'      => $this->lastname,
            'Rol'           => $this->Rol,
            'status'        => $this->status,
            'departament'   => $this->departament,
            'workstation'   => $this->workstation,
            'mobile'        => $this->mobile,
            'counterparties' => $this->counterparties,
        ]);
    }

    protected function getFormSchema(): array
    {
        return [


            Card::make('Información del nuevo usuario')
                ->columns(1)
                ->extraAttributes(['class' => 'bg-white'])
                ->schema([
                    Grid::make(2)
                    ->schema([
                        TextInput::make('name')
                        ->label('nombre del usuario')
                        ->rules(['required', 'regex:/^[a-zA-Z0-9\s]+$/', 'max:100'])
                        ->required(),
                        TextInput::make('lastname')
                        ->label('Apellido del usuario')
                        ->rules(['required', 'regex:/^[a-zA-Z0-9\s]+$/', 'max:100'])
                        ->required()
                    ]),

                    Grid::make(2)
                    ->schema([
                        TextInput::make('email')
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
                                "Admin" => "Administrador",
                            ]),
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
                    Grid::make(3)
                        ->schema([
                            TextInput::make('departament')
                            ->label('Area')
                            ->rules(['required', 'regex:/^[a-zA-Z0-9\s]+$/', 'max:100'])
                            ->required()
                            ->datalist([
                                'Administrativa',
                                'RRH',
                                'Operativa'
                            ]),
                            TextInput::make('workstation')
                            ->label('Cargo')
                            ->rules(['required', 'regex:/^[a-zA-Z0-9\s]+$/', 'max:100'])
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
                ]),

            Card::make('Asignación de Contrapartes')
                ->columns(1)
                ->extraAttributes(['class' => 'bg-white'])
                ->visible(fn() => $this->Rol === 'Admin')
                ->schema([
                    Select::make('counterparties')
                        ->label('Contrapartes asignadas')
                        ->helperText('Selecciona las contrapartes que este usuario podrá visualizar. Si no seleccionas ninguna, verá todas las contrapartes de su compañía.')
                        ->multiple()
                        ->options([
                            'Cliente' => 'Cliente',
                            'Cliente DDI' => 'Cliente DDI',
                            'Proveedor' => 'Proveedor',
                            'Proveedor Financiero' => 'Proveedor Financiero',
                            'Empleado' => 'Empleado',
                            'Accionista' => 'Accionista',
                            'Contratista' => 'Contratista',
                            'beneficiario' => 'Beneficiario',
                            'Saneamiento' => 'Saneamiento / Compra de Cartera',
                            'prepago de obligacion' => 'Prepago de Obligación',
                            'Proveedor no Recurrente' => 'Proveedor no Recurrente',
                            'Aliado Comercial' => 'Aliado Comercial',
                            'Asesor Externo' => 'Asesor Externo',
                            'Otros' => 'Otros'
                        ])
                        ->searchable(),
                ]),

        ];
    }

    protected function rules(): array
    {
        return [
            'email'         => ['required', 'email', 'unique:users,email'],
            'password'      => [ 'min:8'],
            'Rol'           => ['required'],
            'status'        => ['required'],
            'departament'   => ['required'],
            'workstation'   => ['required'],
            'mobile'        => ['required', 'regex:/^(\+\d{1,3}[- ]?)?\d{10}$/'],
        ];
    }

    protected function messages()
    {
        return [
            'email.required'        => 'El correo electrónico es obligatorio.',
            'email.email'           => 'Por favor, introduce una dirección de correo válida.',
            'email.unique'          => 'Este correo electrónico ya está registrado.',
            'password.required'     => 'La contraseña es obligatoria.',
            'password.min'          => 'La contraseña debe tener al menos :min caracteres.',
            'Rol.required'          => 'El rol es obligatorio.',
            'status.required'       => 'El estado es obligatorio.',
            'departament.required'  => 'El área es obligatoria.',
            'workstation.required'  => 'El cargo es obligatorio.',
            'mobile.required'       => 'El número de teléfono es obligatorio.',
            'mobile.regex'          => 'El formato del número de teléfono no es válido.',
        ];
    }
    public function submit()
    {
        DB::beginTransaction();
        // $this->form->getState();
        $this->form->getState();
        $this->save();
        Mail::queue(new NotificationNewUserMail($this->email,$this->password, $this->name, $this->lastname,));
        DB::commit();
        $message = "Usuario creado con éxito.";

        return redirect()->route('admin.clients.show',['id' => $this->companyid])->with('success', $message);
    }

    private function save(): void
    {
        if($this->password === null)
        {
            $this->password = Str::random(12);
        }
        $user = \App\Services\UsersService::createUsers([
            'name'          => strtoupper(preg_replace("/[^a-zA-Z0-9\s]/", "",$this->name)),
            'lastname'      => strtoupper(preg_replace("/[^a-zA-Z0-9\s]/", "",$this->lastname)),
            'company_id'    => $this->companyid,
            'email'         => $this->email,
            'operador'      => 1,
            'password'      => $this->password,
            'status'        => $this->status
        ])
        ->createProfile([
            'workstation'   => strtoupper($this->workstation),
            'department'    => strtoupper($this->departament),
            'mobile'        => $this->mobile
        ])
        ->assignRoleTo($this->Rol)
        ->get();

        // Guardar contrapartes asignadas si el usuario es Admin
        if ($this->Rol === 'Admin' && !empty($this->counterparties)) {
            $counterpartiesData = array_map(function ($counterparty) use ($user) {
                return [
                    'id' => \Illuminate\Support\Str::uuid(),
                    'user_id' => $user->id,
                    'counterparty' => $counterparty,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }, $this->counterparties);

            \App\Models\UserCounterparty::insert($counterpartiesData);
        }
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
        return view('livewire.admin.clients.clients-users-create-livewire');
    }
}
