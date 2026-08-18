<!-- Memanggil bingkai utama (app.blade.php) -->
@extends('layouts.app')

<!-- Mengisi lubang 'content' di bingkai utama -->
@section('content')
    
    <!-- ================= HERO SECTION (WITH BACKGROUND) ================= -->
    <div class="relative py-32 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1519046904884-53103b34b206?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
        <!-- Overlay gelap transparan -->
        <div class="absolute inset-0 bg-black bg-opacity-40"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 text-center z-10">
            <h1 class="text-5xl font-extrabold text-white mb-6 drop-shadow-lg">
                Escape to Paradise
            </h1>
            <p class="text-xl text-gray-100 mb-10 max-w-2xl mx-auto drop-shadow-md font-medium">
                Rasakan keindahan alam Pulau Benan dengan fasilitas resort terbaik. Tempat sempurna untuk bersantai dan menjauh dari hiruk-pikuk kota.
            </p>
            <a href="#rooms" class="bg-resort hover:bg-resort-dark text-white font-bold py-3 px-8 rounded-full shadow-lg transition duration-300 border-2 border-resort">
                Book Your Stay
            </a>
        </div>
    </div>
    <!-- ================= END HERO SECTION ================= -->
    
    <!-- Featured Rooms Section -->
    <div class="max-w-7xl mx-auto px-4 py-16">
        <h2 class="text-3xl font-bold text-center text-resort-dark mb-10">Our Rooms</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- MULAI PERULANGAN BLADE -->
            @foreach($rooms as $room)
            <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 hover:shadow-xl transition-shadow duration-300">
                
                <div class="h-48 bg-gray-200 overflow-hidden relative">
                    <!-- Memanggil image_url dari database -->
                    <img src="{{ $room->image_url }}" alt="{{ $room->name }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                    <!-- Label Harga nempel di gambar -->
                    <div class="absolute top-4 right-4 bg-resort text-white text-sm font-bold px-3 py-1 rounded shadow-lg">
                        Rp {{ number_format($room->price, 0, ',', '.') }}
                    </div>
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

    <!-- ================= PROMOS SECTION ================= -->
    <div class="bg-resort-light py-16 border-t border-blue-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-resort-dark">Promo & Penawaran Spesial</h2>
                <p class="text-gray-600 mt-4">Jadikan liburan Anda lebih berkesan dan hemat dengan paket eksklusif kami.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Promo 1: Early Bird -->
                <div class="bg-white rounded-lg shadow-md flex overflow-hidden border border-gray-200 hover:shadow-lg transition-shadow">
                    <div class="w-1/3 bg-resort text-white flex flex-col justify-center items-center p-4">
                        <span class="text-3xl font-black">20%</span>
                        <span class="text-xs font-bold uppercase tracking-widest mt-1">Diskon</span>
                    </div>
                    <div class="w-2/3 p-6 flex flex-col justify-center">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Early Bird Getaway</h3>
                        <p class="text-gray-600 text-sm mb-4">Pesan kamar Anda minimal 30 hari sebelum kedatangan dan nikmati diskon khusus untuk semua tipe kamar.</p>
                        <a href="#" class="text-resort text-sm font-bold hover:underline">Klaim Promo Ini</a>
                    </div>
                </div>

                <!-- Promo 2: Honeymoon -->
                <div class="bg-white rounded-lg shadow-md flex overflow-hidden border border-gray-200 hover:shadow-lg transition-shadow">
                    <div class="w-1/3 bg-pink-500 text-white flex flex-col justify-center items-center p-4 text-center">
                        <svg class="w-8 h-8 mb-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path></svg>
                        <span class="text-xs font-bold uppercase tracking-widest">Honeymoon</span>
                    </div>
                    <div class="w-2/3 p-6 flex flex-col justify-center">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Romantic Escape</h3>
                        <p class="text-gray-600 text-sm mb-4">Paket romantis lengkap dengan dekorasi kamar spesial dan makan malam *candlelight* di tepi pantai untuk berdua.</p>
                        <a href="#" class="text-pink-500 text-sm font-bold hover:underline">Lihat Detail Paket</a>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    <!-- ================= END PROMOS SECTION ================= -->
@endsection