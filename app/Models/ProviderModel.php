<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ServiceRequestModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class ProviderModel extends Model
{
    use HasFactory;
    use HasUuids;
    use LogsActivity;
    protected $table = 'provider';

    const ACTIVE = 1;
    const INACTIVE = 0;

    protected $fillable = [
        'type',
        'identification_number',
        'name',
        'email',
        'phone',
        'country',
        'city',
        'services',
        'type_of_test',
        'arl',
        'payment_days',
        'billing_time',
        'contract',
        'type_of_invoice',
        'status',
        'created_at',
        'updated_at'
    ];
    protected $casts = [
        'services'      => 'array',
        'type_of_test'  => 'array'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logAll()
        ->logOnlyDirty();

    }

    // Relación uno a muchos (invertida)
    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequestModel::class, 'provider_id');
    }
}
