<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashierDashboardController extends Controller
{
    /**
     * Data Dashboard Utama (Kanban Board)
     * GET /api/cashier/orders/kanban
     */
    public function getKanbanOrders()
    {
        $orders = Order::with(['items.menu', 'table'])
            ->where('status', '!=', 'diarsipkan')
            ->orderBy('created_at', 'asc')
            ->get();

        // Transform collection to format created_at
        $orders->transform(function ($order) {
            $order->formatted_time = $order->created_at->format('h:i A');
            return $order;
        });

        $groupedOrders = [
            'menunggu' => $orders->where('status', 'menunggu')->values(),
            'diproses' => $orders->where('status', 'diproses')->values(),
            'selesai' => $orders->where('status', 'selesai')->values(),
        ];

        return response()->json([
            'status' => 'success',
            'data' => $groupedOrders
        ]);
    }

    /**
     * Update Status Pesanan
     * PATCH /api/cashier/orders/{id}/status
     */
    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai,diarsipkan,batal'
        ]);

        $order = Order::with('table')->findOrFail($id);
        
        DB::beginTransaction();
        try {
            $order->status = $request->status;
            if ($request->status === 'batal') {
                $order->payment_status = 'failed';
            }
            if (($request->status === 'diproses' || $request->status === 'batal') && is_null($order->user_id)) {
                $order->user_id = auth()->id();
            }
            $order->save();

            // Jika status diarsipkan atau batal, kosongkan meja jika ada
            if (($request->status === 'diarsipkan' || $request->status === 'batal') && $order->table_id) {
                $order->table->update(['status' => 'available']);
            }

            // Kembalikan stok jika batal
            if ($request->status === 'batal') {
                $order->load('items');
                foreach ($order->items as $item) {
                    $menuModel = \App\Models\Menu::find($item->menu_id);
                    if ($menuModel) {
                        $menuModel->stock += $item->quantity;
                        $menuModel->save();
                    }
                }
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Status pesanan berhasil diperbarui',
                'data' => $order
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memperbarui status pesanan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Buka Shift Baru
     * POST /api/cashier/shifts/open
     */
    public function openShift(Request $request)
    {
        $request->validate([
            'shift_name' => 'required|string',
            'initial_cash' => 'required|numeric|min:0',
        ]);

        // Cek jika ada shift yang belum ditutup untuk user ini
        $activeShift = Shift::where('user_id', $request->user()->id)
            ->whereNull('closed_at')
            ->first();

        if ($activeShift) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda masih memiliki shift yang sedang berjalan.',
                'data' => $activeShift
            ], 400);
        }

        $shift = Shift::create([
            'user_id' => $request->user()->id,
            'shift_name' => $request->shift_name,
            'initial_cash' => $request->initial_cash,
            // opened_at uses useCurrent() from migration or automatically by model timestamps
            'opened_at' => now(), 
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Shift berhasil dibuka',
            'data' => $shift
        ], 201);
    }

    /**
     * Tutup Shift Saat Ini
     * POST /api/cashier/shifts/close
     */
    public function closeShift(Request $request)
    {
        $request->validate([
            'final_cash' => 'required|numeric|min:0',
        ]);

        $activeShift = Shift::where('user_id', $request->user()->id)
            ->whereNull('closed_at')
            ->first();

        if (!$activeShift) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tidak ada shift aktif yang ditemukan.'
            ], 404);
        }

        $activeShift->update([
            'closed_at' => now(),
            'final_cash' => $request->final_cash,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Shift berhasil ditutup',
            'data' => $activeShift
        ]);
    }
}
