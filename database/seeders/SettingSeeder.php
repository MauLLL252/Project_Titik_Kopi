<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;
use App\Models\Printer;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'store_name', 'value' => 'Warkop Titik Kopi'],
            ['key' => 'store_phone', 'value' => '0812-3456-7890'],
            ['key' => 'store_address', 'value' => 'Jl. Senopati Dalam No. 8A, Jakarta Selatan'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], ['value' => $setting['value']]);
        }

        Printer::updateOrCreate(['name' => 'Epson TM-T82X (Kasir 1)'], [
            'connection_type' => 'USB Port 1',
            'status' => 'online',
            'is_active' => true
        ]);

        Printer::updateOrCreate(['name' => 'Thermal Printer Dapur'], [
            'connection_type' => 'Bluetooth',
            'status' => 'offline',
            'is_active' => false
        ]);

        // Seed default users if empty
        if (User::count() == 0) {
            User::create([
                'name' => 'Admin Utama',
                'email' => 'admin@titikkopi.com',
                'password' => Hash::make('password'),
                'role' => 'admin'
            ]);
            User::create([
                'name' => 'Kasir Pagi',
                'email' => 'kasir@titikkopi.com',
                'password' => Hash::make('password'),
                'role' => 'cashier'
            ]);
        }
    }
}
