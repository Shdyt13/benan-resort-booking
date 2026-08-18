@extends('layouts.app')

@section('content')
<!-- Header Halaman -->
<div class="bg-resort-dark py-12">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold text-white">About Benan Island Resort</h1>
        <p class="text-resort-light mt-2">Menyatu dengan Alam, Merasakan Ketenangan</p>
    </div>
</div>

<!-- Konten About -->
<div class="max-w-7xl mx-auto px-4 py-16">
    <div class="md:flex md:items-center md:gap-12">
        <!-- Kolom Gambar -->
        <div class="md:w-1/2 mb-8 md:mb-0 relative">
            <div class="absolute inset-0 bg-resort rounded-lg transform translate-x-4 translate-y-4"></div>
            <img src="https://images.unsplash.com/photo-1540541338287-41700207dee6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Benan Island Nature" class="relative rounded-lg shadow-xl object-cover h-96 w-full z-10">
        </div>
        
        <!-- Kolom Teks -->
        <div class="md:w-1/2">
            <h2 class="text-3xl font-extrabold text-gray-800 mb-4">Surga Tersembunyi di Kepulauan Riau</h2>
            <p class="text-gray-600 mb-6 leading-relaxed text-lg">
                Tersembunyi di gugusan Kepulauan Riau yang memukau, Benan Island Resort menawarkan perpaduan sempurna antara keindahan alam yang belum tersentuh dan kenyamanan fasilitas modern. 
            </p>
            <p class="text-gray-600 mb-6 leading-relaxed text-lg">
                Sejak pertama kali dibuka, kami berkomitmen untuk melestarikan keaslian lingkungan sekitar. Resor kami dibangun dengan material ramah lingkungan yang mengedepankan kearifan lokal arsitektur melayu pesisir.
            </p>
            <p class="text-gray-600 mb-8 leading-relaxed text-lg">
                Dengan pasir putih yang lembut, air laut sebening kristal, serta terumbu karang yang eksotis, resor ini adalah surga bagi Anda yang mencari ketenangan sejati maupun petualangan bahari. Lepaskan penat Anda dan biarkan deburan ombak memulihkan jiwa.
            </p>
        </div>
    </div>
</div>
@endsection