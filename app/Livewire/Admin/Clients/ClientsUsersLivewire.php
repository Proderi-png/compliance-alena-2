<?php

namespace App\Livewire\Admin\Clients;

use Livewire\Component;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Filament\Tables\Contracts\HasTable;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Table;
use App\Models\User;

class ClientsUsersLivewire extends Component implements HasForms, HasTable
{

    use Tables\Concerns\InteractsWithTable;
    use InteractsWithTable;
    use InteractsWithForms;

    public $companyId;

    public function mount($id)
    {
        $this->companyId = $id;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(User::query()->with('profile')->whereHas('roles', function ($query) {
                $query->whereIn('name', ['Standard', 'Admin']);
            })->where('company_id', $this->companyId))
            ->defaultSort('created_at', 'desc')
            ->columns([
                    TextColumn::make('name')->label('Nombre')->sortable()->searchable()->toggleable(),
                    TextColumn::make('lastname')->label('Apellido')->sortable()->searchable()->toggleable(),
                    TextColumn::make('email')->label('correo')->sortable()->searchable()->toggleable(),
                    TextColumn::make('profile.workstation')->label('cargo')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('profile.department')->label('Area')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('profile.mobile')->label('Telefono')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('status')
                        ->formatStateUsing(fn (string $state): string => match ($state) {
                            '1'     => 'Activo',
                            '0'     => 'Inactivo',
                            default => 'Inactivo',
                        })
                        ->badge()
                        ->label('Estado')->badge()->sortable()->searchable()->toggleable()
                        ->color(fn (string $state): string => match ($state) {
                            '1' => 'success',
                            '0' => 'warning',
                        }),
                    TextColumn::make('created_at')->sortable()->dateTime()->label('Fecha de creación')
                ])
            ->filters([
                Filter::make('created_at')
                ->form([
                    Forms\Components\DatePicker::make('created_from')->label('Solicitado desde'),
                    Forms\Components\DatePicker::make('created_until')->label('Solicitado hasta')->default(now()),
                ])
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            $data['created_from'],
                            fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                        )
                        ->when(
                            $data['created_until'],
                            fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                        );
                })
            ])
            ->actions([
                Action::make('edit')
                ->label('editar')
                ->icon('heroicon-o-pencil')
                ->color('primary')
                ->url(fn ($record): string => route('admin.clients.user.edit', ["id" => $this->companyId, "user_id" => $record->id]))
                ->visible(fn (): bool => Auth::user()->can('operador.client.edit')),
            ]);
    }


    /**
     * Define las opciones de la barra de búsqueda.
     *
     * @return array
     */
    protected $queryString = [
        'tableFilters',
        'tableSortColumn' => ['default' => 'created_at'],
        'tableSortDirection' => ['default' => 'desc'],
        'tableSearchQuery' => ['except' => ''],
    ];

    /**
     * Indica si la tabla es buscable.
     *
     * @return bool
     */
    public function isTableSearchable(): bool
    {
        return true;
    }

    public function placeholder()
    {
        return <<<HTML
            <div>


                <div class="overflow-x-auto bg-white">
                    <table class="table w-full">
                        <thead>
                        <tr>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th><div class="h-4 bg-base-300 rounded animate-pulse"></div></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                        </tr>
                        <tr>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                        </tr>
                        <tr>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                        </tr>
                        <tr>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                        </tr>
                        <tr>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td></td>
                            <td></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        </tbody>
                    </table>
                </div>

            </div>
            HTML;
    }
    public function render()
    {
        return view('livewire.admin.clients.clients-users-livewire');
    }
}
