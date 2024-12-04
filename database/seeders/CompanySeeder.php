<?php

namespace Database\Seeders;

use App\Models\CompaniesModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run($id = null): void
    {
        if ($id == null) {
            $id = Str::uuid();
        }
        CompaniesModel::create([
            'id'        => $id,
            'type'      => 'nit',
            'name'      => 'PRODERI SAS',
            'nit'       => '900508403',
            'email'     => 'info@proderi.com',
            'phone'     => '3006049029',
            'address'   => 'Cra 38 #63b-85 local 4',
            'city'      => 'Barranquilla',
            'country'   => 'Atlantico'
        ]);
    }
}
