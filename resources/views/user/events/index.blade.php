@extends('layouts.app')

@section('content')
<div class="py-16 px-4 max-w-7xl mx-auto">
    
    <div class="text-center max-w-3xl mx-auto mb-20" data-aos="fade-down">
        <h2 class="text-4xl md:text-5xl font-black text-slate-900 tracking-tight mb-6">
            Jelajahi <span class="text-indigo-600">Wawasan Baru</span>
        </h2>
        <p class="text-lg text-slate-600 font-medium mb-10 leading-relaxed">
            Temukan workshop yang sesuai dengan minat Anda. <br class="hidden md:block"> Kami menyajikan materi terbaik dari para ahli.
        </p>

        <form action="{{ route('user.events.index') }}" method="GET" class="relative w-full shadow-[0_10px_40px_rgb(79,70,229,0.08)] rounded-full group">
            <input type="text" name="search" value="{{ request('search') }}" 
                placeholder="Apa yang ingin Anda pelajari hari ini?" 
                class="w-full pl-8 pr-20 py-6 rounded-full bg-white border-2 border-slate-100 hover:border-slate-200 focus:border-indigo-500 outline-none font-bold text-slate-800 text-lg transition-all shadow-sm">
            
            <button type="submit" class="absolute right-3 top-3 bottom-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-full px-8 transition-all flex items-center justify-center shadow-md">
                <i class="fa-solid fa-magnifying-glass text-xl"></i>
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        @forelse($events as $event)
        <div data-aos="fade-up" class="group bg-white rounded-[2.5rem] border border-slate-100 overflow-hidden hover:shadow-[0_20px_50px_rgb(0,0,0,0.08)] hover:-translate-y-2 transition-all duration-300 flex flex-col h-full relative">
            
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-indigo-100 rounded-full blur-[50px] opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-0"></div>

            <div class="aspect-[4/3] md:aspect-video overflow-hidden relative bg-slate-50 z-10">
                @if($event->image)
                    <img src="{{ asset('storage/' . $event->image) }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="{{ $event->title }}">
                @else
                    <div class="w-full h-full flex flex-col items-center justify-center text-slate-300 bg-slate-100/50">
                        <i class="fa-solid fa-image text-5xl mb-2"></i>
                        <span class="font-black uppercase tracking-widest text-sm">EduTech</span>
                    </div>
                @endif

                <div class="absolute top-4 right-4 flex flex-col items-end gap-2">
                    <span class="bg-white/95 backdrop-blur-md px-4 py-2 rounded-xl text-xs font-black text-slate-800 shadow-md uppercase tracking-wide border border-white">
                        Start: {{ $event->price == 0 ? 'Gratis' : 'Rp '.number_format($event->price, 0, ',', '.') }}
                    </span>
                    @if($event->premium_price)
                        <span class="bg-indigo-600/95 backdrop-blur-md px-4 py-2 rounded-xl text-xs font-black text-white shadow-md uppercase tracking-wide flex items-center gap-1">
                            <i class="fa-solid fa-crown text-[10px]"></i> Premium Available
                        </span>
                    @endif
                </div>
            </div>

            <div class="p-8 flex flex-col flex-grow z-10 bg-white">
                
                <div class="flex gap-5 mb-6">
                    <div class="shrink-0 w-16 h-16 bg-indigo-50/50 rounded-2xl flex flex-col items-center justify-center text-center border border-indigo-100/50 group-hover:bg-indigo-100 transition-colors">
                        <span class="text-xl font-black text-indigo-600 leading-none block">
                            {{ $event->start_time->format('d') }}
                        </span>
                        <span class="text-[10px] font-bold text-indigo-500 uppercase tracking-wider mt-1">
                            {{ $event->start_time->format('M') }}
                        </span>
                    </div>

                    <div>
                        <h3 class="text-xl font-black text-slate-900 leading-tight line-clamp-2 group-hover:text-indigo-600 transition-colors" title="{{ $event->title }}">
                            {{ strtoupper($event->title) }}
                        </h3>
                    </div>
                </div>

                <div class="space-y-4 mb-8 border-t border-slate-50 pt-6 mt-auto">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-500 border border-slate-100">
                            <i class="fa-regular fa-clock text-lg"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jam Pelaksanaan</span>
                            <span class="text-base font-bold text-slate-800">
                                {{ $event->start_time->format('H:i') }} - {{ $event->end_time->format('H:i') }} WIB
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-amber-50/50 flex items-center justify-center text-amber-600 border border-amber-100/50">
                            <i class="fa-solid fa-microphone-lines text-lg"></i>
                        </div>
                        <div class="flex flex-col overflow-hidden">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Narasumber</span>
                            <span class="text-base font-bold text-slate-800 truncate">
                                @if(is_array($event->speaker))
                                    {{ implode(', ', $event->speaker) }}
                                @else
                                    {{ $event->speaker }}
                                @endif
                            </span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('event.show', $event->id) }}" class="w-full py-4 bg-slate-900 text-white font-black rounded-xl text-center uppercase tracking-widest text-sm hover:bg-indigo-600 hover:text-white transition-all shadow-[0_10px_20px_rgb(0,0,0,0.1)] hover:shadow-[0_10px_30px_rgb(79,70,229,0.3)] flex items-center justify-center gap-2 group-hover:gap-4 active:scale-95">
                    Lihat Detail <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>
        </div>
        @empty
        <div class="col-span-full py-24 text-center">
            <div class="inline-block p-8 rounded-full bg-slate-50 mb-6 shadow-inner border border-slate-100">
                <i class="fa-regular fa-folder-open text-6xl text-slate-300"></i>
            </div>
            <h3 class="text-2xl font-black text-slate-700">Belum Ada Jadwal</h3>
            <p class="text-slate-500 mt-2 font-medium">Silakan cek kembali nanti untuk update terbaru.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-20">
        {{ $events->appends(['search' => request('search')])->links() }}
    </div>
</div>
@endsection