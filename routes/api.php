<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;

Route::get('clientes/buscar/documento/{numeroDocumento}', [ClienteController::class, 'findByDocumento']);
Route::get('clientes/buscar/correo/{correo}', [ClienteController::class, 'findByEmail']);
Route::get('clientes/buscar/nombre/{nombre}', [ClienteController::class, 'findByName']);

Route::apiResource('clientes', ClienteController::class);   

