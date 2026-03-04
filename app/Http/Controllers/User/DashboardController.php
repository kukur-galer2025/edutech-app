<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index()
    {
        $registrations = Registration::with(['event', 'event.materials'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('user.dashboard', compact('registrations'));
    }

    /**
     * Handle download E-Ticket PDF
     */
    public function downloadTicket($id)
    {
        // Ambil data registrasi beserta relasi event dan user
        $registration = Registration::with(['event', 'user'])->findOrFail($id);

        // 1. Keamanan: Pastikan tiket ini milik user yang sedang login
        if ($registration->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak! Ini bukan tiket Anda.');
        }

        // 2. Keamanan: Pastikan statusnya sudah terverifikasi / lunas
        if ($registration->status !== 'verified') {
            return back()->with('error', 'Tiket belum bisa diunduh karena pembayaran belum diverifikasi.');
        }

        // 3. Generate Ticket Code jika belum punya (Format: EDU-Tahun-XXXX-XXXX-XXXX)
        if (!$registration->ticket_code) {
            $prefix = 'EDU-' . date('Y') . '-';
            
            do {
                // Membuat 3 blok string acak, masing-masing 4 karakter (Contoh: X8A9-B2C3-D4E5)
                $block1 = strtoupper(Str::random(4));
                $block2 = strtoupper(Str::random(4));
                $block3 = strtoupper(Str::random(4));
                
                $randomStr = $block1 . '-' . $block2 . '-' . $block3;
                $ticketCode = $prefix . $randomStr;
                
            } while (Registration::where('ticket_code', $ticketCode)->exists());

            $registration->ticket_code = $ticketCode;
            $registration->save();
        }

        // 4. Proses render PDF
        $pdf = Pdf::loadView('user.ticket-pdf', compact('registration'));
        
        // Atur ukuran kertas (A5 landscape sangat cocok & elegan untuk desain tiket)
        $pdf->setPaper('a5', 'landscape');

        // 5. Berikan respon download ke browser
        return $pdf->download('E-Ticket-' . $registration->ticket_code . '.pdf');
    }
}