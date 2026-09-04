<?php

namespace App\Livewire\Admin\Users;

use Livewire\Component;

use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\Section as Card;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use App\Services\UsersService;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Get;
use App\Models\CompaniesModel;

class EditusersLivewire extends Component implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    public $user;

    public $name;
    public $lastname;
    public $email;
    public $password;
    public $Rol;
    public $status;
    public $departament;
    public $workstation;
    public $mobile;
    public $assigned_company;
    public $can_view_all_actas;

    public $roles = [
        "Administrativo"    => 4,
        "Contador"          => 3,
        "Operador"          => 2,
        "Admin"             => 2,
        "Management"        => 5,
        "Oficial de Cumplimiento" => 6,
        "Empleados"         => 7,
        "acoficum"            => 8
    ];

    public function mount($user): void
    {
        $this->user = UsersService::getUserById($user);
        $this->form->fill([
            'name'              => $this->user->name,
            'lastname'          => $this->user->lastname,
            'email'             => $this->user->email,
            'Rol'               => $this->user->roles->first()?->name, // Obtiene el nombre del primer rol
            'status'            => $this->user->status,
            'departament'       => $this->user->profile->department,
            'workstation'       => $this->user->profile->workstation,
            'mobile'            => $this->user->profile->mobile,
            'assigned_company'  => $this->user->companies->pluck('id')->toArray(),
            'can_view_all_actas' => (bool) $this->user->can_view_all_actas,
        ]);
    }

    protected function getFormSchema(): array
    {
        return [
            Card::make('Editar Usuario')
                ->columns(1)
                ->extraAttributes(['class' => 'bg-white'])
                ->schema([
                    Grid::make(2)
                        ->schema([
                            TextInput::make('name')
                                ->label('Nombre del usuario')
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
                                ->label('Correo electrónico')
                                ->required()
                                ->rule('unique:users,email,' . $this->user->id) // Ignora el usuario actual al validar
                                ->rule('email'),
                            TextInput::make('password')
                                ->label('Contraseña')
                                ->password()
                                ->minLength(8)
                                ->revealable()
                                ->required(fn () => $this->password !== null), // Requerido solo si se cambia la contraseña
                        ]),
                    Grid::make(2)
                        ->schema([
                            Select::make('Rol')
                                ->label('Roles')
                                ->reactive()
                                ->required()
                                ->options([
                                    'Administrativo'    => 'Administrativo',
                                    'Contador'          => 'Contador',
                                    'Operador'          => 'Operador',
                                    'Admin'             => 'Administrador',
                                    'Management'        => "Gerencia",
                                    'Oficial de Cumplimiento' => "Oficial de Cumplimiento",
                                    'Empleados' => 'Empleados',
                                    'acoficum' => 'Acoficum'
                                ]),
                            Select::make('status')
                                ->label('Estado')
                                ->reactive()
                                ->required()
                                ->options([
                                    '1' => 'Activo',
                                    '0' => 'Inactivo'
                                ])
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
                ->visible(fn(Get $get) => $get('Rol') == 'Operador' || $get('Rol') == 'Oficial de Cumplimiento'),
        ];
    }

    public function submit()
    {
        $this->form->getState();
        $this->update();

        $message = "Usuario actualizado con éxito.";

        return redirect()->route('admin.users.index')->with('success', $message);
    }

    private function update(): void
    {
        $this->user->update([
            'name'      => strtoupper(preg_replace("/[^a-zA-Z0-9\s]/", "",$this->name)),
            'lastname'  => strtoupper(preg_replace("/[^a-zA-Z0-9\s]/", "",$this->lastname)),
            'email'     => $this->email,
            'status'    => $this->status,
            'operador'  => $this->roles[$this->Rol],
            'can_view_all_actas' => (bool) $this->can_view_all_actas,
        ]);

        // Actualiza la contraseña solo si se proporciona una nueva
        if ($this->password) {
            $this->user->update([
                'password' => bcrypt($this->password),
            ]);
        }

        UsersService::updateprofile($this->user->id,[
            'workstation'   => strtoupper($this->workstation),
            'department'    => strtoupper($this->departament),
            'mobile'        => $this->mobile
        ]);

        // Sincroniza el rol
        $this->user->syncRoles([$this->Rol]);
        // Actualiza las empresas asignadas
        $companies = array_values(array_filter($this->assigned_company ?? []));

        if ($this->Rol === 'Operador' || $this->Rol === 'Oficial de Cumplimiento') {
            $this->user->companies()->sync($companies);
        } else {
            $this->user->companies()->sync([]);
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
        return view('livewire.admin.users.editusers-livewire');
    }
}
