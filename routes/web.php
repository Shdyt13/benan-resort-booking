<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController; // PENTING: Import Controller-nya
use App\Http\Controllers\RoomController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

// Saat buka web ('/'), panggil fungsi 'index' di dalam HomeController
Route::get('/', [HomeController::class, 'index']);
// Rute untuk Halaman About
Route::view('/about', 'about')->name('about');

// Route dinamis dengan parameter {room}
Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');

// Route POST untuk memproses form
Route::post('/rooms/{room}/book', [BookingController::class, 'store'])->name('bookings.store');

// Route POST (yang sudah ada dari Phase 7)
Route::post('/rooms/{room}/book', [BookingController::class, 'store'])->name('bookings.store');

// Route GET BARU untuk halaman konfirmasi
Route::get('/bookings/{booking}/confirmation', [BookingController::class, 'confirmation'])->name('bookings.confirmation');

// Halaman Login (Tamu boleh akses) -> name('login') wajib agar Middleware tahu harus melempar ke mana jika user belum login
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');

// Halaman Tersembunyi (Hanya boleh diakses kalau SUDAH LOGIN)
// Kita menggunakan ->middleware('auth') sebagai Satpamnya
Route::middleware('auth')->group(function () {
    
    // Halaman Dashboard Admin (Untuk saat ini kita tampilkan teks biasa dulu sebagai tes)
    Route::get('/admin/dashboard', function () {
        return "Berhasil Login! Selamat datang di Dashboard Admin, " . auth()->user()->name . ". <br><br> <form action='/admin/logout' method='POST'>".csrf_field()."<button type='submit'>Logout</button></form>";
    })->name('admin.dashboard');

    Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');
});

Route::middleware('auth')->group(function () {
    
    // Halaman Dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // Rute untuk mengubah status booking (Gunakan PATCH untuk update data)
    Route::patch('/admin/bookings/{booking}/status', [AdminController::class, 'updateStatus'])->name('admin.bookings.update_status');
    
    // Logout
    Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');
});

// Rute untuk Menu Rooms (Menampilkan semua kamar)
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');

// Rute statis untuk Halaman Facilities
Route::view('/facilities', 'facilities')->name('facilities');

Route::view('/contact', 'contact')->name('contact');

// Halaman Simulasi Pembayaran
Route::get('/bookings/{booking}/payment', [App\Http\Controllers\BookingController::class, 'payment'])->name('bookings.payment');
// Proses Pembayaran (Ubah status ke Confirmed)
Route::post('/bookings/{booking}/payment', [App\Http\Controllers\BookingController::class, 'processPayment'])->name('bookings.process_payment');
// Halaman E-Ticket (Booking Card)
Route::get('/bookings/{booking}/e-ticket', [App\Http\Controllers\BookingController::class, 'eTicket'])->name('bookings.e_ticket');
