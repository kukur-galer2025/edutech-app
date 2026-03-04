@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 relative overflow-x-hidden font-sans pb-24">
    
    <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-indigo-500/20 rounded-full blur-3xl pointer-events-none z-0 mix-blend-multiply"></div>
    <div class="absolute top-[20%] right-[-5%] w-[30rem] h-[30rem] bg-pink-500/10 rounded-full blur-3xl pointer-events-none z-0 mix-blend-multiply"></div>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 relative z-10">

        <div class="flex justify-between items-center mb-8" data-aos="fade-down">
            <a href="{{ route('user.events.index') }}" class="group flex items-center gap-3 text-xs font-black text-slate-500 hover:text-indigo-600 transition-all uppercase tracking-widest bg-white/60 backdrop-blur-md px-5 py-2.5 rounded-2xl border border-white shadow-sm hover:shadow-md">
                <i class="fa-solid fa-arrow-left-long group-hover:-translate-x-1 transition-transform"></i> Kembali
            </a>
            
            <div class="flex gap-2">
                @if($event->premium_price)
                <div class="relative group">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-amber-400 to-pink-500 rounded-2xl blur opacity-30 group-hover:opacity-60 transition duration-500"></div>
                    <span class="relative px-5 py-2.5 rounded-2xl bg-white text-amber-600 text-[10px] font-black uppercase tracking-[0.2em] flex items-center gap-2 border border-amber-100 shadow-sm">
                        <i class="fa-solid fa-crown text-amber-500 text-xs animate-bounce"></i> Premium
                    </span>
                </div>
                @endif
            </div>
        </div>

        <div class="relative w-full rounded-[3rem] lg:rounded-[4rem] overflow-hidden bg-slate-900 shadow-2xl mb-20" data-aos="zoom-in" data-aos-duration="1000">
            @if($event->image)
                <img src="{{ asset('storage/' . $event->image) }}" class="absolute inset-0 w-full h-full object-cover opacity-40 blur-2xl scale-125 saturate-150 mix-blend-luminosity pointer-events-none">
            @else
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-900 via-purple-900 to-slate-900 opacity-80 pointer-events-none"></div>
                <div class="absolute inset-0 opacity-20 pointer-events-none" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 40px 40px;"></div>
            @endif

            <div class="relative z-10 flex flex-col lg:flex-row items-center min-h-[35rem] p-8 lg:p-16 gap-12">
                <div class="w-full lg:w-2/5 flex justify-center transform hover:scale-105 transition-transform duration-700">
                    @if($event->image)
                        <img src="{{ asset('storage/' . $event->image) }}" class="max-h-[25rem] object-contain rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.5)] border border-white/10">
                    @else
                        <div class="w-64 h-64 bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl flex items-center justify-center shadow-2xl">
                            <i class="fa-solid fa-graduation-cap text-8xl text-white/30"></i>
                        </div>
                    @endif
                </div>

                <div class="w-full lg:w-3/5 text-center lg:text-left">
                    <div class="inline-block px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-indigo-300 text-[10px] font-black uppercase tracking-[0.3em] mb-6">
                        {{ $event->price == 0 ? 'Free Masterclass' : 'Premium Event' }}
                    </div>
                    
                    <h1 class="text-4xl lg:text-6xl font-black text-white leading-tight mb-8 tracking-tighter drop-shadow-lg">
                        {{ $event->title }}
                    </h1>
                    
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-8 bg-white/5 backdrop-blur-xl border border-white/10 p-6 rounded-3xl w-fit mx-auto lg:mx-0">
                        
                        <div class="flex items-center gap-4">
                            @if($event->speakers->count() > 0)
                                <div class="flex items-center gap-3">
                                    <div class="flex -space-x-3">
                                        @foreach($event->speakers->take(3) as $speaker)
                                            <img src="{{ $speaker->photo_url }}" alt="{{ $speaker->name }}" title="{{ $speaker->name }} - {{ $speaker->role }}" class="w-12 h-12 rounded-full object-cover border-2 border-slate-900 shadow-lg relative hover:z-10 hover:scale-110 transition-transform cursor-pointer">
                                        @endforeach
                                        @if($event->speakers->count() > 3)
                                            <div class="w-12 h-12 rounded-full border-2 border-slate-900 bg-slate-800 text-white flex items-center justify-center text-[10px] font-bold z-0">
                                                +{{ $event->speakers->count() - 3 }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="text-left ml-2">
                                        <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Disampaikan Oleh</p>
                                        <p class="font-black text-white text-sm">
                                            {{ $event->speakers->count() }} Expert Mentor
                                        </p>
                                    </div>
                                </div>
                            @else
                                <div class="w-12 h-12 rounded-full bg-indigo-500/20 flex items-center justify-center text-indigo-300 border border-indigo-500/30">
                                    <i class="fa-solid fa-microphone-lines text-lg"></i>
                                </div>
                                <div class="text-left">
                                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Speaker / Mentor</p>
                                    <p class="font-black text-white text-base truncate max-w-[200px]">TBA (Akan Diumumkan)</p>
                                </div>
                            @endif
                        </div>

                        <div class="hidden sm:block w-px h-10 bg-white/10"></div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-pink-500/20 flex items-center justify-center text-pink-300 border border-pink-500/30">
                                <i class="fa-regular fa-calendar-check text-lg"></i>
                            </div>
                            <div class="text-left">
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Pelaksanaan</p>
                                <p class="font-black text-white text-base">
                                    {{ \Carbon\Carbon::parse($event->start_time)->translatedFormat('d M Y') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 xl:gap-14">
            
            <div class="lg:col-span-2 space-y-10" data-aos="fade-right">
                
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all group cursor-default">
                        <i class="fa-solid fa-satellite-dish text-2xl text-indigo-500 mb-4 group-hover:scale-110 transition-transform"></i>
                        <h4 class="font-black text-slate-900 text-sm mb-1">Live Session</h4>
                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">Interaktif & QnA</p>
                    </div>
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all group cursor-default relative overflow-hidden">
                        <div class="absolute -right-4 -top-4 w-16 h-16 bg-pink-50 rounded-full blur-xl group-hover:scale-150 transition-transform"></div>
                        <i class="fa-solid fa-layer-group text-2xl text-pink-500 mb-4 relative z-10 group-hover:scale-110 transition-transform"></i>
                        <h4 class="font-black text-slate-900 text-sm mb-1 relative z-10">Premium</h4>
                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider relative z-10">Materi Eksklusif</p>
                    </div>
                    <div class="col-span-2 sm:col-span-1 bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all group cursor-default relative overflow-hidden">
                        <div class="absolute -right-4 -top-4 w-16 h-16 bg-amber-50 rounded-full blur-xl group-hover:scale-150 transition-transform"></div>
                        <i class="fa-solid fa-award text-2xl text-amber-500 mb-4 relative z-10 group-hover:scale-110 transition-transform"></i>
                        <h4 class="font-black text-slate-900 text-sm mb-1 relative z-10">E-Certificate</h4>
                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider relative z-10">Bukti Kompetensi</p>
                    </div>
                </div>

                <div class="bg-white rounded-[3rem] p-10 md:p-14 shadow-lg shadow-slate-200/40 border border-slate-100">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 rounded-2xl bg-slate-900 flex items-center justify-center shadow-md">
                            <i class="fa-solid fa-align-left text-white"></i>
                        </div>
                        <h3 class="font-black text-slate-900 text-2xl tracking-tight">Tentang Event</h3>
                    </div>
                    <div class="prose prose-slate prose-p:font-medium prose-p:leading-relaxed prose-p:text-slate-600 max-w-none text-base">
                        {!! nl2br(e($event->description)) !!}
                    </div>
                    
                    <div class="mt-10 p-6 bg-slate-50 rounded-2xl border border-slate-100 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center shadow-sm text-pink-500 shrink-0">
                            <i class="fa-solid fa-map-location-dot text-xl"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Platform / Venue Pelaksanaan</p>
                            <p class="font-black text-slate-800 text-sm">{{ $event->venue }}</p>
                        </div>
                    </div>
                </div>

                @if($event->speakers->count() > 0)
                <div class="bg-white rounded-[3rem] p-10 md:p-14 shadow-lg shadow-slate-200/40 border border-slate-100 mt-10">
                    <h3 class="font-black text-slate-900 text-2xl mb-8 flex items-center gap-4 border-b border-slate-100 pb-6">
                        <span class="w-3 h-8 bg-indigo-500 rounded-full"></span>
                        Meet Your Mentors
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @foreach($event->speakers as $speaker)
                        <div class="flex items-center gap-5 p-5 rounded-2xl bg-slate-50 border border-slate-100 hover:border-indigo-200 hover:bg-white transition-all hover:shadow-lg group">
                            <img src="{{ $speaker->photo_url }}" class="w-20 h-20 rounded-full object-cover shadow-md group-hover:scale-105 transition-transform">
                            <div>
                                <h4 class="font-black text-slate-900 text-base leading-snug">{{ $speaker->name }}</h4>
                                <p class="text-[10px] font-bold text-indigo-600 uppercase tracking-wider mt-1">{{ $speaker->role }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>

            <div class="relative" data-aos="fade-left">
                <div class="sticky top-32 space-y-8">
                    
                    @guest
                        <div class="bg-white rounded-[3rem] p-10 shadow-2xl shadow-slate-200/50 border border-slate-100 text-center relative overflow-hidden">
                            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>
                            
                            <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner border-2 border-dashed border-slate-200 text-slate-400">
                                <i class="fa-solid fa-lock text-3xl"></i>
                            </div>
                            <h3 class="text-2xl font-black text-slate-900 mb-3 tracking-tight">Akses Terkunci</h3>
                            <p class="text-sm text-slate-500 mb-10 font-medium">Silakan login atau buat akun untuk melihat opsi tiket dan melakukan pendaftaran.</p>
                            
                            <a href="{{ route('login') }}" class="w-full py-5 bg-slate-900 hover:bg-indigo-600 text-white font-black rounded-2xl text-xs uppercase tracking-widest shadow-xl transition-all flex justify-center items-center gap-3 group">
                                Masuk ke Akun <i class="fa-solid fa-arrow-right-to-bracket group-hover:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    @else
                        @if($event->premium_price)
                        <div class="relative group rounded-[3rem]">
                            <div class="absolute -inset-0.5 bg-gradient-to-br from-amber-400 via-pink-500 to-indigo-600 rounded-[3.2rem] opacity-70 group-hover:opacity-100 transition duration-500 blur-sm"></div>
                            
                            <div class="relative bg-slate-900 rounded-[3rem] p-10 h-full overflow-hidden text-white border border-slate-700">
                                <div class="absolute -right-12 -top-12 w-40 h-40 bg-amber-500 rounded-full blur-[50px] opacity-20 pointer-events-none"></div>

                                <div class="flex justify-between items-start mb-8 relative z-10">
                                    <div>
                                        <h4 class="font-black text-2xl tracking-tighter mb-1">Premium Pass</h4>
                                        <span class="text-[9px] font-bold text-amber-400 uppercase tracking-widest border border-amber-500/30 bg-amber-500/10 px-3 py-1 rounded-full">Best Value</span>
                                    </div>
                                    <div class="w-12 h-12 bg-gradient-to-br from-amber-300 to-orange-500 rounded-full flex items-center justify-center shadow-lg">
                                        <i class="fa-solid fa-crown text-white text-xl"></i>
                                    </div>
                                </div>

                                <div class="mb-8 relative z-10">
                                    <span class="text-sm text-slate-400 font-bold align-top">Rp</span>
                                    <span class="text-5xl font-black tracking-tighter">{{ number_format($event->premium_price, 0, ',', '.') }}</span>
                                </div>

                                <ul class="space-y-4 mb-10 text-sm font-medium text-slate-300 relative z-10">
                                    <li class="flex items-center gap-3"><i class="fa-solid fa-circle-check text-emerald-400"></i> Akses Live Webinar</li>
                                    <li class="flex items-center gap-3"><i class="fa-solid fa-circle-check text-emerald-400"></i> Full Akses Materi PDF Premium</li>
                                    <li class="flex items-center gap-3"><i class="fa-solid fa-circle-check text-emerald-400"></i> E-Sertifikat Terverifikasi</li>
                                    <li class="flex items-center gap-3"><i class="fa-solid fa-circle-check text-emerald-400"></i> Akses Rekaman Selamanya</li>
                                </ul>
                                
                                <form action="{{ route('user.event.register', $event->id) }}" method="POST" class="registration-form relative z-10">
                                    @csrf
                                    <input type="hidden" name="tier" value="premium">
                                    <button class="w-full py-5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-white font-black rounded-2xl text-[10px] uppercase tracking-[0.2em] shadow-[0_10px_30px_rgba(245,158,11,0.4)] transition-all transform hover:-translate-y-1 active:scale-95 flex justify-center items-center gap-2 btn-register">
                                        Ambil Premium <i class="fa-solid fa-bolt"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endif

                        <div class="bg-white rounded-[3rem] p-10 shadow-lg shadow-slate-200/50 border border-slate-100 hover:border-indigo-200 transition-colors">
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <h4 class="font-black text-xl text-slate-900 tracking-tighter mb-1">General Pass</h4>
                                </div>
                                <div class="w-10 h-10 bg-slate-50 rounded-full flex items-center justify-center text-slate-400 border border-slate-200">
                                    <i class="fa-solid fa-ticket"></i>
                                </div>
                            </div>

                            <div class="mb-6">
                                <span class="text-4xl font-black text-slate-900 tracking-tighter">
                                    {{ $event->price == 0 ? 'Gratis' : 'Rp '.number_format($event->price, 0, ',', '.') }}
                                </span>
                            </div>

                            <p class="text-sm text-slate-500 mb-8 font-medium leading-relaxed pb-6 border-b border-slate-100">
                                Hanya akses masuk ke live webinar. Tidak termasuk sertifikat dan materi eksklusif.
                            </p>
                            
                            <form action="{{ route('user.event.register', $event->id) }}" method="POST" class="registration-form">
                                @csrf
                                <input type="hidden" name="tier" value="free">
                                <button class="w-full py-5 bg-white border-2 border-slate-200 text-slate-600 font-black rounded-2xl text-[10px] uppercase tracking-[0.2em] hover:bg-slate-50 hover:border-slate-300 transition-all btn-register active:scale-95">
                                    Pilih General
                                </button>
                            </form>
                        </div>

                    @endguest

                    <div class="text-center">
                        <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest flex items-center justify-center gap-2">
                            <i class="fa-solid fa-lock text-emerald-500"></i> Pembayaran Aman & Terenkripsi
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
    const forms = document.querySelectorAll('.registration-form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const btn = this.querySelector('.btn-register');
            if(btn) {
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-lg"></i>';
                btn.setAttribute('disabled', 'true');
                btn.classList.add('opacity-80', 'cursor-not-allowed', 'scale-100');
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        const swalConfig = {
            customClass: {
                popup: 'rounded-[2.5rem] p-4',
                confirmButton: 'rounded-2xl px-8 py-3.5 font-black uppercase tracking-widest text-[10px] shadow-lg',
                title: 'font-black text-2xl tracking-tighter text-slate-900',
                htmlContainer: 'text-sm font-medium text-slate-500'
            }
        };

        @if(session('error'))
            Swal.fire({
                ...swalConfig,
                icon: 'error',
                title: 'Oops!',
                text: "{{ session('error') }}",
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Coba Lagi',
            });
        @endif

        @if(session('success'))
            Swal.fire({
                ...swalConfig,
                icon: 'success',
                title: 'Yeay!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#10b981',
                confirmButtonText: 'Lanjutkan',
            });
        @endif

        @if($errors->any())
            Swal.fire({
                ...swalConfig,
                icon: 'warning',
                title: 'Ada Kesalahan',
                html: `
                    <ul class="text-left mt-2 space-y-2 bg-slate-50 p-4 rounded-2xl">
                        @foreach ($errors->all() as $error)
                            <li class="flex items-start gap-2"><i class="fa-solid fa-circle-exclamation text-amber-500 mt-1"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                `,
                confirmButtonColor: '#f59e0b',
                confirmButtonText: 'Perbaiki',
            });
        @endif
    });
</script>
@endpush
@endsection