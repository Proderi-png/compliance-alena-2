<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ServiceRequestModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ReadDocumentsModel extends Model
{
    use HasFactory;
    use HasUuids;
    protected $table = 'service_read_documents';
    protected $guarded = [];


    public function serviceRequest()
    {
        return $this->belongsTo(ServiceRequestModel::class);
    }
}
