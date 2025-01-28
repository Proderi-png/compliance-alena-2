<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run($user = null, $company = null): void
    {
        if($user == null)
        {
            $user = Str::uuid();
        }
        if($company == null)
        {
            $company = Str::uuid();
        }


        User::create([
            'id'            => $user,
            'company_id'    => $company,
            'name'          => 'Steven',
            'lastname'      => 'Carrascal',
            'email'         => 'it@proderi.com',
            'password'      => bcrypt('Admin.2025**'),
            'operador'      => User::OPERATOR,
            'status'        => User::ACTIVE
        ])->assignRole('Root');
    }
}
