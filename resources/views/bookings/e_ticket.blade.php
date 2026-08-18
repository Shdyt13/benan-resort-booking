@extends('layouts.app')

@section('title', 'E-Ticket - Benan Island Resort')

@section('content')
<div class="bg-gray-100 py-16 min-h-screen flex items-center justify-center">
    <div class="max-w-2xl w-full px-4">
        
        @if(session('success'))
            <div class="text-center mb-6">
                <span class="inline-flex items-center gap-2 bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold shadow-sm">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                    {{ session('success') }}
                </span>
            </div>
        @endif

        <!-- Card E-Ticket (DIBERI ID "ticket-container" UNTUK DIPOTRET) -->
        <div id="ticket-container" class="bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col md:flex-row relative">
            
            <!-- Aksen Kiri -->
            <div class="bg-resort w-full md:w-32 p-6 flex md:flex-col items-center justify-between text-white relative">
                <div class="font-display font-bold text-xl writing-mode-vertical md:rotate-180 transform hidden md:block" style="writing-mode: vertical-rl;">
                    BOARDING PASS
                </div>
                <div class="md:hidden font-display font-bold text-lg">E-TICKET</div>
                <svg class="w-8 h-8 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21a9 9 0 100-18 9 9 0 000 18z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7.5 14.5c1.5-2 3-3 4.5-3s3 .5 4.5 2" /></svg>
            </div>

            <!-- Informasi Tiket -->
            <div class="p-8 w-full md:w-2/3 relative">
                <!-- Watermark -->
                <div class="absolute inset-0 flex items-center justify-center opacity-5 pointer-events-none">
                    <div class="font-display text-8xl font-black rotate-12">BIR</div>
                </div>

                <div class="flex justify-between items-start mb-8 relative z-10">
                    <div>
                        <h2 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Guest Name</h2>
                        <p class="text-xl font-bold text-gray-900">{{ $booking->customer_name }}</p>
                    </div>
                    <div class="text-right">
                        <h2 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Booking ID</h2>
                        <p class="text-lg font-mono font-bold text-resort">#BIR-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</p>
                    </div>
                </div>

                <div class="mb-8 relative z-10">
                    <h2 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Room Type</h2>
                    <p class="text-lg font-medium text-gray-900">{{ $booking->room->name }}</p>
                </div>

                <div class="flex justify-between items-center relative z-10">
                    <div>
                        <h2 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Check In</h2>
                        <p class="text-lg font-bold text-gray-900">{{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}</p>
                        <p class="text-xs text-gray-500">Mulai 14:00 WIB</p>
                    </div>
                    
                    <div class="flex flex-col items-center px-4">
                        <div class="w-12 h-px bg-gray-300 mb-1"></div>
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        <div class="w-12 h-px bg-gray-300 mt-1"></div>
                    </div>

                    <div class="text-right">
                        <h2 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Check Out</h2>
                        <p class="text-lg font-bold text-gray-900">{{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}</p>
                        <p class="text-xs text-gray-500">Maks. 12:00 WIB</p>
                    </div>
                </div>
            </div>

            <!-- Garis Putus-putus -->
            <div class="hidden md:block border-l-2 border-dashed border-gray-200 relative">
                <div class="absolute -top-3 -left-3 w-6 h-6 bg-gray-100 rounded-full"></div>
                <div class="absolute -bottom-3 -left-3 w-6 h-6 bg-gray-100 rounded-full"></div>
            </div>
            
            <div class="md:hidden border-t-2 border-dashed border-gray-200 relative w-full h-1">
                <div class="absolute -left-3 -top-3 w-6 h-6 bg-gray-100 rounded-full"></div>
                <div class="absolute -right-3 -top-3 w-6 h-6 bg-gray-100 rounded-full"></div>
            </div>

            <!-- Bagian Barcode -->
            <div class="p-8 md:w-1/3 bg-gray-50 flex flex-col items-center justify-center border-l border-gray-100 relative z-10">
                <p class="text-xs font-bold text-gray-500 mb-4 text-center">Tunjukkan QR saat Resepsionis</p>
                
                <!-- QR Code (crossorigin="anonymous" penting agar html2canvas bisa memotret gambar dari luar web kita) -->
                <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-200 mb-4">
                    <img crossorigin="anonymous" src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=BIR-{{ $booking->id }}-{{ $booking->customer_name }}" alt="QR Code" class="w-32 h-32">
                </div>
                
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                    PAID / LUNAS
                </span>
            </div>

        </div>

        <!-- Tombol Aksi -->
        <div class="mt-8 flex flex-col sm:flex-row justify-center gap-4">
            <!-- Tombol yang memanggil fungsi JavaScript downloadTicket() -->
            <button id="download-btn" onclick="downloadTicket()" class="inline-flex items-center justify-center gap-2 bg-gray-900 hover:bg-gray-800 text-white font-semibold py-3 px-8 rounded-xl transition shadow-md">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                <span id="download-text">Download E-Ticket (.png)</span>
            </button>
            <a href="/" class="inline-flex items-center justify-center bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 font-semibold py-3 px-8 rounded-xl transition shadow-sm">
                Kembali ke Beranda
            </a>
        </div>

    </div>
</div>

<!-- Mengambil library html2canvas -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
    function downloadTicket() {
        // Ambil elemen HTML yang ingin dijadikan gambar
        const ticketElement = document.getElementById('ticket-container');
        const downloadText = document.getElementById('download-text');
        
        // Ubah teks tombol sementara saat proses
        const originalText = downloadText.innerText;
        downloadText.innerText = 'Memproses...';

        // Opsi html2canvas
        const options = {
            scale: 2, // Kualitas gambar lebih tajam (2x resolusi layar)
            useCORS: true, // Mengizinkan pengambilan gambar dari API QR code
            backgroundColor: '#ffffff' // Pastikan background putih
        };

        // Proses HTML menjadi Canvas
        html2canvas(ticketElement, options).then(canvas => {
            // Ubah Canvas menjadi Data URL gambar format PNG
            const imgData = canvas.toDataURL('image/png');
            
            // Buat elemen link (a) semu untuk memicu download
            const link = document.createElement('a');
            link.download = 'BIR_ETicket_{{ $booking->id }}.png';
            link.href = imgData;
            link.click(); // Klik secara otomatis

            // Kembalikan tulisan tombol
            downloadText.innerText = originalText;
        }).catch(err => {
            console.error('Error generating image:', err);
            alert('Maaf, gagal mengunduh tiket. Silakan coba lagi.');
            downloadText.innerText = originalText;
        });
    }
</script>
@endsection