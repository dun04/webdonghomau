<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Quản trị viên',
                'email' => 'admin@watchstore.local',
                'phone' => '0900000000',
                'role' => 'admin',
                'password' => Hash::make('admin123'),
            ]
        );

        User::updateOrCreate(
            ['username' => 'user'],
            [
                'name' => 'Khách hàng mẫu',
                'email' => 'user@watchstore.local',
                'phone' => '0911111111',
                'role' => 'user',
                'password' => Hash::make('user123'),
            ]
        );
    }
}
