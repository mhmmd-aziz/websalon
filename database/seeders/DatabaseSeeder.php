<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        
        User::create([
            'name' => 'Admin Salon',
            'email' => 'admin@salon.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890'
        ]);

       
        User::create([
            'name' => 'Siti Stylist',
            'email' => 'siti@salon.com',
            'password' => Hash::make('password'),
            'role' => 'employee',
            'phone' => '08987654321',
            'is_available' => true
        ]);

        
        User::create([
            'name' => 'Pelanggan Setia',
            'email' => 'user@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'phone' => '08555555555'
        ]);

        
        Service::insert([
            [
                'name' => 'Hair Cut & Styling',
                'description' => 'Potong rambut profesional dengan styling modern sesuai karakter wajah Anda.',
                'price' => 150000,
                'duration_minutes' => 60,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'name' => 'Hair Coloring',
                'description' => 'Pewarnaan rambut dengan produk berkualitas tinggi dan warna yang tahan lama.',
                'price' => 350000,
                'duration_minutes' => 120,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'name' => 'Facial Treatment',
                'description' => 'Perawatan wajah untuk membersihkan dan meremajakan kulit wajah Anda.',
                'price' => 200000,
                'duration_minutes' => 90,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'name' => 'Manicure & Pedicure',
                'description' => 'Perawatan kuku tangan dan kaki lengkap dengan cat kuku berkualitas.',
                'price' => 180000,
                'duration_minutes' => 75,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'name' => 'Hair Spa Treatment',
                'description' => 'Perawatan spa rambut untuk kesehatan dan kelembutan rambut.',
                'price' => 250000,
                'duration_minutes' => 90,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'name' => 'Makeup Service',
                'description' => 'Layanan makeup profesional untuk acara spesial Anda.',
                'price' => 300000,
                'duration_minutes' => 60,
                'created_at' => now(), 'updated_at' => now()
            ]
        ]);

        
        Setting::create([
            'key' => 'employee_commission_percent',
            'value' => '30' 
        ]);
    }
}
