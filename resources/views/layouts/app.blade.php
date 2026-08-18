<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Benan Island Resort</title>
    
    <!-- Memanggil Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Konfigurasi warna khusus (Tropical Aesthetic) -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        resort: {
                            light: '#e0f2fe', // Biru muda
                            DEFAULT: '#0284c7', // Biru laut
                            dark: '#075985', // Biru tua
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans flex flex-col min-h-screen">

    <!-- NAVBAR (Bagian Atas) -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex-shrink-0">
                    <a href="/" class="text-2xl font-bold text-resort-dark">Benan Island Resort</a>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="/" class="text-gray-600 hover:text-resort font-medium">Home</a>
                    <a href="{{ route('about') }}" class="text-gray-600 hover:text-resort font-medium">About</a>
                    <a href="{{ route('rooms.index') }}" class="text-gray-600 hover:text-resort font-medium">Rooms</a>
                    <a href="{{ route('facilities') }}" class="text-gray-600 hover:text-resort font-medium">Facilities</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- KONTEN DINAMIS (Lubang Kosong) -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- FOOTER (Bagian Bawah) -->
    <footer class="bg-resort-dark text-white text-center py-6 mt-10">
        <p>&copy; {{ date('Y') }} Benan Island Resort. All rights reserved.</p>
    </footer>

</body>
</html>