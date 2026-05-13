<?php

namespace Database\Factories;

use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    public function definition(): array
    {
        $quantity = $this->faker->numberBetween(1, 5);
        // Mengacak harga antara 4.000 sampai 20.000 (kelipatan 1.000)
        $price = $this->faker->numberBetween(4, 20) * 1000;

        return [
            'menu_id' => $this->faker->numberBetween(1, 15), // ID 1-15 sesuai syarat
            'quantity' => $quantity,
            'price' => $price,
            'subtotal' => $quantity * $price,
        ];
    }
}
