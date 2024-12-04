<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ServiceRequestModel;

class ServiceRequestsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run($user = null, $company = null): void
    {
        ServiceRequestModel::factory()->count(10)->create();
    }
}
