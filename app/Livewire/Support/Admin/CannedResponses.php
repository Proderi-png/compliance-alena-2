<?php

namespace App\Livewire\Support\Admin;

use App\Livewire\Support\Admin\Concerns\GuardsSettings;
use App\Models\Support\CannedResponse;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

/** CRUD de respuestas rápidas del equipo. */
class CannedResponses extends Component implements HasForms, HasTable
{
    use GuardsSettings;
    use InteractsWithForms;
    use InteractsWithTable;

    public function mount(): void
    {
        $this->guardSettings();
    }

    /** @return array<int, \Filament\Forms\Components\Component> */
    private static function schema(): array
    {
        return [
            TextInput::make('title')->label('Título')->required()->maxLength(120),
            Textarea::make('body')->label('Texto')->required()->rows(6)->maxLength(10000),
            Toggle::make('active')->label('Activa')->default(true),
        ];
    }

    public function table(Table $table): Table
    {
        $this->guardSettings();

        return $table
            ->query(fn () => CannedResponse::query())
            ->defaultSort('title')
            ->columns([
                TextColumn::make('title')->label('Título')->searchable()->sortable(),
                TextColumn::make('body')->label('Texto')->limit(80),
                IconColumn::make('active')->label('Activa')->boolean(),
            ])
            ->headerActions([
                CreateAction::make()->label('Nueva respuesta')->model(CannedResponse::class)
                    ->form(self::schema())
                    ->using(function (array $data): CannedResponse {
                        $this->guardSettings();

                        return CannedResponse::create($data + ['created_by' => Auth::id()]);
                    }),
            ])
            ->actions([
                EditAction::make()->form(self::schema())
                    ->using(function (CannedResponse $record, array $data): CannedResponse {
                        $this->guardSettings();
                        $record->update($data);

                        return $record;
                    }),
                Action::make('delete')->label('Eliminar')->icon('heroicon-o-trash')->color('danger')
                    ->requiresConfirmation()
                    ->action(function (CannedResponse $record): void {
                        $this->guardSettings();
                        $record->delete();
                    }),
            ]);
    }

    public function render(): View
    {
        return view('livewire.support.admin.canned-responses');
    }
}
