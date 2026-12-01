<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });
});

Route::middleware('auth:api')->group(function () {
    Route::apiResource('clientes', ClienteController::class);
    Route::get('clientes/buscar/correo/{correo}', [ClienteController::class, 'findByEmail']);
    Route::get('clientes/buscar/documento/{numeroDocumento}', [ClienteController::class, 'findByDocumento']);
    Route::get('clientes/buscar/nombre/{nombre}', [ClienteController::class, 'findByName']);

    Route::apiResource('v1/usuarios', UsuarioController::class);
});