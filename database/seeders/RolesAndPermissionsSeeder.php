<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]
            ->forgetCachedPermissions();

        /*
        |--------------------------------------------------------------------------
        | PERMISOS WEB
        |--------------------------------------------------------------------------
        */

        $webPermissions = [

            'ver productos',
            'crear productos',
            'editar productos',
            'eliminar productos',
            'aprobar movimiento',
            'gestionar roles',

        ];

        foreach ($webPermissions as $permission) {

            Permission::create([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | PERMISOS API
        |--------------------------------------------------------------------------
        */

        $apiPermissions = [

            'ver productos',
            'confirmar entrega',

        ];

        foreach ($apiPermissions as $permission) {

            Permission::create([
                'name' => $permission,
                'guard_name' => 'api',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | ROLES WEB
        |--------------------------------------------------------------------------
        */

        $admin = Role::create([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $supervisor = Role::create([
            'name' => 'supervisor',
            'guard_name' => 'web',
        ]);

        $almacenista = Role::create([
            'name' => 'almacenista',
            'guard_name' => 'web',
        ]);

        /*
        |--------------------------------------------------------------------------
        | ROL API
        |--------------------------------------------------------------------------
        */

        $repartidor = Role::create([
            'name' => 'repartidor',
            'guard_name' => 'api',
        ]);

        /*
        |--------------------------------------------------------------------------
        | ASIGNAR PERMISOS
        |--------------------------------------------------------------------------
        */

        $admin->givePermissionTo([
            'ver productos',
            'crear productos',
            'editar productos',
            'eliminar productos',
            'aprobar movimiento',
            'gestionar roles',
        ]);

        $supervisor->givePermissionTo([
            'ver productos',
            'aprobar movimiento',
        ]);

        $almacenista->givePermissionTo([
            'ver productos',
            'crear productos',
        ]);

        $repartidor->givePermissionTo([
            'ver productos',
            'confirmar entrega',
        ]);
    }
}