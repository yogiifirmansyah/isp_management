<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\TicketController;

// ✅ AUTH ROUTES (Public)
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('refresh', [AuthController::class, 'refresh']);
});

// ✅ PROTECTED ROUTES (Require JWT Auth)
Route::middleware('auth:api')->group(function () {

    // 🔹 Authenticated User
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);

    // 🔹 CUSTOMER ROUTES
    Route::prefix('customers')->group(function () {
        // Hanya Admin dan CS bisa melihat & menambah pelanggan
        Route::middleware('role:admin,cs')->group(function () {
            Route::get('/', [CustomerController::class, 'index']);
            Route::post('/', [CustomerController::class, 'store']);
            Route::get('/{id}', [CustomerController::class, 'show']);
        });

        // Hanya Admin yang bisa update & delete pelanggan
        Route::middleware('role:admin')->group(function () {
            Route::put('/{id}', [CustomerController::class, 'update']);
            Route::delete('/{id}', [CustomerController::class, 'destroy']);
        });
    });

    // 🔹 TICKET ROUTES
    Route::prefix('tickets')->group(function () {
        // Semua role bisa melihat & membuat tiket
        Route::middleware('role:admin,cs,agent')->group(function () {
            Route::get('/', [TicketController::class, 'index']);
            Route::post('/', [TicketController::class, 'store']);
            Route::get('/{id}', [TicketController::class, 'show']);
            Route::get('/{id}/timeline', [TicketController::class, 'timeline']);
        });

        // Hanya Agent NOC & Admin yang bisa update status tiket
        Route::middleware('role:admin,agent')->group(function () {
            Route::put('/{id}', [TicketController::class, 'update']);
            Route::patch('/{id}/status', [TicketController::class, 'updateStatus']);
        });

        // Hanya Admin yang bisa menghapus tiket
        Route::middleware('role:admin')->group(function () {
            Route::delete('/{id}', [TicketController::class, 'destroy']);
        });
    });
});
