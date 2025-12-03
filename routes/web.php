<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Allow authentication either via the default 'web' guard (users table)
// or via the 'usuarios' guard (usuarios table)
Route::middleware('auth:web,usuarios')->group(function () {
    Route::resource('productos', ProductoController::class);
});

// Simple empleado dashboard (read-only) for users with rol 'empleado'
Route::middleware('auth:web,usuarios')->get('empleado', function () {
    return view('empleado.home');
})->name('empleado.home');
