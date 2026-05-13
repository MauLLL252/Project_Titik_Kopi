<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        // Acak tanggal 1 bulan terakhir
        $randomDate = $this->faker->dateTimeBetween('-1 month', 'now');

        return [
            // Format order: WTK-[TahunBulan]-[Random 4 digit]
            'order_number' => 'WTK-' . $randomDate->format('Ym') . '-' . str_pad($this->faker->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'customer_name' => $this->faker->name('id_ID'),
            'table_number' => $this->faker->randomElement(['1', '2', '3', '4', '5', 'Takeaway']),
            'total_amount' => 0, // Akan dikalkulasi ulang secara akurat di Seeder
            'payment_method' => $this->faker->randomElement(['cash', 'qris', 'transfer']),
            // Menggunakan value enum status yang sudah ada di database Anda agar tidak bentrok
            'status' => $this->faker->randomElement(['menunggu', 'diproses', 'selesai', 'diarsipkan']),
            // Diisi default untuk menghindari error Foreign Key bawaan skema asli
            'shift_id' => 1, 
            'order_type' => 'dine_in',
            'created_at' => $randomDate,
            'updated_at' => $randomDate,
        ];
    }
}
