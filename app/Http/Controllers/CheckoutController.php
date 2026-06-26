<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Table;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class CheckoutController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    public function index(Request $request)
    {
        $cartItems = $request->session()->get('cart', []);
        $tableInfo = $request->session()->get('table_name', 'Takeaway');
        $tableId = $request->session()->get('table_id');
        
        if (empty($cartItems)) {
            return redirect('/keranjang')->with('error', 'Keranjang Anda kosong.');
        }

        // Generate Order ID for display
        $tempOrderId = 'TK-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);

        return view('checkout', compact('cartItems', 'tableInfo', 'tempOrderId'));
    }

    public function process(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $tableId = $request->session()->get('table_id');
        
        if (empty($cart)) {
            return response()->json(['error' => 'Keranjang kosong.'], 400);
        }

        $paymentMethod = $request->input('payment_method'); // 'qris', 'va', 'cash'
        $bank = $request->input('bank'); // for va

        $subtotal = 0;
        foreach ($cart as $c) {
            $subtotal += ($c['price'] * $c['qty']);
        }
        $tax = $subtotal * 0.10;
        $total = $subtotal + $tax;

        DB::beginTransaction();
        try {
            $orderNumber = 'TK-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            $table = Table::find($tableId);
            $tableName = $table ? $table->table_number : 'Takeaway';
            
            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_name' => 'Pelanggan ' . $tableName,
                'table_id' => $tableId,
                'table_number' => str_replace('Meja ', '', $tableName),
                'total_amount' => $total,
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentMethod === 'cash' ? 'unpaid' : 'pending',
                'status' => $paymentMethod === 'cash' ? 'menunggu' : 'pending_payment',
                'order_type' => 'dine_in',
                'shift_id' => 1,
                'notes' => $request->session()->get('order_notes', null),
            ]);

            $actualSubtotal = 0;
            foreach ($cart as $item) {
                $menuModel = \App\Models\Menu::find($item['id']);
                if (!$menuModel) continue;

                $actualPrice = max(0, $menuModel->price - $menuModel->discount);
                $actualSubtotal += ($actualPrice * $item['qty']);

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['id'],
                    'quantity' => $item['qty'],
                    'price' => $actualPrice,
                    'subtotal' => $actualPrice * $item['qty'],
                ]);

                // Kurangi stok menu
                $menuModel->stock = max(0, $menuModel->stock - $item['qty']);
                $menuModel->save();
            }
            
            $tax = $actualSubtotal * 0.10;
            $order->update(['total_amount' => $actualSubtotal + $tax]);

            if ($table) {
                $table->update(['status' => 'occupied']);
            }

            DB::commit();

            $request->session()->put('last_order_number', $order->order_number);
            $request->session()->forget(['cart']);

            if ($paymentMethod === 'cash') {
                $request->session()->forget(['table_id', 'table_name', 'order_notes']);
                return response()->json(['redirect' => '/pembayaran/sukses?order=' . $order->order_number]);
            }

            // MIDTRANS INTEGRATION
            $params = [
                'transaction_details' => [
                    'order_id' => $order->order_number,
                    'gross_amount' => (int) $total,
                ],
                'customer_details' => [
                    'first_name' => 'Pelanggan',
                    'last_name' => str_replace('Meja ', '', $tableName),
                ]
            ];

            $snapToken = Snap::getSnapToken($params);

            return response()->json([
                'snap_token' => $snapToken,
                'order_number' => $order->order_number
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function cancel(Request $request)
    {
        $orderNumber = $request->input('order_number');
        if (!$orderNumber) {
            return response()->json(['error' => 'No order number provided'], 400);
        }

        $order = Order::with('items')->where('order_number', $orderNumber)->first();
        if ($order && $order->payment_status === 'pending') {
            $order->status = 'dibatalkan';
            $order->payment_status = 'failed';
            $order->save();

            // Kembalikan stok
            foreach ($order->items as $item) {
                $menuModel = \App\Models\Menu::find($item->menu_id);
                if ($menuModel) {
                    $menuModel->stock += $item->quantity;
                    $menuModel->save();
                }
            }

            if ($order->table_id) {
                $table = Table::find($order->table_id);
                if ($table) {
                    $table->update(['status' => 'available']);
                }
            }
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Order cannot be canceled']);
    }

    public function successCallback(Request $request)
    {
        $orderNumber = $request->input('order_number');
        if (!$orderNumber) {
            return response()->json(['error' => 'No order number provided'], 400);
        }

        $order = Order::where('order_number', $orderNumber)->first();
        if ($order && $order->payment_status === 'pending') {
            $order->status = 'menunggu';
            $order->payment_status = 'paid';
            $order->save();
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Status cannot be updated']);
    }

    public function webhook(Request $request)
    {
        try {
            $notif = new Notification();
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }

        $transaction = $notif->transaction_status;
        $type = $notif->payment_type;
        $order_id = $notif->order_id;
        $fraud = $notif->fraud_status;

        $order = Order::where('order_number', $order_id)->first();
        
        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        if ($transaction == 'capture') {
            if ($type == 'credit_card') {
                if ($fraud == 'challenge') {
                    $order->payment_status = 'challenge';
                } else {
                    $order->payment_status = 'paid';
                    $order->status = 'menunggu';
                }
            }
        } else if ($transaction == 'settlement') {
            $order->payment_status = 'paid';
            $order->status = 'menunggu';
        } else if ($transaction == 'pending') {
            $order->payment_status = 'pending';
        } else if ($transaction == 'deny') {
            $order->payment_status = 'failed';
            $order->status = 'dibatalkan';
            if ($order->table_id) {
                $table = \App\Models\Table::find($order->table_id);
                if ($table) $table->update(['status' => 'available']);
            }
        } else if ($transaction == 'expire') {
            $order->payment_status = 'expired';
            $order->status = 'dibatalkan';
            if ($order->table_id) {
                $table = \App\Models\Table::find($order->table_id);
                if ($table) $table->update(['status' => 'available']);
            }
        } else if ($transaction == 'cancel') {
            $order->payment_status = 'failed';
            $order->status = 'dibatalkan';
            if ($order->table_id) {
                $table = \App\Models\Table::find($order->table_id);
                if ($table) $table->update(['status' => 'available']);
            }
        }

        $order->save();

        return response()->json(['status' => 'success']);
    }
}
