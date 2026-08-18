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

        // 4. SIMPAN KE DATABASE
        $booking = $room->bookings()->create([
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'total_price' => $totalPrice,
            'status' => 'Pending',
        ]);

        // 5. REDIRECT KE HALAMAN PEMBAYARAN (UBAH DI SINI)
        return redirect()->route('bookings.payment', $booking->id);
    }

    // 6. TAMBAHKAN FUNGSI BARU INI DI BAWAH FUNGSI STORE()
    public function confirmation(Booking $booking)
    {
        return view('bookings.confirmation', compact('booking'));
    }

    // Menampilkan Halaman Pembayaran
    public function payment(Booking $booking)
    {
        // Jika sudah lunas, langsung lempar ke E-Ticket
        if ($booking->status !== 'Pending') {
            return redirect()->route('bookings.e_ticket', $booking->id);
        }
        return view('bookings.payment', compact('booking'));
    }

    // Memproses Simulasi Pembayaran
    public function processPayment(Request $request, Booking $booking)
    {
        // Ubah status menjadi Confirmed (Lunas)
        $booking->update(['status' => 'Confirmed']);
        
        return redirect()->route('bookings.e_ticket', $booking->id)->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    // Menampilkan Halaman Kartu E-Ticket
    public function eTicket(Booking $booking)
    {
        return view('bookings.e_ticket', compact('booking'));
    }
}