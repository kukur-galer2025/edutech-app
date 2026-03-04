@extends('layouts.app')

@section('content')

{{-- HERO SECTION --}}
<section id="hero" class="relative w-full overflow-hidden bg-[#f8fafc] rounded-b-[3rem] md:rounded-b-[5rem] border-b border-slate-200 shadow-[0_20px_50px_rgb(0,0,0,0.03)] z-20">
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] md:w-[1000px] h-[600px] bg-indigo-400/10 rounded-full blur-[100px] md:blur-[120px] opacity-80 mix-blend-multiply animate-pulse"></div>
    <div class="absolute bottom-0 right-0 w-[400px] md:w-[800px] h-[600px] bg-purple-400/10 rounded-full blur-[80px] md:blur-[100px] opacity-80 mix-blend-multiply"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 py-24 md:py-48 text-center">
        <div data-aos="fade-down" class="inline-flex items-center gap-3 px-5 py-2.5 rounded-full bg-white/60 backdrop-blur-md border border-indigo-100 shadow-[0_8px_30px_rgb(79,70,229,0.08)] mb-8 md:mb-10 cursor-default hover:scale-105 transition-transform">
            <span class="flex h-3 w-3 relative">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-indigo-500"></span>
            </span>
            <span class="text-xs md:text-sm font-black text-indigo-600 tracking-widest uppercase">Portal Event Terpercaya</span>
        </div>

        <h1 data-aos="fade-up" data-aos-delay="100" class="text-4xl md:text-6xl lg:text-[5.5rem] font-black text-slate-900 leading-[1.1] md:leading-[1.0] tracking-tight mb-6 md:mb-10">
            Jelajahi <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 drop-shadow-sm">Event Seru</span> <br>
            Untuk Masa Depanmu.
        </h1>

        <p data-aos="fade-up" data-aos-delay="200" class="text-base md:text-xl text-slate-500 font-medium max-w-3xl mx-auto mb-10 md:mb-14 leading-relaxed">
            Temukan ribuan seminar, workshop, dan konferensi inspiratif dari berbagai bidang. Tingkatkan wawasan dan perluas jaringan Anda sekarang.
        </p>

        <div data-aos="fade-up" data-aos-delay="300" class="flex flex-col sm:flex-row items-center justify-center gap-4 md:gap-6">
            <a href="{{ route('user.events.index') }}" class="w-full sm:w-auto px-8 md:px-12 py-4 md:py-5 bg-indigo-600 text-white rounded-2xl font-black text-sm uppercase tracking-[0.2em] shadow-[0_10px_40px_rgb(79,70,229,0.3)] hover:shadow-[0_15px_50px_rgb(79,70,229,0.5)] hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-3">
                Cari Event <i class="fa-solid fa-magnifying-glass"></i>
            </a>
            <a href="#journey" class="w-full sm:w-auto px-8 md:px-12 py-4 md:py-5 bg-white text-slate-700 rounded-2xl font-black text-sm uppercase tracking-[0.2em] border-2 border-slate-100 hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600 transition-all duration-300 flex items-center justify-center gap-3 shadow-sm">
                <i class="fa-solid fa-calendar-days"></i> Lihat Jadwal
            </a>
        </div>
    </div>
</section>

