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

class EditCounterpartyTypesLivewire extends Component implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    public CounterpartyType $counterpartyType;
    public $name;
    public $label;
    public $active;
    public $sort_order;
    public array $natural = [];
    public array $juridica = [];

    public function mount($counterparty_type_id): void
    {
        $this->counterpartyType = CounterpartyTypeService::getType($counterparty_type_id);

        $config = $this->counterpartyType->document_config ?? [];
        foreach (CounterpartyTypeService::DOCUMENT_FIELDS as $key => $docLabel) {
            $this->natural[$key] = $config['Natural'][$key] ?? 'hidden';
            $this->juridica[$key] = $config['Juridica'][$key] ?? 'hidden';
        }

        $this->form->fill([
            'name' => $this->counterpartyType->name,
            'label' => $this->counterpartyType->label,
            'active' => $this->counterpartyType->active,
            'sort_order' => $this->counterpartyType->sort_order,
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
                        ->required(),
                    Select::make("juridica.$key")
                        ->label('Jurídica')
                        ->options(CounterpartyTypeService::STATUS_LABELS)
                        ->required(),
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
                                ->helperText('Valor usado internamente en las solicitudes de servicio. Cambiarlo puede afectar solicitudes ya creadas con el valor anterior.')
                                ->required()
                                ->rule('unique:counterparty_types,name,' . $this->counterpartyType->id)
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
                                ->label('Activo'),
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
            ->with('success', 'Tipo de contraparte actualizado con éxito.');
    }

    public function save()
    {
        CounterpartyTypeService::update($this->counterpartyType->id, [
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
        return view('livewire.admin.counterparty-types.edit-counterparty-types-livewire');
    }
}
