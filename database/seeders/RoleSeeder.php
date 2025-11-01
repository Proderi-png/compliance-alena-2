<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// use Spatie\Permission\Models\Role;
// use Spatie\Permission\Models\Permission;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Str;
class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $roleRoot   = Role::create([
            'uuid'          => Str::uuid(),
            'name'          => 'Root',
            'title'         => 'Super Administrador',
            'description'   => 'Super Administrador del sistema',
        ]);

        $roleGerencia   = Role::create([
            'uuid'          => Str::uuid(),
            'name'          => 'Management',
            'title'         => 'Gerencia',
            'description'   => 'Gerencia del sistema',
        ]);

        $roleAdmin  = Role::create([
            'uuid'          => Str::uuid(),
            'name'          => 'Admin',
            'title'         => 'Administrador',
            'description'   => 'Administrador del sistema'
        ]);
        $roleOperador   = Role::create([
            'uuid'          => Str::uuid(),
            'name'          => 'Operador',
            'title'         => 'Operador',
            'description'   => 'Operador del sistema'
        ]);
        $roleCliente    = Role::create([
            'uuid'          => Str::uuid(),
            'name'          => 'Cliente',
            'title'         => 'Cliente',
            'description'   => 'Cliente del sistema'
        ]);
        $roleStandard   = Role::create([
            'uuid'          => Str::uuid(),
            'name'          => 'Standard',
            'title'         => 'Estandar',
            'description'   => 'Estandar del sistema'
        ]);

        $roleContador   = Role::create([
            'uuid'          => Str::uuid(),
            'name'          => 'Contador',
            'title'         => 'Contador',
            'description'   => 'Contador del sistema'
        ]);

        $rolecumplimiento   = Role::create([
            'uuid'          => Str::uuid(),
            'name'          => 'Oficial de Cumplimiento',
            'title'         => 'Oficial de Cumplimiento',
            'description'   => 'Oficial de Cumplimiento '
        ]);

        $roleAdministrativo = Role::create([
            'uuid'          => Str::uuid(),
            'name'          => 'Administrativo',
            'title'         => 'Administrativo',
            'description'   => 'Administrativo del sistema'
        ]);

        $roleEmpleados = Role::create([
            'uuid'          => Str::uuid(),
            'name'          => 'Empleados',
            'title'         => 'Empleados',
            'description'   => 'Empleados con acceso a gestión de actas'
        ]);


        //contador
        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'contador',
            'title'         => 'contador',
            'description'   => 'contador de usuarios del sistema',
            'category'      => 'Root',
            'subcategory'   => 'Sistema'
        ])->assignRole($roleContador);

        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'Oficial de Cumplimiento',
            'title'         => 'Oficial de Cumplimiento',
            'description'   => 'Oficial de Cumplimiento',
            'category'      => 'Root',
            'subcategory'   => 'Sistema'
        ])->assignRole($rolecumplimiento);

        //administrativo
        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'administrativo',
            'title'         => 'Administrativo',
            'description'   => 'Administrativo de usuarios del sistema',
            'category'      => 'Root',
            'subcategory'   => 'Sistema'
        ])->assignRole($roleAdministrativo);

        //gerencia
        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'management',
            'title'         => 'Gerencia',
            'description'   => 'gerencia del sistema',
            'category'      => 'Root',
            'subcategory'   => 'Sistema'
        ])->assignRole($roleGerencia);

        //administrador de cuenta cliente
        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'admin',
            'title'         => 'Administrador',
            'description'   => 'Administrador de cuenta',
            'category'      => 'Root',
            'subcategory'   => 'Sistema'
        ])->assignRole($roleAdmin);


        //root
        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'root',
            'title'         => 'Super administrador',
            'description'   => 'Super dministración de usuarios del sistema',
            'category'      => 'Root',
            'subcategory'   => 'Sistema'
        ])->assignRole($roleRoot);

        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'root.user.index',
            'title'         => 'ver usuarios',
            'description'   => 'permiso para ver usuarios del sistema',
            'category'      => 'Root',
            'subcategory'   => 'usuario'
        ])->assignRole([$roleRoot,  $roleGerencia]); //list user

        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'root.user.create',
            'title'         => 'crear usuarios',
            'description'   => 'permiso para crear usuarios del sistema',
            'category'      => 'Root',
            'subcategory'   => 'usuario'
        ])->assignRole([$roleRoot,  $roleGerencia]); //create user

        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'root.user.edit',
            'title'         => 'editar usuarios',
            'description'   => 'permiso para editar usuarios del sistema',
            'category'      => 'Root',
            'subcategory'   => 'usuario'
        ])->assignRole([$roleRoot,  $roleGerencia]); //edit user



        //administrador
        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'users.index',
            'title'         => 'Administración de usuarios',
            'description'   => 'Administración de usuarios del sistema',
            'category'      => 'Administrador',
            'subcategory'   => 'Usuarios'
        ])->assignRole($roleAdmin); //list user

        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'users.create',
            'title'         => 'Creación de usuarios',
            'description'   => 'Permiso de creación de usuarios del sistema',
            'category'      => 'Administrador',
            'subcategory'   => 'Usuarios'
        ])->assignRole($roleAdmin); //create user

        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'users.edit',
            'title'         => 'edición de usuarios',
            'description'   => 'Permiso de edición de usuarios del sistema',
            'category'      => 'Administrador',
            'subcategory'   => 'Usuarios'
        ])->assignRole($roleAdmin); //edit user

        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'users.destroy',
            'title'         => 'eliminación de usuarios',
            'description'   => 'Permiso eliminación de usuarios del sistema',
            'category'      => 'Administrador',
            'subcategory'   => 'Usuarios'
        ])->assignRole($roleAdmin); //delete user


        //Operador
        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'operador.service',
            'title'         => 'Gestionar solicitudes',
            'description'   => 'Permisos para gestionar solicitudes de servicios',
            'category'      => 'Modulo',
            'subcategory'   => 'Operador'
        ])->syncRoles([$roleRoot,$roleOperador]); //gestionar solicitudes

        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'operador.provider.index',
            'title'         => 'ver proveedores',
            'description'   => 'Permisos para ver proveedores',
            'category'      => 'Modulo',
            'subcategory'   => 'Operador'
        ])->syncRoles([$roleRoot,$roleOperador,$roleGerencia]); //list provider

        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'operador.provider.create',
            'title'         => 'crear proveedores',
            'description'   => 'Permisos para crear proveedores',
            'category'      => 'Modulo',
            'subcategory'   => 'Operador'
        ])->syncRoles([$roleRoot,$roleOperador, $roleGerencia]); //create provider

        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'operador.provider.edit',
            'title'         => 'editar proveedores',
            'description'   => 'Permisos para editar proveedores',
            'category'      => 'Modulo',
            'subcategory'   => 'Operador'
        ])->syncRoles([$roleRoot, $roleGerencia]); //edit provider

        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'operador.client.index',
            'title'         => 'ver clientes',
            'description'   => 'Permisos para ver clientes',
            'category'      => 'Modulo',
            'subcategory'   => 'Operador'
        ])->syncRoles([$roleRoot,$roleOperador,$roleGerencia]); //list client

        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'operador.client.create',
            'title'         => 'crear clientes',
            'description'   => 'Permisos para crear clientes',
            'category'      => 'Modulo',
            'subcategory'   => 'Operador'
        ])->syncRoles([$roleRoot,$roleOperador, $roleGerencia]); //create client

        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'operador.client.edit',
            'title'         => 'editar clientes',
            'description'   => 'Permisos para editar clientes',
            'category'      => 'Modulo',
            'subcategory'   => 'Operador'
        ])->syncRoles([$roleRoot,$roleGerencia]); //edit client


        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'service.requests',
            'title'         => 'Modulo de solicitudes',
            'description'   => 'Permisos de solicitud de servicios',
            'category'      => 'Modulo',
            'subcategory'   => 'Solicitudes'
        ])->assignRole([$roleCliente,$roleStandard, $roleAdmin]);

        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'service.report',
            'title'         => 'Modulo de Informes',
            'description'   => 'Permisos visualizar informes de servicios',
            'category'      => 'Modulo',
            'subcategory'   => 'Infomes'
        ])->assignRole([$roleCliente, $roleStandard,$roleAdmin,$roleOperador,$roleRoot,$roleGerencia,$rolecumplimiento]);

        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'service.statistics',
            'title'         => 'Modulo de Estadisticas',
            'description'   => 'Permisos visualizar estadisticas del servicios',
            'category'      => 'Modulo',
            'subcategory'   => 'Estadisticas'
        ])->assignRole([$roleCliente, $roleStandard,$roleAdmin,$roleOperador,$roleRoot,$roleGerencia,$rolecumplimiento]);

        // Permisos para el rol Empleados - Gestión de Actas
        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'empleados.actas.index',
            'title'         => 'Ver actas',
            'description'   => 'Permiso para ver las actas de reunión',
            'category'      => 'Empleados',
            'subcategory'   => 'Actas'
        ])->assignRole($roleEmpleados);

        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'empleados.actas.create',
            'title'         => 'Crear actas',
            'description'   => 'Permiso para crear actas de reunión',
            'category'      => 'Empleados',
            'subcategory'   => 'Actas'
        ])->assignRole($roleEmpleados);

        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'empleados.actas.edit',
            'title'         => 'Editar actas',
            'description'   => 'Permiso para editar sus propias actas de reunión',
            'category'      => 'Empleados',
            'subcategory'   => 'Actas'
        ])->assignRole($roleEmpleados);

        Permission::create([
            'uuid'          => Str::uuid(),
            'name'          => 'empleados.actas.delete',
            'title'         => 'Eliminar actas',
            'description'   => 'Permiso para eliminar sus propias actas de reunión',
            'category'      => 'Empleados',
            'subcategory'   => 'Actas'
        ])->assignRole($roleEmpleados);

    }
}
