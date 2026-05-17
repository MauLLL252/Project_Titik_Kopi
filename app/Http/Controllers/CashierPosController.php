<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class CashierPosController extends Controller
{
    /**
     * Display POS Terminal for Takeaway
     */
    public function pos()
    {
        // Load categories for filter pills
        $categories = Category::all();

        // Load menus that are available and have stock
        $menus = Menu::with('category')
            ->where('is_available', true)
            ->where('stock', '>', 0)
            ->get();

        return view('cashier.pos-takeaway', compact('categories', 'menus'));
    }

    /**
     * Store Quick Order / Takeaway Transaction
     */
    public function storePos(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'cart' => 'required|array|min:1',
            'cart.*.id' => 'required|exists:menus,id',
            'cart.*.qty' => 'required|integer|min:1',
            'cart.*.price' => 'required|numeric'
        ]);

        $customerName = $request->input('customer_name');
        $cart = $request->input('cart');

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += ($item['price'] * $item['qty']);
        }
        $tax = $subtotal * 0.10;
        $total = $subtotal + $tax;

        DB::beginTransaction();
        try {
            $orderNumber = 'TK-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

            // Create Order
            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_name' => $customerName,
                'table_number' => null, // Takeaway doesn't have a table
                'total_amount' => $total,
                'payment_method' => 'cash', // Assuming cash for direct POS
                'payment_status' => 'paid',
                'status' => 'diproses', // Fits the existing enum: ['menunggu', 'diproses', 'selesai', 'diarsipkan']
                'order_type' => 'takeaway',
                'shift_id' => 1, // Fallback to shift 1
            ]);

            // Create Order Items and decrease stock
            foreach ($cart as $item) {
                $menu = Menu::lockForUpdate()->find($item['id']);
                
                if ($menu->stock < $item['qty']) {
                    throw new \Exception("Stok untuk {$menu->name} tidak mencukupi. Sisa: {$menu->stock}");
                }

                $menu->decrement('stock', $item['qty']);

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['id'],
                    'quantity' => $item['qty'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['qty'],
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pesanan Takeaway berhasil diproses.',
                'order_number' => $order->order_number
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'error' => 'Gagal memproses pesanan: ' . $e->getMessage()
            ], 500);
        }
    }
}
