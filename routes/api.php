<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\KycController;
use App\Http\Controllers\Api\KybController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Health check endpoint for Render
Route::get('/health', function() {
    return response()->json(['status' => 'ok', 'timestamp' => now()]);
});

// Auth Routes (Sanctum handles these via Fortify or manually, we'll assume manual for this snippet or add later)
// For MVP, adding placeholder auth routes if not using a package like Fortify/Breeze for API
Route::post('/auth/register', function() { return response()->json(['message' => 'Register endpoint']); });
Route::post('/auth/login', function() { return response()->json(['message' => 'Login endpoint']); });

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // KYC
    Route::post('/kyc/submit', [KycController::class, 'submit']);
    Route::get('/kyc/status', [KycController::class, 'status']);

    // KYB
    Route::post('/kyb/business/verify', [KybController::class, 'verifyBusiness']);

    // Transfers
    Route::post('/transfers/quote', [\App\Http\Controllers\Api\TransferController::class, 'quote']);
    Route::post('/transfers/create', [\App\Http\Controllers\Api\TransferController::class, 'create']);
    Route::get('/transfers/history', [\App\Http\Controllers\Api\TransferController::class, 'history']);
    Route::post('/transfers/{id}/confirm', [\App\Http\Controllers\Api\TransferController::class, 'confirm']);
});
