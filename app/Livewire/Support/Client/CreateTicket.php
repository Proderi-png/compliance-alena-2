<?php

namespace App\Livewire\Support\Client;

use App\Models\Support\Category;
use App\Models\Support\Setting;
use App\Models\Support\Ticket;
use App\Services\Support\TicketAttachmentService;
use App\Services\Support\TicketService;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Component as FormComponent;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Notifications\Actions\Action as NotificationAction;
use Filament\Notifications\Notification;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Url;
use Illuminate\Support\Facades\Validator;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * Formulario de nuevo ticket. Los campos adicionales salen de la categoría elegida;
 * toda la validación de negocio vive en TicketService.
 */
class CreateTicket extends Component implements HasForms
{
    use InteractsWithForms;
    use WithFileUploads;

    public const HOURLY_LIMIT = 10;

    /** @var array<string, mixed> */
    public ?array $data = [];

    #[Url(as: 'relacionado')]
    public ?int $related = null;

    /** true cuando se muestra dentro del modal del botón flotante (sin redirección). */
    public bool $embedded = false;

    /** Capturas de pantalla o videos subidos desde las herramientas de captura. */
    public array $captures = [];

    public function mount(): void
    {
        Gate::authorize('create', Ticket::class);

        $this->form->fill([
            'related_ticket_id' => $this->relatedOptions()->has($this->related) ? $this->related : null,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->statePath('data')
            ->schema([
                Section::make('Datos de la solicitud')->schema([
                    Select::make('category_id')->label('Categoría')->required()->live()
                        ->options(fn (): array => Category::active()->pluck('name', 'id')->all())
                        ->afterStateUpdated(fn ($set) => $set('extra_data', [])),
                    TextInput::make('subject')->label('Asunto')->required()->maxLength(150),
                    Textarea::make('description')->label('Descripción')->required()
                        ->minLength(20)->maxLength(10000)->rows(6)
                        ->helperText('Describe el problema o la solicitud con el mayor detalle posible (mínimo 20 caracteres).'),
                ]),
                Section::make('Información adicional')
                    ->visible(fn (Get $get): bool => $this->extraFields($get('category_id')) !== [])
                    ->schema(fn (Get $get): array => $this->extraComponents($get('category_id'))),
                Section::make('Adjuntos y relación')->schema([
                    FileUpload::make('files')->label('Adjuntos')->multiple()->storeFiles(false)
                        ->maxFiles((int) Setting::get('attachments_max_files'))
                        ->maxSize((int) Setting::get('attachments_max_kb'))
                        ->helperText('PDF, Word, Excel, PowerPoint, JPG, PNG, ZIP o RAR. Máx. '
                            .(int) Setting::get('attachments_max_files').' archivos de '
                            .round(((int) Setting::get('attachments_max_kb')) / 1024).' MB.'),
                    Select::make('related_ticket_id')->label('Ticket relacionado (opcional)')
                        ->options(fn (): array => $this->relatedOptions()->all())
                        ->placeholder('Ninguno')
                        ->helperText('Solo tus tickets cerrados.'),
                ]),
            ]);
    }

    public function submit(TicketService $service): mixed
    {
        $user = Auth::user();
        $state = $this->form->getState();

        $files = array_values($state['files'] ?? []);
        if ($error = $this->captureError($files)) {
            return $this->fail($error);
        }
        $files = array_merge($files, array_values($this->captures));

        $key = 'support-create:'.$user->getKey();
        if (RateLimiter::tooManyAttempts($key, self::HOURLY_LIMIT)) {
            return $this->fail('Alcanzaste el límite de '.self::HOURLY_LIMIT.' tickets por hora. Intenta de nuevo más tarde.');
        }
        RateLimiter::hit($key, 3600);

        try {
            $ticket = $service->create($user, $state, $files);
        } catch (\DomainException $e) {
            return $this->fail($e->getMessage());
        }

        if (! $this->embedded) {
            session()->flash('success', "Ticket {$ticket->code} creado correctamente.");

            return redirect()->route('support.client.show', $ticket);
        }

        Notification::make()->title("Ticket {$ticket->code} creado correctamente")->success()
            ->actions([NotificationAction::make('ver')->label('Ver ticket')->url(route('support.client.show', $ticket))])
            ->send();

        $this->captures = [];
        $this->form->fill();
        $this->dispatch('support-ticket-created');

        return null;
    }

    public function removeCapture(int $index): void
    {
        unset($this->captures[$index]);
        $this->captures = array_values($this->captures);
    }

    /** Valida las capturas y el total de adjuntos (formulario + capturas). */
    private function captureError(array $formFiles): ?string
    {
        if ($this->captures === []) {
            return null;
        }

        $max = (int) Setting::get('attachments_max_files');
        if (count($formFiles) + count($this->captures) > $max) {
            return "Solo puedes adjuntar hasta {$max} archivos en total.";
        }

        $validator = Validator::make(['captures' => $this->captures], TicketAttachmentService::rules('captures'));

        return $validator->fails() ? $validator->errors()->first() : null;
    }

    public function render(): View
    {
        return view('livewire.support.client.create-ticket');
    }

    private function fail(string $message): null
    {
        Notification::make()->title($message)->danger()->send();

        return null;
    }

    /** @return \Illuminate\Support\Collection<int, string> */
    private function relatedOptions()
    {
        return Ticket::query()->ownedBy(Auth::user())
            ->where('status', 'closed')->latest('id')->limit(50)->get(['id', 'code', 'subject'])
            ->mapWithKeys(fn (Ticket $t) => [$t->id => "{$t->code} · ".mb_strimwidth($t->subject, 0, 60, '…')]);
    }

    private function extraFields(mixed $categoryId): array
    {
        if (! $categoryId) {
            return [];
        }

        return (array) (Category::active()->find((int) $categoryId)?->form_fields ?? []);
    }

    /** @return array<int, FormComponent> */
    private function extraComponents(mixed $categoryId): array
    {
        return collect($this->extraFields($categoryId))->map(function (array $f): FormComponent {
            $name = 'extra_data.'.$f['key'];
            $label = (string) ($f['label'] ?? $f['key']);

            $field = match ($f['type'] ?? 'text') {
                'select' => Select::make($name)->options(array_combine((array) $f['options'], (array) $f['options'])),
                'date' => DatePicker::make($name)->format('Y-m-d'),
                'number' => TextInput::make($name)->numeric(),
                'email' => TextInput::make($name)->email(),
                default => TextInput::make($name)->maxLength(2000),
            };

            return $field->label($label)->required(! empty($f['required']));
        })->all();
    }
}
