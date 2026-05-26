<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\MovementController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return redirect('/products');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | PRODUCTOS
    |--------------------------------------------------------------------------
    */
    Route::resource('products', ProductController::class);

    /*
    |--------------------------------------------------------------------------
    | ROLES (SOLO ADMIN / GESTIONAR ROLES)
    |--------------------------------------------------------------------------
    */
    Route::resource('roles', RoleController::class)
        ->middleware('permission:gestionar roles');

    /*
    |--------------------------------------------------------------------------
    | MOVIMIENTOS
    |--------------------------------------------------------------------------
    */

    // ver movimientos + formulario
    Route::get('/movements', [MovementController::class, 'index'])
        ->name('movements.index')
        ->middleware('permission:registrar movimiento');

    // registrar movimiento
    Route::post('/movements', [MovementController::class, 'store'])
        ->name('movements.store')
        ->middleware('permission:registrar movimiento');

    // aprobar movimiento (SUPERVISOR / ADMIN)
    Route::post('/movements/{movement}/approve', [MovementController::class, 'approve'])
        ->name('movements.approve')
        ->middleware('permission:aprobar movimiento');

    // confirmar entrega (ADMIN / REPARTIDOR API si lo usas después)
    Route::post('/movements/{movement}/confirm', [MovementController::class, 'confirm'])
        ->name('movements.confirm')
        ->middleware('permission:confirmar entrega');

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__.'/auth.php';