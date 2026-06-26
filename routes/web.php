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
    $settingsData = \App\Models\Setting::all()->pluck('value', 'key');
    return view('index', compact('menus', 'settingsData'));
});

Route::get('/v2', function () {
    $menus = \App\Models\Menu::where('is_available', true)->take(8)->get();
    $settingsData = \App\Models\Setting::all()->pluck('value', 'key');
    return view('welcome', compact('menus', 'settingsData'));
});

Route::get('/pilih-meja', function () {
    $tables = \App\Models\Table::orderBy('id')->get();
    return view('pilih-meja', compact('tables'));
});

Route::post('/pilih-meja', function (\Illuminate\Http\Request $request) {
    $request->validate(['table_id' => 'required']);
    $table = \App\Models\Table::find($request->table_id);
    if($table) {
        if ($table->status === 'occupied') {
            return redirect('/pilih-meja')->with('error', 'Maaf, ' . $table->table_number . ' saat ini sudah terisi. Silakan pilih meja lain.');
        }
        $request->session()->put('table_id', $table->id);
        $request->session()->put('table_name', $table->table_number);
        $request->session()->put('notes', $request->notes);
    }
    return redirect('/pilih-menu');
});

use App\Http\Controllers\CustomerOrderController;
Route::get('/pilih-menu', [CustomerOrderController::class, 'index'])->name('pilih-menu');
Route::get('/keranjang', [CustomerOrderController::class, 'cart'])->name('keranjang');
Route::post('/api/cart/update', [CustomerOrderController::class, 'updateCart'])->name('api.cart.update');
use App\Http\Controllers\CheckoutController;
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/api/checkout/process', [CheckoutController::class, 'process'])->name('api.checkout.process');
Route::post('/api/checkout/cancel', [CheckoutController::class, 'cancel'])->name('api.checkout.cancel');
Route::post('/api/checkout/success', [CheckoutController::class, 'successCallback'])->name('api.checkout.success');
Route::post('/api/midtrans/webhook', [CheckoutController::class, 'webhook'])->name('api.midtrans.webhook');

Route::get('/status', [CustomerOrderController::class, 'status'])->name('status');
Route::get('/receipt', function() { return view('receipt'); })->name('receipt');
Route::get('/api/orders/{order_number}/status', [CustomerOrderController::class, 'checkStatus'])->name('api.status.check');

// The old api/checkout was just for direct order creation without midtrans, we can keep it or remove it, but user might still have it in old code. We'll leave it.
Route::post('/api/checkout', [\App\Http\Controllers\CustomerOrderController::class, 'store'])->name('api.checkout');

Route::get('/scan/{table_id}', function ($table_id, \Illuminate\Http\Request $request) {
    $table = \App\Models\Table::find($table_id);
    if($table) {
        if ($table->status === 'occupied') {
            return redirect('/pilih-meja')->with('error', 'Maaf, ' . $table->table_number . ' saat ini sudah terisi. Silakan pilih meja lain.');
        }
        $request->session()->put('table_id', $table->id);
        $request->session()->put('table_name', $table->table_number);
        $request->session()->put('notes', $request->notes); // Optionally save notes if needed
        return redirect()->route('pilih-menu');
    }
    return redirect('/pilih-meja')->with('error', 'Meja tidak ditemukan.');
})->name('scan.table');



Route::get('/pembayaran/sukses', function () {
    return view('pembayaran-sukses');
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
        $categories = \App\Models\Category::all();
        return view('cashier.menu', compact('categories'));
    })->name('cashier.menus.index');

    Route::get('/tables', [\App\Http\Controllers\CashierTableController::class, 'index'])->name('cashier.tables');
    Route::get('/tables/print-qr', [\App\Http\Controllers\CashierTableController::class, 'printQr'])->name('cashier.tables.print-qr');
    Route::post('/tables/{id}/checkout', [\App\Http\Controllers\CashierTableController::class, 'checkoutTable'])->name('cashier.tables.checkout');

    Route::get('/pos', [\App\Http\Controllers\CashierPosController::class, 'pos'])->name('cashier.pos');
    Route::post('/pos', [\App\Http\Controllers\CashierPosController::class, 'storePos'])->name('cashier.pos.store');

    Route::middleware([\App\Http\Middleware\CheckAdminRole::class])->group(function () {
        Route::get('/menu/create', function () {
            $categories = \App\Models\Category::all();
            return view('cashier.menu_create', compact('categories'));
        })->name('cashier.menus.create');
        
        Route::get('/menu/{id}/edit', function ($id) {
            $menu = \App\Models\Menu::with('category')->findOrFail($id);
            $categories = \App\Models\Category::all();
            return view('cashier.edit-menu', compact('menu', 'categories'));
        })->name('cashier.menus.edit');

        Route::get('/reports', [ReportController::class, 'index'])->name('cashier.reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('cashier.reports.export');
        
        Route::get('/settings', [SettingController::class, 'index'])->name('cashier.settings');
        Route::put('/settings', [SettingController::class, 'update'])->name('cashier.settings.update');
        Route::post('/settings/schedule', [SettingController::class, 'updateSchedule'])->name('cashier.settings.schedule');
        Route::post('/settings/printers', [SettingController::class, 'storePrinter'])->name('cashier.settings.printers.store');
        Route::delete('/settings/printers/{id}', [SettingController::class, 'deletePrinter'])->name('cashier.settings.printers.delete');
        Route::get('/settings/printers/{id}/test', [SettingController::class, 'testPrint'])->name('cashier.settings.printers.test');
        Route::post('/settings/users', [SettingController::class, 'storeUser'])->name('cashier.settings.users.store');
        Route::put('/settings/users/{id}', [SettingController::class, 'updateUser'])->name('cashier.settings.users.update');
        Route::delete('/settings/users/{id}', [SettingController::class, 'deleteUser'])->name('cashier.settings.users.delete');
    });
});
