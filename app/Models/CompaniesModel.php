<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use App\Models\User;


class CompaniesModel extends Model
{
    use HasFactory;
    use HasUuids;
    use LogsActivity;
    protected $table = 'companies';

    const ACTIVE = 1;
    const INACTIVE = 0;

    protected $casts = [
        'formats'       => 'array',
        'services'      => 'array',
        'type_of_test'  => 'array'
    ];

    protected $fillable = [
        'type',
        'nit',
        'name',
        'email',
        'phone',
        'country',
        'city',
        'address',
        'payment_days',
        'billing_time',
        'services',
        'type_of_test',
        'formats',
        'status',
        'created_at',
        'updated_at'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logAll()
        ->logOnlyDirty();

    }

    public function users()
    {
        return $this->hasMany(User::class, 'company_id');
    }

    public function users_asing()
    {
        return $this->belongsToMany(User::class, 'companies_model_user', 'company_id', 'user_id');
    }
}
