<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\User;
use App\Models\CompaniesModel as Company;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class ProfileModel extends Model
{
    use HasFactory;
    use HasUuids;
    use LogsActivity;
    protected $table = 'profiles';


    protected $fillable = [
        'user_id',
        'workstation',
        'department',
        'mobile',
        'signature_path',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logAll()
        ->logOnlyDirty();

    }

    /**
     * Obtener el usuario del perfil
     * Relacion uno a uno (inversa)
     * @return user usuario del perfil
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
