<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    public function store(Request $request, $eventId)
    {
        // 1. VALIDASI INPUT
        // Kita terima 'free', 'premium', 'general'
        $request->validate([
            'tier' => 'required|in:free,premium,general,General'
        ]);

        $event = Event::findOrFail($eventId);
        $user = Auth::user();

        // 2. CEK DUPLIKASI
        $existingRegistration = Registration::where('event_id', $eventId)
            ->where('user_id', $user->id)
            ->first();

        if ($existingRegistration) {
            // Jika sudah ada tapi belum bayar
            if ($existingRegistration->status == 'pending') {
                 return redirect()->route('user.payment.show', $existingRegistration->id)
                    ->with('info', 'Anda sudah terdaftar sebelumnya. Silakan selesaikan pembayaran ini.');
            }
            // Jika sudah terdaftar
            return back()->with('error', 'Anda sudah terdaftar di event ini.');
        }

        // 3. NORMALISASI INPUT (VERSI BERSIH - TANPA 'BASIC')
        $inputTier = strtolower($request->tier);
        
        // Handle alias 'general' menjadi 'free'
        if ($inputTier == 'general') {
            $inputTier = 'free';
        }

        // Tentukan Harga & Status
        if ($inputTier == 'premium') {
            $tier = 'premium';
            $harga = $event->premium_price ?? 0;
            $status = 'pending'; // Wajib bayar
        } else {
            // Langsung pakai 'free'. Database sudah mendukung!
            $tier = 'free'; 
            $harga = 0; 
            $status = 'verified'; // Langsung aktif
        }

        // 4. SIMPAN KE DATABASE
        $registration = Registration::create([
            'user_id'       => $user->id,
            'event_id'      => $event->id,
            'tier'          => $tier, // Masuk ke DB sebagai 'free' atau 'premium'
            'total_amount'  => $harga,
            'status'        => $status,
            'name'          => $user->name,
            'email'         => $user->email,
            'payment_proof' => null,
        ]);

        // 5. REDIRECT
        if ($status === 'pending') {
            return redirect()->route('user.payment.show', $registration->id)
                ->with('success', 'Pendaftaran berhasil! Silakan lakukan pembayaran.');
        }

        return redirect()->route('user.dashboard')
            ->with('success', 'Pendaftaran berhasil! Tiket Anda sudah aktif.');
    }

    public function showPayment($id)
    {
        $registration = Registration::with('event')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($registration->status !== 'pending') {
            return redirect()->route('user.dashboard')
                ->with('info', 'Status pendaftaran ini sudah tidak menunggu pembayaran.');
        }

        try {
             $banks = \App\Models\BankAccount::all();
        } catch (\Exception $e) {
             $banks = [];
        }

        return view('user.payment', compact('registration', 'banks'));
    }

    public function uploadProof(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'payment_proof.required' => 'Wajib memilih file gambar bukti transfer.',
            'payment_proof.image'    => 'File harus berupa gambar.',
            'payment_proof.mimes'    => 'Format file harus JPG, PNG, atau WEBP.',
            'payment_proof.max'      => 'Ukuran file terlalu besar, maksimal 5MB.'
        ]);

        $registration = Registration::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $path = $file->store('payment-proofs', 'public');

            $registration->update([
                'payment_proof' => $path,
                'status'        => 'waiting'
            ]);

            return redirect()->route('user.dashboard')
                ->with('success', 'Bukti pembayaran terkirim. Admin akan memverifikasi dalam 1x24 jam.');
        }

        return back()->with('error', 'Gagal mengunggah gambar. Silakan coba lagi.');
    }
}