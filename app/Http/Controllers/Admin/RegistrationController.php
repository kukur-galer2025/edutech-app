<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Event; // Jangan lupa import model Event
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    /**
     * Menampilkan daftar semua pendaftaran (Pagination & Filter Lengkap).
     */
    public function index(Request $request)
    {
        // 1. Ambil semua event untuk dropdown filter
        $events = Event::orderBy('created_at', 'desc')->get();

        // 2. Mulai Query
        $query = Registration::with(['user', 'event'])->latest();

        // --- FILTER: By Event ---
        if ($request->has('event_id') && $request->event_id != '') {
            $query->where('event_id', $request->event_id);
        }

        // --- FILTER: By Status ---
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // --- FILTER: By Search (Nama Peserta / Email) ---
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // 3. Eksekusi Pagination (Append query string agar filter tidak hilang saat pindah hal)
        $registrations = $query->paginate(10)->withQueryString();

        return view('admin.registrations.index', compact('registrations', 'events'));
    }

    // ... method show dan update TETAP SAMA ...
    public function show($id)
    {
        $registration = Registration::with(['user', 'event'])->findOrFail($id);
        return view('admin.registrations.show', compact('registration'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:verified,rejected'
        ]);

        $registration = Registration::findOrFail($id);

        $registration->update([
            'status' => $request->action
        ]);

        $message = $request->action == 'verified' 
            ? 'Pendaftaran diterima. Peserta kini memiliki akses.' 
            : 'Pendaftaran ditolak.';

        return redirect()->route('admin.registrations.index')
            ->with('success', $message);
    }
}