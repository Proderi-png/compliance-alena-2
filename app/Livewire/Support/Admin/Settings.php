<?php

namespace App\Livewire\Support\Admin;

use App\Enums\Support\SupportPermission;
use App\Models\Support\Setting;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

/** Ajustes generales del módulo de soporte. Requiere el permiso support.settings en cada acción. */
class Settings extends Component implements HasForms
{
    use InteractsWithForms;

    public const MAX_ATTACHMENT_KB = 51200;

    /** @var array<string, mixed> */
    public ?array $data = [];

    public function mount(): void
    {
        $this->authorizeSettings();

        $days = array_values(array_filter(array_map('trim', explode(',', (string) Setting::get('business_days')))));

        $this->form->fill(array_merge(
            collect(array_keys(Setting::DEFAULTS))->mapWithKeys(fn ($k) => [$k => Setting::get($k)])->all(),
            [
                'business_days' => $days,
                'business_hours_start' => $this->hhmm((string) Setting::get('business_hours_start')),
                'business_hours_end' => $this->hhmm((string) Setting::get('business_hours_end')),
            ]
        ));
    }

    public function form(Form $form): Form
    {
        $int = fn (string $name, string $label, int $min, int $max, string $suffix = '') => TextInput::make($name)
            ->label($label)->required()->integer()->minValue($min)->maxValue($max)
            ->suffix($suffix ?: null)->helperText("Entre {$min} y {$max}.");

        return $form->statePath('data')->schema([
            Section::make('Ciclo de vida del ticket')->columns(2)->schema([
                $int('reopen_window_days', 'Ventana de reapertura', 1, 30, 'días'),
                $int('close_reminder_hours', 'Recordatorio antes del cierre', 1, 168, 'horas'),
                $int('unassigned_escalation_hours', 'Escalamiento de tickets sin asignar', 1, 168, 'horas'),
                $int('max_reopens', 'Reaperturas máximas', 0, 20),
            ]),
            Section::make('SLA de resolución (horas hábiles)')->columns(4)->schema([
                $int('sla_resolution_hours_low', 'Baja', 1, 1000, 'h'),
                $int('sla_resolution_hours_medium', 'Media', 1, 1000, 'h'),
                $int('sla_resolution_hours_high', 'Alta', 1, 1000, 'h'),
                $int('sla_resolution_hours_urgent', 'Urgente', 1, 1000, 'h'),
            ]),
            Section::make('Horario hábil')->columns(3)->schema([
                CheckboxList::make('business_days')->label('Días hábiles')->required()->minItems(1)
                    ->options([1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo']),
                TimePicker::make('business_hours_start')->label('Inicio')->required()->seconds(false)->format('H:i')
                    ->before('business_hours_end'),
                TimePicker::make('business_hours_end')->label('Fin')->required()->seconds(false)->format('H:i')
                    ->after('business_hours_start'),
            ]),
            Section::make('Adjuntos')->columns(2)->schema([
                $int('attachments_max_kb', 'Tamaño máximo por archivo', 1, self::MAX_ATTACHMENT_KB, 'KB'),
                $int('attachments_max_files', 'Archivos por mensaje', 1, 10),
            ]),
        ]);
    }

    public function save(): void
    {
        $this->authorizeSettings();

        $state = $this->form->getState();

        $days = collect((array) $state['business_days'])->map(fn ($d) => (int) $d)->unique()->sort()->values();
        abort_if($days->isEmpty() || $days->contains(fn ($d) => $d < 1 || $d > 7), 422);

        foreach (array_keys(Setting::DEFAULTS) as $key) {
            Setting::set($key, $key === 'business_days' ? $days->implode(',') : $state[$key]);
        }

        Notification::make()->title('Ajustes guardados')->success()->send();
    }

    public function render(): View
    {
        return view('livewire.support.admin.settings');
    }

    private function authorizeSettings(): void
    {
        abort_unless(Auth::user()?->can(SupportPermission::SETTINGS), 403);
    }

    private function hhmm(string $value): string
    {
        return substr($value, 0, 5);
    }
}
