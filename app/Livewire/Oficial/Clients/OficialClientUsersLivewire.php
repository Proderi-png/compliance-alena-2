<?php

namespace App\Livewire\Oficial\Clients;

use Livewire\Component;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\Action;
use Filament\Tables\Contracts\HasTable;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Table;
use App\Models\User;
use App\Models\CompaniesModel;
use Illuminate\Support\Facades\Auth;

class OficialClientUsersLivewire extends Component implements HasForms, HasTable
{
    use Tables\Concerns\InteractsWithTable;
    use InteractsWithTable;
    use InteractsWithForms;

    public $companyid;
    public $company;

    public function mount($id)
    {
        $this->companyid = $id;

        // Verificar que el cliente pertenece al Oficial de Cumplimiento autenticado
        $this->company = Auth::user()->companies->where('id', $id)->first();

        if (!$this->company) {
            abort(403, 'No tienes permisos para ver este cliente.');
        }
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(User::query()->where('company_id', $this->companyid))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label('Nombre')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('lastname')
                    ->label('Apellido')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('email')
                    ->label('Correo')
                    ->sortable()
                    ->searchable()
                    ->copyable(),

                TextColumn::make('profile.mobile')
                    ->label('Teléfono')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('profile.department')
                    ->label('Área')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('profile.workstation')
                    ->label('Cargo')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('status')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        '1' => 'Activo',
                        '0' => 'Inactivo',
                        default => 'Inactivo',
                    })
                    ->label('Estado')
                    ->badge()
                    ->sortable()
                    ->color(fn (string $state): string => match ($state) {
                        '1' => 'success',
                        '0' => 'warning',
                    }),

                TextColumn::make('created_at')
                    ->sortable()
                    ->dateTime()
                    ->label('Fecha de creación')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([
                // Opcional: agregar acciones si se necesitan
            ]);
    }

    public function isTableSearchable(): bool
    {
        return true;
    }

    public function placeholder()
    {
        return <<<HTML
            <div class="overflow-x-auto bg-white">
                <table class="table w-full">
                    <thead>
                    <tr>
                        <th><div class="h-4 bg-base-300 rounded animate-pulse"></div></th>
                        <th><div class="h-4 bg-base-300 rounded animate-pulse"></div></th>
                        <th><div class="h-4 bg-base-300 rounded animate-pulse"></div></th>
                        <th><div class="h-4 bg-base-300 rounded animate-pulse"></div></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                        <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                        <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                        <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                    </tr>
                    </tbody>
                </table>
            </div>
            HTML;
    }

    public function render()
    {
        return view('livewire.oficial.clients.oficial-client-users-livewire');
    }
}
