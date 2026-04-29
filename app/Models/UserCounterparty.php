<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class UserCounterparty extends Model
{
    use HasUuids;

    protected $table = 'user_counterparties';

    protected $fillable = [
        'user_id',
        'counterparty',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
