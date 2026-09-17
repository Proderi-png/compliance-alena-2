<?php

namespace App\Livewire\Admin\Users;

use App\Mail\Admin\NotificationNewUserMail;
use App\Models\CompaniesModel;
use Livewire\Component;

use Filament\Forms;
use Filament\Forms\Components\Section as Card;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Grid;

use App\Models\User;
use Illuminate\Support\Str;
use Filament\Forms\Get;
use Illuminate\Validation\Rule;
use Filament\Forms\Components\Component as ComponentForm;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class CreateusersLivewire extends Component implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    public $uniqid;
    public $name;
    public $lastname;
    public $email;
    public $password;
    public $Rol;
    public $status = 1;
    public $departament;
    public $workstation;
    public $city;
    public $mobile;
    public $assigned_company;
    public $can_view_all_actas = false;

    public $array = [];

    public $roles = [
        "Administrativo" => 4,
        "Contador" => 3,
        "Operador" => 2,
        "Admin" => 2,
        "Management" => 5,
        "Oficial de Cumplimiento" => 6,
        "Empleados" => 7

    ];

    public function mount(): void
    {
        $this->form->fill([
            'email' => $this->email,
            'name' => $this->name,
            'lastname' => $this->lastname,
            'Rol' => $this->Rol,
            'status' => $this->status,
            'departament' => $this->departament,
            'workstation' => $this->workstation,
            'mobile' => $this->mobile,
            'can_view_all_actas' => $this->can_view_all_actas,
        ]);
    }

    protected function getFormSchema(): array
    {
        return [


            Card::make('Información nuevo usuario')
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
                                    'Administrativo' => 'Administrativo',
                                    'Contador' => 'Contador',
                                    'Operador' => 'Operador',
                                    'Admin' => 'Administrador',
                                    'Management' => "Gerencia",
                                    'Oficial de Cumplimiento' => "Oficial de Cumplimiento",
                                    'Empleados' => 'Empleados'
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

                    Grid::make(1)
                        ->schema([
                            Toggle::make('can_view_all_actas')
                                ->label('Ver todas las actas')
                                ->helperText('Si está activo, el usuario podrá ver las actas de todos los usuarios, no solo las propias.')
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
                                    'Operativa',
                                    'Contabilidad'
                                ]),
                            TextInput::make('workstation')
                                ->label('Cargo')
                                ->rules(['required', 'regex:/^[a-zA-Z0-9\s]+$/', 'max:100'])
                                ->datalist([
                                    'Analista de RRH',
                                    'Analista de Operaciones',
                                    'Directora de Operaciones',
                                    'Directora de RRH',
                                    'Contador'
                                ])
                                ->required(),
                            TextInput::make('mobile')
                                ->label('Telefono')
                                ->tel()
                                ->required()
                        ]),
                ]),

            Card::make('Asignación de empresas (opcional)')
                ->columns(1)
                ->extraAttributes(['class' => 'bg-white'])
                ->schema([
                    Select::make('assigned_company')
                        ->label('Empresas Asignadas')
                        ->searchable()
                        ->multiple()
                        ->options(CompaniesModel::pluck('name', 'id'))
                ])
                ->visible(fn(Get $get) => $get('Rol') == 'Operador'  || $get('Rol') == 'Oficial de Cumplimiento'),

        ];
    }

    protected function rules(): array
    {
        return [
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['min:8'],
            'Rol' => ['required'],
            'status' => ['required'],
            'departament' => ['required'],
            'workstation' => ['required'],
            'mobile' => ['required', 'regex:/^(\+\d{1,3}[- ]?)?\d{10}$/'],
        ];
    }

    protected function messages()
    {
        return [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Por favor, introduce una dirección de correo válida.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos :min caracteres.',
            'Rol.required' => 'El rol es obligatorio.',
            'status.required' => 'El estado es obligatorio.',
            'departament.required' => 'El área es obligatoria.',
            'workstation.required' => 'El cargo es obligatorio.',
            'mobile.required' => 'El número de teléfono es obligatorio.',
            'mobile.regex' => 'El formato del número de teléfono no es válido.',
        ];
    }
    public function submit()
    {
        DB::beginTransaction();
            $this->form->getState();
            $this->save();
            Mail::queue(new NotificationNewUserMail($this->email, $this->password, $this->name, $this->lastname));
            DB::commit();
        $message = "Usuario creado con éxito.";

        return redirect()->route('admin.users.index')->with('success', $message);
    }

    private function save(): void
    {
        if ($this->password === null) {
            $this->password = Str::random(12);
        }

        $user = \App\Services\UsersService::createUsers([
            'name' => strtoupper(preg_replace("/[^a-zA-Z0-9\s]/", "", $this->name)),
            'lastname' => strtoupper(preg_replace("/[^a-zA-Z0-9\s]/", "", $this->lastname)),
            'company_id' => Auth::user()->company_id,
            'email' => $this->email,
            'operador' => $this->roles[$this->Rol],
            'password' => $this->password,
            'status' => $this->status,
            'can_view_all_actas' => (bool) $this->can_view_all_actas,
        ])
            ->createProfile([
                'workstation' => strtoupper($this->workstation),
                'department' => strtoupper($this->departament),
                'mobile' => $this->mobile
            ])
            ->assignRoleTo($this->Rol)
            ->get();

        $companies = array_values(array_filter($this->assigned_company ?? []));

        if ($this->Rol === 'Operador' || $this->Rol === 'Oficial de Cumplimiento') {
            $user->companies()->sync($companies);
        } else {
            $user->companies()->sync([]);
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
        return view('livewire.admin.users.createusers-livewire');
    }
}
