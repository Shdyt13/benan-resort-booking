<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;

class RoomController extends Controller
{
    // Fungsi BARU: Menampilkan semua kamar di halaman menu "Rooms"
    public function index()
    {
        $rooms = Room::all();
        return view('rooms.index', compact('rooms'));
    }

    // Fungsi LAMA: Menampilkan detail 1 kamar
    public function show(Room $room) 
    {
        return view('rooms.show', compact('room'));
    }
}