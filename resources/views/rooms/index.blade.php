@extends('layouts.app')

@section('content')
<!-- Header Halaman -->
<div class="bg-resort-dark py-12">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold text-white">Our Accommodations</h1>
        <p class="text-resort-light mt-2">Temukan kenyamanan yang menyatu dengan keindahan alam Benan</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        
        @foreach($rooms as $room)
        <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 hover:shadow-xl transition-shadow duration-300 flex flex-col">
            <!-- Gambar Kamar -->
            <div class="h-56 bg-gray-200 overflow-hidden relative">
                <img src="{{ $room->image_url }}" alt="{{ $room->name }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                <div class="absolute top-4 right-4 bg-resort text-white text-sm font-bold px-3 py-1 rounded shadow-lg">
                    Rp {{ number_format($room->price, 0, ',', '.') }}
                </div>
            </div>
            
            <!-- Detail Kamar -->
            <div class="p-6 flex-grow flex flex-col justify-between">
                <div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $room->name }}</h3>
                    <p class="text-gray-600 mb-4 line-clamp-3">{{ $room->description }}</p>
                </div>
                
                <div>
                    <div class="flex items-center text-sm text-gray-500 mb-6 bg-gray-100 p-2 rounded">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Kapasitas Maksimal: {{ $room->capacity }} Orang
                    </div>
                    <a href="{{ route('rooms.show', $room->id) }}" class="block w-full text-center bg-resort hover:bg-resort-dark text-white font-semibold py-2 rounded transition">Lihat Detail & Booking</a>
                </div>
            </div>
        </div>
        @endforeach

    </div>
</div>
@endsection