{{-- STATS SECTION --}}
<section id="stats" class="max-w-7xl mx-auto px-6 -mt-16 relative z-30">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8">
        @php $stats = [
            ['icon' => 'fa-calendar-check', 'val' => '500+', 'label' => 'Event Tersedia', 'grad' => 'from-blue-500 to-cyan-400', 'bg' => 'bg-blue-50'],
            ['icon' => 'fa-users', 'val' => '15K+', 'label' => 'Peserta', 'grad' => 'from-indigo-500 to-purple-500', 'bg' => 'bg-indigo-50'],
            ['icon' => 'fa-thumbs-up', 'val' => '99%', 'label' => 'Kepuasan', 'grad' => 'from-fuchsia-500 to-pink-500', 'bg' => 'bg-pink-50'],
            ['icon' => 'fa-microphone-lines', 'val' => '300+', 'label' => 'Pembicara', 'grad' => 'from-orange-400 to-amber-400', 'bg' => 'bg-amber-50']
        ]; @endphp
        @foreach($stats as $i => $stat)
        <div data-aos="fade-up" data-aos-delay="{{ ($i+1)*100 }}" class="bg-white p-6 md:p-8 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 flex flex-col items-center justify-center text-center group hover:-translate-y-2 hover:shadow-[0_15px_40px_rgb(0,0,0,0.08)] hover:border-indigo-100 transition-all duration-300 relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-24 h-24 rounded-full {{ $stat['bg'] }} opacity-50 group-hover:scale-150 transition-transform duration-500 ease-out z-0"></div>
            
            <div class="relative z-10 w-12 h-12 md:w-16 md:h-16 rounded-2xl bg-gradient-to-br {{ $stat['grad'] }} flex items-center justify-center text-white text-xl md:text-2xl shadow-lg mb-5 group-hover:scale-110 group-hover:rotate-3 transition-transform">
                <i class="fa-solid {{ $stat['icon'] }}"></i>
            </div>
            <h3 class="relative z-10 text-3xl md:text-4xl font-black text-slate-800 mb-1 tracking-tight">{{ $stat['val'] }}</h3>
            <p class="relative z-10 text-[10px] md:text-xs font-bold text-slate-400 uppercase tracking-widest">{{ $stat['label'] }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- PARTNERS --}}
<section id="partners" class="py-16 mt-6">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <p class="text-slate-400 text-xs font-bold uppercase tracking-[0.3em] mb-8">Didukung Oleh Institusi Terpercaya</p>
        <div class="flex flex-wrap justify-center items-center gap-10 md:gap-20 grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all duration-500">
            <div class="group relative" data-aos="fade-up" data-aos-delay="0">
                <img src="{{ asset('img/unsoed.png') }}" alt="UNSOED" class="h-16 md:h-20 object-contain group-hover:scale-110 transition-transform drop-shadow-sm">
            </div>
            <div class="group relative" data-aos="fade-up" data-aos-delay="100">
                <img src="{{ asset('img/edukator.webp') }}" alt="Edukator ID" class="h-14 md:h-16 object-contain group-hover:scale-110 transition-transform drop-shadow-sm">
            </div>
            <div class="group relative" data-aos="fade-up" data-aos-delay="200">
                <img src="{{ asset('img/tutwuri.png') }}" alt="Kemendikbud" class="h-16 md:h-20 object-contain group-hover:scale-110 transition-transform drop-shadow-sm">
            </div>
        </div>
    </div>
</section>

{{-- VALUES MARQUEE --}}
<section id="values" class="py-8 md:py-10 bg-slate-50 border-y border-slate-100 overflow-hidden relative">
    <div class="absolute inset-y-0 left-0 w-20 md:w-32 bg-gradient-to-r from-slate-50 to-transparent z-10"></div>
    <div class="absolute inset-y-0 right-0 w-20 md:w-32 bg-gradient-to-l from-slate-50 to-transparent z-10"></div>

    <div class="flex gap-4 md:gap-6 animate-marquee whitespace-nowrap items-center">
        @for($i=0; $i<2; $i++)
            @php $tags = [
                ['i'=>'fa-ticket', 't'=>'Tiket Resmi'],
                ['i'=>'fa-video', 't'=>'Akses Webinar'],
                ['i'=>'fa-certificate', 't'=>'E-Sertifikat'],
                ['i'=>'fa-users-line', 't'=>'Networking Luas'],
                ['i'=>'fa-calendar-days', 't'=>'Jadwal Fleksibel'],
                ['i'=>'fa-star', 't'=>'Event Berkualitas'],
                ['i'=>'fa-handshake', 't'=>'Mitra Terpercaya']
            ]; @endphp
            @foreach($tags as $tag)
            <div class="px-6 md:px-8 py-3 md:py-4 rounded-full border border-slate-200 bg-white text-slate-600 font-black uppercase tracking-widest text-[10px] md:text-xs flex items-center gap-3 shadow-sm hover:border-indigo-300 hover:text-indigo-600 transition-colors cursor-default">
                <i class="fa-solid {{ $tag['i'] }} text-indigo-500 text-base md:text-lg"></i> {{ $tag['t'] }}
            </div>
            @endforeach
        @endfor
    </div>
