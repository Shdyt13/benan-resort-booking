<!-- Memanggil bingkai utama (app.blade.php) -->
@extends('layouts.app')

<!-- Mengisi lubang 'content' di bingkai utama -->
@section('content')

    <!-- ================= HERO SECTION ================= -->
    <section class="relative min-h-[680px] flex items-center bg-cover bg-center overflow-hidden"
        style="background-image: url('https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=1920&q=85');">

        <!-- Soft Overlay -->
        <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/30 to-black/60"></div>

        <!-- Decorative Gradient -->
        <div class="absolute inset-0 bg-gradient-to-r from-black/40 via-transparent to-transparent"></div>

        <div class="relative z-10 max-w-7xl mx-auto w-full px-6 lg:px-8">
            <div class="max-w-3xl">

                <!-- Small Label -->
                <div class="flex items-center gap-3 mb-6">
                    <span class="w-10 h-px bg-white/80"></span>
                    <span class="text-white/90 text-sm font-medium tracking-[0.25em] uppercase">
                        Benan Island Resort
                    </span>
                </div>

                <!-- Heading -->
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-semibold tracking-tight leading-tight text-white mb-6">
                    Menemukan Ketenangan
                    <span class="block font-light italic">
                        di Pulau Benan
                    </span>
                </h1>

                <!-- Description -->
                <p class="text-base sm:text-lg text-white/85 leading-relaxed max-w-2xl mb-10">
                    Rasakan pengalaman menginap yang tenang di tengah keindahan alam
                    Pulau Benan, dengan suasana tropis dan kenyamanan resort yang
                    dirancang untuk membuat Anda benar-benar beristirahat.
                </p>

                <!-- CTA -->
                <div class="flex flex-col sm:flex-row gap-4">

                    <a href="{{ route('rooms.index') }}"
                        class="inline-flex items-center justify-center gap-2
                               bg-white text-gray-900
                               hover:bg-gray-100
                               font-semibold
                               px-7 py-3.5
                               rounded-full
                               shadow-lg
                               transition-all duration-300
                               hover:-translate-y-0.5">

                        Explore Our Rooms

                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3">
                            </path>
                        </svg>
                    </a>

                    <a href="#rooms"
                        class="inline-flex items-center justify-center
                               border border-white/60
                               hover:bg-white/10
                               text-white
                               font-medium
                               px-7 py-3.5
                               rounded-full
                               transition-all duration-300">

                        Discover BIR
                    </a>

                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 text-white/70 hidden sm:block">
            <div class="flex flex-col items-center gap-2">
                <span class="text-[10px] uppercase tracking-[0.25em]">
                    Explore
                </span>

                <div class="w-px h-10 bg-white/50"></div>
            </div>
        </div>

    </section>
    <!-- ================= END HERO SECTION ================= -->


    <!-- ================= ROOMS SECTION ================= -->
    <section id="rooms" class="bg-stone-50 py-20 lg:py-24">

        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            <!-- Section Heading -->
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-12">

                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-8 h-px bg-resort"></span>

                        <span class="text-resort text-sm font-semibold tracking-[0.2em] uppercase">
                            Stay With Us
                        </span>
                    </div>

                    <h2 class="text-3xl sm:text-4xl font-semibold text-gray-900 tracking-tight">
                        Temukan Ruang untuk Beristirahat
                    </h2>

                    <p class="mt-4 text-gray-500 max-w-2xl leading-relaxed">
                        Pilihan akomodasi yang dirancang untuk memberikan kenyamanan
                        dan ketenangan selama Anda menikmati Pulau Benan.
                    </p>
                </div>

                <a href="{{ route('rooms.index') }}"
                    class="inline-flex items-center gap-2
                           text-resort-dark
                           font-semibold
                           hover:text-resort
                           transition-colors">

                    View All Rooms

                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3">
                        </path>
                    </svg>
                </a>

            </div>


            <!-- Room Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                @foreach($rooms as $room)

                <article
                    class="group bg-white rounded-2xl overflow-hidden
                           border border-gray-100
                           shadow-sm hover:shadow-xl
                           transition-all duration-500">

                    <!-- Image -->
                    <div class="relative h-64 overflow-hidden bg-gray-100">

                        <img
                            src="{{ $room->image_url }}"
                            alt="{{ $room->name }}"
                            class="w-full h-full object-cover
                                   transition-transform duration-700
                                   group-hover:scale-105">

                        <!-- Image Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>

                        <!-- Price -->
                        <div class="absolute bottom-4 left-4">

                            <div class="bg-white/95 backdrop-blur-sm
                                        px-4 py-2
                                        rounded-xl shadow-sm">

                                <p class="text-[11px] text-gray-500 uppercase tracking-wider">
                                    Starting from
                                </p>

                                <p class="text-lg font-bold text-gray-900">
                                    Rp {{ number_format($room->price, 0, ',', '.') }}
                                </p>

                            </div>

                        </div>

                    </div>


                    <!-- Content -->
                    <div class="p-6">

                        <!-- Room Name -->
                        <h3 class="text-xl font-semibold text-gray-900 mb-3">
                            {{ $room->name }}
                        </h3>

                        <!-- Description -->
                        <p class="text-sm text-gray-500 leading-relaxed line-clamp-2 mb-5">
                            {{ $room->description }}
                        </p>


                        <!-- Room Information -->
                        <div class="flex items-center justify-between
                                    border-t border-gray-100
                                    pt-5 mb-6">

                            <div class="flex items-center gap-2 text-gray-500">

                                <svg class="w-5 h-5 text-resort"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.7"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                    </path>

                                </svg>

                                <span class="text-sm">
                                    {{ $room->capacity }} Guests
                                </span>

                            </div>

                        </div>


                        <!-- Booking Button -->
                        <a href="{{ route('rooms.show', $room->id) }}"
                            class="flex items-center justify-center gap-2
                                   w-full
                                   bg-gray-900
                                   hover:bg-resort-dark
                                   text-white
                                   font-semibold
                                   py-3
                                   rounded-xl
                                   transition-all duration-300">

                            View Room

                            <svg class="w-4 h-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3">
                                </path>

                            </svg>

                        </a>

                    </div>

                </article>

                @endforeach

            </div>

        </div>

    </section>
    <!-- ================= END ROOMS SECTION ================= -->


    <!-- ================= PROMOS SECTION ================= -->
    <section class="bg-white py-20 lg:py-24">

        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            <!-- Heading -->
            <div class="text-center max-w-2xl mx-auto mb-14">

                <div class="flex justify-center items-center gap-3 mb-4">
                    <span class="w-8 h-px bg-resort"></span>

                    <span class="text-resort text-sm font-semibold tracking-[0.2em] uppercase">
                        Special Offers
                    </span>

                    <span class="w-8 h-px bg-resort"></span>
                </div>

                <h2 class="text-3xl sm:text-4xl font-semibold text-gray-900">
                    Promo & Penawaran Spesial
                </h2>

                <p class="text-gray-500 mt-4 leading-relaxed">
                    Nikmati pengalaman menginap yang lebih berkesan
                    dengan penawaran eksklusif dari Benan Island Resort.
                </p>

            </div>


            <!-- Promo Cards -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">


                <!-- Promo 1 -->
                <div class="group relative overflow-hidden
                            rounded-2xl
                            border border-gray-100
                            bg-stone-50
                            p-8
                            hover:shadow-lg
                            transition-all duration-300">

                    <div class="flex items-start gap-6">

                        <!-- Discount -->
                        <div class="flex-shrink-0
                                    w-20 h-20
                                    rounded-2xl
                                    bg-resort
                                    text-white
                                    flex flex-col
                                    items-center
                                    justify-center">

                            <span class="text-2xl font-bold">
                                20%
                            </span>

                            <span class="text-[10px] uppercase tracking-wider">
                                OFF
                            </span>

                        </div>


                        <div>

                            <p class="text-xs font-semibold text-resort uppercase tracking-widest mb-2">
                                Early Booking
                            </p>

                            <h3 class="text-xl font-semibold text-gray-900 mb-3">
                                Early Bird Getaway
                            </h3>

                            <p class="text-sm text-gray-500 leading-relaxed mb-5">
                                Pesan kamar minimal 30 hari sebelum kedatangan
                                dan nikmati penawaran khusus untuk pengalaman
                                menginap yang lebih hemat.
                            </p>

                            <a href="#"
                                class="inline-flex items-center gap-2
                                       text-sm font-semibold
                                       text-resort-dark
                                       hover:text-resort
                                       transition-colors">

                                Klaim Promo

                                <svg class="w-4 h-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3">
                                    </path>

                                </svg>

                            </a>

                        </div>

                    </div>

                </div>


                <!-- Promo 2 -->
                <div class="group relative overflow-hidden
                            rounded-2xl
                            border border-gray-100
                            bg-stone-50
                            p-8
                            hover:shadow-lg
                            transition-all duration-300">

                    <div class="flex items-start gap-6">

                        <!-- Icon -->
                        <div class="flex-shrink-0
                                    w-20 h-20
                                    rounded-2xl
                                    bg-rose-100
                                    text-rose-500
                                    flex items-center justify-center">

                            <svg class="w-8 h-8"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.5"
                                    d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 000-7.78z">
                                </path>

                            </svg>

                        </div>


                        <div>

                            <p class="text-xs font-semibold text-rose-500 uppercase tracking-widest mb-2">
                                Couple Experience
                            </p>

                            <h3 class="text-xl font-semibold text-gray-900 mb-3">
                                Romantic Escape
                            </h3>

                            <p class="text-sm text-gray-500 leading-relaxed mb-5">
                                Paket romantis dengan dekorasi kamar spesial
                                dan makan malam candlelight di tepi pantai
                                untuk menciptakan momen yang tak terlupakan.
                            </p>

                            <a href="#"
                                class="inline-flex items-center gap-2
                                       text-sm font-semibold
                                       text-rose-500
                                       hover:text-rose-600
                                       transition-colors">

                                Lihat Paket

                                <svg class="w-4 h-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3">
                                    </path>

                                </svg>

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>
    <!-- ================= END PROMOS SECTION ================= -->

@endsection