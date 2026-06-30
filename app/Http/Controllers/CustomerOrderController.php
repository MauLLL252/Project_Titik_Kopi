<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Category;
use App\Models\Table;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class CustomerOrderController extends Controller
{
    public function index(Request $request)
    {
        // Require table session
        if (!$request->session()->has('table_id')) {
            return redirect('/pilih-meja')->with('error', 'Silakan pilih meja terlebih dahulu.');
        }

        $menus = Menu::with('category')
            ->where('is_available', true)
            ->orderByRaw('stock > 0 DESC')
            ->orderBy('name', 'asc')
            ->get();
        $categories = Category::all();

        return view('pilih-menu', compact('menus', 'categories'));
    }

    public function cart(Request $request)
    {
        if (!$request->session()->has('table_id')) {
            return redirect('/pilih-meja')->with('error', 'Silakan pilih meja terlebih dahulu.');
        }

        $cartItems = $request->session()->get('cart', []);
        $tableInfo = $request->session()->get('table_name', 'Takeaway');

        return view('keranjang', compact('cartItems', 'tableInfo'));
    }

    public function updateCart(Request $request)
    {
        // action: add, plus, minus, remove, save_notes
        $action = $request->input('action');

        // Handle notes saving separately
        if ($action === 'save_notes') {
            $notes = $request->input('notes', '');
            $request->session()->put('order_notes', $notes);
            return response()->json(['success' => true, 'notes' => $notes]);
        }

        $item = $request->input('item');
        $id = $item['id'] ?? null;
        
        if (!$id) return response()->json(['error' => 'Invalid data'], 400);

        $cart = $request->session()->get('cart', []);
        $foundIndex = -1;
        
        foreach ($cart as $index => $c) {
            if ($c['id'] == $id) {
                $foundIndex = $index;
                break;
            }
        }

        if ($action === 'add' || $action === 'plus') {
            $menuModel = \App\Models\Menu::find($id);
            if (!$menuModel) {
                return response()->json(['error' => 'Menu tidak ditemukan'], 404);
            }
            
            $currentQty = ($foundIndex > -1) ? $cart[$foundIndex]['qty'] : 0;
            if ($menuModel->stock !== null && ($currentQty + 1) > $menuModel->stock) {
                return response()->json(['error' => 'Stok tidak mencukupi. Sisa stok: ' . $menuModel->stock], 400);
            }

            if ($foundIndex > -1) {
                $cart[$foundIndex]['qty'] += 1;
            } else if ($action === 'add') {
                $cart[] = [
                    'id' => $item['id'],
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'image' => $item['image'],
                    'variant' => $item['variant'] ?? '',
                    'qty' => 1
                ];
            }
        } else if ($action === 'minus') {
            if ($foundIndex > -1) {
                $cart[$foundIndex]['qty'] -= 1;
                if ($cart[$foundIndex]['qty'] <= 0) {
                    array_splice($cart, $foundIndex, 1);
                }
            }
        } else if ($action === 'remove') {
            if ($foundIndex > -1) {
                array_splice($cart, $foundIndex, 1);
            }
        }

        // Calculate totals
        $subtotal = 0;
        foreach ($cart as $c) {
            $subtotal += ($c['price'] * $c['qty']);
        }
        $tax = $subtotal * 0.10;
        $total = $subtotal + $tax;

        $request->session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'cart' => $cart,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total
        ]);
    }

    public function status(Request $request)
    {
        $orderNumber = $request->query('order') ?? $request->session()->get('last_order_number');
        
        if (!$orderNumber) {
            return view('status', ['order' => null]);
        }

        $order = Order::where('order_number', $orderNumber)->first();
        
        // Sembunyikan jika dibatalkan agar pelanggan melihat tampilan "Kosong"
        if ($order && $order->status === 'batal') {
            $order = null; 
        }
        
        return view('status', compact('order'));
    }

    public function checkStatus($order_number)
    {
        $order = Order::where('order_number', $order_number)->first();
        
        if (!$order || $order->status === 'batal') {
            return response()->json(['error' => 'Order not found'], 404);
        }

        return response()->json([
            'status' => $order->status,
            'updated_at' => $order->updated_at->format('h:i A')
        ]);
    }

    public function store(Request $request)
    {
        $tableId = $request->session()->get('table_id');
        if (!$tableId) {
            return response()->json(['error' => 'Meja belum dipilih.'], 400);
        }

        $cart = $request->session()->get('cart', []);
        
        if (empty($cart)) {
            return response()->json(['error' => 'Keranjang kosong.'], 400);
        }

        $subtotal = 0;
        foreach ($cart as $c) {
            $subtotal += ($c['price'] * $c['qty']);
        }
        $total = $subtotal + ($subtotal * 0.10);

        DB::beginTransaction();
        try {
            // Generate order number
            $orderNumber = 'WTK-' . date('Ym') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            
            // Get table name
            $table = Table::find($tableId);
            $tableName = $table ? $table->table_number : 'Takeaway';
            
            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_name' => 'Pelanggan ' . $tableName,
                'table_id' => $tableId,
                'table_number' => str_replace('Meja ', '', $tableName),
                'total_amount' => $total,
                'payment_method' => 'cash', 
                'status' => 'pending',
                'order_type' => 'dine_in',
                'shift_id' => 1, // Fallback to shift 1
            ]);

            $actualSubtotal = 0;
            foreach ($cart as $item) {
                $menu = Menu::lockForUpdate()->find($item['id']);
                if (!$menu) continue;
                
                $actualPrice = max(0, $menu->price - $menu->discount);
                $actualSubtotal += ($actualPrice * $item['qty']);

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['id'],
                    'quantity' => $item['qty'],
                    'price' => $actualPrice,
                    'subtotal' => $actualPrice * $item['qty'],
                ]);
                
                // Decrement stock for customer orders too
                if ($menu->stock >= $item['qty']) {
                    $menu->decrement('stock', $item['qty']);
                }
            }
            
            $tax = $actualSubtotal * 0.10;
            $order->update(['total_amount' => $actualSubtotal + $tax]);

            // Update table status
            if ($table) {
                $table->update(['status' => 'occupied']);
            }

            // Clear session
            $request->session()->forget(['table_id', 'table_name', 'notes', 'cart']);

            DB::commit();

            return response()->json(['redirect' => '/pembayaran/sukses?order=' . $order->order_number]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Terjadi kesalahan sistem: ' . $e->getMessage()], 500);
        }
    }
}
