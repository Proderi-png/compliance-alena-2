<?php

namespace App\Livewire\Oficial\Clients;

use Livewire\Component;
use Filament\Forms;
use Filament\Forms\Components\Section as Card;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Grid;

use App\Models\User;
use App\Models\CompaniesModel;
use Illuminate\Support\Facades\Mail;
use App\Mail\Admin\NotificationNewUserMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OficialClientUsersCreateLivewire extends Component implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    public $companyid;
    public $company;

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

    public $array = [];

    public function mount($id)
    {
        $this->companyid = $id;

        // Verificar que el cliente pertenece al Oficial de Cumplimiento autenticado
        $this->company = Auth::user()->companies->where('id', $id)->first();

        if (!$this->company) {
            abort(403, 'No tienes permisos para crear usuarios en este cliente.');
        }

        $this->form->fill([
            'email'         => $this->email,
            'name'          => $this->name,
            'lastname'      => $this->lastname,
            'Rol'           => $this->Rol,
            'status'        => $this->status,
            'departament'   => $this->departament,
            'workstation'   => $this->workstation,
            'mobile'        => $this->mobile,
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
                        ->helperText('Dejar vacío para generar contraseña automática')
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

        ];
    }

    protected function rules(): array
    {
        return [
            'email'         => ['required', 'email', 'unique:users,email'],
            'password'      => ['nullable', 'min:8'],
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
        $this->form->getState();
        $this->save();
        Mail::queue(new NotificationNewUserMail($this->email, $this->password, $this->name, $this->lastname));
        DB::commit();
        $message = "Usuario creado con éxito.";

        return redirect()->route('oficial.clients.show', ['id' => $this->companyid])->with('success', $message);
    }

    private function save(): void
    {
        if($this->password === null || $this->password === '')
        {
            $this->password = Str::random(12);
        }

        $user = \App\Services\UsersService::createUsers([
            'name'          => strtoupper(preg_replace("/[^a-zA-Z0-9\s]/", "", $this->name)),
            'lastname'      => strtoupper(preg_replace("/[^a-zA-Z0-9\s]/", "", $this->lastname)),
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
        return view('livewire.oficial.clients.oficial-client-users-create-livewire');
    }
}
