<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;

Route::get('/products', [ProductController::class, 'index']);       // Listar por tipo: ?type=pizza
Route::post('/products', [ProductController::class, 'store']);      // Crear producto

Route::get('/products/{id}', [ProductController::class, 'show']);    // Detalle: /products/1?type=pizza
Route::put('/products/{id}', [ProductController::class, 'update']);  // Actualizar
Route::delete('/products/{id}', [ProductController::class, 'destroy']); // Eliminar
