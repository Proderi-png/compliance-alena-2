<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;


use Database\Seeders\MettingDocument\MettingDocumentStatusSeeder;
use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\CompanySeeder;
use Database\Seeders\ProfileSeeder;
use Database\Seeders\ServiceRequestsSeeder;
use Database\Seeders\ProviderSeeder;
use Illuminate\Support\Str;



class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //$companyId = Str::uuid();
       // $userId = Str::uuid();
        //$this->call(CompanySeeder::class, false, ['id' => $companyId]);
       // $this->call(RoleSeeder::class);
       // $this->call(UserSeeder::class,false,['user' => $userId, 'company' => $companyId]);
        //$this->call(ProfileSeeder::class,false,['id' => $userId]);
        //$this->call(ProfileSeeder::class,false,['id' => $userId]);
        $this->call(MettingDocumentStatusSeeder::class);
        // $this->call(ServiceRequestsSeeder::class,false,['user' => $userId, 'company' => $companyId]);
    }
}
