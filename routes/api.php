<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::apiResource('usuarios', UsuarioController::class);
});

Route::get('clientes/buscar/documento/{numeroDocumento}', [ClienteController::class, 'findByDocumento']);
Route::get('clientes/buscar/correo/{correo}', [ClienteController::class, 'findByEmail']);
Route::get('clientes/buscar/nombre/{nombre}', [ClienteController::class, 'findByName']);

Route::apiResource('clientes', ClienteController::class);