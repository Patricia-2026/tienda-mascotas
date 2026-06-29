<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\ArticuloController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Rutas para Categorías
Route::apiResource('categorias',CategoriaController::class);

// Rutas para Artículos
Route::apiResource('articulos',ArticuloController::class);
