<?php

namespace App\Livewire\Support\Client;

use App\Enums\Support\TicketPriority;
use App\Enums\Support\TicketStatus;
use App\Models\Support\Setting;
use App\Models\Support\Ticket;
use App\Services\Support\TicketService;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Concerns\InteractsWithInfolists;
use Filament\Infolists\Contracts\HasInfolists;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Detalle del ticket para el cliente (solo el solicitante). Nunca muestra notas internas
 * ni nombres de actores (ni del agente asignado), y el cliente no puede cerrar el ticket.
 */
class TicketDetail extends Component implements HasForms, HasInfolists
{
    use InteractsWithForms;
    use InteractsWithInfolists;

    public const HOURLY_REPLY_LIMIT = 30;

    /** Eventos que el cliente puede ver, con su texto. */
    private const TIMELINE = [
        'created' => 'Ticket creado',
        'assigned' => 'Un agente tomó tu ticket',
        'status_changed' => 'Cambio de estado',
        'priority_changed' => 'Se definió la prioridad',
        'resolved' => 'Marcado como resuelto',
        'reopened' => 'Ticket reabierto',
        'closed' => 'Ticket cerrado',
        'rated' => 'Calificaste la atención',
    ];

    #[Locked]
    public int $ticketId;

    /** @var array<string, mixed> */
    public ?array $data = [];

    public int $rating = 0;

    public string $ratingComment = '';

    public function mount(Ticket $ticket): void
    {
        $this->ticketId = $ticket->getKey();
        $this->authorizeView();
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form->statePath('data')->schema([
            Textarea::make('body')->label('Tu respuesta')->required()->rows(4)->maxLength(10000),
            FileUpload::make('files')->label('Adjuntos')->multiple()->storeFiles(false)
                ->maxFiles((int) Setting::get('attachments_max_files'))
                ->maxSize((int) Setting::get('attachments_max_kb')),
        ]);
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist->record($this->ticket())->schema([
            Grid::make(['default' => 2, 'md' => 4])->schema([
                TextEntry::make('code')->label('Código')->placeholder('—'),
                TextEntry::make('status')->label('Estado')->badge()
                    ->formatStateUsing(fn (TicketStatus $state): string => $state->label())
                    ->color(fn (TicketStatus $state): string => $state->color()),
                TextEntry::make('priority')->label('Prioridad')->badge()->placeholder('Sin definir')
                    ->formatStateUsing(fn (?TicketPriority $state): string => $state?->label() ?? 'Sin definir')
                    ->color(fn (?TicketPriority $state): string => $state?->color() ?? 'gray'),
                TextEntry::make('category.name')->label('Categoría'),
                TextEntry::make('assigned_to')->label('Atención')
                    ->formatStateUsing(fn ($state): string => $state ? 'Asignado' : 'Sin asignar')
                    ->placeholder('Sin asignar'),
                TextEntry::make('created_at')->label('Creado')->dateTime('d/m/Y H:i'),
                TextEntry::make('last_activity_at')->label('Última actividad')->dateTime('d/m/Y H:i'),
                TextEntry::make('related.code')->label('Ticket relacionado')->placeholder('—')
                    ->url(fn (Ticket $record): ?string => $record->related_ticket_id
                        ? route('support.client.show', $record->related_ticket_id) : null),
            ]),
        ]);
    }

    public function reply(TicketService $service): void
    {
        $this->authorizeView();

        $user = Auth::user();
        $ticket = $this->ticket();
        $state = $this->form->getState();

        $key = 'support-reply:'.$user->getKey();
        if (RateLimiter::hit($key, 3600) > self::HOURLY_REPLY_LIMIT) {
            $this->notifyError('Alcanzaste el límite de '.self::HOURLY_REPLY_LIMIT.' respuestas por hora.');

            return;
        }

        try {
            $service->reply($ticket, $user, (string) $state['body'], array_values($state['files'] ?? []));
        } catch (\DomainException $e) {
            $this->notifyError($e->getMessage());

            return;
        }

        $this->form->fill();
        Notification::make()->title('Respuesta enviada')->success()->send();
    }

    public function rate(TicketService $service): void
    {
        $this->authorizeView();

        try {
            $service->rate($this->ticket(), Auth::user(), $this->rating, $this->ratingComment ?: null);
        } catch (\DomainException $e) {
            $this->notifyError($e->getMessage());

            return;
        }

        $this->reset('rating', 'ratingComment');
        Notification::make()->title('¡Gracias por tu calificación!')->success()->send();
    }

    public function render(): View
    {
        $this->authorizeView();
        $ticket = $this->ticket();
        $user = Auth::user();

        $messages = $ticket->messages()->where('is_internal', false)
            ->with(['author:id,name,lastname', 'attachments'])->oldest()->get();

        $timeline = $ticket->events()->whereIn('type', array_keys(self::TIMELINE))->oldest()->get()
            ->map(fn ($e) => (object) [
                'at' => $e->created_at,
                'text' => $this->eventText($e->type, $e->to_value),
            ]);

        return view('livewire.support.client.ticket-detail', [
            'ticket' => $ticket,
            'messages' => $messages,
            'timeline' => $timeline,
            'canReply' => Gate::forUser($user)->allows('reply', $ticket)
                && (! $ticket->isResolved() || ($ticket->closes_at && $ticket->closes_at->isFuture())),
            'canRate' => Gate::forUser($user)->allows('rate', $ticket),
        ]);
    }

    private function ticket(): Ticket
    {
        return Ticket::query()->with(['category:id,name', 'related:id,code'])
            ->findOrFail($this->ticketId);
    }

    /** Solo el solicitante, en cada petición de Livewire. */
    private function authorizeView(): void
    {
        $ticket = Ticket::query()->findOrFail($this->ticketId);
        abort_unless($ticket->isRequester(Auth::user()), 404);
        Gate::authorize('view', $ticket);
    }

    private function eventText(string $type, ?string $to): string
    {
        $text = self::TIMELINE[$type];

        if ($type === 'status_changed' && $to && ($status = TicketStatus::tryFrom($to))) {
            return $text.': '.$status->label();
        }

        return $text;
    }

    private function notifyError(string $message): void
    {
        Notification::make()->title($message)->danger()->send();
    }
}
