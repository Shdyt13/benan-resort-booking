@extends('layouts.admin') <!-- Menggunakan bingkai admin -->

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h1 class="text-3xl font-bold text-gray-900">Manage Bookings</h1>
    <a href="/" target="_blank" class="text-blue-600 hover:underline text-sm">Lihat Website Utama &nearr;</a>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<!-- Tabel Booking -->
<div class="bg-white shadow-md rounded-lg overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID / Date</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Guest</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Room</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Check In/Out</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status & Action</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            
            @forelse($bookings as $booking)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="font-bold text-gray-900">#BIR-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</div>
                    <div class="text-xs text-gray-500">{{ $booking->created_at->format('d M Y') }}</div>
                </td>
                <td class="px-6 py-4">
                    <div class="font-medium text-gray-900">{{ $booking->customer_name }}</div>
                    <div class="text-sm text-gray-500">{{ $booking->customer_phone }}</div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-900">
                    {{ $booking->room->name }}
                </td>
                <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">
                    <span class="text-green-600 font-semibold">{{ $booking->check_in->format('d M') }}</span>
                    &rarr;
                    <span class="text-red-500 font-semibold">{{ $booking->check_out->format('d M') }}</span>
                </td>
                <td class="px-6 py-4 text-sm font-bold text-gray-900 whitespace-nowrap">
                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <!-- Form untuk mengubah status -->
                    <form action="{{ route('admin.bookings.update_status', $booking->id) }}" method="POST" class="flex items-center gap-2">
                        @csrf
                        @method('PATCH') <!-- Wajib untuk proses update -->
                        
                        <select name="status" class="text-sm border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 p-1">
                            <option value="Pending" {{ $booking->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Confirmed" {{ $booking->status == 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="Completed" {{ $booking->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                            <option value="Cancelled" {{ $booking->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        <button type="submit" class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs font-bold hover:bg-blue-200">Update</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-4 text-center text-gray-500">Belum ada data booking.</td>
            </tr>
            @endforelse

        </tbody>
    </table>
</div>
@endsection