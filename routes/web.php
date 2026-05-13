<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    $menus = \App\Models\Menu::where('is_available', true)->take(8)->get();
    return view('index', compact('menus'));
});

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Wrap all cashier routes in auth middleware
Route::middleware('auth')->prefix('cashier')->group(function () {
    Route::get('/dashboard', function () {
        return view('cashier.dashboard');
    })->name('cashier.dashboard');

    Route::get('/history', function () {
        return view('cashier.history');
    })->name('cashier.orders.index');

    Route::get('/menu', function () {
        return view('cashier.menu');
    })->name('cashier.menus.index');

    Route::get('/menu/create', function () {
        return view('cashier.menu_create');
    })->name('cashier.menus.create');

    Route::get('/reports', [ReportController::class, 'index'])->name('cashier.reports.index');
    
    Route::get('/settings', [SettingController::class, 'index'])->name('cashier.settings');
    Route::put('/settings', [SettingController::class, 'update'])->name('cashier.settings.update');
});
