<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;

// Vista de login
Route::get('/', function () {
    return view('auth.login');
})->name('login');

// Procesar login
Route::post('/login', [UsuarioController::class, 'login'])->name('login.post');

// Rutas para cualquier usuario autenticado
Route::middleware('auth.usuario')->group(function () {
    Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
    Route::post('/logout', [UsuarioController::class, 'logout'])->name('logout');
});

// Rutas exclusivas para administrador
Route::middleware(['auth.usuario', 'admin.usuario'])->group(function () {
    Route::get('/usuarios/create', [UsuarioController::class, 'create'])->name('usuarios.create');
    Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
    Route::get('/usuarios/{usuario}/edit', [UsuarioController::class, 'edit'])->name('usuarios.edit');
    Route::put('/usuarios/{usuario}', [UsuarioController::class, 'update'])->name('usuarios.update');
    Route::delete('/usuarios/{usuario}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');
});

//Registrarse como nuevo usuario.
Route::get('/registro', [UsuarioController::class, 'registro'])->name('registro');
Route::post('/registro', [UsuarioController::class, 'guardarRegistro'])->name('registro.store');