</section>

{{-- JOURNEY SECTION --}}
<section id="journey" class="py-24 md:py-32 px-6 max-w-7xl mx-auto overflow-hidden">
    <div class="text-center mb-16 md:mb-24">
        <span class="text-indigo-600 font-black uppercase tracking-widest text-xs mb-3 block">Alur Pendaftaran</span>
        <h2 class="text-3xl md:text-5xl font-black text-slate-900 mb-4 tracking-tight">Langkah Mudah <span class="text-indigo-600">Mengikuti Event.</span></h2>
        <p class="text-slate-500 text-base md:text-lg max-w-2xl mx-auto">Kami menyederhanakan proses pendaftaran agar Anda bisa fokus menikmati acara.</p>
    </div>

    <div class="relative">
        <div class="absolute left-4 md:left-1/2 transform md:-translate-x-1/2 w-1 h-full bg-slate-100 rounded-full">
            <div class="w-full h-full bg-gradient-to-b from-indigo-500 via-purple-500 to-pink-500 opacity-20"></div>
        </div>

        <div class="space-y-12 md:space-y-24">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 md:gap-8 relative group pl-12 md:pl-0">
                <div class="order-1 w-full md:w-5/12 text-left md:text-right" data-aos="fade-right">
                    <h3 class="text-xl md:text-2xl font-black text-slate-900 mb-2">1. Temukan Event</h3>
                    <p class="text-slate-500 text-sm md:text-base leading-relaxed">Cari event sesuai minat Anda, mulai dari teknologi, bisnis, hingga seni dan budaya.</p>
                </div>
                <div class="absolute left-0 md:static md:order-2 z-10 w-9 h-9 md:w-16 md:h-16 rounded-full bg-white border-4 border-indigo-100 group-hover:border-indigo-500 flex items-center justify-center text-indigo-500 text-sm md:text-xl font-black shadow-lg transition-colors duration-300">1</div>
                <div class="hidden md:block md:order-3 w-5/12 text-left" data-aos="fade-left">
                    <span class="inline-block px-5 py-2 rounded-xl bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-widest shadow-sm border border-indigo-100">Pilih Topik</span>
                </div>
            </div>

            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 md:gap-8 relative group pl-12 md:pl-0">
                <div class="hidden md:block md:order-1 w-5/12 text-right" data-aos="fade-right">
                    <span class="inline-block px-5 py-2 rounded-xl bg-purple-50 text-purple-600 text-[10px] font-black uppercase tracking-widest shadow-sm border border-purple-100">Registrasi</span>
                </div>
                <div class="absolute left-0 md:static md:order-2 z-10 w-9 h-9 md:w-16 md:h-16 rounded-full bg-white border-4 border-purple-100 group-hover:border-purple-500 flex items-center justify-center text-purple-500 text-sm md:text-xl font-black shadow-lg transition-colors duration-300">2</div>
                <div class="order-1 md:order-3 w-full md:w-5/12 text-left" data-aos="fade-left">
                    <h3 class="text-xl md:text-2xl font-black text-slate-900 mb-2">2. Daftar & Bayar</h3>
                    <p class="text-slate-500 text-sm md:text-base leading-relaxed">Isi formulir pendaftaran dan selesaikan pembayaran dengan metode yang aman dan mudah.</p>
                </div>
            </div>

            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 md:gap-8 relative group pl-12 md:pl-0">
                <div class="order-1 w-full md:w-5/12 text-left md:text-right" data-aos="fade-right">
                    <h3 class="text-xl md:text-2xl font-black text-slate-900 mb-2">3. Hadiri & Nikmati</h3>
                    <p class="text-slate-500 text-sm md:text-base leading-relaxed">Dapatkan akses ke acara, materi eksklusif, dan e-sertifikat setelah acara selesai.</p>
                </div>
                <div class="absolute left-0 md:static md:order-2 z-10 w-9 h-9 md:w-16 md:h-16 rounded-full bg-white border-4 border-pink-100 group-hover:border-pink-500 flex items-center justify-center text-pink-500 text-sm md:text-xl font-black shadow-lg transition-colors duration-300">3</div>
                <div class="hidden md:block md:order-3 w-5/12 text-left" data-aos="fade-left">
                    <span class="inline-block px-5 py-2 rounded-xl bg-pink-50 text-pink-600 text-[10px] font-black uppercase tracking-widest shadow-sm border border-pink-100">Selesai</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- POPULAR PROGRAMS --}}
