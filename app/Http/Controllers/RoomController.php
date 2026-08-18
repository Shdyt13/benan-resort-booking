<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room; // Import Model Room

class RoomController extends Controller
{
    // Fitur Route Model Binding: Laravel otomatis mencari kamar berdasarkan URL
    public function show(Room $room) 
    {
        // Tampilkan halaman detail, bawa data $room yang diklik
        return view('rooms.show', compact('room'));
    }
}