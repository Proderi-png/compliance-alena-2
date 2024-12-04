<?php

namespace Database\Seeders;

use App\Models\ProfileModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run($id = null): void
    {
        if($id == null)
        {
            $id = Str::uuid();
        }
        ProfileModel::create([
            'workstation'   => 'Ingeniero de sistemas',
            'department'    => 'Sistemas',
            'mobile'        => '3006049029',
            'user_id'       => $id,
            // 'company_id' => 1
        ]);
    }
}
