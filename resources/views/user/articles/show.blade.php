@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-white relative overflow-x-hidden font-sans pb-24">
    
    <div class="pt-8 pb-12 lg:pt-12 lg:pb-16 px-4 max-w-4xl mx-auto">
        
        <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-3 text-xs font-black text-slate-400 hover:text-indigo-600 transition-all uppercase tracking-widest mb-10 group">
            <i class="fa-solid fa-arrow-left-long group-hover:-translate-x-1 transition-transform"></i> Kembali ke Blog
        </a>

        <div class="flex items-center gap-4 mb-6">
            <span class="px-4 py-1.5 bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-widest rounded-xl">
                {{ $article->category }}
            </span>
            <span class="text-slate-300">•</span>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                {{ $article->created_at->translatedFormat('d F Y') }}
            </span>
            <span class="text-slate-300">•</span>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest flex items-center gap-1.5">
                <i class="fa-regular fa-clock"></i> {{ $article->read_time }} Min Read
            </span>
        </div>

        <h1 class="text-3xl md:text-5xl lg:text-6xl font-black text-slate-900 leading-[1.2] tracking-tighter mb-10">
            {{ $article->title }}
        </h1>

        <div class="flex items-center justify-between py-6 border-y border-slate-100 mb-10">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-slate-900 rounded-full flex items-center justify-center text-white font-bold">
                    <img src="{{ asset('img/logo.png') }}" class="w-8 h-8 object-contain">
                </div>
                <div>
                    <p class="text-sm font-black text-slate-800">Tim Edutech</p>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Redaksi Edukasi</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest hidden sm:block">Bagikan:</p>
                <button class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-500 hover:bg-blue-100 hover:text-blue-600 transition-colors">
                    <i class="fa-brands fa-twitter"></i>
                </button>
                <button class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-500 hover:bg-blue-50 hover:text-blue-800 transition-colors">
                    <i class="fa-brands fa-linkedin-in"></i>
                </button>
                <button class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-500 hover:bg-green-100 hover:text-green-600 transition-colors">
                    <i class="fa-solid fa-link"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 mb-16">
        <div class="w-full h-[20rem] md:h-[35rem] rounded-[2.5rem] overflow-hidden shadow-2xl shadow-slate-200/50">
            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
        </div>
    </div>

    <div class="max-w-3xl mx-auto px-4">
        <article class="prose prose-slate prose-lg max-w-none 
            prose-headings:font-black prose-headings:tracking-tight prose-headings:text-slate-900 
            prose-p:text-slate-600 prose-p:leading-loose prose-p:font-medium
            prose-a:text-indigo-600 prose-a:no-underline hover:prose-a:underline
            prose-img:rounded-3xl prose-img:shadow-lg
            prose-li:text-slate-600 prose-li:font-medium">
            
            {!! $article->content !!}
            
        </article>

        <div class="mt-20 p-10 bg-indigo-50 rounded-[3rem] text-center border border-indigo-100">
            <h4 class="text-2xl font-black text-slate-900 mb-4 tracking-tighter">Tingkatkan Skill Anda Hari Ini</h4>
            <p class="text-slate-600 font-medium mb-8 max-w-lg mx-auto">Ikuti kelas dan webinar eksklusif kami untuk mempraktikkan langsung ilmu yang baru saja Anda baca.</p>
            <a href="{{ route('user.events.index') }}" class="inline-block px-10 py-4 bg-indigo-600 text-white font-black rounded-2xl text-xs uppercase tracking-widest shadow-xl shadow-indigo-500/30 hover:-translate-y-1 transition-transform">
                Lihat Jadwal Event
            </a>
        </div>
    </div>

    @if($relatedArticles->count() > 0)
    <div class="mt-24 pt-20 bg-slate-50 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <h3 class="text-2xl font-black text-slate-900 tracking-tighter mb-10 text-center">Baca Artikel Lainnya</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($relatedArticles as $related)
                <a href="{{ route('articles.show', $related->slug) }}" class="group bg-white rounded-[2rem] border border-slate-100 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-2 flex flex-col">
                    <div class="h-48 overflow-hidden">
                        <img src="{{ $related->image_url }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <span class="text-[9px] font-bold text-indigo-500 uppercase tracking-widest mb-3 block">{{ $related->category }}</span>
                        <h4 class="text-lg font-black text-slate-900 mb-2 leading-snug group-hover:text-indigo-600 transition-colors line-clamp-2">
                            {{ $related->title }}
                        </h4>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>
    @endif

</div>
@endsection