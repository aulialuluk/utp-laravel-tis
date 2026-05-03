<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;

// TEST API
Route::get('/ping', function () {
    return response()->json(['message' => 'pong']);
});

// PRODUCT API
Route::get('/products',           [ProductController::class, 'index']);
Route::post('/products',          [ProductController::class, 'store']);
Route::get('/products/{id}',      [ProductController::class, 'show']);
Route::put('/products/{id}',      [ProductController::class, 'update']);
Route::patch('/products/{id}',    [ProductController::class, 'partialUpdate']);
Route::delete('/products/{id}',   [ProductController::class, 'destroy']);