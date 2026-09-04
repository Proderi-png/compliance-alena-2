<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

use App\Models\ProfileModel as Profile;
use App\Models\CompaniesModel as Company;
use App\Models\ServiceRequestModel as ServiceRequest;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

use App\Notifications\ResetPasswordNotification;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;
    use HasUuids;
    use HasRoles;

    use LogsActivity;

    const ACTIVE            = 1;
    const INACTIVE          = 0;
    const MANAGEMENT        = 5;
    const ADMINISTRATIVE    = 4;
    const CONTADOR          = 3;
    const OPERATOR          = 2;
    const CLIENT            = 1;


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'lastname',
        'email',
        'password',
        'operador',
        'company_id',
        'status',
        'can_view_all_actas',
        'created_at',
        'updated_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    // protected $appends = [
    //     'profile_photo_url',
    // ];


    protected static $logAttributes = ['*']; // Registrar todos los atributos por defecto
    protected static $ignoreChangedAttributes = ['password'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'can_view_all_actas' => 'boolean',
        ];
    }

    public function getFullNameAttribute()
    {
        return $this->name . ' ' . $this->lastname;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logAll()
        ->logOnlyDirty();

    }

    public function company()
    {
        return $this->belongsTo(Company::class,'company_id');
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class, 'user_id');
    }

    public function serviceRequestsAsOperador()
    {
        return $this->hasMany(ServiceRequest::class, 'user_operador_id');
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    public function companies()
    {
        return $this->belongsToMany(Company::class,'companies_model_user', 'user_id', 'company_id');
    }

    public function counterparties()
    {
        return $this->hasMany(\App\Models\UserCounterparty::class, 'user_id');
    }

    public function getCounterpartiesValues()
    {
        return $this->counterparties()->pluck('counterparty')->toArray();
    }
}
