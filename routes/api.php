<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductApiController;

/*
|--------------------------------------------------------------------------
| PRODUCTOS API
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/products', [ProductApiController::class, 'index']);

/*
|--------------------------------------------------------------------------
| CONFIRMAR ENTREGA (REPARTIDOR)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->post('/deliveries/{id}/confirm', function ($id) {

    return response()->json([
        'message' => "Entrega {$id} confirmada"
    ]);

});