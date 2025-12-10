<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WorkController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Página de bienvenida
Route::get('/', function () {
    return view('welcome');
});

// Rutas que requieren usuario autenticado y email verificado
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // CRUD Usuarios
    Route::resource('users', UserController::class);
    
    // CRUD Clientes
    Route::resource('clients', ClientController::class);

    // CRUD Productos
    Route::resource('products', ProductController::class);

    // CRUD Trabajos (works)
    Route::resource('works', WorkController::class)
        ->middleware(['auth', 'verified']);

    // CRUD Presupuestos (quotes)
    Route::resource('quotes', QuoteController::class)
        ->only(['index','create','store','edit','update','destroy','show']);

    // Rutas NUEVAS para las líneas (Apuntan a QuoteController)
    Route::post('/quotes/{quote}/lines', [QuoteController::class, 'addLine'])
        ->name('quotes.lines.store');

    // Actualizar y eliminar líneas de presupuesto
    Route::put('/lines/{item}', [QuoteController::class, 'updateLine'])
        ->name('quotes.lines.update');
    
    // Eliminar línea de presupuesto
    Route::delete('/lines/{item}', [QuoteController::class, 'deleteLine'])
        ->name('quotes.lines.destroy');

    // PDF del presupuesto
    Route::get('/quotes/{quote}/pdf', [QuoteController::class, 'pdf'])
        ->name('quotes.pdf');
});

// Perfil de usuario (Breeze) – solo requiere estar autenticado
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Autenticación (login, register, etc.)
require __DIR__.'/auth.php';