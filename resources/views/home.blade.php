<!-- Memanggil bingkai utama (app.blade.php) -->
@extends('layouts.app')

<!-- Mengisi lubang 'content' di bingkai utama -->
@section('content')
    
    <!-- Hero Section -->
    <div class="bg-resort-light py-20">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-5xl font-extrabold text-resort-dark mb-6">
                Escape to Paradise
            </h1>
            <p class="text-xl text-gray-600 mb-10 max-w-2xl mx-auto">
                Rasakan keindahan alam Pulau Benan dengan fasilitas resort terbaik. Tempat sempurna untuk bersantai dan menjauh dari hiruk-pikuk kota.
            </p>
            <a href="#" class="bg-resort hover:bg-resort-dark text-white font-bold py-3 px-8 rounded-full shadow-lg transition duration-300">
                Book Your Stay
            </a>
        </div>
    </div>
    
    <!-- Featured Rooms Section -->
    <div class="max-w-7xl mx-auto px-4 py-16">
        <h2 class="text-3xl font-bold text-center text-resort-dark mb-10">Our Rooms</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- MULAI PERULANGAN BLADE -->
            @foreach($rooms as $room)
            <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 hover:shadow-xl transition-shadow duration-300">
                <!-- Placeholder Gambar Sementara -->
                <div class="h-48 bg-gray-300 flex items-center justify-center text-gray-500">
                    <span class="font-medium">[Foto Kamar Nanti]</span>
                </div>
                
                <!-- Detail Kamar -->
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $room->name }}</h3>
                    <p class="text-gray-600 mb-4 line-clamp-2">{{ $room->description }}</p>
                    
                    <div class="flex justify-between items-center mb-6">
                        <!-- Format harga menjadi format Rupiah -->
                        <span class="text-resort-dark font-bold text-lg">Rp {{ number_format($room->price, 0, ',', '.') }}</span>
                        <span class="text-sm text-gray-500 bg-gray-100 px-2 py-1 rounded">Kapasitas: {{ $room->capacity }} Orang</span>
                    </div>
                    
                    <a href="{{ route('rooms.show', $room->id) }}" class="block w-full text-center bg-resort hover:bg-resort-dark text-white font-semibold py-2 rounded transition">Book Now</a>
                </div>
            </div>
            @endforeach
            <!-- SELESAI PERULANGAN -->
            
        </div>
    </div>

@endsection