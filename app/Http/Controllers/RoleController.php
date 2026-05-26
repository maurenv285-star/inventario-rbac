<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class RoleController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [

            new Middleware(
                'permission:gestionar roles',
                only: ['index', 'create', 'store', 'edit', 'update', 'destroy']
            ),

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | LISTAR ROLES
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $roles = Role::with('permissions')
            ->where('guard_name', 'web')
            ->get();

        return view('roles.index', compact('roles'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM CREAR
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $permissions = Permission::where('guard_name', 'web')->get();

        return view('roles.create', compact('permissions'));
    }

    /*
    |--------------------------------------------------------------------------
    | GUARDAR ROL
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name',
        ]);

        $role = Role::create([
            'name' => $request->name,
            'guard_name' => 'web',
        ]);

        $role->syncPermissions($request->permissions ?? []);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()->route('roles.index')
            ->with('success', 'Rol creado correctamente');
    }

    /*
    |--------------------------------------------------------------------------
    | EDITAR
    |--------------------------------------------------------------------------
    */
    public function edit(string $id)
    {
        $role = Role::findOrFail($id);

        $permissions = Permission::where('guard_name', 'web')->get();

        return view('roles.edit', compact('role', 'permissions'));
    }

    /*
    |--------------------------------------------------------------------------
    | ACTUALIZAR
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, string $id)
    {
        $role = Role::findOrFail($id);

        if ($role->name === 'admin') {
            abort(403, 'No se puede modificar el rol admin');
        }

        $request->validate([
            'name' => 'required|string',
        ]);

        $role->update([
            'name' => $request->name,
        ]);

        $role->syncPermissions($request->permissions ?? []);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()->route('roles.index')
            ->with('success', 'Rol actualizado correctamente');
    }

    /*
    |--------------------------------------------------------------------------
    | ELIMINAR
    |--------------------------------------------------------------------------
    */
    public function destroy(string $id)
    {
        $role = Role::findOrFail($id);

        if ($role->name === 'admin') {
            abort(403, 'No se puede eliminar el rol admin');
        }

        $role->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()->route('roles.index')
            ->with('success', 'Rol eliminado correctamente');
    }
}