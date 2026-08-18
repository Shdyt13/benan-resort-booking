@extends('layouts.app')

@section('title', 'Payment Gateway - Benan Island Resort')

@section('content')
<div class="bg-stone-50 py-16 min-h-screen">
    <div class="max-w-4xl mx-auto px-6 lg:px-8">
        
        <div class="text-center mb-10">
            <h1 class="text-3xl font-display text-gray-900 font-semibold mb-2">Selesaikan Pembayaran Anda</h1>
            <p class="text-gray-500">Booking ID: #BIR-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Rincian Pesanan (Kolom Kiri) -->
            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 sticky top-28">
                    <h3 class="font-semibold text-gray-900 mb-4 border-b pb-4">Rincian Pesanan</h3>
                    <div class="space-y-3 text-sm text-gray-600 mb-6">
                        <div class="flex justify-between">
                            <span>Tipe Kamar</span>
                            <span class="font-medium text-gray-900">{{ $booking->room->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Check-in</span>
                            <span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Check-out</span>
                            <span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Tamu</span>
                            <span class="font-medium text-gray-900">{{ $booking->customer_name }}</span>
                        </div>
                    </div>
                    <div class="border-t pt-4">
                        <div class="flex justify-between items-center">
                            <span class="font-medium text-gray-600">Total Pembayaran</span>
                            <span class="text-xl font-bold text-resort">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Metode Pembayaran (Kolom Kanan) -->
            <div class="lg:col-span-2">
                <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="font-semibold text-gray-900 mb-6">Pilih Metode Pembayaran</h3>
                    
                    <form action="{{ route('bookings.process_payment', $booking->id) }}" method="POST">
                        @csrf
                        
                        <div class="space-y-4 mb-8">
                            <!-- Opsi QRIS -->
                            <label class="flex items-center p-4 border rounded-xl cursor-pointer hover:bg-gray-50 transition border-resort bg-resort-light/20 relative">
                                <input type="radio" name="payment_method" value="qris" class="w-5 h-5 text-resort focus:ring-resort border-gray-300" checked>
                                <div class="ml-4 flex-grow">
                                    <span class="block font-semibold text-gray-900">QRIS (GoPay, OVO, Dana, dll)</span>
                                    <span class="block text-xs text-gray-500 mt-1">Scan kode QR secara instan</span>
                                </div>
                                <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center p-1">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/a/a2/Logo_QRIS.svg" alt="QRIS" class="max-w-full">
                                </div>
                            </label>

                            <!-- Opsi Virtual Account -->
                            <label class="flex items-center p-4 border rounded-xl cursor-pointer hover:bg-gray-50 transition border-gray-200">
                                <input type="radio" name="payment_method" value="va_bca" class="w-5 h-5 text-resort focus:ring-resort border-gray-300">
                                <div class="ml-4 flex-grow">
                                    <span class="block font-semibold text-gray-900">BCA Virtual Account</span>
                                    <span class="block text-xs text-gray-500 mt-1">Pembayaran otomatis terverifikasi</span>
                                </div>
                                <div class="text-blue-600 font-bold italic">BCA</div>
                            </label>
                            
                            <!-- Opsi Kartu Kredit -->
                            <label class="flex items-center p-4 border rounded-xl cursor-pointer hover:bg-gray-50 transition border-gray-200">
                                <input type="radio" name="payment_method" value="credit_card" class="w-5 h-5 text-resort focus:ring-resort border-gray-300">
                                <div class="ml-4 flex-grow">
                                    <span class="block font-semibold text-gray-900">Kartu Kredit / Debit</span>
                                    <span class="block text-xs text-gray-500 mt-1">Visa, Mastercard, JCB</span>
                                </div>
                                <div class="flex space-x-1">
                                    <div class="w-8 h-5 bg-blue-800 rounded"></div>
                                    <div class="w-8 h-5 bg-red-500 rounded text-center leading-none text-white text-[8px] font-bold">M</div>
                                </div>
                            </label>
                        </div>

                        <!-- Tombol Bayar Simulasi -->
                        <button type="submit" class="w-full bg-resort hover:bg-resort-dark text-white font-semibold py-4 rounded-xl shadow-lg transition-all duration-300 hover:-translate-y-1 flex justify-center items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            Bayar Sekarang (Simulasi)
                        </button>
                        <p class="text-center text-xs text-gray-400 mt-4">Transkasi ini dilindungi oleh enkripsi 256-bit.</p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection