@extends('layouts.app')

@section('content')
<!-- Header Halaman -->
<div class="bg-resort-dark py-12">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold text-white">Hubungi Kami</h1>
        <p class="text-resort-light mt-2">Kami siap membantu mewujudkan liburan impian Anda di Benan</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
        
        <!-- Informasi Kontak -->
        <div class="bg-white p-8 rounded-lg shadow-lg border border-gray-100">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Informasi Kontak</h2>
            <p class="text-gray-600 mb-8">Punya pertanyaan mengenai fasilitas, ketersediaan kamar, atau paket promo? Jangan ragu untuk menghubungi kami melalui jalur di bawah ini.</p>
            
            <div class="space-y-6">
                <!-- WhatsApp -->
                <a href="https://wa.me/6281234567890" target="_blank" class="flex items-center p-4 bg-green-50 hover:bg-green-100 rounded-lg transition">
                    <div class="bg-green-500 p-3 rounded-full text-white mr-4">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564c.173.087.289.129.332.202.043.073.043.423-.101.827z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800">WhatsApp</h4>
                        <p class="text-green-600 font-medium">+62 812-3456-7890</p>
                    </div>
                </a>

                <!-- Email -->
                <a href="mailto:info@benanresort.com" class="flex items-center p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                    <div class="bg-resort p-3 rounded-full text-white mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800">Email Address</h4>
                        <p class="text-resort-dark font-medium">info@benanresort.com</p>
                    </div>
                </a>

                <!-- Website / Company Profile -->
                <a href="https://benanresort.com" target="_blank" class="flex items-center p-4 bg-gray-50 hover:bg-gray-100 rounded-lg transition">
                    <div class="bg-gray-600 p-3 rounded-full text-white mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800">Company Profile</h4>
                        <p class="text-gray-600 font-medium">www.benanresort.com</p>
                    </div>
                </a>
            </div>
            
            <!-- Social Media -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <h4 class="font-bold text-gray-800 mb-4">Ikuti Kami di Sosial Media</h4>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-pink-600 transition"><span class="font-bold">Instagram</span></a>
                    <a href="#" class="text-gray-400 hover:text-blue-600 transition"><span class="font-bold">Facebook</span></a>
                    <a href="#" class="text-gray-400 hover:text-black transition"><span class="font-bold">TikTok</span></a>
                </div>
            </div>
        </div>

        <!-- Kolom Peta -->
        <div class="h-full min-h-[400px] rounded-lg overflow-hidden shadow-lg border border-gray-100">
            <!-- Peta Google Maps Embed (Koordinat Pulau Benan) -->
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15959.088365636302!2d104.45330395!3d-0.45781665!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e2764b855555555%3A0x1234567890abcdef!2sPulau%20Benan%2C%20Kabupaten%20Lingga%2C%20Kepulauan%20Riau!5e0!3m2!1sid!2sid!4v1680000000000!5m2!1sid!2sid" 
                width="100%" 
                height="100%" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

    </div>
</div>
@endsection