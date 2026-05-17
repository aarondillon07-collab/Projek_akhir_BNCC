<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Londo Bell',
            'email' => 'admin@londobell.com',
            'password' => Hash::make('admin123'),
            'nomor_hp' => '081234567890',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'User Biasa',
            'email' => 'user@gmail.com',
            'password' => Hash::make('user123'),
            'nomor_hp' => '081234567891',
            'role' => 'user',
        ]);

        $categories = ['Elektronik', 'Fashion', 'Makanan', 'Minuman', 'Olahraga'];
        
        foreach ($categories as $cat) {
            Category::create(['name' => $cat]);
        }
    }
}