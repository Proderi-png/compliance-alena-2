<?php

namespace App\Livewire\Admin\CounterpartyTypes;

use Livewire\Component;

use Filament\Forms;
use Filament\Forms\Components\Section as Card;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Grid;

use App\Models\CounterpartyType;
use App\Services\CounterpartyTypeService;

class CreateCounterpartyTypesLivewire extends Component implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    public $name;
    public $label;
    public $active = true;
    public $sort_order = 0;
    public array $natural = [];
    public array $juridica = [];

    public function mount(): void
    {
        foreach (CounterpartyTypeService::DOCUMENT_FIELDS as $key => $docLabel) {
            $this->natural[$key] = 'hidden';
            $this->juridica[$key] = 'hidden';
        }

        $this->form->fill([
            'name' => $this->name,
            'label' => $this->label,
            'active' => $this->active,
            'sort_order' => $this->sort_order,
            'natural' => $this->natural,
            'juridica' => $this->juridica,
        ]);
    }

    protected function getFormSchema(): array
    {
        $documentRows = [];
        foreach (CounterpartyTypeService::DOCUMENT_FIELDS as $key => $docLabel) {
            $documentRows[] = Fieldset::make($docLabel)
                ->columns(2)
                ->schema([
                    Select::make("natural.$key")
                        ->label('Natural')
                        ->options(CounterpartyTypeService::STATUS_LABELS)
                        ->required()
                        ->default('hidden'),
                    Select::make("juridica.$key")
                        ->label('Jurídica')
                        ->options(CounterpartyTypeService::STATUS_LABELS)
                        ->required()
                        ->default('hidden'),
                ]);
        }

        return [
            Card::make('Información del tipo de contraparte')
                ->columns(1)
                ->extraAttributes(['class' => 'bg-white'])
                ->schema([
                    Grid::make(4)
                        ->schema([
                            TextInput::make('name')
                                ->columnSpan(2)
                                ->label('Clave interna')
                                ->helperText('Valor usado internamente en las solicitudes de servicio (ej. "Cliente DDI"). No usar tildes.')
                                ->required()
                                ->unique(CounterpartyType::class, 'name')
                                ->maxLength(100),
                            TextInput::make('label')
                                ->columnSpan(2)
                                ->label('Nombre visible')
                                ->required()
                                ->maxLength(100),
                            TextInput::make('sort_order')
                                ->columnSpan(1)
                                ->label('Orden')
                                ->numeric()
                                ->default(0),
                            Toggle::make('active')
                                ->columnSpan(1)
                                ->label('Activo')
                                ->default(true),
                        ]),
                ]),
            Card::make('Configuración de documentos por tipo de persona')
                ->columns(1)
                ->extraAttributes(['class' => 'bg-white'])
                ->schema($documentRows),
        ];
    }

    public function submit()
    {
        $this->form->getState();
        $this->save();

        return redirect()->route('admin.counterparty-types.index')
            ->with('success', 'Tipo de contraparte creado con éxito.');
    }

    public function save()
    {
        CounterpartyTypeService::create([
            'name' => $this->name,
            'label' => $this->label,
            'active' => $this->active,
            'sort_order' => $this->sort_order,
            'document_config' => [
                'Natural' => $this->natural,
                'Juridica' => $this->juridica,
            ],
        ]);
    }

    public function placeholder()
    {
        return <<<HTML
            <div class="xl:px-10 2xl:px-20">
                <div class="w-full mx-auto p-6 bg-white rounded-lg shadow-md">
                    <div class="h-8 bg-gray-200 rounded w-3/4 mb-6 animate-pulse"></div>
                    <div class="h-10 bg-gray-200 rounded w-full mb-6 animate-pulse"></div>
                    <div class="space-y-4 mb-6">
                        <div class="h-5 bg-gray-200 rounded w-full animate-pulse"></div>
                        <div class="h-5 bg-gray-200 rounded w-full animate-pulse"></div>
                        <div class="h-5 bg-gray-200 rounded w-full animate-pulse"></div>
                        <div class="h-5 bg-gray-200 rounded w-full animate-pulse"></div>
                        <div class="h-5 bg-gray-200 rounded w-full animate-pulse"></div>
                    </div>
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
        return view('livewire.admin.counterparty-types.create-counterparty-types-livewire');
    }
}
