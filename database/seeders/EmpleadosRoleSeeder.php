<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Str;

class EmpleadosRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Verificar si el rol ya existe
        $roleEmpleados = Role::where('name', 'Empleados')->first();

        if (!$roleEmpleados) {
            // Crear el rol Empleados
            $roleEmpleados = Role::create([
                'uuid'          => Str::uuid(),
                'name'          => 'Empleados',
                'title'         => 'Empleados',
                'description'   => 'Empleados con acceso a gestión de actas'
            ]);

            $this->command->info('✓ Rol "Empleados" creado exitosamente');
        } else {
            $this->command->info('→ El rol "Empleados" ya existe');
        }

        // Crear permisos para gestión de actas
        $permissions = [
            [
                'name'          => 'empleados.actas.index',
                'title'         => 'Ver actas',
                'description'   => 'Permiso para ver las actas de reunión',
            ],
            [
                'name'          => 'empleados.actas.create',
                'title'         => 'Crear actas',
                'description'   => 'Permiso para crear actas de reunión',
            ],
            [
                'name'          => 'empleados.actas.edit',
                'title'         => 'Editar actas',
                'description'   => 'Permiso para editar sus propias actas de reunión',
            ],
            [
                'name'          => 'empleados.actas.delete',
                'title'         => 'Eliminar actas',
                'description'   => 'Permiso para eliminar sus propias actas de reunión',
            ],
        ];

        foreach ($permissions as $permissionData) {
            // Verificar si el permiso ya existe
            $permission = Permission::where('name', $permissionData['name'])->first();

            if (!$permission) {
                $permission = Permission::create([
                    'uuid'          => Str::uuid(),
                    'name'          => $permissionData['name'],
                    'title'         => $permissionData['title'],
                    'description'   => $permissionData['description'],
                    'category'      => 'Empleados',
                    'subcategory'   => 'Actas'
                ]);

                // Asignar el permiso al rol
                $permission->assignRole($roleEmpleados);

                $this->command->info('✓ Permiso "' . $permissionData['title'] . '" creado y asignado');
            } else {
                // Si el permiso existe pero no está asignado al rol, asignarlo
                if (!$roleEmpleados->hasPermissionTo($permission->name)) {
                    $permission->assignRole($roleEmpleados);
                    $this->command->info('✓ Permiso "' . $permissionData['title'] . '" asignado al rol Empleados');
                } else {
                    $this->command->info('→ Permiso "' . $permissionData['title'] . '" ya existe y está asignado');
                }
            }
        }

        $this->command->info('');
        $this->command->info('=================================');
        $this->command->info('✓ Seeder completado exitosamente');
        $this->command->info('=================================');
        $this->command->info('');
        $this->command->info('Resumen:');
        $this->command->info('- Rol: Empleados');
        $this->command->info('- Permisos: 4 (Ver, Crear, Editar, Eliminar actas)');
    }
}
