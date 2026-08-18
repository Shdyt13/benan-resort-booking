<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    // 1. SECURITY: Mendaftarkan kolom apa saja yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'name',
        'image_url', // <-- TAMBAHKAN BARIS INI
        'description',
        'price',
        'capacity',
    ];

    // 2. RELASI: 1 Kamar memiliki Banyak Booking
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
    
}
