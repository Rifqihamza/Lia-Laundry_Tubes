<?php

use App\Http\Controllers\Api\V1\AuthApiController;
use App\Http\Controllers\Api\V1\CustomerApiController;
use App\Http\Controllers\Api\V1\OrderApiController;
use App\Http\Controllers\Api\V1\ReportApiController;
use App\Http\Controllers\Api\V1\ServiceApiController;
use App\Http\Controllers\Api\V1\UserApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // Public Endpoint - Login and Digital Receipt Customer
    Route::post('/auth/login', [AuthApiController::class, 'login']);
    Route::get('/public/nota/{order}', [OrderApiController::class, 'publicNota']);

    // Protected Endpoint (Sanctum Token Required)
    Route::middleware('auth:sanctum')->group(function () {
        // Profile and Logout All Role
        Route::get('/auth/me', [AuthApiController::class, 'me']);
        Route::post('/auth/logout', [AuthApiController::class, 'logout']);

        // All Authenticated Roles
        Route::get('/services', [ServiceApiController::class, 'index']);
        Route::get('/orders', [OrderApiController::class, 'index']);
        Route::get('/orders/{order}', [OrderApiController::class, 'show']);
        Route::patch('/orders/{order}/status', [OrderApiController::class, 'updateStatus']);

        // Cashier and Admin Only - Input Order, Customer, Calculate, Resend to Whatsapp
        Route::middleware('role:admin,cashier')->group(function () {
            Route::post('/orders/calculate', [OrderApiController::class, 'calculate']);
            Route::post('/orders', [OrderApiController::class, 'store']);
            Route::post('/orders/{order}/resend-wa', [OrderApiController::class, 'resendWa']);
            Route::apiResource('customers', CustomerApiController::class);
        });

        // Admin Only - Dashboard, Report, CRUD Service Laundry and Employee
        Route::middleware('role:admin')->group(function () {
            Route::get('/dashboard/summary', [ReportApiController::class, 'summary']);
            Route::get('/reports/transactions', [ReportApiController::class, 'transactions']);
            Route::get('/reports/export-csv', [ReportApiController::class, 'exportCsv']);
            Route::apiResource('services', ServiceApiController::class)->except(['index']);
            Route::apiResource('users', UserApiController::class);
        });
    });
});
