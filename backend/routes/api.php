<?php

use App\Http\Controllers\Api\AssetController;
use App\Http\Controllers\Api\AssetLoanController;
use App\Http\Controllers\Api\AtkController;
use App\Http\Controllers\Api\AtkRequestController;
use App\Http\Controllers\Api\AtkTransactionController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\TransactionHistoryController;
use App\Http\Controllers\Api\UserController;
use App\Http\Middleware\EnsureIdempotency;
use Illuminate\Support\Facades\Route;

// Route Public (Tanpa Login)
Route::prefix('v1')->group(function () {
    Route::get('/health', HealthController::class);
    Route::get('/assets/{id}/photo', [AssetController::class, 'photo'])
        ->name('assets.photo')
        ->middleware('signed');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

// Route Aplikasi (Wajib Login dengan Sanctum Bearer Token)
Route::prefix('v1')->middleware(['auth:sanctum', 'throttle:60,1', EnsureIdempotency::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/transaction-history', [TransactionHistoryController::class, 'index']);

    // Mengambil data user yang sedang login secara dinamis
    Route::get('/user', [AuthController::class, 'me']);

    Route::apiResource('assets', AssetController::class);
    Route::get('categories', [CategoryController::class, 'index']);
    Route::apiResource('atks', AtkController::class);
    Route::post('/atks/{id}/add-stock', [AtkController::class, 'addStock']);

    Route::get('/loans', [AssetLoanController::class, 'index']);
    Route::post('/loans', [AssetLoanController::class, 'store']);
    Route::patch('/loans/{id}/status', [AssetLoanController::class, 'updateStatus']);
    Route::post('/loans/{id}/return-request', [AssetLoanController::class, 'requestReturn']);
    Route::post('/loans/{id}/return', [AssetLoanController::class, 'returnAsset']);

    Route::get('atk-transactions', [AtkTransactionController::class, 'index']);
    Route::post('atk-transactions', [AtkTransactionController::class, 'store']);

    Route::get('/atk-requests', [AtkRequestController::class, 'index']);
    Route::post('/atk-requests', [AtkRequestController::class, 'store']);
    Route::patch('/atk-requests/{id}/status', [AtkRequestController::class, 'updateStatus']);
});
