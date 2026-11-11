<?php

namespace App\Livewire\Support\Admin;

use App\Livewire\Support\Admin\Concerns\GuardsSettings;
use App\Models\Support\Setting;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Ajustes del módulo de soporte, una sección por instancia (times, sla, attachments).
 * Cada sección guarda solo sus claves. Requiere support.settings en mount, render y cada acción.
 */
class Settings extends Component implements HasForms
{
    use GuardsSettings;
    use InteractsWithForms;

    public const DEFAULT_SECTION = 'times';

    public const MAX_ATTACHMENT_MB = 50;

    /** Claves de Setting que guarda cada sección. */
    public const SECTION_KEYS = [
        'times' => ['reopen_window_days', 'close_reminder_hours', 'unassigned_escalation_hours', 'max_reopens'],
        'sla' => [
            'sla_resolution_hours_low', 'sla_resolution_hours_medium', 'sla_resolution_hours_high', 'sla_resolution_hours_urgent',
            'business_days', 'business_hours_start', 'business_hours_end',
        ],
        'attachments' => ['attachments_max_kb', 'attachments_max_files'],
    ];

    #[Locked]
    public string $section = self::DEFAULT_SECTION;

    /** @var array<string, mixed> */
    public ?array $data = [];

    public function mount(string $section = self::DEFAULT_SECTION): void
    {
        $this->guardSettings();

        $this->section = array_key_exists($section, self::SECTION_KEYS) ? $section : self::DEFAULT_SECTION;

        $this->form->fill($this->currentValues());
    }

    public function form(Form $form): Form
    {
        $this->guardSettings();

        return $form->statePath('data')->schema(match ($this->section) {
            'sla' => $this->slaSchema(),
            'attachments' => $this->attachmentsSchema(),
            default => $this->timesSchema(),
        });
    }

    public function save(): void
    {
        $this->guardSettings();

        $state = $this->form->getState();

        if ($this->section === 'sla') {
            $days = collect((array) $state['business_days'])->map(fn ($d) => (int) $d)->unique()->sort()->values();
            abort_if($days->isEmpty() || $days->contains(fn ($d) => $d < 1 || $d > 7), 422);
            $state['business_days'] = $days->implode(',');
        }

        if ($this->section === 'attachments') {
            $state['attachments_max_kb'] = (int) $state['attachments_max_mb'] * 1024;
        }

        foreach (self::SECTION_KEYS[$this->section] as $key) {
            Setting::set($key, $state[$key]);
        }

        Notification::make()->title('Ajustes guardados')->success()->send();
    }

    public function render(): View
    {
        $this->guardSettings();

        return view('livewire.support.admin.settings');
    }

    /** @return array<string, mixed> */
    private function currentValues(): array
    {
        $values = collect(self::SECTION_KEYS[$this->section])
            ->mapWithKeys(fn (string $k) => [$k => Setting::get($k)])
            ->all();

        if ($this->section === 'sla') {
            $values['business_days'] = array_values(array_filter(array_map('trim', explode(',', (string) $values['business_days']))));
            $values['business_hours_start'] = substr((string) $values['business_hours_start'], 0, 5);
            $values['business_hours_end'] = substr((string) $values['business_hours_end'], 0, 5);
        }

        if ($this->section === 'attachments') {
            $values['attachments_max_mb'] = max(1, (int) ceil(((int) $values['attachments_max_kb']) / 1024));
        }

        return $values;
    }

    private function int(string $name, string $label, int $min, int $max, string $unit, string $help): TextInput
    {
        return TextInput::make($name)->label($label)->required()->integer()
            ->minValue($min)->maxValue($max)->suffix($unit ?: null)
            ->helperText("{$help} Entre {$min} y {$max}".($unit ? " {$unit}" : '').'.');
    }

    /** @return array<int, \Filament\Forms\Components\Component> */
    private function timesSchema(): array
    {
        return [
            Grid::make(['default' => 1, 'md' => 2])->schema([
                $this->int('reopen_window_days', 'Ventana de reapertura', 1, 30, 'días',
                    'Tiempo que tiene el cliente para responder a un ticket resuelto antes de que se cierre.'),
                $this->int('close_reminder_hours', 'Recordatorio antes del cierre', 1, 168, 'horas',
                    'Cuánto antes del cierre automático se avisa al cliente.'),
                $this->int('unassigned_escalation_hours', 'Escalamiento de tickets sin asignar', 1, 168, 'horas',
                    'Tiempo sin asignar tras el cual se avisa a los supervisores.'),
                $this->int('max_reopens', 'Reaperturas máximas', 0, 20, '',
                    'Veces que un ticket puede reabrirse antes de alertar al equipo.'),
            ]),
        ];
    }

    /** @return array<int, \Filament\Forms\Components\Component> */
    private function slaSchema(): array
    {
        return [
            Section::make('SLA de resolución')
                ->description('Horas hábiles máximas para resolver un ticket, según su prioridad.')
                ->schema([
                    Grid::make(['default' => 2, 'md' => 4])->schema([
                        $this->int('sla_resolution_hours_low', 'Baja', 1, 1000, 'h', 'Horas hábiles.'),
                        $this->int('sla_resolution_hours_medium', 'Media', 1, 1000, 'h', 'Horas hábiles.'),
                        $this->int('sla_resolution_hours_high', 'Alta', 1, 1000, 'h', 'Horas hábiles.'),
                        $this->int('sla_resolution_hours_urgent', 'Urgente', 1, 1000, 'h', 'Horas hábiles.'),
                    ]),
                ]),
            Section::make('Horario hábil')
                ->description('Solo cuentan para el SLA las horas dentro de estos días y este horario.')
                ->schema([
                    CheckboxList::make('business_days')->label('Días hábiles')->required()->minItems(1)->columns(['default' => 2, 'md' => 4])
                        ->options([1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo']),
                    Grid::make(['default' => 1, 'md' => 2])->schema([
                        TimePicker::make('business_hours_start')->label('Hora de inicio')->required()->seconds(false)->format('H:i')
                            ->before('business_hours_end'),
                        TimePicker::make('business_hours_end')->label('Hora de fin')->required()->seconds(false)->format('H:i')
                            ->after('business_hours_start'),
                    ]),
                ]),
        ];
    }

    /** @return array<int, \Filament\Forms\Components\Component> */
    private function attachmentsSchema(): array
    {
        return [
            Grid::make(['default' => 1, 'md' => 2])->schema([
                $this->int('attachments_max_mb', 'Tamaño máximo por archivo', 1, self::MAX_ATTACHMENT_MB, 'MB',
                    'Aplica a cada archivo adjunto. El servidor también debe permitir ese tamaño.'),
                $this->int('attachments_max_files', 'Archivos por mensaje', 1, 10, '',
                    'Cantidad máxima de adjuntos al crear un ticket o responder.'),
            ]),
        ];
    }
}
