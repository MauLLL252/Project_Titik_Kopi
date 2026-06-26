<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

use App\Http\Controllers\API\OrderHistoryController;
use App\Http\Controllers\API\CashierDashboardController;
use App\Http\Controllers\API\MenuManagementController;

Route::middleware(['web', 'auth'])->prefix('cashier')->group(function () {
    // Menu Management
    Route::get('/menus', [MenuManagementController::class, 'index']);
    Route::patch('/menus/{id}/toggle-availability', [MenuManagementController::class, 'toggleAvailability']);
    Route::patch('/menus/{id}/stock', [MenuManagementController::class, 'updateStock']);

    Route::middleware([\App\Http\Middleware\CheckAdminRole::class])->group(function () {
        Route::post('/menus', [MenuManagementController::class, 'store']);
        Route::put('/menus/{id}', [MenuManagementController::class, 'update']);
        Route::delete('/menus/{id}', [MenuManagementController::class, 'destroy']);
    });

    // Dashboard Kanban (from previous request)
    Route::get('/orders/kanban', [CashierDashboardController::class, 'getKanbanOrders']);

    // History
    Route::get('/orders/history', [OrderHistoryController::class, 'index']);
    Route::get('/orders/{id}', [OrderHistoryController::class, 'show']);

    Route::patch('/orders/{id}/status', [CashierDashboardController::class, 'updateOrderStatus']);
    Route::post('/shifts/open', [CashierDashboardController::class, 'openShift']);
    Route::post('/shifts/close', [CashierDashboardController::class, 'closeShift']);
});
