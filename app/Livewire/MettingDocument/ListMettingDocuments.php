<?php

namespace App\Livewire\MettingDocument;


use App\Models\MettingDocument\MettingDocument;

use Filament\Tables;
use Closure;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Forms\Concerns\InteractsWithForms; // Importa esta clase
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Table;


class ListMettingDocuments extends Component implements HasTable,HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    protected function getTableQuery(): Builder
    {
        return MettingDocument::query()->where('user_id', Auth::user()->id)->latest();
    }


    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('name')->label('Nombre acta')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('code')->label('Código')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('company.name')->label('Cliente')->sortable()->searchable(),
            Tables\Columns\TagsColumn::make('assistants.fullname')->label('Asistentes')->searchable(),
            // Tables\Columns\TextColumn::make('status.name')->label('Estado')->searchable(),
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
        //  Tables\Actions\LinkAction::make('Abrir en sharepoint')
        //      ->label('Abrir en SharePoint')
        //      ->color('success')
        //      ->url(fn (MettingDocument $record): string => route('metting-documents.open', ['code' => $record->code]))
        //      ->tooltip('Asegurése de tener abierta su cuenta de Microsoft'),

                Tables\Actions\LinkAction::make('Ver Estado de firmas')
                    ->label('Ver Estado de firmas')
                    ->color('info')
                    ->url(fn (MettingDocument $record): string => route('metting-documents.show', ['code' => $record->code]))
                    ->tooltip('Ver detalles del acta de reunión'),
        ];
    }

    protected function getTableBulkActions(): array
    {
        return [
            Tables\Actions\BulkAction::make('delete')
                ->label('Borrar seleccionados')
                ->color('danger')
                ->action(function (Collection $records): void {
                    $records->each->delete();
                })
                ->requiresConfirmation(),
        ];
    }

    public function render(): View
    {
        return view('livewire.metting-document.list-metting-documents');
    }
}
