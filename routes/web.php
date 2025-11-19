<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\CitaController;

Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginvalidar'])->name('login.validar');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    // Página principal
    Route::get('/home', [AuthController::class, 'home'])->name('home');

    
    Route::get('/usuarios', [AuthController::class, 'usuarios'])->name('usuarios.index');


    Route::post('/usuarios/estado/{id}', [AuthController::class, 'cambiarEstado'])->name('usuarios.estado');

    Route::get('/usuarios/{id}/edit', [UsuarioController::class, 'edit'])->name('usuarios.edit');
    Route::put('/usuarios/{id}', [UsuarioController::class, 'update'])->name('usuarios.update');
   
});

Route::get('/citas/{id}/edit', [CitaController::class, 'edit'])->name('citas.edit');
Route::put('/citas/{id}', [CitaController::class, 'update'])->name('citas.update');
Route::delete('/citas/{id}', [CitaController::class, 'destroy'])->name('citas.destroy');
Route::post('/citas', [CitaController::class, 'store'])->name('citas.store');
Route::get('/citas', [CitaController::class, 'index'])->name('citas.index');