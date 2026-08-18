@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">
    
    <!-- Tombol Kembali -->
    <a href="/" class="text-resort hover:text-resort-dark font-medium mb-6 inline-block">&larr; Back to Home</a>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <!-- KOLOM KIRI: Detail Kamar -->
        <div class="md:col-span-2">
            <!-- Foto Kamar (Placeholder) -->
            <div class="h-96 w-full rounded-lg mb-6 overflow-hidden shadow-md">
                <img src="{{ $room->image_url }}" alt="{{ $room->name }}" class="w-full h-full object-cover">
            </div>

            <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $room->name }}</h1>
            
            <div class="flex gap-4 mb-6">
                <span class="bg-resort-light text-resort-dark px-3 py-1 rounded font-semibold">Rp {{ number_format($room->price, 0, ',', '.') }} / Malam</span>
                <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded">Maks. {{ $room->capacity }} Orang</span>
            </div>

            <h3 class="text-xl font-bold text-gray-800 mb-2">Description</h3>
            <p class="text-gray-600 mb-6 leading-relaxed">{{ $room->description }}</p>
            
            <h3 class="text-xl font-bold text-gray-800 mb-2">Facilities</h3>
            <ul class="list-disc list-inside text-gray-600">
                <li>Air Conditioning</li>
                <li>Free Wi-Fi</li>
                <li>Ocean View Balcony</li>
                <li>Breakfast Included</li>
            </ul>
        </div>

        <!-- KOLOM KANAN: Form Booking -->
        <div class="bg-white p-6 rounded-lg shadow-lg border border-gray-100 h-fit">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Book this Room</h2>
            
            <!-- Tempat memunculkan pesan error/sukses dari Controller -->
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif
            
            <!-- Tambahkan action ke route bookings.store -->
            <form action="{{ route('bookings.store', $room->id) }}" method="POST">
                @csrf 
                
                <!-- ... (Input tanggal dan data diri biarkan sama persis seperti sebelumnya) ... -->
                <!-- Input Tanggal -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Check-in</label>
                        <input type="date" name="check_in" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-resort" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Check-out</label>
                        <input type="date" name="check_out" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-resort" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Full Name</label>
                    <input type="text" name="customer_name" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-resort" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Email Address</label>
                    <input type="email" name="customer_email" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-resort" required>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Phone Number</label>
                    <input type="text" name="customer_phone" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-resort" required>
                </div>
                
                <!-- UBAH type="button" menjadi type="submit" -->
                <button type="submit" class="w-full bg-resort hover:bg-resort-dark text-white font-bold py-3 px-4 rounded transition duration-300">
                    Check Availability & Book
                </button>
            </form>
        </div>
    </div>
</div>
@endsection