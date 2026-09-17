<?php

namespace App\Livewire\MettingDocument;


use App\Models\MettingDocument\MettingDocument;
use App\Models\CompaniesModel;
use App\Models\User;

use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Carbon;
use Closure;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\LinkAction;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\Action;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Forms\Concerns\InteractsWithForms; // Importa esta clase
use Filament\Forms\Contracts\HasForms;

use Filament\Tables\Table;
use League\CommonMark\Extension\CommonMark\Node\Inline\Link;

class ListMettingDocuments extends Component implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    /**
     * Etiquetas cortas para los estados de firma (metting_document_statuses)
     */
    private const STATUS_LABELS = [
        1 => 'Sin firmas',
        2 => 'Firmas parciales',
        3 => 'Completada',
    ];

    /**
     * Eliminar acta de reunión
     */
    public function deleteMettingDocument($code)
    {
        $mettingDocument = MettingDocument::where('code', $code)->first();

        if ($mettingDocument) {
            $actaName = $mettingDocument->name;

            // El evento deleting() del modelo se encargará de eliminar las relaciones
            $mettingDocument->delete();

            session()->flash('success', "Acta '{$actaName}' eliminada correctamente junto con todas sus relaciones.");
        } else {
            session()->flash('error', 'Acta de reunión no encontrada.');
        }

        return redirect()->route('metting-documents.index');
    }

    protected function getTableQuery(): Builder
    {
        $query = MettingDocument::query()->latest();

        if (! Auth::user()->can_view_all_actas) {
            $query->where('user_id', Auth::user()->id);
        }

        return $query;
    }


    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('name')->label('Nombre acta')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('code')->label('Código')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('company.name')->label('Cliente')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('user.full_name')
                ->label('Organizador')
                ->visible(fn (): bool => (bool) Auth::user()->can_view_all_actas),
            Tables\Columns\TextColumn::make('date')->label('Fecha reunión')->date('d/m/Y')->sortable(),
            Tables\Columns\TextColumn::make('status_id')
                ->label('Estado')
                ->badge()
                ->sortable()
                ->formatStateUsing(fn ($state): string => self::STATUS_LABELS[$state] ?? 'Sin estado')
                ->color(fn ($state): string => match ((int) $state) {
                    2 => 'warning',
                    3 => 'success',
                    default => 'gray',
                }),
            Tables\Columns\TagsColumn::make('assistants.fullname')->label('Asistentes')->searchable(),
        ];
    }

    protected function getTableFilters(): array
    {
        return [
            SelectFilter::make('status_id')
                ->label('Estado de firmas')
                ->multiple()
                ->options(self::STATUS_LABELS),
            SelectFilter::make('company_id')
                ->label('Cliente')
                ->multiple()
                ->searchable()
                // Solo clientes que tienen actas visibles para el usuario actual
                ->options(fn (): array => CompaniesModel::query()
                    ->whereIn('id', $this->getTableQuery()->reorder()->select('company_id'))
                    ->orderBy('name')
                    ->pluck('name', 'id')
                    ->all()),
            // Solo tiene sentido para quien ve todas las actas; los demás solo ven las propias
            SelectFilter::make('user_id')
                ->label('Organizador')
                ->multiple()
                ->searchable()
                ->options(fn (): array => User::query()
                    ->whereIn('id', $this->getTableQuery()->reorder()->select('user_id'))
                    ->orderBy('name')
                    ->orderBy('lastname')
                    ->get(['id', 'name', 'lastname'])
                    ->mapWithKeys(fn (User $user): array => [$user->id => $user->full_name])
                    ->all())
                ->visible(fn (): bool => (bool) Auth::user()->can_view_all_actas),
            Filter::make('date')
                ->form([
                    Forms\Components\DatePicker::make('date_from')->label('Reunión desde'),
                    Forms\Components\DatePicker::make('date_until')->label('Reunión hasta'),
                ])
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            $data['date_from'],
                            fn (Builder $query, $date): Builder => $query->whereDate('date', '>=', $date),
                        )
                        ->when(
                            $data['date_until'],
                            fn (Builder $query, $date): Builder => $query->whereDate('date', '<=', $date),
                        );
                })
                ->indicateUsing(function (array $data): array {
                    $indicators = [];

                    if ($data['date_from'] ?? null) {
                        $indicators[] = 'Reunión desde ' . Carbon::parse($data['date_from'])->format('d/m/Y');
                    }
                    if ($data['date_until'] ?? null) {
                        $indicators[] = 'Reunión hasta ' . Carbon::parse($data['date_until'])->format('d/m/Y');
                    }

                    return $indicators;
                }),
            SelectFilter::make('modality')
                ->label('Modalidad')
                ->options([
                    'virtual'    => 'Virtual',
                    'presencial' => 'Presencial',
                ]),
        ];
    }

    public function isTableSearchable(): bool
    {
        return true;
    }

    // protected function getTableRecordUrlUsing(): Closure
    // {
    //     return fn (MettingDocument $record): string => route('metting-documents.open', ['code' => $record->code]);
    // }

    protected function getTableActions(): array
    {
        return [
            ActionGroup::make([
                 Action::make('Ver Estado de firmas')
                ->label('Firmas')
                ->icon('heroicon-o-document-text')
                ->tooltip('Ver estado de firmas del acta de reunión')
                ->color('info')
                ->url(fn(MettingDocument $record): string => route('metting-documents.show', ['code' => $record->code])),
            Action::make('Editar')
                ->label('Editar')
                ->icon('heroicon-o-pencil-square')
                ->color('primary')
                ->url(fn(MettingDocument $record): string => route('metting-documents.edit', ['code' => $record->code]))
                ->tooltip('Editar acta de reunión')
                ->visible(fn(): bool => Auth::user()->can('empleados.actas.edit')),
            Action::make('delete')
                ->requiresConfirmation()
                ->tooltip('Borrar acta de reunión')
                ->icon('heroicon-o-trash')
                ->label('Borrar')
                ->color('danger')
                ->action(fn(MettingDocument $record) => $this->deleteMettingDocument($record->code))
                ->visible(fn(): bool => Auth::user()->can('empleados.actas.delete'))
            ])
            ->button()
            ->label('Acciones')
            ->color('success'),

        ];
    }

    protected function getTableBulkActions(): array
    {
        return [
            Tables\Actions\BulkAction::make('delete')
                ->label('Borrar seleccionados')
                ->color('danger')
                ->action(function (Collection $records): void {
                    $count = 0;
                    foreach ($records as $record) {
                        // El evento deleting() del modelo eliminará las relaciones
                        $record->delete();
                        $count++;
                    }
                    session()->flash('success', "{$count} actas eliminadas correctamente junto con sus relaciones.");
                })
                ->requiresConfirmation(),
        ];
    }

    public function render(): View
    {
        return view('livewire.metting-document.list-metting-documents');
    }
}
