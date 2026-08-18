<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Booking;
use Carbon\Carbon; // Library bawaan Laravel untuk memanipulasi waktu/tanggal

class BookingController extends Controller
{
    public function store(Request $request, Room $room)
    {
        // 1. VALIDASI KEAMANAN: Pastikan format data yang dikirim user benar
        $request->validate([
            'check_in' => 'required|date|after_or_equal:today', // Tidak boleh pesan untuk hari kemarin
            'check_out' => 'required|date|after:check_in', // Check-out harus setelah check-in
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string|max:20',
        ]);

        // 2. CEK KETERSEDIAAN (Menggunakan Rumus Overlap)
        $checkIn = $request->check_in;
        $checkOut = $request->check_out;

        $isBooked = $room->bookings()
            ->where(function ($query) use ($checkIn, $checkOut) {
                $query->where('check_in', '<', $checkOut)
                      ->where('check_out', '>', $checkIn);
            })
            ->where('status', '!=', 'Cancelled') // Booking yang dibatalkan tidak dihitung
            ->exists();

        // Jika exists() bernilai true (ada overlap), tolak booking
        if ($isBooked) {
            return back()->with('error', 'Maaf, kamar tidak tersedia pada tanggal tersebut. Silakan pilih tanggal lain.');
        }

        // 3. HITUNG TOTAL HARGA
        $date1 = Carbon::parse($checkIn);
        $date2 = Carbon::parse($checkOut);
        $durasiMalam = $date1->diffInDays($date2); // Menghitung selisih hari
        $totalPrice = $durasiMalam * $room->price;

        // 4. SIMPAN KE DATABASE (Tampung ke variabel $booking)
        $booking = $room->bookings()->create([
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'total_price' => $totalPrice,
            'status' => 'Pending',
        ]);

        // 5. REDIRECT KE HALAMAN KONFIRMASI
        return redirect()->route('bookings.confirmation', $booking->id);
    } // <-- Akhir dari fungsi store()

    // 6. TAMBAHKAN FUNGSI BARU INI DI BAWAH FUNGSI STORE()
    public function confirmation(Booking $booking)
    {
        return view('bookings.confirmation', compact('booking'));
    }
}