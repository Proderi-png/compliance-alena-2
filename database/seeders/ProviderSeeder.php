<?php

namespace Database\Seeders;

use App\Models\ProviderModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProviderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ProviderModel::factory()->count(50)->create();
    }
}
