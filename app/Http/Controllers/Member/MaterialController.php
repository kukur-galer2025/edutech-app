<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Registration;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class MaterialController extends Controller
{
    /**
     * Menangani proses download file materi secara aman.
     */
    public function download(Material $material)
    {
        $userId = Auth::id();

        // 1. Validasi: Cek Login
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Validasi Ketat: Cek Akses Peserta (Harus Verified DAN Premium)
        // Kita tidak menggunakan isUserConfirmed saja, tapi query langsung untuk memastikan tier-nya.
        $registration = Registration::where('user_id', $userId)
            ->where('event_id', $material->event_id)
            ->where('status', 'verified')
            ->first();

        // Jika tidak ada pendaftaran yang verified
        if (!$registration) {
            return back()->with('error', 'Akses ditolak! Anda belum terdaftar atau pendaftaran belum diverifikasi.');
        }

        // Jika tier bukan premium, tolak!
        if ($registration->tier !== 'premium') {
            return back()->with('error', 'Akses ditolak! Materi eksklusif hanya untuk pemegang tiket Premium.');
        }

        // 3. Proses jika materi berupa Tautan Video (YouTube dll)
        if ($material->type === 'video' && $material->link) {
            return redirect()->away($material->link); // Lempar langsung ke link eksternal
        }

        // 4. Proses jika materi berupa File Dokumen
        if ($material->type === 'file' && Storage::exists($material->file_path)) {
            
            // Ambil ekstensi asli file (misal: pdf, docx, pptx)
            $extension = pathinfo($material->file_path, PATHINFO_EXTENSION);
            
            // Jika ekstensi kosong, paksa jadi 'pdf' (opsional/cadangan)
            $ext = $extension ? $extension : 'pdf';

            // Gabungkan Judul Materi + Titik + Ekstensi
            // Format Nama File agar aman: hapus karakter aneh dari judul
            $safeTitle = preg_replace('/[^A-Za-z0-9\-\_]/', '_', $material->title);
            $downloadName = $safeTitle . '.' . $ext;

            // Berikan file untuk didownload
            return Storage::download($material->file_path, $downloadName);
        }

        // Jika file fisik tidak ditemukan di storage
        return back()->with('error', 'Gagal memuat. File materi tidak ditemukan di server.');
    }
}