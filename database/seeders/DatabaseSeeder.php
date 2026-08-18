<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // PENTING: Import Hash untuk acak password

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat 1 akun Admin
        User::create([
            'name' => 'Admin Resort',
            'email' => 'admin@benanresort.com',
            'password' => Hash::make('password123'), // Password yang akan kita gunakan
        ]);
    }
}