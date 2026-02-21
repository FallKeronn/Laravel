<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MyPlaceController;

Route::get('/', [MyPlaceController::class, 'home']);

Route::get('/products', [MyPlaceController::class, 'index']);

Route::get('/products/{id}', [MyPlaceController::class, 'show']);

Route::get('/create', [MyPlaceController::class, 'create']);

Route::post('/store', [MyPlaceController::class, 'store']);