<section id="programs" class="py-20 md:py-24 px-6 max-w-7xl mx-auto bg-slate-50 rounded-[3rem] md:rounded-[4rem] border border-slate-100 mb-20 shadow-[0_8px_30px_rgb(0,0,0,0.02)]">
    <div class="flex flex-col md:flex-row justify-between items-end mb-12 md:mb-16 gap-6 px-4 md:px-8">
        <div>
            <span class="text-indigo-600 font-black uppercase tracking-widest text-xs mb-3 block">Trending</span>
            <h2 class="text-3xl md:text-5xl font-black text-slate-900 mb-2 tracking-tight">
                Event <span class="text-indigo-600">Populer.</span>
            </h2>
            <p class="text-slate-500 text-base md:text-lg">Jangan lewatkan acara-acara yang sedang trending saat ini.</p>
        </div>
        <a href="{{ route('user.events.index') }}" class="px-6 py-3 bg-white border border-slate-200 text-sm font-bold text-slate-700 hover:text-indigo-600 hover:border-indigo-200 rounded-xl transition-all flex items-center gap-2 group shadow-sm">
            Lihat Semua Event <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 px-4 md:px-8">
        @foreach($featuredEvents as $event)
        <div data-aos="fade-up" class="group flex flex-col bg-white rounded-3xl overflow-hidden border border-slate-100 hover:shadow-[0_20px_50px_rgb(0,0,0,0.08)] hover:-translate-y-2 transition-all duration-300">
            <div class="relative w-full aspect-[4/3] md:aspect-video overflow-hidden bg-slate-100">
                @if($event->image)
                    <img src="{{ asset('storage/' . $event->image) }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-300"><i class="fa-solid fa-image text-4xl"></i></div>
                @endif
                <div class="absolute top-4 right-4 z-10">
                    <span class="px-4 py-2 bg-white/90 backdrop-blur-md text-slate-800 text-[10px] font-black uppercase tracking-widest rounded-xl shadow-lg border border-white/50">
                        {{ $event->price == 0 ? 'Gratis' : 'Rp '.number_format($event->price, 0, ',', '.') }}
                    </span>
                </div>
            </div>
            <div class="p-6 md:p-8 flex-1 flex flex-col relative">
                <div class="absolute -top-8 left-6 w-12 h-12 bg-indigo-600 text-white rounded-2xl flex flex-col items-center justify-center shadow-lg border-2 border-white">
                    <span class="text-sm font-black leading-none">{{ \Carbon\Carbon::parse($event->start_time)->format('d') }}</span>
                    <span class="text-[8px] font-bold uppercase tracking-wider">{{ \Carbon\Carbon::parse($event->start_time)->format('M') }}</span>
                </div>
                
                <div class="mt-4">
                    <h3 class="text-xl md:text-2xl font-black text-slate-900 leading-snug mb-3 group-hover:text-indigo-600 transition-colors line-clamp-2">
                        <a href="{{ route('event.show', $event->id) }}">{{ $event->title }}</a>
                    </h3>
                    <p class="text-sm text-slate-500 font-medium mb-6 line-clamp-2">
                        {{ strip_tags($event->description) }}
                    </p>
                </div>

                <div class="mt-auto pt-6 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs text-slate-400 font-bold flex items-center gap-2">
                        <i class="fa-solid fa-users text-indigo-300"></i> {{ $event->quota }} Kuota
                    </span>
                    <a href="{{ route('event.show', $event->id) }}" class="text-[10px] md:text-xs font-black uppercase tracking-widest text-indigo-600 hover:text-indigo-800 flex items-center gap-2 transition-colors">
                        Daftar <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- FEATURES SECTION --}}
