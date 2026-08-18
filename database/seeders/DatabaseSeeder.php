<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Room; // Import model Room
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat Akun Admin
        User::create([
            'name' => 'Admin Resort',
            'email' => 'admin@benanresort.com',
            'password' => Hash::make('password123'),
        ]);

        // 2. Membuat Data Kamar
        Room::create([
            'name' => 'Seaview Villa',
            'image_url' => 'https://images.unsplash.com/photo-1499793983690-e29da59ef1c2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'price' => 1500000,
            'capacity' => 2,
            'description' => 'Villa eksklusif dengan pemandangan langsung ke lautan lepas. Nikmati matahari terbit dari balkon pribadi Anda. Fasilitas: King Bed, AC, Wi-Fi, Private Pool.'
        ]);

        Room::create([
            'name' => 'Deluxe Tropical Room',
            'image_url' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'price' => 850000,
            'capacity' => 2,
            'description' => 'Kamar modern yang dikelilingi taman tropis yang rimbun. Cocok untuk pasangan yang mencari ketenangan. Fasilitas: Queen Bed, AC, Wi-Fi, Kamar Mandi Semi-Outdoor.'
        ]);

        Room::create([
            'name' => 'Family Beachfront Cottage',
            'image_url' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'price' => 2500000,
            'capacity' => 4,
            'description' => 'Cottage luas tepat di pinggir pantai berbatu karang khas Benan. Sangat ideal untuk liburan keluarga. Fasilitas: 2 Bedroom, AC, Wi-Fi, Living Room, Mini Kitchen.'
        ]);
        
        Room::create([
            'name' => 'Standard Glamping Tent',
            'image_url' => 'https://images.unsplash.com/photo-1533898801538-4b71ff4b6dc5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'price' => 500000,
            'capacity' => 2,
            'description' => 'Pengalaman berkemah mewah menyatu dengan alam tanpa menghilangkan kenyamanan. Fasilitas: Twin Bed, Fan, Colokan Listrik, Shared Bathroom.'
        ]);
    }
}