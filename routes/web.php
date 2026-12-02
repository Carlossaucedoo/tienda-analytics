<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\CheckAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

// Catálogo
Route::get('/piedras', [ProductController::class, 'index'])->name('productos');
Route::get('/piedras/{product}', [ProductController::class, 'show'])->name('productos.show');

// Login y registro
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');

Route::middleware('throttle:10,1')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.store');
});

// Zona de usuario
Route::middleware(CheckAuth::class)->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/cuenta', [UserController::class, 'edit'])->name('cuenta');
    Route::put('/cuenta', [UserController::class, 'update'])->name('cuenta.update');
    Route::delete('/cuenta', [UserController::class, 'destroy'])->name('cuenta.destroy');

    Route::get('/carrito', [CartController::class, 'index'])->name('carrito');
    Route::post('/carrito/{product}', [CartController::class, 'store'])->name('carrito.store');
    Route::patch('/carrito/{cart}', [CartController::class, 'update'])->name('carrito.update');
    Route::delete('/carrito/{cart}', [CartController::class, 'destroy'])->name('carrito.destroy');

    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');
    Route::get('/pedidos', [OrderController::class, 'index'])->name('pedidos');
    Route::get('/pedidos/{order}', [OrderController::class, 'show'])->name('pedidos.show');
});
