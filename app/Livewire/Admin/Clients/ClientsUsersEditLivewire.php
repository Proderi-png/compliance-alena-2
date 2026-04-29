<?php

namespace App\Livewire\Admin\Clients;

use Livewire\Component;
use Filament\Forms;
use Filament\Forms\Components\Section as Card;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use App\Services\UsersService;

class ClientsUsersEditLivewire extends Component implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    public $user;
    public $companyid;


    public $name;
    public $lastname;
    public $email;
    public $password;
    public $Rol;
    public $status;
    public $departament;
    public $workstation;
    public $mobile;
    public $counterparties = [];

    public function mount($id,$user_id): void
    {
        $this->user = UsersService::getUserById($user_id);
        $this->companyid = $id;
        $this->form->fill([
            'name'          => $this->user->name,
            'lastname'      => $this->user->lastname,
            'email'         => $this->user->email,
            'Rol'           => $this->user->roles->first()?->name, // Obtiene el nombre del primer rol
            'departament'   => $this->user->profile->department,
            'workstation'   => $this->user->profile->workstation,
            'mobile'        => $this->user->profile->mobile,
            'status'        => $this->user->status,
            'counterparties' => $this->user->getCounterpartiesValues(),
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
                                    'Standard' => 'Estandar',
                                    'Admin' => 'Administrador',
                                    'lider' => 'lider'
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

    public function submit()
    {
        $this->form->getState();
        $this->update();

        $message = "Usuario actualizado con éxito.";

        return redirect()->route('admin.clients.show',['id' => $this->companyid])->with('success', $message);
    }

    private function update(): void
    {
        $this->user->update([
            'name'      => strtoupper(preg_replace("/[^a-zA-Z0-9\s]/", "",$this->name)),
            'lastname'  => strtoupper(preg_replace("/[^a-zA-Z0-9\s]/", "",$this->lastname)),
            'email'     => $this->email,
            'status'    => $this->status,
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

        // Actualizar contrapartes si el usuario es Admin
        if ($this->Rol === 'Admin') {
            // Eliminar contrapartes antiguas
            \App\Models\UserCounterparty::where('user_id', $this->user->id)->delete();

            // Crear nuevas contrapartes asignadas
            if (!empty($this->counterparties)) {
                $counterpartiesData = array_map(function ($counterparty) {
                    return [
                        'id' => \Illuminate\Support\Str::uuid(),
                        'user_id' => $this->user->id,
                        'counterparty' => $counterparty,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }, $this->counterparties);

                \App\Models\UserCounterparty::insert($counterpartiesData);
            }
        } else {
            // Si el usuario no es Admin, eliminar cualquier contraparte asignada
            \App\Models\UserCounterparty::where('user_id', $this->user->id)->delete();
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
        return view('livewire.admin.clients.clients-users-edit-livewire');
    }
}