<section id="features" class="py-20 px-6 max-w-7xl mx-auto">
    <div class="mb-16 md:text-center max-w-3xl mx-auto">
        <span class="text-indigo-600 font-black uppercase tracking-widest text-xs mb-3 block">Keunggulan Platform</span>
        <h2 class="text-3xl md:text-5xl font-black text-slate-900 mb-6 tracking-tight">Platform Event <span class="text-indigo-600">Terlengkap.</span></h2>
        <p class="text-slate-500 text-base md:text-lg">Kami menyediakan berbagai fitur dan kemudahan untuk memastikan pengalaman event terbaik bagi Anda.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 md:grid-rows-2 gap-6">
        <div data-aos="fade-up" class="md:col-span-1 md:row-span-2 bg-indigo-50/50 rounded-[2.5rem] p-8 md:p-10 border border-indigo-100 relative overflow-hidden group hover:bg-indigo-50 transition-colors">
            <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-500/10 rounded-full blur-[60px] -mr-16 -mt-16 transition-all group-hover:bg-indigo-500/20"></div>
            <div class="relative z-10 flex flex-col h-full">
                <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center shadow-sm mb-8 border border-slate-100 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-star text-indigo-600 text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-slate-900 mb-4 tracking-tight">Event Pilihan Berkualitas</h3>
                    <p class="text-slate-600 text-sm md:text-base leading-relaxed">
                        Kami mengkurasi event terbaik dari penyelenggara terpercaya untuk memastikan kualitas materi dan pengalaman belajar Anda selalu maksimal.
                    </p>
                </div>
            </div>
        </div>

        <div data-aos="fade-up" data-aos-delay="100" class="md:col-span-2 bg-slate-900 rounded-[2.5rem] p-8 md:p-10 relative overflow-hidden text-white flex flex-col md:flex-row items-center justify-between gap-8 group">
            <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-purple-700 opacity-90 z-0"></div>
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-20 z-0 mix-blend-overlay"></div>
            
            <div class="relative z-10 md:w-3/5">
                <h3 class="text-2xl md:text-3xl font-black mb-3 tracking-tight">Beragam Kategori Topik</h3>
                <p class="text-indigo-100 text-sm md:text-base leading-relaxed">Mulai dari seminar bisnis, workshop kreatif, koding, hingga konferensi teknologi skala internasional tersedia dalam satu platform.</p>
            </div>
            <div class="relative z-10 md:w-2/5 flex justify-end">
                <div class="bg-white/10 backdrop-blur-md border border-white/20 p-5 rounded-2xl flex items-center gap-5 transform group-hover:scale-105 transition-transform rotate-3 shadow-2xl">
                    <div class="w-12 h-12 bg-amber-400 rounded-full flex items-center justify-center text-amber-900 text-xl shadow-inner">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div class="space-y-2">
                        <div class="h-2.5 w-24 bg-white/60 rounded-full"></div>
                        <div class="h-2.5 w-16 bg-white/40 rounded-full"></div>
                    </div>
                </div>
            </div>
        </div>

        <div data-aos="fade-up" data-aos-delay="200" class="bg-white rounded-[2.5rem] p-8 border border-slate-100 group hover:border-pink-200 hover:shadow-[0_10px_40px_rgb(236,72,153,0.05)] transition-all">
            <div class="w-14 h-14 bg-pink-50 rounded-2xl flex items-center justify-center text-pink-500 text-xl mb-6 group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-clock"></i>
            </div>
            <h3 class="text-xl font-black text-slate-900 mb-3 tracking-tight">Akses Kapan Saja</h3>
            <p class="text-slate-500 text-sm leading-relaxed">Dapatkan rekaman event premium untuk ditonton ulang kapan saja Anda butuhkan.</p>
        </div>

        <div data-aos="fade-up" data-aos-delay="300" class="bg-white rounded-[2.5rem] p-8 border border-slate-100 group hover:border-emerald-200 hover:shadow-[0_10px_40px_rgb(16,185,129,0.05)] transition-all">
            <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-500 text-xl mb-6 group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-comments"></i>
            </div>
            <h3 class="text-xl font-black text-slate-900 mb-3 tracking-tight">Komunitas Aktif</h3>
            <p class="text-slate-500 text-sm leading-relaxed">Bergabung dengan grup diskusi untuk tanya jawab dan berjejaring dengan peserta lain.</p>
        </div>
    </div>
