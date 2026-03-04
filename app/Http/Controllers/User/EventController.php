<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Menampilkan Katalog Event Lengkap (Navlink: EVENT).
     * Mengarah ke: resources/views/user/events/index.blade.php
     */
    public function index(Request $request)
    {
        $query = Event::query();

        // Fitur Pencarian berdasarkan Judul atau Narasumber
        if ($request->has('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                  ->orWhere('speaker', 'like', '%' . $searchTerm . '%');
            });
        }

        // Pagination: Menampilkan 6 event per halaman
        $events = $query->latest()->paginate(6);

        return view('user.events.index', compact('events'));
    }

    /**
     * Menampilkan Detail Event secara spesifik.
     * Mengarah ke: resources/views/user/events/show.blade.php
     */
    public function show($id)
    {
        $event = Event::findOrFail($id);
        
        return view('user.events.show', compact('event'));
    }
}