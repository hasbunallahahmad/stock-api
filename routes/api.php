<?php

use App\Http\Controllers\Api;
use Illuminate\Support\Facades\Route;

Route::post('/auth/login', [Api\Auth\AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/auth/logout', [Api\Auth\AuthController::class, 'logout']);
    Route::get('/auth/me',      [Api\Auth\AuthController::class, 'me']);

    // Master data
    Route::get('/items',         [Api\ItemController::class, 'index']);
    Route::get('/items/{item}',  [Api\ItemController::class, 'show']);
    Route::get('/categories',    [Api\CategoryController::class, 'index']);
    Route::get('/divisions',     [Api\DivisionController::class, 'index']);

    // Request barang
    Route::get('/requests',          [Api\StockRequestController::class, 'index']);
    Route::post('/requests',         [Api\StockRequestController::class, 'store']);
    Route::get('/requests/{stockRequest}', [Api\StockRequestController::class, 'show']);

    // Sync
    Route::get('/sync/pull', [Api\SyncController::class, 'pull']);

    // Admin only
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [Api\Admin\DashboardController::class, 'index']);

        // Items
        Route::get('/items',                       [Api\Admin\ItemController::class, 'index']);
        Route::post('/items',                      [Api\Admin\ItemController::class, 'store']);
        Route::get('/items/{item}',                [Api\Admin\ItemController::class, 'show']);
        Route::put('/items/{item}',                [Api\Admin\ItemController::class, 'update']);
        Route::delete('/items/{item}',             [Api\Admin\ItemController::class, 'destroy']);
        Route::post('/items/{item}/add-stock',     [Api\Admin\ItemController::class, 'addStock']);

        // Requests
        Route::get('/requests',                                [Api\Admin\StockRequestController::class, 'index']);
        Route::patch('/requests/{stockRequest}/approve',       [Api\Admin\StockRequestController::class, 'approve']);
        Route::patch('/requests/{stockRequest}/reject',        [Api\Admin\StockRequestController::class, 'reject']);
    });
});
