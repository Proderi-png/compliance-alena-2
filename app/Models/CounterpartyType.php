<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class CounterpartyType extends Model
{
    use HasUuids;

    protected $table = 'counterparty_types';

    protected $fillable = [
        'name',
        'label',
        'active',
        'sort_order',
        'document_config',
    ];

    protected $casts = [
        'active' => 'boolean',
        'sort_order' => 'integer',
        'document_config' => 'array',
    ];
}
