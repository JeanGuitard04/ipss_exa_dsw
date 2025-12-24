<?php

use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Api\ProductoApiController;
use App\Http\Controllers\Api\ClienteApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Ruta de autenticación para obtener datos del usuario autenticado
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Todas las rutas API requieren autenticación
Route::middleware('auth:sanctum')->group(function () {
    // Usuarios API
    Route::get('/usuarios', [UserApiController::class, 'index']);
    Route::get('/usuarios/{id}', [UserApiController::class, 'show']);
    Route::post('/usuarios', [UserApiController::class, 'store']);
    Route::put('/usuarios/{id}', [UserApiController::class, 'update']);
    Route::delete('/usuarios/{id}', [UserApiController::class, 'destroy']);
    
    // Productos API
    Route::get('/productos', [ProductoApiController::class, 'index']);
    Route::get('/productos/{id}', [ProductoApiController::class, 'show']);
    Route::post('/productos', [ProductoApiController::class, 'store']);
    Route::put('/productos/{id}', [ProductoApiController::class, 'update']);
    Route::delete('/productos/{id}', [ProductoApiController::class, 'destroy']);
    
    // Clientes API
    Route::get('/clientes', [ClienteApiController::class, 'index']);
    Route::get('/clientes/{id}', [ClienteApiController::class, 'show']);
    Route::post('/clientes', [ClienteApiController::class, 'store']);
    Route::put('/clientes/{id}', [ClienteApiController::class, 'update']);
    Route::delete('/clientes/{id}', [ClienteApiController::class, 'destroy']);
});
