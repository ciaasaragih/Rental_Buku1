<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

// ROUTE LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ROUTE YANG HARUS LOGIN DULU
Route::middleware('auth')->group(function () {
    Route::resource('books', BookController::class);
    Route::resource('rentals', RentalController::class);
});
