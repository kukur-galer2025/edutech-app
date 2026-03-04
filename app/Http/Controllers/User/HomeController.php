<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan Landing Page Utama (Homepage).
     * Fokus pada Hero Section, About, dan cuplikan 3 event terbaru.
     */
    public function index()
    {
        // Mengambil 3 event terbaru untuk ditampilkan di section "Featured Events"
        // Menggunakan limit(3) agar loading halaman depan tetap ringan dan cepat
        $featuredEvents = Event::latest()->take(3)->get();

        // Mengarah ke resources/views/user/home.blade.php
        return view('user.home', compact('featuredEvents'));
    }
}