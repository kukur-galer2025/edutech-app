<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    public function index(Event $event)
    {
        return view('admin.materials.index', compact('event'));
    }

    public function store(Request $request, Event $event)
    {
        // PERBAIKAN: Gunakan 'exclude_unless' agar validasi lebih cerdas
        $request->validate([
            'title' => 'required|string|max:255',
            'type'  => 'required|in:file,video',
            
            // Jika type BUKAN 'file', input 'file' tidak akan divalidasi sama sekali
            'file'  => 'exclude_unless:type,file|required|file|max:10240', 
            
            // Jika type BUKAN 'video', input 'link' tidak akan divalidasi sama sekali
            'link'  => 'exclude_unless:type,video|required|url',
        ], [
            'title.required' => 'Judul materi wajib diisi.',
            'file.required'  => 'Wajib mengunggah dokumen jika memilih tipe File.',
            'file.max'       => 'Ukuran file terlalu besar (Maks. 10MB).',
            'link.required'  => 'Wajib mengisi URL video jika memilih tipe Video.',
            'link.url'       => 'Format URL tidak valid. Awali dengan http:// atau https://',
        ]);

        $data = [
            'event_id' => $event->id,
            'title'    => $request->title,
            'type'     => $request->type,
        ];

        // Logika Penyimpanan
        if ($request->type === 'file' && $request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('secure_materials');
            $data['link'] = null;
        } elseif ($request->type === 'video') {
            $data['link'] = $request->link;
            $data['file_path'] = null;
        }

        Material::create($data);

        return back()->with('success', 'Materi berhasil ditambahkan ke program.');
    }

    public function destroy(Material $material)
    {
        if ($material->type === 'file' && $material->file_path) {
            Storage::delete($material->file_path);
        }

        $material->delete();

        return back()->with('success', 'Materi telah dihapus.');
    }
}