<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CamisetaController;
use App\Http\Controllers\TallaController;
use Illuminate\Support\Facades\Route;

Route::apiResource('clientes', ClienteController::class);
Route::apiResource('camisetas', CamisetaController::class);
Route::apiResource('tallas', TallaController::class);

// Ruta para la relación muchos a muchos
Route::post('camisetas/{camiseta}/tallas', [CamisetaController::class, 'asignarTallas']);
