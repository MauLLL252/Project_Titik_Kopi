<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Http\Resources\OrderResource;
use Illuminate\Http\Request;
use Carbon\Carbon;

class OrderHistoryController extends Controller
{
    /**
     * Endpoint GET /api/cashier/orders/history
     * Mengambil daftar riwayat pesanan dengan filter kompleks dan pagination
     */
    public function index(Request $request)
    {
        // Eager loading untuk N+1 query protection
        $query = Order::with(['table', 'items.menu', 'user', 'shift.user']);

        if (auth()->check() && auth()->user()->role !== 'admin') {
            // Kasir bisa melihat pesanan yang dia proses atau pesanan dari shift miliknya
            $shiftIds = \App\Models\Shift::where('user_id', auth()->id())->pluck('id');
            $query->where(function($q) use ($shiftIds) {
                $q->whereIn('shift_id', $shiftIds)
                  ->orWhere('user_id', auth()->id());
            });
        }

        // 1. Pencarian (Search Filter)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                // Pencarian order_number
                $q->where('order_number', 'like', "%{$search}%")
                  // Pencarian relasi tables
                  ->orWhereHas('table', function ($qTable) use ($search) {
                      $qTable->where('table_number', 'like', "%{$search}%");
                  })
                  // Pencarian relasi nested order_items -> menus
                  ->orWhereHas('items.menu', function ($qMenu) use ($search) {
                      $qMenu->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // 2. Filter Tanggal
        if ($request->filled('date')) {
            if (strtolower($request->date) === 'hari ini' || strtolower($request->date) === 'today') {
                $query->whereDate('created_at', Carbon::today());
            } else {
                // Bisa dikembangkan untuk rentang tanggal (range) jika dibutuhkan
                $query->whereDate('created_at', $request->date);
            }
        }

        // 3. Filter Status
        if ($request->filled('status')) {
            $status = strtolower($request->status);
            if ($status !== 'semua') {
                $query->where('status', $status);
            }
        }

        // Gunakan paginate(15) agar server tidak terbebani
        $orders = $query->orderBy('created_at', 'desc')->paginate(15);

        return OrderResource::collection($orders);
    }

    /**
     * Endpoint GET /api/cashier/orders/{id}
     * Detail Riwayat Pesanan
     */
    public function show($id)
    {
        // load() / with() dengan nested relationship
        // Order punya user (kasir) yang memproses, dan fallback ke shift
        $order = Order::with(['items.menu', 'table', 'user', 'shift.user'])->findOrFail($id);

        return new OrderResource($order);
    }
}