</section>

{{-- VISION SECTION --}}
<section id="vision" class="relative w-full py-32 md:py-48 my-20 bg-fixed bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=2070&auto=format&fit=crop');">
    <div class="absolute inset-0 bg-slate-900/80 backdrop-blur-sm"></div>
    <div class="relative z-10 max-w-5xl mx-auto px-6 text-center">
        <span class="inline-block py-2 px-6 rounded-full border border-white/20 bg-white/10 text-white text-xs font-black uppercase tracking-[0.3em] mb-8 backdrop-blur-md shadow-lg">Visi Kami</span>
        <h2 class="text-3xl md:text-6xl lg:text-7xl font-black text-white mb-8 leading-tight tracking-tight">
            "Menghubungkan orang dengan <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-300 to-cyan-300">pengetahuan & inspirasi.</span>"
        </h2>
        <p class="text-slate-300 text-lg md:text-xl font-medium italic">— Tim Edutech ID</p>
    </div>
</section>

{{-- GALLERY --}}
<section id="gallery" class="py-20 md:py-24 px-6 max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-end mb-12 md:mb-16 gap-6">
        <div>
            <span class="text-indigo-600 font-black uppercase tracking-widest text-xs mb-3 block">Dokumentasi</span>
            <h2 class="text-3xl md:text-5xl font-black text-slate-900 mb-2 tracking-tight">Keseruan <span class="text-indigo-600">Event Kami.</span></h2>
            <p class="text-slate-500 text-base md:text-lg">Intip momen-momen seru dari event yang telah terlaksana.</p>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 md:grid-rows-2 gap-4 md:gap-6 h-[500px] md:h-[600px]">
        <div data-aos="zoom-in" class="col-span-2 row-span-2 relative rounded-[2rem] md:rounded-[3rem] overflow-hidden group cursor-pointer shadow-lg">
            <img src="https://images.unsplash.com/photo-1544531586-fde5298cdd40?q=80&w=2070&auto=format&fit=crop" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/20 to-transparent flex flex-col justify-end p-8 md:p-10 opacity-80 group-hover:opacity-100 transition-opacity">
                <span class="text-xs font-bold text-indigo-300 mb-2 tracking-widest uppercase">Webinar Nasional</span>
                <h4 class="text-2xl md:text-3xl font-black text-white leading-tight">Digital Marketing Summit 2024</h4>
            </div>
        </div>

        <div data-aos="zoom-in" data-aos-delay="100" class="col-span-2 md:col-span-2 row-span-1 relative rounded-[2rem] overflow-hidden group cursor-pointer shadow-sm hover:shadow-lg transition-shadow">
            <img src="https://images.unsplash.com/photo-1515187029135-18ee286d815b?q=80&w=2070&auto=format&fit=crop" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
        </div>

        <div data-aos="zoom-in" data-aos-delay="200" class="col-span-1 row-span-1 relative rounded-[2rem] overflow-hidden group cursor-pointer shadow-sm hover:shadow-lg transition-shadow">
            <img src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?q=80&w=2070&auto=format&fit=crop" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
        </div>

        <div data-aos="zoom-in" data-aos-delay="300" class="col-span-1 row-span-1 relative rounded-[2rem] overflow-hidden group cursor-pointer shadow-sm hover:shadow-lg transition-shadow">
            <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=2070&auto=format&fit=crop" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
        </div>
    </div>
</section>

