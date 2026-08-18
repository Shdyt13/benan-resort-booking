<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class AdminController extends Controller
{
    // 1. Menampilkan Dashboard dan Daftar Booking
    public function index()
    {
        // Ambil semua data booking, sertakan data kamar ('room'), urutkan dari yang terbaru (latest)
        $bookings = Booking::with('room')->latest()->get();
        
        return view('admin.dashboard', compact('bookings'));
    }

    // 2. Fungsi untuk mengubah status pesanan (Pending -> Confirmed, dll)
    public function updateStatus(Request $request, Booking $booking)
    {
        // Validasi agar status yang dikirim hanya boleh 4 kata ini
        $request->validate([
            'status' => 'required|in:Pending,Confirmed,Cancelled,Completed'
        ]);

        // Update kolom status di database
        $booking->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status booking #BIR-' . str_pad($booking->id, 4, '0', STR_PAD_LEFT) . ' berhasil diubah!');
    }
}