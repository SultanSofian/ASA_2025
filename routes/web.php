<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FoodMenuController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['role:merchant'])->group(function () {
    Route::get('/dashboard/merchant', function () {
        return 'Selamat datang Merchant!';
    });
 // Rute-rute lain yang hanya bisa diakses merchant
});

Route::middleware(['role:admin'])->group(function () {
    Route::get('/dashboard/admin', function () {
        return 'Selamat datang Admin!';
    });
 // Rute-rute lain yang hanya bisa diakses admin
});

Route::middleware(['role:customer'])->group(function () {
    Route::get('/dashboard/customer', function () {
        return 'Selamat datang Customer!';
    });
 // Rute-rute lain yang hanya bisa diakses merchant
});

Route::resource('foodmenu', FoodMenuController::class);

Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');

Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

Route::middleware('auth')->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
});

require __DIR__.'/auth.php';