{{-- TESTIMONIALS --}}
<section id="testimonials" class="py-24 px-6 max-w-7xl mx-auto border-t border-slate-100 bg-slate-50/50 mt-10 rounded-[4rem] mb-20">
    <div class="text-center mb-16">
        <span class="text-indigo-600 font-black uppercase tracking-widest text-xs mb-3 block">Apa Kata Mereka?</span>
        <h2 class="text-3xl md:text-5xl font-black text-slate-900 tracking-tight">Testimoni Peserta</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 px-4">
        @php $testimonials = [
            ['name' => 'Sarah Wijaya', 'role' => 'Marketing Specialist', 'msg' => 'Seminar marketingnya sangat insightful! Pembicaranya kompeten dan materinya daging semua. Recommended banget!', 'img' => '12'],
            ['name' => 'Rudi Hartono', 'role' => 'Mahasiswa', 'msg' => 'Sangat terbantu dengan webinar gratis di sini. Banyak ilmu baru yang bisa saya terapkan langsung di tugas kampus.', 'img' => '5'],
            ['name' => 'Linda Permata', 'role' => 'Entrepreneur', 'msg' => 'Platform terbaik untuk mencari event networking. Saya bertemu banyak rekan bisnis dan mentor baru di sini.', 'img' => '3']
        ]; @endphp
        @foreach($testimonials as $t)
        <div data-aos="zoom-in" class="bg-white p-8 md:p-10 rounded-[2.5rem] border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.03)] hover:-translate-y-2 hover:shadow-[0_15px_40px_rgb(79,70,229,0.06)] transition-all duration-300">
            <div class="text-amber-400 text-sm mb-6 flex gap-1"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
            <p class="text-slate-600 mb-8 text-sm md:text-base leading-relaxed italic font-medium">"{{ $t['msg'] }}"</p>
            <div class="flex items-center gap-4 pt-6 border-t border-slate-50">
                <img src="https://i.pravatar.cc/150?img={{ $t['img'] }}" alt="User" class="w-12 h-12 rounded-full border-2 border-slate-100 object-cover">
                <div>
                    <h5 class="font-black text-slate-900 text-sm">{{ $t['name'] }}</h5>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">{{ $t['role'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- FAQ --}}
