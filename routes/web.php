<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KopiController;

Route::get('/', [KopiController::class, 'index']);
Route::get('/kopi', [KopiController::class, 'index']);
Route::post('/kopi/place-order', [KopiController::class, 'placeOrder']);
Route::get('/kopi/invoice/{id}', [KopiController::class, 'invoice']);
