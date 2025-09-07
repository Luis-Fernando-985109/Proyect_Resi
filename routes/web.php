<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;

// Página de bienvenida
Route::get('/', function () {
    return view('welcome');
});

// Rutas de login y registro
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Rutas que requieren autenticación
Route::middleware('auth')->group(function () {

    // Dashboard con AdminLTE
    Route::get('/dashboard', function () {
        return view('dashboard'); // crea resources/views/dashboard.blade.php
    })->name('dashboard');

});
