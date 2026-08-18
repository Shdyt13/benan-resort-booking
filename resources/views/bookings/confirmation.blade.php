@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-16">
    <div class="bg-white p-8 rounded-lg shadow-xl border-t-4 border-resort">
        
        <div class="text-center mb-8">
            <!-- Ikon Centang -->
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                <svg class="h-10 w-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-extrabold text-gray-900">Booking Confirmed!</h1>
            <p class="text-gray-500 mt-2">Terima kasih, pesanan Anda telah kami terima.</p>
        </div>

        <div class="border-t border-b border-gray-200 py-6 mb-6">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Booking ID</p>
                    <p class="font-bold text-lg text-gray-800">#BIR-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Status</p>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                        {{ $booking->status }}
                    </span>
                </div>
                <div class="col-span-2 mt-4">
                    <p class="text-sm text-gray-500">Guest Information</p>
                    <p class="font-semibold text-gray-800">{{ $booking->customer_name }}</p>
                    <p class="text-gray-600">{{ $booking->customer_email }} | {{ $booking->customer_phone }}</p>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 p-6 rounded-md mb-8">
            <h3 class="font-bold text-gray-800 mb-4">Reservation Details</h3>
            
            <div class="flex justify-between mb-2">
                <span class="text-gray-600">Room:</span>
                <span class="font-semibold text-gray-800">{{ $booking->room->name }}</span>
            </div>
            <div class="flex justify-between mb-2">
                <span class="text-gray-600">Check-in:</span>
                <span class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($booking->check_in)->format('d F Y') }}</span>
            </div>
            <div class="flex justify-between mb-4">
                <span class="text-gray-600">Check-out:</span>
                <span class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($booking->check_out)->format('d F Y') }}</span>
            </div>
            
            <div class="border-t border-gray-300 pt-4 mt-2 flex justify-between items-center">
                <span class="font-bold text-gray-800">Total Price:</span>
                <span class="text-2xl font-bold text-resort-dark">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="text-center">
            <a href="/" class="text-resort hover:text-resort-dark font-medium underline">Return to Homepage</a>
        </div>

    </div>
</div>
@endsection