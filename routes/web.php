<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [GameController::class, 'home'])->name('store');
Route::get('/games/{game}', [GameController::class, 'show'])->name('games.show');

// Auth routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes - butuh login
Route::middleware('auth')->group(function () {
    // Reviews
    Route::post('/games/{game}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    
    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/games/{game}/wishlist', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{game}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Admin routes - hanya untuk admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/games', [GameController::class, 'index'])->name('games.index');
    Route::get('/admin/games/create', [GameController::class, 'create'])->name('games.create');
    Route::post('/admin/games', [GameController::class, 'store'])->name('games.store');
    Route::get('/admin/games/{game}/edit', [GameController::class, 'edit'])->name('games.edit');
    Route::put('/admin/games/{game}', [GameController::class, 'update'])->name('games.update');
    Route::delete('/admin/games/{game}', [GameController::class, 'destroy'])->name('games.destroy');
});