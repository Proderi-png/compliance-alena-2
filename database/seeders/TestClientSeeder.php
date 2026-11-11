<?php

namespace Database\Seeders;

use App\Models\CompaniesModel;
use App\Models\ProfileModel;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestClientSeeder extends Seeder
{
    public function run(): void
    {
        // Crea un usuario con contraseña conocida: nunca en producción.
        if (app()->isProduction()) {
            $this->command?->error('TestClientSeeder no se ejecuta en producción.');

            return;
        }

        $password = 'Cliente.2026**';

        $company = CompaniesModel::firstOrCreate(
            ['name' => 'Cliente de Prueba'],
            [
                'type' => 'nit',
                'nit' => '900000001',
                'email' => 'cliente.prueba@example.com',
                'phone' => '3000000000',
                'address' => 'Dirección de prueba',
                'city' => 'Barranquilla',
                'country' => 'Atlantico',
            ]
        );
        $company->update([
            'services' => [
                'Debida Diligencia' => 0,
                'Debida Diligencia Intensificada' => 0,
            ],
        ]);

        $user = User::updateOrCreate(
            ['email' => 'cliente.prueba@example.com'],
            [
                'company_id' => $company->id,
                'name' => 'Cliente',
                'lastname' => 'de Prueba',
                'password' => Hash::make($password),
                'operador' => User::CLIENT,
                'status' => User::ACTIVE,
            ]
        );

        $user->syncRoles(['Standard']);

        ProfileModel::firstOrCreate(
            ['user_id' => $user->id],
            [
                'workstation' => 'Cliente',
                'department' => 'Pruebas',
                'mobile' => '3000000000',
            ]
        );

        $this->command->info('Cliente de prueba creado o actualizado.');
        $this->command->info('Correo: cliente.prueba@example.com');
        $this->command->info('Contraseña: ' . $password);
        $this->command->info('Rol: Standard');
    }
}
