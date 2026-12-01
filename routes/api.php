<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\RolController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::apiResource('usuarios', UsuarioController::class);
});

Route::prefix('v1/roles/buscar/')->group(function () {
Route::get('/id/{id_rol}', [RolController::class, 'findById']);
Route::get('/nombre/{name}', [RolController::class, 'findByName']);
Route::get('/descripcion/{description}', [RolController::class, 'findByDescription']);
});



Route::get('v1/clientes/buscar/documento/{numeroDocumento}', [ClienteController::class, 'findByDocumento']);
Route::get('v1/clientes/buscar/correo/{correo}', [ClienteController::class, 'findByEmail']);
Route::get('v1/clientes/buscar/nombre/{nombre}', [ClienteController::class, 'findByName']);


Route::apiResource('v1/clientes', ClienteController::class);
Route::apiResource('v1/roles', RolController::class);