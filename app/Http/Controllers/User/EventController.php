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

    /**
     * Menampilkan Kalender Jadwal Event.
     * Mengarah ke: resources/views/user/events/jadwal.blade.php
     */
    public function jadwal()
    {
        // Ambil semua event yang memiliki tanggal mulai
        $events = Event::whereNotNull('start_time')->get();
        $kalender_events = [];

        foreach ($events as $event) {
            $kalender_events[] = [
                'title' => $event->title,
                // Format ISO8601 standar FullCalendar (YYYY-MM-DDTHH:MM:SS)
                'start' => $event->start_time->format('Y-m-d\TH:i:s'), 
                'end'   => $event->end_time ? $event->end_time->format('Y-m-d\TH:i:s') : null,
                'url'   => route('event.show', $event->id),
                'backgroundColor' => '#4f46e5', // Warna ungu tema Edutech (ems)
                'borderColor'     => '#4f46e5',
            ];
        }

        return view('user.events.jadwal', compact('kalender_events'));
    }
}