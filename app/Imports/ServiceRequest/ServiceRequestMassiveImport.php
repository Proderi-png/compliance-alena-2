<?php

namespace App\Imports\ServiceRequest;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class ServiceRequestMassiveImport implements ToCollection
{
    /**
    * @param Collection $collection
    */
    public function collection(Collection $collection)
    {
        //
    }
}
