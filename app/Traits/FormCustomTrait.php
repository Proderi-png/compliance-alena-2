<?php

namespace App\Traits;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use App\Models\ProviderModel;
use Filament\Forms\Get;

trait FormCustomTrait
{
    // ================================
    // SelectProvider() — LEGACY tipos de servicio: Poligrafia
    // ================================
    public function SelectProvider(array $prop = [])
    {
        $visible             = $prop['visible']             ?? true;
        $visibilityCondition = $prop['visibilityCondition'] ?? null;
        $required            = $prop['required']            ?? true;
        $requiredCondition   = $prop['requiredCondition']   ?? null;
        $servicioBuscado     = $prop['servicioBuscado']     ?? 'Poligrafia';
        $make                = $prop['make']                ?? 'proveedor';
        $label               = $prop['label']               ?? 'Seleccione proveedor';

        return  Select::make($make)
        ->label($label)
        ->options(
            ProviderModel::select('id','name')->where('status', ProviderModel::ACTIVE)->whereRaw("services REGEXP '.*\"$servicioBuscado\".*'")->get()->pluck('name','id')
        )
        ->searchable()
        ->required($required)
        ->when(
            !is_null($requiredCondition),
            fn (Select $component) => $component->required($requiredCondition)
        )
        ->visible($visible)
        ->when(
            !is_null($visibilityCondition),
            fn (Select $component) => $component->visible($visibilityCondition)
        );
    // ================================
    // FIN SelectProvider() — LEGACY
    // ================================
    }

    public function DateTimePicker(array $prop = [])
    {
        $visible             = $prop['visible']             ?? true;
        $visibilityCondition = $prop['visibilityCondition'] ?? null;
        $required            = $prop['required']            ?? true;
        $requiredCondition   = $prop['requiredCondition']   ?? null;
        $make                = $prop['make']                ?? 'date';
        $label               = $prop['label']               ?? 'Seleccione fecha';

        return  DateTimePicker::make($make)
        ->label($label)
        ->default(now())
        ->seconds(false)
        ->required($required)
        ->when(
            !is_null($requiredCondition),
            fn (DateTimePicker $component) => $component->required($requiredCondition)
        )
        ->visible($visible)
        ->when(
            !is_null($visibilityCondition),
            fn (DateTimePicker $component) => $component->visible($visibilityCondition)
        );
    }

