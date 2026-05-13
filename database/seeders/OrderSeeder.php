<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan minimal ada 1 shift agar foreign key tidak error
        $shift = \App\Models\Shift::firstOrCreate(
            ['id' => 1],
            [
                'user_id' => 1, // Pastikan user_id 1 ada, jika tidak, relasi user mungkin null atau harus dicreate juga
                'shift_name' => 'Shift Pagi',
                'opened_at' => now()->subHours(8),
                'initial_cash' => 500000,
                'final_cash' => 0
            ]
        );

        // Buat 20 Order sekaligus
        $orders = Order::factory()->count(20)->create(['shift_id' => $shift->id]);
        foreach ($orders as $order) {
            // Berikan 1 hingga 4 menu (item) secara acak untuk setiap order
            $itemsCount = rand(1, 4);
            
            $items = OrderItem::factory()->count($itemsCount)->create([
                'order_id' => $order->id,
                // Sinkronkan waktu pembelian item dengan waktu ordernya
                'created_at' => $order->created_at, 
                'updated_at' => $order->created_at,
            ]);
            // Hitung total harga dari semua pesanan menggunakan koleksi (sum)
            $totalAmount = $items->sum('subtotal');
            
            // Perbarui kolom total_amount di tabel orders secara akurat
            $order->update([
                'total_amount' => $totalAmount
            ]);
        }
    }
}