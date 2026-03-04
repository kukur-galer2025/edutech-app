@extends('layouts.app')

@section('content')
<div class="py-12 px-4 max-w-7xl mx-auto">
    
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-12" data-aos="fade-down">
        <div>
            <h2 class="text-4xl font-black text-slate-900 uppercase tracking-tighter italic leading-none">
                Pusat <span class="text-indigo-600">Belajar Anda</span>
            </h2>
            <p class="text-slate-500 mt-3 font-medium text-lg italic">
                Pantau pendaftaran, akses materi premium, dan unduh e-ticket Anda.
            </p>
        </div>
        <div class="flex items-center gap-4 bg-white p-4 rounded-[2rem] border border-indigo-100 shadow-[0_10px_30px_rgb(79,70,229,0.08)]">
            <div class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center text-white text-2xl font-black shadow-lg shadow-indigo-500/30">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="pr-2">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">Selamat Datang,</p>
                <p class="text-lg font-black text-slate-900 leading-tight italic">{{ Auth::user()->name }} 👋</p>
            </div>
        </div>
    </div>

    @if($registrations->isEmpty())
        <div class="bg-white p-24 rounded-[4rem] border-2 border-dashed border-indigo-100 text-center shadow-[0_20px_50px_rgb(0,0,0,0.03)]" data-aos="zoom-in">
            <div class="w-24 h-24 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-8 text-5xl shadow-inner border border-indigo-100">
                📭
            </div>
            <h3 class="text-3xl font-black text-slate-900 mb-3 tracking-tight">Belum Ada Program Diikuti</h3>
            <p class="text-slate-500 mb-10 text-lg font-medium">Temukan workshop menarik dan kembangkan skill Anda hari ini!</p>
            <a href="{{ route('user.events.index') }}" class="inline-flex items-center gap-4 px-12 py-5 bg-indigo-600 text-white font-black rounded-2xl text-sm uppercase tracking-widest shadow-[0_10px_30px_rgb(79,70,229,0.3)] hover:shadow-[0_15px_40px_rgb(79,70,229,0.5)] transition-all hover:-translate-y-1 active:scale-95">
                Jelajahi Event Sekarang <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 gap-10">
            @foreach($registrations as $reg)
            <div class="bg-white rounded-[3.5rem] border border-slate-100 shadow-[0_15px_40px_rgb(0,0,0,0.04)] overflow-hidden flex flex-col lg:flex-row group transition-all duration-300 hover:border-indigo-200 hover:shadow-[0_20px_50px_rgb(79,70,229,0.08)]" data-aos="fade-up">
                
                <div class="lg:w-1/3 p-10 bg-slate-50/50 border-b lg:border-b-0 lg:border-r border-slate-100 relative overflow-hidden">
                    
                    <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-indigo-50 rounded-full blur-[40px] z-0"></div>

                    <div class="absolute top-8 left-8 z-10 flex gap-2 flex-wrap">
                        @if($reg->tier == 'premium')
                            <span class="px-4 py-2 rounded-xl bg-amber-50 text-amber-600 border border-amber-200 text-[10px] font-black uppercase tracking-widest shadow-sm flex items-center gap-2">
                                <i class="fa-solid fa-crown text-amber-500"></i> Premium Tier
                            </span>
                        @else
                            <span class="px-4 py-2 rounded-xl bg-slate-100 text-slate-500 border border-slate-200 text-[10px] font-black uppercase tracking-widest flex items-center gap-2">
                                <i class="fa-solid fa-ticket"></i> General Tier
                            </span>
                        @endif
                    </div>

                    <div class="mt-16 relative z-10">
                        <p class="text-[10px] font-black text-indigo-500 uppercase tracking-[0.2em] mb-3">ID Reg: #{{ $reg->id }}</p>
                        <h3 class="text-2xl font-black text-slate-900 mb-6 uppercase tracking-tight italic group-hover:text-indigo-600 transition-colors line-clamp-2">
                            {{ $reg->event->title }}
                        </h3>
                        
                        <div class="space-y-4">
                            <div class="flex items-center gap-4 text-slate-600 font-bold">
                                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-indigo-500 shadow-sm border border-slate-100"><i class="fa-solid fa-calendar-day"></i></div>
                                <span class="text-sm">{{ \Carbon\Carbon::parse($reg->event->start_time)->isoFormat('dddd, D MMM Y') }}</span>
                            </div>
                            <div class="flex items-center gap-4 text-slate-600 font-bold">
                                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-pink-500 shadow-sm border border-slate-100"><i class="fa-solid fa-location-dot"></i></div>
                                <span class="text-sm truncate pr-4">{{ $reg->event->venue ?? 'Online via Zoom' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:w-2/3 p-10 flex flex-col justify-center bg-white z-10 overflow-hidden">
                    
                    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-10">
                        
                        <div class="min-w-[200px] w-full md:w-auto text-left">
                            <p class="text-[10px] font-black uppercase text-slate-400 mb-3 tracking-[0.3em]">Status Pendaftaran</p>
                            
                            @if($reg->status == 'pending')
                                <div class="inline-flex w-full md:w-auto items-center justify-center md:justify-start gap-3 px-5 py-3 rounded-2xl bg-orange-50 text-orange-600 border border-orange-200 font-black uppercase text-[10px] tracking-widest shadow-sm">
                                    <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span> Menunggu Pembayaran
                                </div>
                            @elseif($reg->status == 'waiting')
                                <div class="inline-flex w-full md:w-auto items-center justify-center md:justify-start gap-3 px-5 py-3 rounded-2xl bg-blue-50 text-blue-600 border border-blue-200 font-black uppercase text-[10px] tracking-widest shadow-sm">
                                    <i class="fa-solid fa-hourglass-half animate-spin-slow"></i> Sedang Diverifikasi
                                </div>
                            @elseif($reg->status == 'verified')
                                <div class="inline-flex w-full md:w-auto items-center justify-center md:justify-start gap-3 px-5 py-3 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200 font-black uppercase text-[10px] tracking-widest shadow-sm">
                                    <i class="fa-solid fa-circle-check"></i> Terkonfirmasi
                                </div>
                            @else
                                <div class="inline-flex w-full md:w-auto items-center justify-center md:justify-start gap-3 px-5 py-3 rounded-2xl bg-red-50 text-red-600 border border-red-200 font-black uppercase text-[10px] tracking-widest shadow-sm">
                                    <i class="fa-solid fa-circle-xmark"></i> Ditolak Admin
                                </div>
                            @endif
                        </div>

                        <div class="w-full">
                            
                            @if($reg->tier == 'premium' && $reg->status == 'pending')
                                <div class="p-8 bg-indigo-50/50 rounded-[2.5rem] border border-indigo-100 shadow-inner text-center">
                                    <p class="text-xs font-black text-indigo-600 mb-5 uppercase tracking-widest">Selesaikan Pembayaran Premium</p>
                                    <div class="flex flex-col gap-3">
                                        <a href="{{ route('user.payment.show', $reg->id) }}" class="w-full py-4 bg-indigo-600 text-white font-black rounded-2xl text-[10px] uppercase tracking-widest shadow-[0_8px_20px_rgb(79,70,229,0.3)] hover:-translate-y-1 hover:shadow-[0_12px_25px_rgb(79,70,229,0.4)] transition-all flex items-center justify-center gap-2">
                                            <i class="fa-solid fa-wallet text-sm"></i> Bayar & Upload Bukti
                                        </a>
                                        <p class="text-[9px] text-slate-500 font-bold uppercase tracking-wider">Segera selesaikan sebelum event dimulai.</p>
                                    </div>
                                </div>

                            @elseif($reg->status == 'waiting')
                                <div class="text-center p-8 bg-blue-50/50 rounded-3xl border border-blue-100 shadow-inner">
                                    <i class="fa-solid fa-user-clock text-4xl text-blue-300 mb-4 block"></i>
                                    <p class="text-sm font-black text-blue-700 uppercase tracking-widest mb-2">Verifikasi Berjalan</p>
                                    <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">
                                        @if($reg->tier == 'premium')
                                            Admin sedang memeriksa bukti bayar Anda.
                                        @else
                                            Admin sedang memverifikasi data pendaftaran Anda.
                                        @endif
                                        Mohon tunggu 1x24 jam.
                                    </p>
                                </div>

                            @elseif($reg->status == 'verified')
                                
                                {{-- KOTAK DOWNLOAD TIKET --}}
                                <div class="mb-6 p-5 sm:p-6 bg-slate-900 rounded-[2rem] flex flex-col xl:flex-row items-center justify-between gap-4 shadow-xl border border-slate-700 w-full overflow-hidden">
                                    <div class="text-center xl:text-left w-full xl:w-auto max-w-full">
                                        <p class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-1">Tiket Event</p>
                                        <p class="text-white font-black font-mono text-sm sm:text-base lg:text-lg tracking-[0.1em] sm:tracking-widest truncate">
                                            {{ $reg->ticket_code ?? 'MEMPROSES...' }}
                                        </p>
                                    </div>
                                    <a href="{{ route('user.ticket.download', $reg->id) }}" class="w-full xl:w-auto px-6 py-3.5 bg-white text-slate-900 font-black rounded-xl text-[10px] uppercase tracking-widest hover:bg-indigo-600 hover:text-white transition-all shadow-lg flex items-center justify-center gap-2 shrink-0 border border-transparent">
                                        <i class="fa-solid fa-file-pdf text-sm"></i> Unduh E-Ticket
                                    </a>
                                </div>
                                
                                {{-- DAFTAR MATERI --}}
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    @forelse($reg->event->materials as $materi)
                                        
                                        @if($reg->tier == 'premium')
                                            <a href="{{ route('materials.download', $materi->id) }}" 
                                               target="_blank" 
                                               class="flex items-center gap-4 p-5 rounded-2xl bg-white border border-slate-100 hover:border-indigo-300 hover:shadow-lg hover:-translate-y-1 transition-all group/res shadow-sm relative overflow-hidden">
                                                <div class="w-12 h-12 rounded-xl {{ $materi->type == 'video' ? 'bg-red-50 text-red-500' : 'bg-blue-50 text-blue-500' }} flex items-center justify-center text-xl shadow-inner border border-slate-100/50 group-hover/res:scale-110 transition-transform shrink-0">
                                                    <i class="fa-solid {{ $materi->type == 'video' ? 'fa-circle-play' : 'fa-file-pdf' }}"></i>
                                                </div>
                                                <div class="flex-1 min-w-0 pr-2">
                                                    <p class="text-xs font-black text-slate-900 truncate uppercase tracking-tight">{{ $materi->title }}</p>
                                                    <p class="text-[9px] font-bold text-indigo-500 uppercase mt-1 tracking-widest">Akses File</p>
                                                </div>
                                            </a>
                                        @else
                                            <div onclick="showLockedAlert()" class="flex items-center gap-4 p-5 rounded-2xl bg-slate-50/80 border border-slate-200 cursor-pointer hover:bg-slate-100 transition-colors relative group/lock shadow-sm overflow-hidden">
                                                <div class="w-12 h-12 rounded-xl bg-slate-200 text-slate-400 flex items-center justify-center text-xl border border-slate-300 shrink-0 group-hover/lock:text-slate-500 transition-colors">
                                                    <i class="fa-solid {{ $materi->type == 'video' ? 'fa-circle-play' : 'fa-file-pdf' }}"></i>
                                                </div>
                                                <div class="flex-1 min-w-0 pr-8 opacity-60 group-hover/lock:opacity-80 transition-opacity">
                                                    <p class="text-xs font-black text-slate-700 truncate uppercase tracking-tight">{{ $materi->title }}</p>
                                                    <p class="text-[9px] font-bold text-slate-500 uppercase mt-1 tracking-widest">Premium Only</p>
                                                </div>
                                                <div class="absolute right-5 text-amber-500 group-hover/lock:scale-125 transition-transform text-lg drop-shadow-sm">
                                                    <i class="fa-solid fa-lock"></i>
                                                </div>
                                            </div>
                                        @endif

                                    @empty
                                        <div class="col-span-full py-8 text-center text-slate-400 bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200">
                                            <i class="fa-regular fa-folder-open text-3xl mb-2 text-slate-300"></i>
                                            <p class="text-[10px] font-black uppercase tracking-widest">Materi Belum Dirilis</p>
                                        </div>
                                    @endforelse
                                </div>
                                
                                {{-- AKSES E-SERTIFIKAT (Eksklusif Premium) --}}
                                @if($reg->tier == 'premium' && $reg->event->certificate_link)
                                    <div class="mt-4">
                                        <a href="{{ $reg->event->certificate_link }}" target="_blank" class="flex items-center gap-4 p-5 rounded-2xl bg-amber-50 border border-amber-200 hover:shadow-lg hover:-translate-y-1 transition-all group/cert shadow-sm">
                                            <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl shadow-inner border border-amber-200/50 group-hover/cert:scale-110 transition-transform shrink-0">
                                                <i class="fa-solid fa-certificate"></i>
                                            </div>
                                            <div class="flex-1 min-w-0 pr-2">
                                                <p class="text-xs font-black text-amber-900 truncate uppercase tracking-tight">E-Sertifikat Resmi</p>
                                                <p class="text-[9px] font-bold text-amber-600 uppercase mt-1 tracking-widest">Akses Google Drive</p>
                                            </div>
                                            <div class="text-amber-500 pr-4 opacity-50 group-hover/cert:opacity-100 transition-opacity">
                                                <i class="fa-solid fa-arrow-up-right-from-square text-lg"></i>
                                            </div>
                                        </a>
                                    </div>
                                @endif
                                
                                {{-- INFO UNTUK PESERTA GENERAL --}}
                                @if($reg->tier == 'free' && ($reg->event->materials->count() > 0 || $reg->event->certificate_link))
                                    <div class="mt-4 text-center">
                                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest bg-slate-50 px-4 py-2 rounded-lg inline-block border border-slate-100 shadow-sm">
                                            <i class="fa-solid fa-circle-info text-amber-500 mr-1"></i> Materi & Sertifikat hanya untuk Premium.
                                        </p>
                                    </div>
                                @endif

                            @else
                                <div class="text-center p-8 bg-red-50/50 rounded-3xl border border-red-100 shadow-inner">
                                    <i class="fa-solid fa-circle-xmark text-4xl text-red-300 mb-4 block"></i>
                                    <p class="text-sm font-black text-red-600 uppercase tracking-widest mb-1">Pendaftaran Ditolak</p>
                                    <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider mt-2">Mohon hubungi admin untuk info lebih lanjut.</p>
                                </div>
                            @endif

                        </div>
                    </div>

                </div>
            </div>
            @endforeach
        </div>
    @endif

    <div class="mt-16 flex justify-center">
        @if($registrations->hasPages())
            {{ $registrations->links() }}
        @endif
    </div>
</div>

@push('scripts')
<script>
    function showLockedAlert() {
        Swal.fire({
            icon: 'warning',
            title: 'Materi Terkunci',
            html: '<p class="text-sm text-slate-600 mt-2 font-medium">Materi ini eksklusif hanya untuk pemegang tiket <b class="text-amber-500">Premium</b>.</p>',
            confirmButtonColor: '#4f46e5',
            confirmButtonText: 'Mengerti',
            customClass: {
                popup: 'rounded-[2rem]',
                confirmButton: 'rounded-xl px-8 py-3 font-bold uppercase tracking-widest text-xs'
            }
        });
    }
</script>
<style>
    .animate-spin-slow {
        animation: spin 3s linear infinite;
    }
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
</style>
@endpush
@endsection