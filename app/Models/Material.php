<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Material extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignment).
     */
    protected $fillable = [
        'event_id',  // ID Event terkait
        'title',     // Judul materi (misal: Modul PDF Day 1)
        'type',      // Jenis materi: 'file' atau 'video'
        'file_path', // Path lokasi file di storage (untuk tipe file)
        'link'       // URL YouTube (untuk tipe video)
    ];

    /**
     * Relasi Balik: Setiap materi adalah bagian dari satu event tertentu.
     * Digunakan di Controller: $material->event->title
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Accessor: Mendapatkan ID Video YouTube dari Link.
     * Sangat berguna jika Anda ingin menampilkan thumbnail video secara otomatis.
     */
    public function getYoutubeIdAttribute()
    {
        if ($this->type !== 'video' || !$this->link) return null;

        preg_match("/^(?:http(?:s)?:\/\/)?(?:www\.)?(?:m\.)?(?:youtu\.be\/|youtube\.com\/(?:(?:watch)?\?(?:.*&)?v=|(?:embed|v|vi|user)\/))([^\?&\"'>]+)/", $this->link, $matches);
        
        return $matches[1] ?? null;
    }
}