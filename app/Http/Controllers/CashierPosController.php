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
    public function __construct()
    {
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized = config('midtrans.is_sanitized');
        \Midtrans\Config::$is3ds = config('midtrans.is_3ds');
    }

    /**
     * Display POS Terminal
     */
    public function pos(Request $request)
    {
        $categories = Category::all();
        $menus = Menu::with('category')
            ->where('is_available', true)
            ->where('stock', '>', 0)
            ->get();

        $table = null;
        if ($request->has('table_id')) {
            $table = \App\Models\Table::find($request->table_id);
        }

        return view('cashier.pos-takeaway', compact('categories', 'menus', 'table'));
    }

    /**
     * Store POS Transaction
     */
    public function storePos(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'cart' => 'required|array|min:1',
            'cart.*.id' => 'required|exists:menus,id',
            'cart.*.qty' => 'required|integer|min:1',
            'cart.*.price' => 'required|numeric',
            'order_type' => 'required|in:takeaway,dine_in',
            'payment_method' => 'required|in:cash,qris,transfer'
        ]);

        $customerName = $request->input('customer_name');
        $cart = $request->input('cart');
        $orderType = $request->input('order_type');
        $paymentMethod = $request->input('payment_method');
        $tableId = $request->input('table_id');

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += ($item['price'] * $item['qty']);
        }
        $tax = $subtotal * 0.10;
        $total = $subtotal + $tax;

        DB::beginTransaction();
        try {
            $orderNumber = 'TK-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            
            $table = null;
            $tableNumber = null;
            if ($orderType === 'dine_in' && $tableId) {
                $table = \App\Models\Table::find($tableId);
                if ($table) {
                    $tableNumber = $table->table_number;
                    $table->update(['status' => 'occupied']);
                }
            }

            // Create Order
            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_name' => $customerName,
                'table_id' => $tableId,
                'table_number' => $tableNumber,
                'total_amount' => $total,
                'payment_method' => $paymentMethod === 'cash' ? 'cash' : 'midtrans',
                'payment_status' => $paymentMethod === 'cash' ? 'paid' : 'pending',
                'status' => 'diproses', // Pesanan dari POS langsung diproses
                'order_type' => $orderType,
                'shift_id' => 1,
                'user_id' => auth()->id(),
            ]);

            $subtotal = 0;
            foreach ($cart as $item) {
                $menu = Menu::lockForUpdate()->find($item['id']);
                if (!$menu) continue;
                if ($menu->stock < $item['qty']) {
                    throw new \Exception("Stok untuk {$menu->name} tidak mencukupi. Sisa: {$menu->stock}");
                }
                $menu->decrement('stock', $item['qty']);

                $actualPrice = max(0, $menu->price - $menu->discount);
                $subtotal += ($actualPrice * $item['qty']);

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['id'],
                    'quantity' => $item['qty'],
                    'price' => $actualPrice,
                    'subtotal' => $actualPrice * $item['qty'],
                ]);
            }

            $tax = $subtotal * 0.10;
            $total = $subtotal + $tax;
            
            $order->update([
                'total_amount' => $total
            ]);

            DB::commit();

            // Build receipt data
            $storeSettings = \App\Models\Setting::whereIn('key', ['store_name', 'store_address', 'store_phone', 'auto_print_takeaway'])->pluck('value', 'key');
            $receiptData = [
                'store_name' => $storeSettings['store_name'] ?? 'Warkop Titik Kopi',
                'store_address' => $storeSettings['store_address'] ?? '',
                'store_phone' => $storeSettings['store_phone'] ?? '',
                'order_number' => $order->order_number,
                'date' => now()->format('d/m/Y H:i'),
                'cashier' => auth()->user()->name ?? 'Kasir',
                'customer_name' => $customerName,
                'order_type' => $orderType,
                'payment_method' => $paymentMethod,
                'items' => collect($cart)->map(function($item) {
                    $menu = Menu::find($item['id']);
                    return ['name' => $menu->name ?? 'Menu', 'qty' => $item['qty'], 'price' => $item['price']];
                })->toArray(),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'auto_print' => ($orderType === 'takeaway' && ($storeSettings['auto_print_takeaway'] ?? '0') === '1'),
            ];

            if ($paymentMethod !== 'cash') {
                $params = [
                    'transaction_details' => [
                        'order_id' => $order->order_number,
                        'gross_amount' => (int) $total,
                    ],
                    'customer_details' => [
                        'first_name' => $customerName,
                    ],
                ];
                $snapToken = \Midtrans\Snap::getSnapToken($params);
                return response()->json([
                    'success' => true,
                    'snap_token' => $snapToken,
                    'order_number' => $order->order_number,
                    'receipt' => $receiptData,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil diproses.',
                'order_number' => $order->order_number,
                'receipt' => $receiptData,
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
