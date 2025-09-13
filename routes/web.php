<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotaController;
use App\Http\Controllers\AuthController;

/*
Route::get('/', function () {
    return view('welcome'); ruta defaut laravel
});
*/

Route::get('/register', [AuthController::class, 'showRegister'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');


Route::get('/', [NotaController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::post('/notas', [NotaController::class, 'store'])->name('notas.store');
});
