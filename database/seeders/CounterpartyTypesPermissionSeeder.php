<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CounterpartyTypesPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roleRoot = Role::where('name', 'Root')->first();

        $permissions = [
            [
                'name' => 'root.counterparty_types.index',
                'title' => 'Ver tipos de contraparte',
                'description' => 'Permiso para ver el catálogo de tipos de contraparte',
            ],
            [
                'name' => 'root.counterparty_types.create',
                'title' => 'Crear tipos de contraparte',
                'description' => 'Permiso para crear tipos de contraparte',
            ],
            [
                'name' => 'root.counterparty_types.edit',
                'title' => 'Editar tipos de contraparte',
                'description' => 'Permiso para editar tipos de contraparte',
            ],
        ];

        foreach ($permissions as $permissionData) {
            $permission = Permission::where('name', $permissionData['name'])->first();

            if (!$permission) {
                $permission = Permission::create([
                    'uuid' => Str::uuid(),
                    'name' => $permissionData['name'],
                    'title' => $permissionData['title'],
                    'description' => $permissionData['description'],
                    'category' => 'Root',
                    'subcategory' => 'Tipos de Contraparte',
                ]);

                if ($roleRoot) {
                    $permission->assignRole($roleRoot);
                }

                $this->command->info('✓ Permiso "' . $permissionData['title'] . '" creado y asignado');
            } elseif ($roleRoot && !$roleRoot->hasPermissionTo($permission->name)) {
                $permission->assignRole($roleRoot);
                $this->command->info('✓ Permiso "' . $permissionData['title'] . '" asignado al rol Root');
            } else {
                $this->command->info('→ Permiso "' . $permissionData['title'] . '" ya existe y está asignado');
            }
        }
    }
}
