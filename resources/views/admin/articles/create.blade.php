@extends('layouts.admin')
@section('title', 'Tulis Artikel Baru')

@section('content')
<div class="max-w-5xl mx-auto" data-aos="fade-up">
    <div class="mb-8">
        <a href="{{ route('admin.articles.index') }}" class="text-[10px] font-black text-slate-400 hover:text-blue-600 uppercase tracking-widest transition-colors"><i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Katalog</a>
        <h2 class="text-3xl font-black text-slate-900 tracking-tighter uppercase italic mt-4">Draft <span class="text-blue-600">Artikel</span></h2>
    </div>

    <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        
        <div class="bg-white p-10 rounded-[2.5rem] border border-slate-200 shadow-xl shadow-slate-200/40 grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <div class="md:col-span-2 space-y-3">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Judul Artikel</label>
                <input type="text" name="title" value="{{ old('title') }}" required class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 focus:bg-white outline-none font-bold text-slate-900 shadow-sm text-lg" placeholder="Cara Cepat Belajar Coding...">
                @error('title') <p class="text-red-500 text-xs mt-1 ml-2 font-bold">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-3">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Kategori Utama</label>
                <input type="text" name="category" value="{{ old('category') }}" required class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 focus:bg-white outline-none font-bold text-slate-700 shadow-sm" placeholder="Teknologi / Karir / Tips">
            </div>

            <div class="space-y-3">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Estimasi Waktu Baca (Menit)</label>
                <input type="number" name="read_time" value="{{ old('read_time', 5) }}" required class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 focus:bg-white outline-none font-bold text-slate-700 shadow-sm" min="1">
            </div>

            <div class="md:col-span-2 space-y-3">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Thumbnail Banner (Opsional, Maks 5MB)</label>
                <input type="file" name="image" accept="image/*" class="w-full px-4 py-3 rounded-2xl bg-slate-50 border-2 border-dashed border-slate-200 text-sm text-slate-500 file:mr-4 file:py-2 file:px-6 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer">
            </div>

            <div class="md:col-span-2 space-y-3">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Isi Konten Artikel</label>
                <input id="content" type="hidden" name="content" value="{{ old('content') }}">
                <trix-editor input="content" class="bg-white min-h-[400px] rounded-2xl border-2 border-slate-200 prose prose-slate max-w-none p-6 outline-none focus:border-blue-500"></trix-editor>
                @error('content') <p class="text-red-500 text-xs mt-1 ml-2 font-bold">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2 pt-6 border-t border-slate-100 flex items-center justify-between">
                <label class="flex items-center gap-3 cursor-pointer group">
                    <input type="checkbox" name="is_published" value="1" checked class="w-6 h-6 rounded-lg text-blue-600 focus:ring-blue-500 border-slate-300">
                    <span class="text-xs font-black text-slate-700 uppercase tracking-widest group-hover:text-blue-600 transition-colors">Langsung Publish (Bisa dibaca User)</span>
                </label>
                <button type="submit" class="px-10 py-4 bg-blue-600 text-white font-black rounded-2xl text-[10px] uppercase tracking-widest shadow-xl shadow-blue-500/30 hover:bg-blue-700 transition-all active:scale-95">
                    Simpan Artikel
                </button>
            </div>
            
        </div>
    </form>
</div>
@endsection