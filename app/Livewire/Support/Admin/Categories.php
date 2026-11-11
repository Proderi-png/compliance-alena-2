<?php

namespace App\Livewire\Support\Admin;

use App\Livewire\Support\Admin\Concerns\GuardsSettings;
use App\Models\Support\Category;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Livewire\Component;

/** CRUD de categorías. Una categoría con tickets solo se desactiva, nunca se borra. */
class Categories extends Component implements HasForms, HasTable
{
    use GuardsSettings;
    use InteractsWithForms;
    use InteractsWithTable;

    public function mount(): void
    {
        $this->guardSettings();
    }

    /** @return array<int, \Filament\Forms\Components\Component> */
    public static function formSchema(): array
    {
        return [
            TextInput::make('name')->label('Nombre')->required()->maxLength(100)
                ->unique('support_categories', 'name', ignoreRecord: true),
            TextInput::make('first_response_hours')->label('Horas hábiles para primera respuesta')
                ->numeric()->integer()->required()->minValue(1)->maxValue(720)->default(4),
            TextInput::make('sort_order')->label('Orden')->numeric()->integer()->minValue(0)->maxValue(65535)->default(0),
            Toggle::make('active')->label('Activa')->default(true),
            Repeater::make('form_fields')->label('Campos adicionales')->defaultItems(0)->addActionLabel('Agregar campo')
                ->maxItems(15)->columnSpanFull()
                ->rules([fn () => function (string $attr, mixed $value, \Closure $fail) {
                    $keys = array_column((array) $value, 'key');
                    if (count($keys) !== count(array_unique($keys))) {
                        $fail('Las claves de los campos deben ser únicas.');
                    }
                }])
                ->schema([
                    TextInput::make('key')->label('Clave')->required()->maxLength(40)
                        ->regex('/^[a-z_]+$/')->validationMessages(['regex' => 'Solo minúsculas y guion bajo.']),
                    TextInput::make('label')->label('Etiqueta')->required()->maxLength(120),
                    Select::make('type')->label('Tipo')->required()->default('text')->live()
                        ->options(['text' => 'Texto', 'select' => 'Lista', 'number' => 'Número', 'email' => 'Correo', 'date' => 'Fecha']),
                    Toggle::make('required')->label('Obligatorio'),
                    TagsInput::make('options')->label('Opciones')
                        ->visible(fn ($get): bool => $get('type') === 'select')
                        ->required(fn ($get): bool => $get('type') === 'select'),
                ])->columns(2),
        ];
    }

    public function table(Table $table): Table
    {
        $this->guardSettings();

        return $table
            ->query(fn () => Category::query()->withCount('tickets'))
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('name')->label('Nombre')->searchable()->sortable(),
                TextColumn::make('first_response_hours')->label('1ª respuesta (h)')->sortable(),
                TextColumn::make('sort_order')->label('Orden')->sortable(),
                TextColumn::make('tickets_count')->label('Tickets'),
                IconColumn::make('active')->label('Activa')->boolean(),
            ])
            ->headerActions([
                CreateAction::make()->label('Nueva categoría')->model(Category::class)
                    ->form(self::formSchema())
                    ->using(function (array $data): Category {
                        $this->guardSettings();

                        return Category::create($this->clean($data));
                    }),
            ])
            ->actions([
                EditAction::make()
                    ->form(self::formSchema())
                    ->using(function (Category $record, array $data): Category {
                        $this->guardSettings();
                        $record->update($this->clean($data));

                        return $record;
                    }),
                Action::make('toggle')
                    ->label(fn (Category $record): string => $record->active ? 'Desactivar' : 'Activar')
                    ->icon('heroicon-o-power')->requiresConfirmation()
                    ->action(function (Category $record): void {
                        $this->guardSettings();
                        $record->update(['active' => ! $record->active]);
                    }),
                Action::make('delete')->label('Eliminar')->icon('heroicon-o-trash')->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (Category $record): bool => ($record->tickets_count ?? $record->tickets()->count()) === 0)
                    ->action(function (Category $record): void {
                        $this->guardSettings();
                        if ($record->tickets()->exists()) {
                            Notification::make()->title('La categoría tiene tickets: solo se puede desactivar.')->danger()->send();

                            return;
                        }
                        $record->delete();
                    }),
            ]);
    }

    public function render(): View
    {
        return view('livewire.support.admin.categories');
    }

    /** @return array<string, mixed> */
    private function clean(array $data): array
    {
        $fields = collect($data['form_fields'] ?? [])->map(fn (array $f) => array_filter([
            'key' => $f['key'],
            'label' => $f['label'],
            'type' => $f['type'],
            'required' => (bool) ($f['required'] ?? false),
            'options' => $f['type'] === 'select' ? array_values($f['options'] ?? []) : null,
        ], fn ($v) => $v !== null))->values()->all();

        return [
            'name' => $data['name'],
            'first_response_hours' => (int) $data['first_response_hours'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'active' => (bool) ($data['active'] ?? false),
            'form_fields' => $fields ?: null,
        ];
    }
}
