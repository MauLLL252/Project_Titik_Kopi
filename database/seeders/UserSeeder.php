<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Atha',
                'email' => 'atha@titikkopi.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ],
            [
                'name' => 'Bela',
                'email' => 'bela@titikkopi.com',
                'password' => Hash::make('password123'),
                'role' => 'cashier',
            ],
            [
                'name' => 'Aurel',
                'email' => 'aurel@titikkopi.com',
                'password' => Hash::make('password123'),
                'role' => 'cashier',
            ]
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => $user['password'],
                    'role' => $user['role']
                ]
            );
        }
    }
}
