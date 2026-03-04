<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Event;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Statistik Ringkas untuk Kartu Atas
        $stats = [
            'total_income' => Registration::where('status', 'verified')->sum('total_amount'),
            'pending_verif' => Registration::where('status', 'waiting')->count(),
            'active_users' => User::where('role', 'user')->count(),
            'total_events' => Event::count(),
        ];

        // 2. Ambil 5 Transaksi Terbaru (Hanya untuk preview di dashboard)
        $recent_registrations = Registration::with(['user', 'event'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_registrations'));
    }
}