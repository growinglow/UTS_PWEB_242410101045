<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'login']);
Route::post('/login', [PageController::class, 'loginProses']);
Route::get('/dashboard', [PageController::class, 'dashboard']);
Route::get('/review', [PageController::class, 'review']);
Route::get('/profile', [PageController::class, 'profile']);
Route::get('/logout', [PageController::class, 'logout']);