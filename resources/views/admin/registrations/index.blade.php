@extends('layouts.admin')

@section('title', 'Kelola Pendaftaran')

@section('content')
<div class="max-w-7xl mx-auto">
    
    <div class="mb-8" data-aos="fade-down">
        <h2 class="text-3xl font-black text-slate-900 italic uppercase tracking-tighter">
            Data <span class="text-blue-600">Pendaftaran</span>
        </h2>
        <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mt-2">
            Filter, Cari, dan Verifikasi Peserta.
        </p>
    </div>

    <div class="bg-white p-6 rounded-[2rem] shadow-lg border border-slate-100 mb-8" data-aos="fade-up">
        <form action="{{ route('admin.registrations.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            
            <div class="md:col-span-4 space-y-1">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Filter Event</label>
                <div class="relative">
                    <select name="event_id" onchange="this.form.submit()" class="w-full pl-4 pr-10 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:border-blue-500 outline-none text-xs font-bold text-slate-700 appearance-none cursor-pointer">
                        <option value="">-- Semua Event --</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                {{ Str::limit($event->title, 40) }}
                            </option>
                        @endforeach
                    </select>
                    <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                </div>
            </div>

            <div class="md:col-span-3 space-y-1">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Status Pembayaran</label>
                <div class="relative">
                    <select name="status" onchange="this.form.submit()" class="w-full pl-4 pr-10 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:border-blue-500 outline-none text-xs font-bold text-slate-700 appearance-none cursor-pointer">
                        <option value="">-- Semua Status --</option>
                        <option value="waiting" {{ request('status') == 'waiting' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Lunas / Verified</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Belum Bayar (Pending)</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    <i class="fa-solid fa-filter absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                </div>
            </div>

            <div class="md:col-span-3 space-y-1">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Cari Peserta</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama atau Email..." 
                        class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:border-blue-500 outline-none text-xs font-bold text-slate-700">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                </div>
            </div>

            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-lg shadow-blue-500/30 transition-all text-xs font-bold flex items-center justify-center">
                    <i class="fa-solid fa-search md:hidden mr-2"></i> Cari
                </button>
                
                @if(request()->hasAny(['event_id', 'status', 'search']))
                    <a href="{{ route('admin.registrations.index') }}" class="px-4 py-3 bg-red-100 hover:bg-red-200 text-red-600 rounded-xl transition-all text-xs font-bold flex items-center justify-center" title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>

        </form>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-100 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">ID</th>
                        <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Peserta</th>
                        <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Event</th>
                        <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Tier</th>
                        <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                        <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($registrations as $reg)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="p-6 font-mono text-xs font-bold text-slate-500">#{{ $reg->id }}</td>
                        <td class="p-6">
                            <p class="font-bold text-slate-900 text-sm">{{ $reg->user->name }}</p>
                            <p class="text-xs text-slate-500">{{ $reg->user->email }}</p>
                        </td>
                        <td class="p-6">
                            <p class="font-bold text-slate-700 text-xs line-clamp-1 w-48" title="{{ $reg->event->title }}">
                                {{ $reg->event->title }}
                            </p>
                        </td>
                        <td class="p-6">
                            @if($reg->tier == 'premium')
                                <span class="bg-amber-100 text-amber-600 px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest border border-amber-200">Premium</span>
                            @else
                                <span class="bg-slate-100 text-slate-500 px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest border border-slate-200">Basic</span>
                            @endif
                        </td>
                        <td class="p-6">
                            @if($reg->status == 'waiting')
                                <span class="flex items-center gap-2 text-xs font-bold text-orange-500 bg-orange-50 px-3 py-1.5 rounded-full w-fit">
                                    <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span> Verifikasi
                                </span>
                            @elseif($reg->status == 'verified')
                                <span class="text-xs font-bold text-emerald-500 bg-emerald-50 px-3 py-1.5 rounded-full w-fit">Lunas</span>
                            @elseif($reg->status == 'pending')
                                <span class="text-xs font-bold text-slate-400">Belum Bayar</span>
                            @else
                                <span class="text-xs font-bold text-red-500">Ditolak</span>
                            @endif
                        </td>
                        <td class="p-6 text-center">
                            <a href="{{ route('admin.registrations.show', $reg->id) }}" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white transition-all shadow-sm border border-indigo-100" title="Lihat Detail">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-10 text-center">
                            <div class="flex flex-col items-center justify-center text-slate-400 opacity-50">
                                <i class="fa-solid fa-filter-circle-xmark text-4xl mb-2"></i>
                                <p class="text-xs font-bold uppercase tracking-widest">Data tidak ditemukan</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-6 border-t border-slate-100">
            {{ $registrations->links() }}
        </div>
    </div>
</div>
@endsection