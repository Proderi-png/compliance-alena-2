<?php

namespace App\Models\Support;

use App\Enums\Support\TicketPriority;
use App\Enums\Support\TicketStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Ticket extends Model
{
    protected $table = 'support_tickets';

    /**
     * Mínimo por mass-assignment: el estado, la asignación y las fechas
     * solo los cambian los servicios (con forceFill).
     */
    protected $fillable = [
        'requester_id', 'category_id', 'subject', 'description', 'extra_data', 'related_ticket_id',
    ];

    protected $casts = [
        'status' => TicketStatus::class,
        'priority' => TicketPriority::class,
        'extra_data' => 'array',
        'first_response_due_at' => 'datetime',
        'resolution_due_at' => 'datetime',
        'first_response_at' => 'datetime',
        'resolved_at' => 'datetime',
        'closes_at' => 'datetime',
        'closed_at' => 'datetime',
        'close_reminder_sent_at' => 'datetime',
        'unassigned_alert_sent_at' => 'datetime',
        'escalated_at' => 'datetime',
        'last_activity_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        // Al borrar un ticket, sus archivos no quedan huérfanos en disco.
        static::deleting(function (self $ticket) {
            Storage::disk('local')->deleteDirectory('support/tickets/'.$ticket->getKey());
        });
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function related(): BelongsTo
    {
        return $this->belongsTo(self::class, 'related_ticket_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'ticket_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class, 'ticket_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'ticket_id');
    }

    public function scopeOwnedBy(Builder $query, User|string $user): Builder
    {
        return $query->where('requester_id', $user instanceof User ? $user->getKey() : $user);
    }

    public function scopeUnassigned(Builder $query): Builder
    {
        return $query->whereNull('assigned_to')->where('status', '!=', TicketStatus::Closed->value);
    }

    public function scopeAssignedTo(Builder $query, User|string $user): Builder
    {
        return $query->where('assigned_to', $user instanceof User ? $user->getKey() : $user);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', array_map(fn ($s) => $s->value, TicketStatus::active()));
    }

    public function isClosed(): bool
    {
        return $this->status === TicketStatus::Closed;
    }

    public function isResolved(): bool
    {
        return $this->status === TicketStatus::Resolved;
    }

    public function isRequester(User $user): bool
    {
        return (string) $this->requester_id === (string) $user->getKey();
    }
}
