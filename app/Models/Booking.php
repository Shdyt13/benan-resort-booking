<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    // 1. SECURITY: Mendaftarkan kolom yang boleh diisi
    protected $fillable = [
        'room_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'check_in',
        'check_out',
        'total_price',
        'status',
    ];

    // 2. CASTING: Mengubah format tipe data. check_in dan check_out dianggap sebagai tanggal (date)
    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
    ];

    // 3. RELASI: 1 Booking ini adalah milik dari 1 Kamar
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}