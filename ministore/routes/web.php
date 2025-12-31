<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Routes d'authentification
require __DIR__.'/auth.php';

// Toutes les routes protégées par authentification
Route::middleware(['auth', 'verified'])->group(function () {
    // Tableau de bord
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Redirections pour la navigation
    Route::get('/products', function () {
        return redirect()->route('products.index');
    })->name('products');

    Route::get('/clients', function () {
        return redirect()->route('customers.index');
    })->name('clients');

    Route::get('/orders', function () {
        return redirect()->route('orders.index');
    })->name('orders');

    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Ressources
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('products', ProductController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('orders', OrderController::class)->except(['update']);
    Route::put('orders/{order}/status', [OrderController::class, 'update'])->name('orders.update.status');
});