    public function FileUpload(array $prop = [])
    {
        $visible             = $prop['visible']             ?? true;
        $visibilityCondition = $prop['visibilityCondition'] ?? null;
        $required            = $prop['required']            ?? true;
        $requiredCondition   = $prop['requiredCondition']   ?? null;
        $make                = $prop['make']                ?? 'file';
        $label               = $prop['label']               ?? 'archivo';
        $prepend             = $prop['prepend']             ?? 'file-';
        $maxfile             = $prop['maxfile']             ?? 1;
        $maxSize             = $prop['maxSize']             ?? 10024;

        return FileUpload::make($make)
        ->label($label)
        ->disk('local')
        ->visibility('public')
        ->multiple()
        ->directory('ope-service-request')
        ->maxFiles($maxfile)
        ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file) use ($prepend):  string{
            return (string) str( pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME). rand(1,10). '.' . $file->getClientOriginalExtension())->prepend($prepend);
        })
        ->maxSize($maxSize)
        ->acceptedFileTypes([
            'application/pdf',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/msword',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'image/jpeg',
            'image/png',
            'application/zip',
            'application/x-zip-compressed',
            'application/x-rar-compressed',
            'application/vnd.rar'
        ])
        ->required($required)
        ->when(
            !is_null($requiredCondition),
            fn (FileUpload $component) => $component->required($requiredCondition)
        )
        ->visible($visible)
        ->when(
            !is_null($visibilityCondition),
            fn (FileUpload $component) => $component->visible($visibilityCondition)
        );
    }

    public function RichEditor(array $prop = [])
    {
        $visible             = $prop['visible']             ?? true;
        $visibilityCondition = $prop['visibilityCondition'] ?? null;
        $required            = $prop['required']            ?? true;
        $requiredCondition   = $prop['requiredCondition']   ?? null;
        $make                = $prop['make']                ?? 'comments';
        $label               = $prop['label']               ?? 'observaciones';

        return RichEditor::make($make)
            ->toolbarButtons([])
            ->label($label)
            ->required($required)
            ->when(
                !is_null($requiredCondition),
                fn (RichEditor $component) => $component->required($requiredCondition)
            )
            ->visible($visible)
            ->when(
                !is_null($visibilityCondition),
                fn (RichEditor $component) => $component->visible($visibilityCondition)
            );
    }

    public function SelectStatus()
    {
        return Select::make('status')
        ->label('Cambio de estado')
        ->reactive()
        ->options([
            "No se presento"            => "No se presento",
            "Poligrafia reprogramada"   => "Poligrafia reprogramada",
            "Realizado"                 => "Realizado",
        ])->required();
    }

    public function SelectTypeFile(array $prop = ["make" => "vinculo", "label" => "forma de subir el informe"],bool $visible = true, ?callable $visibilityCondition = null, bool $required = true, ?callable $requiredCondition = null)
    {
        return Select::make($prop['make'])
        ->label($prop['label'])
        ->reactive()
        ->options([
            "url" => "url",
            "archivo" => "archivo"
        ])
        ->required($required)
        ->when(
            !is_null($requiredCondition),
            fn (Select $component) => $component->required($requiredCondition)
        )
        ->visible($visible)
        ->when(
            !is_null($visibilityCondition),
            fn (Select $component) => $component->visible($visibilityCondition)
        );
    }

    public function SelectOptions(array $prop = [])
    {
        $visible             = $prop['visible']             ?? true;
        $visibilityCondition = $prop['visibilityCondition'] ?? null;
        $required            = $prop['required']            ?? true;
        $requiredCondition   = $prop['requiredCondition']   ?? null;
        $make                = $prop['make']                ?? 'comments';
        $label               = $prop['label']               ?? 'observaciones';
        $options             = $prop['options']             ?? [];

        return Select::make($make)
        ->label($label)
        ->reactive()
        ->options($options)
        ->required($required)
        ->when(
            !is_null($requiredCondition),
            fn (Select $component) => $component->required($requiredCondition)
        )
        ->visible($visible)
        ->when(
            !is_null($visibilityCondition),
            fn (Select $component) => $component->visible($visibilityCondition)
        );
    }

    public function SelectConcept()
    {
        return Select::make('concepto')
        ->label('Emitir concepto')
        ->reactive()
        ->options([
            'No reacción significativa de engaño'   => 'No reacción significativa de engaño',
            'Reacción significativa de engaño'      => 'Reacción significativa de engaño',
            'No opinion'                            => 'No opinion'
        ])->required()
        ->visible(function (Get $get) {
            return $get('status') === 'Realizado';
        });
    }

    public function SelectPEP()
    {
        return Select::make('is_pep')
        ->label('¿Es la contraparte PEP? (Persona Expuesta Políticamente)')
        ->options([
            'Sí' => 'Sí',
            'No' => 'No',
        ])
        ->required()
        ->reactive()
        ->visible(function (Get $get) {
            return $get('status') === 'Realizado';
        });
    }

    public function InputUrl(array $prop = [])
    {
        $visible             = $prop['visible']             ?? true;
        $visibilityCondition = $prop['visibilityCondition'] ?? null;
        $required            = $prop['required']            ?? true;
        $requiredCondition   = $prop['requiredCondition']   ?? null;
        $make                = $prop['make']                ?? 'url';
        $label               = $prop['label']               ?? 'Link del informe';

        return TextInput::make($make)
        ->url()
        ->label($label)
        ->prefix('Link')
        ->reactive()
        ->live(onBlur: true)
        ->required($required)
        ->when(
            !is_null($requiredCondition),
            fn (TextInput $component) => $component->required($requiredCondition)
        )
        ->visible($visible)
        ->when(
            !is_null($visibilityCondition),
            fn (TextInput $component) => $component->visible($visibilityCondition)
        );
    }

    public function TextInput(array $prop = [])
    {
        $visible             = $prop['visible']             ?? true;
        $visibilityCondition = $prop['visibilityCondition'] ?? null;
        $required            = $prop['required']            ?? true;
        $requiredCondition   = $prop['requiredCondition']   ?? null;
        $make                = $prop['make']                ?? 'url';
        $label               = $prop['label']               ?? 'Link del informe';

        return TextInput::make($make)
        ->label($label)
        ->reactive()
        ->required($required)
        ->when(
            !is_null($requiredCondition),
            fn (TextInput $component) => $component->required($requiredCondition)
        )
        ->visible($visible)
        ->when(
            !is_null($visibilityCondition),
            fn (TextInput $component) => $component->visible($visibilityCondition)
        );
    }
}
