<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Speaker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SpeakerController extends Controller
{
    public function store(Request $request, Event $event)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'role'  => 'required|string|max:255',
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('photo')->store('speakers', 'public');

        $event->speakers()->create([
            'name'  => $request->name,
            'role'  => $request->role,
            'photo' => $path,
        ]);

        return back()->with('success', 'Pembicara berhasil ditambahkan!');
    }

    public function destroy(Speaker $speaker)
    {
        if ($speaker->photo) {
            Storage::disk('public')->delete($speaker->photo);
        }
        
        $speaker->delete();

        return back()->with('success', 'Pembicara berhasil dihapus.');
    }
}