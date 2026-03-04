@extends('layouts.admin')

@section('title', 'System Overview')

@section('content')

{{-- Header Section --}}
<div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Dashboard</h1>
        <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mt-1">Ringkasan aktivitas & performa sistem.</p>
    </div>
    <div class="flex gap-2">
        <span class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-500 shadow-sm">
            <i class="fa-regular fa-calendar mr-2"></i> {{ now()->format('d M Y') }}
        </span>
    </div>
</div>

{{-- Stats Grid --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
    
    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/50 relative overflow-hidden group hover:-translate-y-1 transition-all duration-300">
        <div class="absolute right-0 top-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity transform group-hover:scale-110 duration-500">
            <i class="fa-solid fa-wallet text-8xl text-emerald-500"></i>
        </div>
        <div class="relative z-10">
            <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-500 flex items-center justify-center mb-4 text-xl">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Total Pendapatan</p>
            <h3 class="text-2xl font-black text-slate-900">Rp {{ number_format($stats['total_income'] ?? 0, 0, ',', '.') }}</h3>
        </div>
    </div>

    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/50 relative overflow-hidden group hover:-translate-y-1 transition-all duration-300">
        <div class="absolute right-0 top-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity transform group-hover:scale-110 duration-500">
            <i class="fa-solid fa-clock text-8xl text-orange-500"></i>
        </div>
        <div class="relative z-10">
            <div class="w-12 h-12 rounded-2xl bg-orange-100 text-orange-500 flex items-center justify-center mb-4 text-xl">
                <i class="fa-solid fa-hourglass-half animate-pulse"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Perlu Verifikasi</p>
            <h3 class="text-3xl font-black text-slate-900">{{ $stats['pending_verif'] ?? 0 }}</h3>
            @if(($stats['pending_verif'] ?? 0) > 0)
                <a href="{{ route('admin.registrations.index', ['status' => 'waiting']) }}" class="inline-block mt-2 text-[10px] font-bold text-orange-500 hover:text-orange-600 hover:underline">Lihat Antrian &rarr;</a>
            @endif
        </div>
    </div>

    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/50 relative overflow-hidden group hover:-translate-y-1 transition-all duration-300">
        <div class="absolute right-0 top-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity transform group-hover:scale-110 duration-500">
            <i class="fa-solid fa-users text-8xl text-blue-600"></i>
        </div>
        <div class="relative z-10">
            <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center mb-4 text-xl">
                <i class="fa-solid fa-users"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">User Terdaftar</p>
            <h3 class="text-3xl font-black text-slate-900">{{ $stats['active_users'] ?? 0 }}</h3>
        </div>
    </div>

    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/50 relative overflow-hidden group hover:-translate-y-1 transition-all duration-300">
        <div class="absolute right-0 top-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity transform group-hover:scale-110 duration-500">
            <i class="fa-solid fa-calendar-check text-8xl text-purple-500"></i>
        </div>
        <div class="relative z-10">
            <div class="w-12 h-12 rounded-2xl bg-purple-100 text-purple-500 flex items-center justify-center mb-4 text-xl">
                <i class="fa-solid fa-calendar-day"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Program Aktif</p>
            <h3 class="text-3xl font-black text-slate-900">{{ $stats['total_events'] ?? 0 }}</h3>
        </div>
    </div>
</div>

{{-- Recent Registrations --}}
<div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl overflow-hidden" data-aos="fade-up">
    <div class="p-8 border-b border-slate-100 flex justify-between items-center bg-slate-50/50 backdrop-blur-sm">
        <div>
            <h3 class="text-lg font-black uppercase tracking-tight text-slate-900">
                Transaksi Terbaru
            </h3>
            {{-- Tulisan statis 5 pendaftaran terakhir sudah dihapus dari sini --}}
        </div>
        <a href="{{ route('admin.registrations.index') }}" class="px-5 py-3 bg-white border border-slate-200 rounded-xl text-[10px] font-black uppercase tracking-widest text-slate-600 hover:bg-slate-50 transition-all shadow-sm">
            Lihat Semua <i class="fa-solid fa-arrow-right ml-2"></i>
        </a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">
                <tr>
                    <th class="p-6 pl-8">Peserta</th>
                    <th class="p-6">Event</th>
                    <th class="p-6">Status</th>
                    <th class="p-6 pr-8 text-right">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recent_registrations as $reg)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="p-6 pl-8">
                        <p class="font-bold text-slate-800 text-xs">{{ $reg->user->name }}</p>
                    </td>
                    <td class="p-6">
                        <span class="text-xs font-bold text-slate-600">{{ Str::limit($reg->event->title, 30) }}</span>
                    </td>
                    <td class="p-6">
                        @if($reg->status == 'waiting')
                            <span class="inline-flex items-center gap-2 px-3 py-1 bg-orange-100 text-orange-600 rounded-lg text-[9px] font-black uppercase tracking-widest">
                                <span class="w-1.5 h-1.5 bg-orange-500 rounded-full animate-pulse"></span> Verifikasi
                            </span>
                        @elseif($reg->status == 'verified')
                            <span class="inline-flex items-center gap-2 px-3 py-1 bg-emerald-100 text-emerald-600 rounded-lg text-[9px] font-black uppercase tracking-widest">
                                <i class="fa-solid fa-check"></i> Lunas
                            </span>
                        @else
                            <span class="px-3 py-1 bg-slate-100 text-slate-500 rounded-lg text-[9px] font-black uppercase tracking-widest">{{ $reg->status }}</span>
                        @endif
                    </td>
                    <td class="p-6 pr-8 text-right">
                        <span class="text-[10px] font-mono font-bold text-slate-400">{{ $reg->created_at->diffForHumans() }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-10 text-center text-slate-400 text-xs italic">Belum ada transaksi masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection