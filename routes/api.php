<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\RolController;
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
    Route::prefix('v1')->group(function () {
        Route::prefix('usuarios/buscar')->group(function () {
            Route::get('/correo/{correo}', [UsuarioController::class, 'findByEmail']);
            Route::get('/nombre/{nombre}', [UsuarioController::class, 'findByName']);
            Route::get('/rol/{rol_id}', [UsuarioController::class, 'findByRol']);
        });

        Route::prefix('roles/buscar')->group(function () {
            Route::get('/id/{id_rol}', [RolController::class, 'findById']);
            Route::get('/nombre/{name}', [RolController::class, 'findByName']);
            Route::get('/descripcion/{description}', [RolController::class, 'findByDescription']);
        });

        Route::prefix('clientes/buscar')->group(function () {
            Route::get('/documento/{numeroDocumento}', [ClienteController::class, 'findByDocumento']);
            Route::get('/correo/{correo}', [ClienteController::class, 'findByEmail']);
            Route::get('/nombre/{nombre}', [ClienteController::class, 'findByName']);
        });

        Route::apiResource('usuarios', UsuarioController::class);
        Route::apiResource('clientes', ClienteController::class);
        Route::apiResource('roles', RolController::class);
    });
});