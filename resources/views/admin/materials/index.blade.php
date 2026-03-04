@extends('layouts.admin')

@section('title', 'Manajemen Materi: ' . $event->title)

@section('content')
<div class="max-w-5xl mx-auto space-y-10">
    <div class="flex flex-col md:flex-row justify-between items-center gap-6" data-aos="fade-down">
        <div class="flex items-center gap-6">
            <a href="{{ route('admin.events.index') }}" class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-slate-400 hover:text-blue-600 shadow-sm border border-slate-100 transition-all group">
                <i class="fa-solid fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
            </a>
            <div>
                <h2 class="text-2xl font-black text-slate-900 uppercase tracking-tighter italic leading-none">
                    Materi <span class="text-blue-600">Eksklusif</span>
                </h2>
                <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest mt-2 italic">
                    PROGRAM: {{ $event->title }}
                </p>
            </div>
        </div>
        
        <button onclick="toggleMaterialForm()" class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-xl shadow-blue-500/20 transition-all active:scale-95">
            <i class="fa-solid fa-plus-circle mr-2"></i> Tambah Materi Baru
        </button>
    </div>

    @if ($errors->any())
        <div class="p-5 bg-red-50 border border-red-200 rounded-2xl animate-pulse">
            <div class="flex items-center gap-3 text-red-600 font-bold text-xs uppercase tracking-widest">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>Perhatian: Gagal Menyimpan Materi</span>
            </div>
            <ul class="mt-2 ml-8 list-disc text-[10px] text-red-500 font-medium">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div id="materialForm" class="hidden bg-white p-10 rounded-[3rem] border border-blue-100 shadow-2xl" data-aos="zoom-in">
        <form action="{{ route('admin.materials.store', $event->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest ml-2 text-slate-500">Judul Materi / Modul</label>
                    <input type="text" name="title" value="{{ old('title') }}" required class="w-full px-6 py-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 outline-none text-slate-900 font-bold shadow-sm @error('title') border-red-500 @enderror" placeholder="Misal: Fundamental Laravel Part 1">
                </div>

                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest ml-2 text-slate-500">Kategori Konten</label>
                    <select name="type" onchange="toggleInputType(this.value)" class="w-full px-6 py-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 outline-none text-slate-900 font-bold cursor-pointer shadow-sm">
                        <option value="file" {{ old('type') == 'file' ? 'selected' : '' }}>File Dokumen (PDF, PPT, ZIP)</option>
                        <option value="video" {{ old('type') == 'video' ? 'selected' : '' }}>Link Video (YouTube/Vimeo)</option>
                    </select>
                </div>

                <div id="fileInput" class="md:col-span-2 space-y-3 text-center {{ old('type') == 'video' ? 'hidden' : '' }}">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-500">Unggah Dokumen (Maks. 10MB)</label>
                    <div class="border-2 border-dashed border-slate-200 rounded-3xl p-10 bg-slate-50 transition-colors hover:border-blue-500 @error('file') border-red-500 @enderror">
                        <input type="file" name="file" class="text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer">
                    </div>
                </div>

                <div id="linkInput" class="md:col-span-2 space-y-3 {{ old('type') == 'video' ? '' : 'hidden' }}">
                    <label class="text-[10px] font-black uppercase tracking-widest ml-2 text-slate-500">Alamat URL Video</label>
                    <input type="url" name="link" value="{{ old('link') }}" class="w-full px-6 py-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 outline-none text-slate-900 font-bold shadow-sm @error('link') border-red-500 @enderror" placeholder="https://youtube.com/watch?v=...">
                </div>
            </div>

            <button type="submit" class="w-full py-5 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-2xl text-[11px] uppercase tracking-[0.2em] shadow-xl shadow-blue-500/30 transition-all">
                Simpan & Publikasikan Materi <i class="fa-solid fa-cloud-arrow-up ml-2"></i>
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6" data-aos="fade-up">
        @forelse($event->materials as $materi)
        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-xl flex items-center justify-between group hover:border-blue-500 transition-all duration-300">
            <div class="flex items-center gap-6">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center {{ $materi->type == 'video' ? 'bg-red-50 text-red-500' : 'bg-blue-50 text-blue-500' }} border border-slate-100 shadow-inner">
                    <i class="fa-solid {{ $materi->type == 'video' ? 'fa-video' : 'fa-file-pdf' }} text-xl"></i>
                </div>
                <div>
                    <h5 class="text-sm font-black text-slate-900 uppercase tracking-tight line-clamp-1 italic">{{ $materi->title }}</h5>
                    <div class="flex items-center gap-3 mt-1">
                        <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ $materi->type }}</span>
                        <span class="w-1 h-1 rounded-full bg-slate-200"></span>
                        <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ $materi->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>
            <form action="{{ route('admin.materials.destroy', $materi->id) }}" method="POST" onsubmit="return confirm('Hapus materi ini secara permanen?')">
                @csrf @method('DELETE')
                <button class="w-11 h-11 rounded-2xl bg-red-50 text-red-500 hover:bg-red-600 hover:text-white transition-all flex items-center justify-center border border-red-100">
                    <i class="fa-solid fa-trash-can text-sm"></i>
                </button>
            </form>
        </div>
        @empty
        <div class="col-span-full py-24 bg-slate-50 rounded-[4rem] border-2 border-dashed border-slate-200 text-center">
            <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fa-solid fa-folder-open text-3xl text-slate-300"></i>
            </div>
            <p class="text-slate-400 font-black uppercase text-[10px] tracking-[0.3em] italic">Belum ada resource digital yang diunggah.</p>
        </div>
        @endforelse
    </div>
</div>

@push('scripts')
<script>
    function toggleMaterialForm() { 
        document.getElementById('materialForm').classList.toggle('hidden'); 
    }

    function toggleInputType(val) {
        const fileInputDiv = document.getElementById('fileInput');
        const linkInputDiv = document.getElementById('linkInput');
        
        const fileField = document.querySelector('input[name="file"]');
        const linkField = document.querySelector('input[name="link"]');

        if(val === 'file') {
            fileInputDiv.classList.remove('hidden');
            linkInputDiv.classList.add('hidden');
            
            if(linkField) linkField.value = '';
        } else {
            fileInputDiv.classList.add('hidden');
            linkInputDiv.classList.remove('hidden');
            
            if(fileField) fileField.value = '';
        }
    }
    
    @if($errors->any())
        document.getElementById('materialForm').classList.remove('hidden');
    @endif
</script>
@endpush
@endsection