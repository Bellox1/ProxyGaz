<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\Auth\SocialiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Socialite Role Selection
Route::get('/auth/google/role', [SocialiteController::class, 'selectRole'])->name('auth.google.role');
Route::post('/auth/google/role', [SocialiteController::class, 'completeRegistration'])->name('auth.google.complete');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::patch('/stocks/{stock}/update', [DashboardController::class, 'updateStock'])->name('stocks.update');
    Route::get('/stocks/create', [DashboardController::class, 'createStock'])->name('stocks.create');
    Route::post('/stocks', [DashboardController::class, 'storeStock'])->name('stocks.store');

    Route::resource('shops', ShopController::class);
    
    // Reservations
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::post('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');
    Route::post('/reservations/{reservation}/confirm', [ReservationController::class, 'confirm'])->name('reservations.confirm');

    // Subscriptions
    Route::post('/subscribe', [SubscriptionController::class, 'subscribe'])->name('subscribe');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