<section id="faq" class="py-24 px-6 max-w-5xl mx-auto">
    <div class="text-center mb-16">
        <h2 class="text-3xl md:text-5xl font-black text-slate-900 tracking-tight">Pertanyaan <span class="text-indigo-600">Umum</span></h2>
        <p class="text-slate-500 mt-4 text-base md:text-lg">Temukan jawaban untuk pertanyaan yang sering ditanyakan.</p>
    </div>
    
    @php
        $faqs = [
            ['q' => 'Apakah semua event di sini berbayar?', 'a' => 'Tidak, kami menyediakan banyak event gratis (webinar, talkshow) serta event berbayar (workshop intensif, konferensi). Anda bisa memfilter sesuai kebutuhan.'],
            ['q' => 'Bagaimana cara mendaftar event?', 'a' => 'Cukup pilih event yang Anda inginkan, klik tombol "Daftar", isi formulir data diri, dan ikuti instruksi pembayaran jika event tersebut berbayar.'],
            ['q' => 'Apakah saya akan mendapatkan sertifikat?', 'a' => 'Ya, sebagian besar event di platform kami menyediakan e-sertifikat yang dapat diunduh setelah Anda menyelesaikan event.'],
            ['q' => 'Apakah ada rekaman jika saya berhalangan hadir?', 'a' => 'Untuk peserta dengan tiket Premium, kami selalu menyediakan rekaman HD yang bisa diakses kapan saja melalui dashboard.'],
            ['q' => 'Metode pembayaran apa saja yang tersedia?', 'a' => 'Saat ini kami menerima pembayaran melalui Transfer Bank Manual (BCA, Mandiri, BNI, BRI) yang akan diverifikasi oleh Admin.'],
            ['q' => 'Bagaimana jika event dibatalkan?', 'a' => 'Jika event dibatalkan oleh penyelenggara, kami akan mengembalikan dana pendaftaran Anda 100% sesuai dengan kebijakan yang berlaku.']
        ];

        $leftFaqs = [];
        $rightFaqs = [];
        foreach($faqs as $index => $faq) {
            if($index % 2 == 0) $leftFaqs[] = $faq;
            else $rightFaqs[] = $faq;
        }
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
        <div class="flex flex-col gap-4">
            @foreach($leftFaqs as $faq)
            <div x-data="{ isOpen: false }" class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:border-indigo-200 transition-colors duration-300">
                <button @click="isOpen = !isOpen" class="w-full flex justify-between items-center p-6 text-left font-black text-slate-800 outline-none">
                    <span class="text-sm md:text-base pr-4 leading-snug tracking-tight">{{ $faq['q'] }}</span>
                    <span class="transition-transform duration-300 text-indigo-500 shrink-0 bg-indigo-50 w-8 h-8 flex items-center justify-center rounded-full" :class="{'rotate-180 bg-indigo-600 text-white': isOpen}">
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </span>
                </button>
                <div x-show="isOpen" x-collapse class="px-6 pb-6 text-slate-500 text-sm leading-relaxed border-t border-slate-50 pt-4">
                    {{ $faq['a'] }}
                </div>
            </div>
            @endforeach
        </div>

        <div class="flex flex-col gap-4">
            @foreach($rightFaqs as $faq)
            <div x-data="{ isOpen: false }" class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:border-indigo-200 transition-colors duration-300">
                <button @click="isOpen = !isOpen" class="w-full flex justify-between items-center p-6 text-left font-black text-slate-800 outline-none">
                    <span class="text-sm md:text-base pr-4 leading-snug tracking-tight">{{ $faq['q'] }}</span>
                    <span class="transition-transform duration-300 text-indigo-500 shrink-0 bg-indigo-50 w-8 h-8 flex items-center justify-center rounded-full" :class="{'rotate-180 bg-indigo-600 text-white': isOpen}">
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </span>
                </button>
                <div x-show="isOpen" x-collapse class="px-6 pb-6 text-slate-500 text-sm leading-relaxed border-t border-slate-50 pt-4">
                    {{ $faq['a'] }}
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- COMMUNITY CTA --}}
<section id="community" class="py-20 px-6 max-w-7xl mx-auto mb-10">
    <div class="relative rounded-[3rem] md:rounded-[4rem] overflow-hidden bg-emerald-600 shadow-[0_20px_50px_rgb(5,150,105,0.3)]" data-aos="fade-up">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/connected.png')] opacity-20 mix-blend-overlay"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-emerald-400 rounded-full mix-blend-multiply filter blur-[80px] opacity-70"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between p-12 md:p-20 lg:p-24 gap-12">
            <div class="text-center md:text-left max-w-2xl">
                <div class="inline-flex items-center gap-3 px-5 py-2 bg-emerald-800/30 backdrop-blur-md rounded-full text-emerald-50 text-xs font-black uppercase tracking-widest mb-8 border border-emerald-400/30">
                    <i class="fa-brands fa-whatsapp text-lg text-emerald-300"></i> Komunitas Resmi
                </div>
                <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-white mb-6 leading-tight tracking-tight drop-shadow-sm">
                    Gabung Grup <br> <span class="text-emerald-200">Diskusi Event</span>
                </h2>
                <p class="text-emerald-50 text-lg md:text-xl mb-10 font-medium">Dapatkan info event terbaru, diskon tiket khusus anggota, dan mulai berjejaring hari ini.</p>
                <a href="https://chat.whatsapp.com/..." target="_blank" class="inline-flex items-center gap-4 px-10 py-5 bg-white text-emerald-700 font-black rounded-2xl uppercase tracking-widest text-sm shadow-[0_10px_30px_rgb(255,255,255,0.2)] hover:bg-slate-50 hover:scale-105 transition-all">
                    Gabung Sekarang <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
            <div class="hidden md:flex w-64 h-64 bg-white/10 backdrop-blur-xl rounded-[3rem] items-center justify-center border border-white/30 shadow-2xl rotate-3 hover:rotate-0 transition-all duration-500 group">
                <i class="fa-brands fa-whatsapp text-9xl text-white drop-shadow-lg group-hover:scale-110 transition-transform duration-500"></i>
            </div>
        </div>
    </div>
</section>

<style>
    @keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
    .animate-marquee { animation: marquee 30s linear infinite; }
</style>

@endsection