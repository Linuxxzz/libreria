<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    // Rutas para el controlador de libros
    Route::resource('libros', LibroController::class);
});


// Ruta para obtener la informacion de un solo libro
Route::get('/libros/{id}/edit', [
    LibroController::class, 'edit'
])->name('libros.edit');

// Ruta para actualizar la informacion del libro
Route::put('/libros/{id}', [
    LibroController::class, 'update'
])->name('libros.update');

// Ruta para mostrar el formulario de registro
Route::get('/registro', [
    AuthController::class, 'registerForm'
])->name('registro');

// Ruta para manejar el registro del usuario
Route::post('/registro', [
    AuthController::class, 'register'
])->name('registro.store');

// Ruta para mostrar el formulario de login
Route::get('/acesso', [
    AuthController::class, 'loginForm'
])->name('acesso');

// Ruta para manejar el login del usuario
Route::post('/acesso', [
    AuthController::class, 'login'
])->name('acesso.store');

// Ruta para cerrar sesión
Route::post('/cerrar', [
    AuthController::class, 'logout'
])->name('cerrar');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin-dashboard', function () {
        return view('admin.dashboard');
    })->name('admin-dashboard');
}); 