<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ServiceRequestModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class PolygraphRequestModel extends Model
{
    use HasFactory;
    use HasUuids;
    protected $table = 'polygraph_requests';
    protected $guarded = [];

    // Relación uno a uno (invertida)
    public function serviceRequest()
    {
        return $this->belongsTo(ServiceRequestModel::class);
    }
}
