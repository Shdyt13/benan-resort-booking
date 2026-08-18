@extends('layouts.app')

@section('content')
<!-- Header Halaman -->
<div class="bg-resort-dark py-12">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold text-white">Resort Facilities & Activities</h1>
        <p class="text-resort-light mt-2">Nikmati pengalaman liburan tanpa batas di Benan Island</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
        
        <!-- Fasilitas 1 -->
        <div class="flex flex-col md:flex-row bg-white rounded-lg shadow-lg overflow-hidden border border-gray-100">
            <div class="md:w-2/5 h-64 md:h-auto">
                <img src="https://images.unsplash.com/photo-1544148103-0773bf10d330?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Restaurant" class="w-full h-full object-cover">
            </div>
            <div class="p-6 md:w-3/5 flex flex-col justify-center">
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Ocean View Restaurant</h3>
                <p class="text-gray-600 mb-4">Sajian kuliner khas Melayu pesisir dan *seafood* segar tangkapan nelayan lokal, disajikan dengan pemandangan laut yang menakjubkan.</p>
                <span class="text-resort font-semibold text-sm">Buka: 07.00 - 22.00 WIB</span>
            </div>
        </div>

        <!-- Fasilitas 2 -->
        <div class="flex flex-col md:flex-row bg-white rounded-lg shadow-lg overflow-hidden border border-gray-100">
            <div class="md:w-2/5 h-64 md:h-auto">
                <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Diving" class="w-full h-full object-cover">
            </div>
            <div class="p-6 md:w-3/5 flex flex-col justify-center">
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Snorkeling & Diving Center</h3>
                <p class="text-gray-600 mb-4">Jelajahi surga bawah laut Benan. Kami menyediakan penyewaan alat lengkap dan instruktur bersertifikat untuk pengalaman menyelam Anda.</p>
                <span class="text-resort font-semibold text-sm">Tersedia Paket Pemula & Profesional</span>
            </div>
        </div>

        <!-- Fasilitas 3 -->
        <div class="flex flex-col md:flex-row bg-white rounded-lg shadow-lg overflow-hidden border border-gray-100">
            <div class="md:w-2/5 h-64 md:h-auto">
                <img src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Spa" class="w-full h-full object-cover">
            </div>
            <div class="p-6 md:w-3/5 flex flex-col justify-center">
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Traditional Spa</h3>
                <p class="text-gray-600 mb-4">Kembalikan kesegaran tubuh Anda dengan pijatan tradisional menggunakan rempah-rempah alami pilihan di gazebo terbuka pinggir pantai.</p>
                <span class="text-resort font-semibold text-sm">Reservasi H-1 Diperlukan</span>
            </div>
        </div>

        <!-- Fasilitas 4 -->
        <div class="flex flex-col md:flex-row bg-white rounded-lg shadow-lg overflow-hidden border border-gray-100">
            <div class="md:w-2/5 h-64 md:h-auto">
                <img src="https://images.unsplash.com/photo-1499793983690-e29da59ef1c2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Private Beach" class="w-full h-full object-cover">
            </div>
            <div class="p-6 md:w-3/5 flex flex-col justify-center">
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Private White Sand Beach</h3>
                <p class="text-gray-600 mb-4">Nikmati hamparan pasir putih pribadi tanpa gangguan. Tersedia kursi berjemur, gazebo, dan ayunan estetik untuk bersantai.</p>
                <span class="text-resort font-semibold text-sm">Eksklusif untuk Tamu Resort</span>
            </div>
        </div>

    </div>
</div>
@endsection