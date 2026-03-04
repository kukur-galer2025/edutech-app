<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::latest()->paginate(10);
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        // Mengambil data bank untuk checkbox metode pembayaran
        $banks = BankAccount::all();
        return view('admin.events.create', compact('banks'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Data (SUDAH TIDAK ADA VALIDASI SPEAKER)
        $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'required|string',
            'venue'            => 'required|string|max:255',
            'start_time'       => 'required|date',
            'end_time'         => 'required|date|after_or_equal:start_time',
            'quota'            => 'required|integer|min:1',
            'price'            => 'required|integer|min:0',
            'premium_price'    => 'nullable|integer|min:0',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'certificate_link' => 'nullable|url',
            'banks'            => 'required|array|min:1', // Minimal pilih 1 bank
        ], [
            'banks.required' => 'Pilih minimal satu metode pembayaran bank.'
        ]);

        $data = $request->except(['image', 'banks']);

        // 2. Upload Poster Event jika ada
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('events', 'public');
        }

        // 3. Simpan Event ke Database
        $event = Event::create($data);

        // 4. Simpan Relasi Bank (Many-to-Many)
        if ($request->has('banks')) {
            $event->banks()->sync($request->banks);
        }

        // 5. Redirect ke halaman Edit agar Admin bisa langsung menambahkan Pembicara
        return redirect()->route('admin.events.edit', $event->id)
                         ->with('success', 'Event berhasil dibuat! Silakan tambahkan Pembicara & Materi di bawah ini.');
    }

    public function show($id)
    {
        $event = Event::findOrFail($id);
        return view('admin.events.show', compact('event'));
    }

    public function edit($id)
    {
        $event = Event::findOrFail($id);
        $banks = BankAccount::all();
        
        // [PERBAIKAN]: Ambil daftar ID bank yang sudah terkait dengan event ini
        $selectedBanks = $event->banks->pluck('id')->toArray();

        // Kirimkan variabel $selectedBanks ke view
        return view('admin.events.edit', compact('event', 'banks', 'selectedBanks'));
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        // 1. Validasi Data (SUDAH TIDAK ADA VALIDASI SPEAKER)
        $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'required|string',
            'venue'            => 'required|string|max:255',
            'start_time'       => 'required|date',
            'end_time'         => 'required|date|after_or_equal:start_time',
            'quota'            => 'required|integer|min:1',
            'price'            => 'required|integer|min:0',
            'premium_price'    => 'nullable|integer|min:0',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'certificate_link' => 'nullable|url',
            'banks'            => 'required|array|min:1',
        ]);

        $data = $request->except(['image', 'banks']);

        // 2. Update Poster Event jika ada gambar baru
        if ($request->hasFile('image')) {
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
            $data['image'] = $request->file('image')->store('events', 'public');
        }

        // 3. Update Data Event
        $event->update($data);

        // 4. Update Relasi Bank
        if ($request->has('banks')) {
            $event->banks()->sync($request->banks);
        }

        return redirect()->back()->with('success', 'Informasi Event berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $event = Event::findOrFail($id);

        // Hapus poster dari storage
        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }

        $event->delete();

        return redirect()->route('admin.events.index')
                         ->with('success', 'Event berhasil dihapus permanen.');
    }
}