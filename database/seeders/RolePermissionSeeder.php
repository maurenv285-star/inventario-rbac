<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Roles web
        $admin = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $supervisor = Role::create(['name' => 'supervisor', 'guard_name' => 'web']);
        $almacenista = Role::create(['name' => 'almacenista', 'guard_name' => 'web']);

        // Rol api
        $repartidor = Role::create(['name' => 'repartidor', 'guard_name' => 'api']);

        // Permisos web
        $permisosWeb = [
            'ver productos','crear productos','editar productos','eliminar productos',
            'registrar movimiento','aprobar movimiento','gestionar roles'
        ];
        foreach($permisosWeb as $p){
            Permission::create(['name'=>$p,'guard_name'=>'web']);
        }

        // Permisos api
        $permisosApi = ['ver productos','confirmar entrega'];
        foreach($permisosApi as $p){
            Permission::create(['name'=>$p,'guard_name'=>'api']);
        }

        // Asignaciones
        $admin->givePermissionTo($permisosWeb);
        $supervisor->givePermissionTo(['ver productos','editar productos','registrar movimiento','aprobar movimiento']);
        $almacenista->givePermissionTo(['ver productos','registrar movimiento']);
        $repartidor->givePermissionTo($permisosApi);
    }
}
