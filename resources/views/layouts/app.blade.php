<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Benan Island Resort')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Tailwind Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        resort: {
                            light: '#E8F3F1',
                            DEFAULT: '#2F7D73',
                            dark: '#245F58',
                            darker: '#193F3A',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .font-display { font-family: 'Playfair Display', serif; }
        html { scroll-behavior: smooth; }
    </style>
</head>

<body class="bg-stone-50 text-gray-800 flex flex-col min-h-screen">

    <!-- ========================================================= -->
    <!-- TOP NAVIGATION -->
    <!-- ========================================================= -->
    <nav class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100 relative">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between h-[76px]">

                <!-- LOGO -->
                <div class="flex-shrink-0">
                    <a href="/" class="group flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-resort-light flex items-center justify-center group-hover:bg-resort transition-colors duration-300">
                            <svg class="w-5 h-5 text-resort group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21a9 9 0 100-18 9 9 0 000 18z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7.5 14.5c1.5-2 3-3 4.5-3s3 .5 4.5 2" />
                            </svg>
                        </div>
                        <div class="hidden sm:block">
                            <div class="font-display text-xl text-gray-900 leading-none">Benan Island</div>
                            <div class="text-[10px] tracking-[0.25em] uppercase text-resort mt-1">Resort</div>
                        </div>
                    </a>
                </div>

                <!-- DESKTOP NAVIGATION -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="/" class="relative text-sm font-medium text-gray-600 hover:text-resort transition-colors duration-300 group">Home
                        <span class="absolute -bottom-2 left-0 w-0 h-px bg-resort group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="{{ route('about') }}" class="relative text-sm font-medium text-gray-600 hover:text-resort transition-colors duration-300 group">About
                        <span class="absolute -bottom-2 left-0 w-0 h-px bg-resort group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="{{ route('rooms.index') }}" class="relative text-sm font-medium text-gray-600 hover:text-resort transition-colors duration-300 group">Rooms
                        <span class="absolute -bottom-2 left-0 w-0 h-px bg-resort group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="{{ route('facilities') }}" class="relative text-sm font-medium text-gray-600 hover:text-resort transition-colors duration-300 group">Facilities
                        <span class="absolute -bottom-2 left-0 w-0 h-px bg-resort group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="{{ route('contact') }}" class="relative text-sm font-medium text-gray-600 hover:text-resort transition-colors duration-300 group">Contact
                        <span class="absolute -bottom-2 left-0 w-0 h-px bg-resort group-hover:w-full transition-all duration-300"></span>
                    </a>
                </div>

                <!-- BOOK NOW CTA (Desktop) -->
                <div class="hidden md:block">
                    <a href="{{ route('rooms.index') }}" class="inline-flex items-center gap-2 bg-resort hover:bg-resort-dark text-white text-sm font-semibold px-5 py-2.5 rounded-full transition-all duration-300 hover:-translate-y-0.5 shadow-sm hover:shadow-md">
                        Book Your Stay
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>

                <!-- MOBILE MENU BUTTON (Diperbarui dengan ID) -->
                <button id="mobile-btn" type="button" class="md:hidden w-10 h-10 flex items-center justify-center rounded-lg text-gray-600 hover:bg-gray-100 transition focus:outline-none">
                    <!-- Icon Hamburger -->
                    <svg id="icon-menu" class="w-6 h-6 block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <!-- Icon Close (X) -->
                    <svg id="icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- MOBILE MENU PANEL (Tambahan Baru) -->
        <!-- ========================================================= -->
        <div id="mobile-menu" class="hidden md:hidden absolute top-[76px] left-0 w-full bg-white border-b border-gray-100 shadow-xl origin-top transition-all duration-300">
            <div class="px-6 py-6 flex flex-col space-y-2">
                <a href="/" class="px-4 py-3 text-base font-medium text-gray-800 rounded-xl hover:bg-resort-light hover:text-resort transition">Home</a>
                <a href="{{ route('about') }}" class="px-4 py-3 text-base font-medium text-gray-800 rounded-xl hover:bg-resort-light hover:text-resort transition">About Us</a>
                <a href="{{ route('rooms.index') }}" class="px-4 py-3 text-base font-medium text-gray-800 rounded-xl hover:bg-resort-light hover:text-resort transition">Our Rooms</a>
                <a href="{{ route('facilities') }}" class="px-4 py-3 text-base font-medium text-gray-800 rounded-xl hover:bg-resort-light hover:text-resort transition">Facilities</a>
                <a href="{{ route('contact') }}" class="px-4 py-3 text-base font-medium text-gray-800 rounded-xl hover:bg-resort-light hover:text-resort transition">Contact</a>
                
                <div class="pt-4 mt-2 border-t border-gray-100">
                    <a href="{{ route('rooms.index') }}" class="flex items-center justify-center gap-2 w-full bg-resort hover:bg-resort-dark text-white text-base font-semibold px-5 py-3.5 rounded-xl transition-all shadow-md">
                        Book Your Stay
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- ========================================================= -->
    <!-- MAIN CONTENT -->
    <!-- ========================================================= -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- ========================================================= -->
    <!-- FOOTER -->
    <!-- ========================================================= -->
    <footer class="bg-resort-darker text-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                
                <!-- BRAND -->
                <div class="lg:col-span-2">
                    <div class="font-display text-3xl mb-4">Benan Island Resort</div>
                    <p class="text-white/60 leading-relaxed max-w-md text-sm">
                        Tempat untuk memperlambat langkah, menikmati keindahan alam Pulau Benan, dan menciptakan momen yang berkesan bersama orang-orang terdekat.
                    </p>
                    <div class="flex items-start gap-3 mt-6 text-white/60">
                        <svg class="w-5 h-5 text-resort-light flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21s8-4.5 8-10a8 8 0 10-16 0c0 5.5 8 10 8 10z" />
                            <circle cx="12" cy="11" r="2.5" stroke-width="1.5" />
                        </svg>
                        <span class="text-sm leading-relaxed">Pulau Benan, Kepulauan Riau<br>Indonesia</span>
                    </div>
                </div>

                <!-- NAVIGATION -->
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-[0.15em] text-white mb-5">Explore</h3>
                    <ul class="space-y-3 text-sm">
                        <li><a href="/" class="text-white/60 hover:text-white transition">Home</a></li>
                        <li><a href="{{ route('about') }}" class="text-white/60 hover:text-white transition">About Us</a></li>
                        <li><a href="{{ route('rooms.index') }}" class="text-white/60 hover:text-white transition">Our Rooms</a></li>
                        <li><a href="{{ route('facilities') }}" class="text-white/60 hover:text-white transition">Facilities</a></li>
                        <li><a href="{{ route('contact') }}" class="text-white/60 hover:text-white transition">Contact</a></li>
                    </ul>
                </div>

                <!-- CONTACT -->
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-[0.15em] text-white mb-5">Contact</h3>
                    <div class="space-y-4 text-sm text-white/60">
                        <p>Untuk informasi reservasi, silakan hubungi tim kami.</p>
                        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 text-resort-light hover:text-white font-medium transition">
                            Get in Touch
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row justify-between items-center gap-3 py-6">
                    <p class="text-xs text-white/40">&copy; {{ date('Y') }} Benan Island Resort. All rights reserved.</p>
                    <p class="text-xs text-white/40">Crafted for a tropical escape.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- SCRIPT UNTUK MOBILE MENU -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('mobile-btn');
            const menu = document.getElementById('mobile-menu');
            const iconMenu = document.getElementById('icon-menu');
            const iconClose = document.getElementById('icon-close');

            btn.addEventListener('click', function () {
                // Tampilkan atau sembunyikan menu
                menu.classList.toggle('hidden');
                
                // Ganti icon dari Garis Tiga (Hamburger) ke Tanda Silang (X)
                iconMenu.classList.toggle('hidden');
                iconMenu.classList.toggle('block');
                iconClose.classList.toggle('hidden');
                iconClose.classList.toggle('block');
            });
        });
    </script>
</body>
</html>