<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Table;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class CashierTableController extends Controller
{
    /**
     * Menampilkan halaman Manajemen Meja
     */
    public function index(Request $request)
    {
        // Get all tables with their active order (if any) to prevent N+1 queries
        $tablesQuery = Table::with('activeOrder')->orderBy('table_number');

        // Optional filtering if we want to apply it via backend query (though frontend can also filter)
        $filter = $request->query('filter', 'all'); // 'all', 'available', 'occupied'
        if ($filter === 'available') {
            $tablesQuery->where('status', 'available');
        } elseif ($filter === 'occupied') {
            $tablesQuery->where('status', 'occupied');
        }

        $tables = $tablesQuery->get();

        // Calculate statistics
        $totalTables = Table::count();
        $availableTables = Table::where('status', 'available')->count();
        $occupiedTables = Table::where('status', 'occupied')->count();

        return view('cashier.table-management', compact('tables', 'totalTables', 'availableTables', 'occupiedTables', 'filter'));
    }

    /**
     * Proses Kosongkan Meja
     */
    public function checkoutTable(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $table = Table::findOrFail($id);

            if ($table->status === 'available') {
                return response()->json(['error' => 'Meja ini sudah dalam keadaan tersedia.'], 400);
            }

            // Update status meja menjadi available
            $table->update(['status' => 'available']);

            // Arsipkan pesanan yang sedang aktif di meja ini
            $activeOrders = Order::where('table_id', $table->id)
                                 ->where('status', '!=', 'diarsipkan')
                                 ->get();

            foreach ($activeOrders as $order) {
                $order->update([
                    'status' => 'diarsipkan',
                    // Optional: update payment status if necessary, but usually just archiving is enough
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Meja berhasil dikosongkan.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function printQr()
    {
        $tables = Table::orderBy('table_number')->get();
        return view('cashier.print-qr', compact('tables'));
    }
}
