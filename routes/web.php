<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProductInController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\TrainerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('product-in.create')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/product-in', [ProductInController::class, 'create'])->name('product-in.create');
    Route::post('/product-in', [ProductInController::class, 'store'])->name('product-in.store');

    Route::get('/trainers', [TrainerController::class, 'create'])->name('trainers.create');
    Route::post('/trainers', [TrainerController::class, 'store'])->name('trainers.store');

    Route::get('/stock-out', [StockOutController::class, 'index'])->name('stock-out.index');
    Route::get('/stock-out/create', [StockOutController::class, 'create'])->name('stock-out.create');
    Route::post('/stock-out', [StockOutController::class, 'store'])->name('stock-out.store');
    Route::get('/stock-out/{stockOut}/edit', [StockOutController::class, 'edit'])->name('stock-out.edit');
    Route::put('/stock-out/{stockOut}', [StockOutController::class, 'update'])->name('stock-out.update');
    Route::delete('/stock-out/{stockOut}', [StockOutController::class, 'destroy'])->name('stock-out.destroy');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});
