<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\ShopController;

Route::get('/', [ShopController::class, 'index'])->name('shop.index');
Route::get('/digital', [ShopController::class, 'digital'])->name('shop.digital');
Route::get('/physical', [ShopController::class, 'physical'])->name('shop.physical');
Route::post('/api/chat', [\App\Http\Controllers\ChatController::class, 'respond'])->name('api.chat');

Route::post('/api/midtrans/notification', [\App\Http\Controllers\TransactionController::class, 'webhook']);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('transactions.index');
    })->name('dashboard');
    Route::post('/checkout', [\App\Http\Controllers\TransactionController::class, 'checkout'])->name('checkout');
    Route::get('/transactions', [\App\Http\Controllers\TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [\App\Http\Controllers\TransactionController::class, 'show'])->name('transactions.show');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Digital Products
    Route::get('/digital-products/print', [\App\Http\Controllers\Admin\DigitalProductController::class, 'print'])->name('digital-products.print');
    Route::resource('digital-products', \App\Http\Controllers\Admin\DigitalProductController::class);
    
    // Physical Products
    Route::resource('physical-products', \App\Http\Controllers\Admin\PhysicalProductController::class);
    Route::patch('physical-products/{physical_product}/adjust-stock', [\App\Http\Controllers\Admin\PhysicalProductController::class, 'adjustStock'])->name('physical-products.adjust-stock');
    
    // Transactions
    Route::resource('transactions', \App\Http\Controllers\Admin\TransactionController::class);

    // POS & Debts
    Route::get('/pos', [\App\Http\Controllers\Admin\POSController::class, 'index'])->name('pos.index');
    Route::post('/pos', [\App\Http\Controllers\Admin\POSController::class, 'store'])->name('pos.store');
    
    Route::get('/debts', [\App\Http\Controllers\Admin\DebtController::class, 'index'])->name('debts.index');
    Route::patch('/debts/{debt}', [\App\Http\Controllers\Admin\DebtController::class, 'update'])->name('debts.update');
});
require __DIR__.'/auth.php';

