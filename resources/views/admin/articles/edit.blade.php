@extends('layouts.admin')
@section('title', 'Edit Artikel')

@section('content')
<div class="max-w-5xl mx-auto" data-aos="fade-up">
    <div class="mb-8">
        <a href="{{ route('admin.articles.index') }}" class="text-[10px] font-black text-slate-400 hover:text-blue-600 uppercase tracking-widest transition-colors"><i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Katalog</a>
        <h2 class="text-3xl font-black text-slate-900 tracking-tighter uppercase italic mt-4">Perbarui <span class="text-amber-500">Artikel</span></h2>
    </div>

    <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf @method('PUT')
        
        <div class="bg-white p-10 rounded-[2.5rem] border border-slate-200 shadow-xl shadow-slate-200/40 grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <div class="md:col-span-2 space-y-3">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Judul Artikel</label>
                <input type="text" name="title" value="{{ old('title', $article->title) }}" required class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-amber-500 focus:bg-white outline-none font-bold text-slate-900 shadow-sm text-lg">
                @error('title') <p class="text-red-500 text-xs mt-1 ml-2 font-bold">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-3">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Kategori Utama</label>
                <input type="text" name="category" value="{{ old('category', $article->category) }}" required class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-amber-500 focus:bg-white outline-none font-bold text-slate-700 shadow-sm">
            </div>

            <div class="space-y-3">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Estimasi Waktu Baca (Menit)</label>
                <input type="number" name="read_time" value="{{ old('read_time', $article->read_time) }}" required class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-amber-500 focus:bg-white outline-none font-bold text-slate-700 shadow-sm" min="1">
            </div>

            <div class="md:col-span-2 space-y-3">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Thumbnail (Biarkan kosong jika tidak diganti)</label>
                <div class="flex items-center gap-6 p-4 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50">
                    <div class="w-24 h-16 rounded-xl overflow-hidden shadow-sm border border-slate-200 shrink-0">
                        <img src="{{ $article->image_url }}" class="w-full h-full object-cover">
                    </div>
                    <input type="file" name="image" accept="image/*" class="text-sm text-slate-500 file:mr-4 file:py-2 file:px-6 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:bg-amber-500 file:text-white hover:file:bg-amber-600 cursor-pointer w-full">
                </div>
            </div>

            <div class="md:col-span-2 space-y-3">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Isi Konten Artikel</label>
                <input id="content" type="hidden" name="content" value="{{ old('content', $article->content) }}">
                <trix-editor input="content" class="bg-white min-h-[400px] rounded-2xl border-2 border-slate-200 prose prose-slate max-w-none p-6 outline-none focus:border-amber-500"></trix-editor>
            </div>

            <div class="md:col-span-2 pt-6 border-t border-slate-100 flex items-center justify-between">
                <label class="flex items-center gap-3 cursor-pointer group">
                    <input type="checkbox" name="is_published" value="1" {{ $article->is_published ? 'checked' : '' }} class="w-6 h-6 rounded-lg text-amber-500 focus:ring-amber-500 border-slate-300">
                    <span class="text-xs font-black text-slate-700 uppercase tracking-widest group-hover:text-amber-600 transition-colors">Publish (Tampilkan ke Publik)</span>
                </label>
                <button type="submit" class="px-10 py-4 bg-amber-500 text-white font-black rounded-2xl text-[10px] uppercase tracking-widest shadow-xl shadow-amber-500/30 hover:bg-amber-600 transition-all active:scale-95">
                    Simpan Perubahan
                </button>
            </div>
            
        </div>
    </form>
</div>
@endsection