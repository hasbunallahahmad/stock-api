<?php

use App\Http\Controllers\Web\Admin;
use App\Http\Controllers\Web\Auth\LoginController;
use Illuminate\Support\Facades\Route;

// Auth
Route::get('/login',          [LoginController::class, 'showLogin'])->name('login');
Route::post('/login',         [LoginController::class, 'login'])->name('login.post');
Route::post('/logout',        [LoginController::class, 'logout'])->name('logout');

// Admin Web Panel
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard',  [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/items',              [Admin\ItemController::class, 'index'])->name('items.index');
    Route::get('/items/create',       [Admin\ItemController::class, 'create'])->name('items.create');
    Route::post('/items',             [Admin\ItemController::class, 'store'])->name('items.store');
    Route::get('/items/{item}/edit',  [Admin\ItemController::class, 'edit'])->name('items.edit');
    Route::put('/items/{item}',       [Admin\ItemController::class, 'update'])->name('items.update');
    Route::delete('/items/{item}',    [Admin\ItemController::class, 'destroy'])->name('items.destroy');
    Route::post('/items/{item}/stock', [Admin\ItemController::class, 'addStock'])->name('items.stock');

    Route::get('/requests',                    [Admin\StockRequestController::class, 'index'])->name('requests.index');
    Route::post('/requests/{request}/approve', [Admin\StockRequestController::class, 'approve'])->name('requests.approve');
    Route::post('/requests/{request}/reject',  [Admin\StockRequestController::class, 'reject'])->name('requests.reject');
});

// Redirect root ke dashboard
Route::get('/', fn() => redirect()->route('admin.dashboard'));
