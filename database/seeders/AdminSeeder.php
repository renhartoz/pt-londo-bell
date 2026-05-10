<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin',
            'admin_id' => 'ADMIN001',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'phone' => '08123456789',
            'role' => 'admin',
        ]);
    }
}
