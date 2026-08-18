<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room; // PENTING: Import model Room agar dikenali

class HomeController extends Controller
{
    public function index()
    {
        // 1. Ambil semua data kamar dari database
        $rooms = Room::all();
        
        // 2. Tampilkan view 'home', dan bawa data $rooms ke dalam view tersebut
        return view('home', compact('rooms'));
    }
}