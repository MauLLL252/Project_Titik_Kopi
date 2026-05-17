<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            $tableNumber = str_pad($i, 2, '0', STR_PAD_LEFT);
            $capacity = 2;
            $isWindowSeat = false;

            if ($i >= 9 && $i <= 16) {
                $capacity = 4;
            } elseif ($i >= 17 && $i <= 20) {
                $capacity = 6;
                $isWindowSeat = true;
            }

            \App\Models\Table::updateOrCreate(
                ['id' => $i],
                [
                    'table_number' => "Meja $tableNumber",
                    'status' => (rand(0, 1) == 1) ? 'available' : 'occupied',
                    'capacity' => $capacity,
                    'is_window_seat' => $isWindowSeat,
                ]
            );
        }
    }
}
