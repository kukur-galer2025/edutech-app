@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 relative overflow-x-hidden font-sans pb-24 -mt-12 pt-12">
    
    <div class="absolute top-0 left-0 w-full h-[500px] bg-gradient-to-b from-indigo-100/50 via-pink-50/30 to-transparent pointer-events-none z-0"></div>

    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 relative z-10">

        <div class="text-center max-w-3xl mx-auto mb-20" data-aos="fade-down">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-slate-200 shadow-sm mb-6">
                <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Edutech Blog & Insight</span>
            </div>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-slate-900 leading-tight tracking-tighter mb-6">
                Eksplorasi Ilmu & <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-pink-500">Inspirasi Karir</span>
            </h1>
            <p class="text-slate-500 text-sm md:text-base font-medium leading-relaxed">
                Temukan artikel terbaru seputar teknologi, tips karir, dan materi edukasi eksklusif yang ditulis langsung oleh para expert kami.
            </p>
        </div>

        <div class="flex flex-col md:flex-row justify-between items-center gap-6 mb-12 bg-white/60 backdrop-blur-xl p-4 rounded-3xl border border-slate-200 shadow-[0_10px_40px_rgb(0,0,0,0.03)]" data-aos="fade-up" data-aos-delay="100">
            
            <div class="flex gap-2 w-full md:w-auto overflow-x-auto pb-2 md:pb-0 hide-scrollbar">
                <a href="{{ route('articles.index', ['search' => request('search')]) }}" 
                   class="px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest whitespace-nowrap transition-colors {{ !request('category') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/30' : 'bg-white text-slate-500 hover:bg-slate-50 border border-slate-200' }}">
                    Semua Artikel
                </a>

                @if(isset($categories))
                    @foreach($categories as $cat)
                        <a href="{{ route('articles.index', ['category' => $cat, 'search' => request('search')]) }}" 
                           class="px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest whitespace-nowrap transition-colors {{ request('category') == $cat ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/30' : 'bg-white text-slate-500 hover:bg-slate-50 border border-slate-200' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                @endif
            </div>
            
            <form action="{{ route('articles.index') }}" method="GET" class="relative w-full md:w-80">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                
                <button type="submit" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-indigo-600 z-10 cursor-pointer">
                    <i class="fa-solid fa-search"></i>
                </button>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari artikel..." class="w-full pl-12 pr-4 py-3 rounded-2xl bg-white border border-slate-200 focus:border-indigo-500 outline-none text-sm font-medium transition-all shadow-sm">
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 md:gap-10">
            
            @forelse($articles as $article)
            <article class="group bg-white rounded-[2.5rem] border border-slate-100 overflow-hidden shadow-[0_10px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_20px_50px_rgb(79,70,229,0.1)] transition-all duration-500 hover:-translate-y-2 flex flex-col" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <a href="{{ route('articles.show', $article->slug) }}" class="h-56 overflow-hidden relative block">
                    <div class="absolute top-4 left-4 z-20">
                        <span class="px-4 py-2 bg-white/90 backdrop-blur text-indigo-600 text-[9px] font-black uppercase tracking-widest rounded-xl shadow-sm">{{ $article->category }}</span>
                    </div>
                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                </a>
                
                <div class="p-8 flex-grow flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">
                            <span><i class="fa-regular fa-calendar mr-1"></i> {{ $article->created_at->translatedFormat('d M Y') }}</span>
                            <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                            <span><i class="fa-regular fa-clock mr-1"></i> {{ $article->read_time }} Min Read</span>
                        </div>
                        <a href="{{ route('articles.show', $article->slug) }}">
                            <h3 class="text-xl font-black text-slate-900 mb-3 leading-snug group-hover:text-indigo-600 transition-colors line-clamp-2">
                                {{ $article->title }}
                            </h3>
                        </a>
                        <p class="text-slate-500 text-sm font-medium leading-relaxed mb-6 line-clamp-3">
                            {{ Str::limit(strip_tags($article->content), 120) }}
                        </p>
                    </div>
                    <div class="border-t border-slate-100 pt-6">
                        <a href="{{ route('articles.show', $article->slug) }}" class="text-indigo-600 text-xs font-black uppercase tracking-widest flex items-center gap-2 group/btn">
                            Baca Selengkapnya <i class="fa-solid fa-arrow-right transform group-hover/btn:translate-x-2 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </article>
            @empty
            <div class="col-span-full py-20 text-center">
                <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-300">
                    <i class="fa-solid fa-newspaper text-4xl"></i>
                </div>
                @if(request('search') || request('category'))
                    <h3 class="text-2xl font-black text-slate-800 mb-2">Pencarian Tidak Ditemukan</h3>
                    <p class="text-slate-500 font-medium mb-6">Kami tidak menemukan artikel yang sesuai dengan filter Anda.</p>
                    <a href="{{ route('articles.index') }}" class="inline-block px-6 py-3 bg-indigo-50 text-indigo-600 font-black rounded-xl text-[10px] uppercase tracking-widest">
                        Reset Filter
                    </a>
                @else
                    <h3 class="text-2xl font-black text-slate-800 mb-2">Belum ada artikel</h3>
                    <p class="text-slate-500 font-medium">Nantikan update artikel edukatif terbaru dari kami.</p>
                @endif
            </div>
            @endforelse

        </div>

        <div class="mt-16 flex justify-center" data-aos="fade-up">
            {{ $articles->links() }}
        </div>

    </div>
</div>

<style>
    .hide-scrollbar::-webkit-scrollbar { display: none; }
    .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endsection