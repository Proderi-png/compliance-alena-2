<?php

namespace App\Models\Support;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttentionLog extends Model
{
    protected $table = 'support_attention_log';

    /** Solo lo escriben los servicios; nunca se llena con datos del usuario. */
    protected $guarded = [];

    protected $casts = [
        'first_response_sla_met' => 'boolean',
        'resolution_sla_met' => 'boolean',
        'resolved_at' => 'datetime',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
