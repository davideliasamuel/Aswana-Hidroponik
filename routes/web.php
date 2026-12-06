<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\InventoryLogController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('inventory', InventoryController::class)->except(['show']);
    Route::get('/inventory-logs', [InventoryLogController::class, 'index'])->name('inventory.logs');
    Route::post('/inventory-logs', [InventoryLogController::class, 'store'])->name('inventory.logs.store');

    Route::middleware('role:owner')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });
});