@extends('layouts.admin')

@section('title', 'Penyuntingan Program')

@section('content')
<div class="max-w-4xl mx-auto space-y-12 pb-20">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4" data-aos="fade-down">
        <div>
            <h2 class="text-3xl font-black text-slate-900 uppercase tracking-tighter italic leading-none">
                Update <span class="text-amber-500">Program</span>
            </h2>
            <p class="text-slate-500 text-[10px] font-black uppercase tracking-[0.2em] mt-3 italic">
                ID EVENT: #{{ $event->id }} — Terdaftar pada {{ $event->created_at->format('d/m/Y') }}
            </p>
        </div>
        <div class="px-4 py-2 bg-amber-50 rounded-xl border border-amber-100">
            <span class="text-[10px] font-black text-amber-600 uppercase tracking-widest">Mode Penyuntingan</span>
        </div>
    </div>

    <div class="bg-white rounded-[3rem] shadow-2xl border border-slate-100 overflow-hidden" data-aos="zoom-in">
        <div class="p-10 md:p-16">
            <form id="editEventForm" action="{{ route('admin.events.update', $event->id) }}" method="POST" enctype="multipart/form-data" class="space-y-12" onsubmit="confirmUpdate(event)">
                @csrf @method('PUT')
                
                <div class="space-y-8">
                    <h5 class="text-blue-600 text-[10px] font-black uppercase tracking-[0.4em] border-b border-slate-100 pb-4 flex items-center gap-3">
                        <span class="w-6 h-6 rounded-lg bg-blue-600 text-white flex items-center justify-center text-[8px] italic shadow-lg shadow-blue-500/30">01</span>
                        Identitas Program
                    </h5>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="md:col-span-2 space-y-3">
                            <label class="flex items-center gap-2 text-[10px] font-black text-slate-500 uppercase tracking-widest ml-2">
                                <i class="fa-solid fa-heading text-blue-500"></i> Judul Program Utama
                            </label>
                            <input type="text" name="title" value="{{ old('title', $event->title) }}" required 
                                class="w-full px-6 py-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 outline-none transition-all font-bold text-slate-900 shadow-sm">
                            @error('title') <p class="text-red-500 text-[9px] font-black mt-2 ml-2 uppercase italic tracking-wider">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2 space-y-3">
                            <label class="flex items-center gap-2 text-[10px] font-black text-slate-500 uppercase tracking-widest ml-2">
                                <i class="fa-solid fa-location-dot text-blue-500"></i> Lokasi / Venue
                            </label>
                            <input type="text" name="venue" value="{{ old('venue', $event->venue) }}" required 
                                class="w-full px-6 py-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 outline-none transition-all font-bold text-slate-900 shadow-sm">
                        </div>
                    </div>
                </div>

                <div class="space-y-8">
                    <h5 class="text-emerald-500 text-[10px] font-black uppercase tracking-[0.4em] border-b border-slate-100 pb-4 flex items-center gap-3">
                        <span class="w-6 h-6 rounded-lg bg-emerald-500 text-white flex items-center justify-center text-[8px] italic shadow-lg shadow-emerald-500/30">02</span>
                        Logistik & Fasilitas
                    </h5>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-3">
                            <label class="flex items-center gap-2 text-[10px] font-black text-slate-500 uppercase tracking-widest ml-2">
                                <i class="fa-solid fa-calendar-plus text-emerald-500"></i> Waktu Mulai
                            </label>
                            <input type="datetime-local" name="start_time" value="{{ old('start_time', $event->start_time->format('Y-m-d\TH:i')) }}" required 
                                class="w-full px-6 py-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 outline-none font-bold text-slate-900 shadow-sm">
                        </div>

                        <div class="space-y-3">
                            <label class="flex items-center gap-2 text-[10px] font-black text-slate-500 uppercase tracking-widest ml-2">
                                <i class="fa-solid fa-calendar-check text-red-500"></i> Waktu Selesai
                            </label>
                            <input type="datetime-local" name="end_time" value="{{ old('end_time', $event->end_time->format('Y-m-d\TH:i')) }}" required 
                                class="w-full px-6 py-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 outline-none font-bold text-slate-900 shadow-sm">
                        </div>

                        <div class="space-y-3">
                            <label class="flex items-center gap-2 text-[10px] font-black text-slate-500 uppercase tracking-widest ml-2">
                                <i class="fa-solid fa-ticket text-amber-500"></i> Tiket General
                            </label>
                            <div class="relative">
                                <span class="absolute left-6 top-1/2 -translate-y-1/2 font-black text-slate-400 text-sm">Rp</span>
                                <input type="number" name="price" value="{{ old('price', $event->price) }}" required 
                                    class="w-full pl-14 pr-6 py-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-amber-500 outline-none transition-all font-black text-slate-900 shadow-sm">
                            </div>
                        </div>

                        <div class="space-y-3">
                            <label class="flex items-center gap-2 text-[10px] font-black text-slate-500 uppercase tracking-widest ml-2">
                                <i class="fa-solid fa-crown text-indigo-500"></i> Tiket Premium
                            </label>
                            <div class="relative">
                                <span class="absolute left-6 top-1/2 -translate-y-1/2 font-black text-slate-400 text-sm">Rp</span>
                                <input type="number" name="premium_price" value="{{ old('premium_price', $event->premium_price) }}" 
                                    class="w-full pl-14 pr-6 py-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-indigo-500 outline-none transition-all font-black text-slate-900 shadow-sm">
                            </div>
                        </div>

                        <div class="space-y-3">
                            <label class="flex items-center gap-2 text-[10px] font-black text-slate-500 uppercase tracking-widest ml-2">
                                <i class="fa-solid fa-user-group text-emerald-500"></i> Kapasitas Total
                            </label>
                            <input type="number" name="quota" value="{{ old('quota', $event->quota) }}" required 
                                class="w-full px-6 py-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-emerald-500 outline-none transition-all font-black text-slate-900 shadow-sm">
                        </div>

                        <div class="space-y-3">
                            <label class="flex items-center gap-2 text-[10px] font-black text-slate-500 uppercase tracking-widest ml-2">
                                <i class="fa-brands fa-google-drive text-blue-500"></i> Link Folder Sertifikat (Opsional)
                            </label>
                            <input type="url" name="certificate_link" value="{{ old('certificate_link', $event->certificate_link) }}" 
                                class="w-full px-6 py-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 outline-none transition-all font-bold text-slate-900 shadow-sm text-xs" 
                                placeholder="https://drive.google.com/drive/folders/...">
                        </div>
                    </div>
                </div>

                <div class="space-y-8">
                    <h5 class="text-indigo-600 text-[10px] font-black uppercase tracking-[0.4em] border-b border-slate-100 pb-4 flex items-center gap-3">
                        <span class="w-6 h-6 rounded-lg bg-indigo-600 text-white flex items-center justify-center text-[8px] italic shadow-lg shadow-indigo-500/30">03</span>
                        Rekening Pembayaran
                    </h5>
                    
                    <div class="bg-slate-50 p-8 rounded-[2rem] border border-slate-200">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-6 text-center">
                            Klik untuk Mengaktifkan Rekening (Pilihan akan berwarna hijau)
                        </label>

                        <div class="mb-8 relative max-w-md mx-auto">
                            <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                            <input type="text" id="bankSearchInput" 
                                class="w-full pl-10 pr-4 py-4 rounded-2xl bg-white border-2 border-slate-200 focus:border-indigo-500 outline-none text-xs font-bold transition-all shadow-sm"
                                placeholder="Cari Bank atau No. Rekening..." autocomplete="off">
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="bankListContainer">
                            @foreach($banks as $bank)
                            <label class="relative group cursor-pointer bank-item select-none" data-search="{{ strtolower($bank->bank_name . ' ' . $bank->account_number . ' ' . $bank->account_holder) }}">
                                <input type="checkbox" name="banks[]" value="{{ $bank->id }}" {{ in_array($bank->id, $selectedBanks) ? 'checked' : '' }} class="peer sr-only">
                                
                                <div class="p-5 rounded-2xl border-2 border-slate-200 bg-white peer-checked:border-emerald-500 peer-checked:bg-emerald-50 group-hover:border-emerald-300 transition-all duration-300 flex items-center justify-between">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 bg-slate-50 rounded-xl flex items-center justify-center text-slate-400 border border-slate-100 peer-checked:bg-white peer-checked:border-emerald-200 transition-colors">
                                            @if($bank->logo)
                                                <img src="{{ asset('storage/' . $bank->logo) }}" class="w-7 h-7 object-contain">
                                            @else
                                                <i class="fa-solid fa-building-columns text-lg"></i>
                                            @endif
                                        </div>
                                        <div class="overflow-hidden">
                                            <p class="font-black text-slate-700 text-sm truncate peer-checked:text-emerald-800">{{ $bank->bank_name }}</p>
                                            <p class="text-xs text-slate-500 font-mono mt-1 truncate tracking-wider">{{ $bank->account_number }}</p>
                                            <p class="text-[9px] text-slate-400 mt-1 truncate uppercase font-bold">A.N {{ $bank->account_holder }}</p>
                                        </div>
                                    </div>
                                    <div class="w-6"></div>
                                </div>
                                <div class="absolute right-5 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full border-2 border-slate-300 bg-white flex items-center justify-center transition-all duration-300 peer-checked:bg-emerald-500 peer-checked:border-emerald-500 peer-checked:scale-110 shadow-md">
                                    <i class="fa-solid fa-check text-white text-[10px] opacity-0 peer-checked:opacity-100 transition-opacity duration-200"></i>
                                </div>
                            </label>
                            @endforeach
                        </div>

                        <div id="noBankFound" class="hidden text-center py-8">
                            <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fa-solid fa-magnifying-glass text-slate-300 text-2xl"></i>
                            </div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Rekening tidak ditemukan</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-8">
                    <h5 class="text-purple-600 text-[10px] font-black uppercase tracking-[0.4em] border-b border-slate-100 pb-4 flex items-center gap-3">
                        <span class="w-6 h-6 rounded-lg bg-purple-600 text-white flex items-center justify-center text-[8px] italic shadow-lg shadow-purple-500/30">04</span>
                        Visual & Narasi
                    </h5>
                    
                    <div class="space-y-8">
                        <div class="space-y-4">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest text-center">Pembaruan Poster Event</label>
                            <div class="border-2 border-dashed border-slate-200 rounded-[3rem] p-10 flex flex-col md:flex-row items-center justify-center gap-10 bg-slate-50/30 transition-all hover:border-amber-500">
                                <div class="relative group text-center">
                                    <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-3">Poster Saat Ini</p>
                                    <div class="w-40 h-40 rounded-2xl overflow-hidden shadow-2xl border-4 border-white relative mx-auto">
                                        <img src="{{ $event->image_url }}" class="w-full h-full object-cover">
                                    </div>
                                </div>
                                <div class="hidden md:block h-20 w-px bg-slate-200"></div>
                                <div class="text-center md:text-left">
                                    <input type="file" name="image" id="image-input" accept="image/*"
                                        class="text-xs text-slate-500 file:mr-6 file:py-2.5 file:px-8 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-amber-500 file:text-white hover:file:bg-amber-600 cursor-pointer transition-all">
                                    <p class="mt-4 text-[9px] font-bold text-slate-400 uppercase tracking-widest italic leading-loose">
                                        *Biarkan kosong jika tidak ingin mengganti poster.<br>
                                        Batas Maksimal: 5MB (JPG, PNG, JPEG).
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <label class="flex items-center gap-2 text-[10px] font-black text-slate-500 uppercase tracking-widest ml-2">
                                <i class="fa-solid fa-file-lines text-blue-500"></i> Deskripsi & Kurikulum Detail
                            </label>
                            <textarea name="description" rows="10" required 
                                class="w-full px-8 py-6 rounded-[2.5rem] bg-slate-50 border-2 border-transparent focus:border-blue-500 outline-none transition-all font-medium text-slate-900 leading-relaxed text-sm shadow-sm">{{ old('description', $event->description) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-slate-100 flex flex-col md:flex-row gap-6">
                    <a href="{{ route('admin.events.index') }}" class="flex-1 py-5 bg-slate-100 text-slate-500 font-black rounded-2xl text-[10px] uppercase tracking-widest text-center transition-all hover:bg-slate-200 shadow-sm italic">
                        <i class="fa-solid fa-arrow-left-long mr-2"></i> Batal Ubah
                    </a>
                    <button type="submit" class="flex-[2] py-5 bg-amber-500 hover:bg-amber-600 text-white font-black rounded-2xl shadow-2xl shadow-amber-500/30 transition-all transform hover:scale-[1.02] active:scale-95 uppercase text-[10px] tracking-[0.2em]">
                        Simpan Perubahan 💾
                    </button>
                </div>
            </form>
        </div>
    </div>


    <div class="max-w-4xl mx-auto bg-white rounded-[3rem] p-10 md:p-16 border border-slate-100 shadow-2xl" data-aos="fade-up">
        <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <h4 class="text-2xl font-black text-slate-900 uppercase tracking-tighter italic">Daftar <span class="text-pink-500">Pembicara</span></h4>
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mt-2">
                    Tambahkan profil dan foto mentor untuk event ini
                </p>
            </div>
            <button onclick="toggleSpeakerForm()" class="px-8 py-4 bg-pink-500 hover:bg-pink-600 text-white rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-pink-500/20 transition-all active:scale-95">
                <i class="fa-solid fa-user-plus mr-2"></i> Tambah Mentor
            </button>
        </div>

        <div id="speakerForm" class="hidden mb-12 bg-pink-50/50 p-8 rounded-[2.5rem] border border-pink-100">
            <form action="{{ route('admin.speakers.store', $event->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-widest ml-2 text-slate-500">Nama Lengkap</label>
                        <input type="text" name="name" required class="w-full px-5 py-3 rounded-xl bg-white border border-slate-200 focus:border-pink-500 outline-none text-sm font-bold shadow-sm" placeholder="Dr. John Doe">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-widest ml-2 text-slate-500">Jabatan / Perusahaan</label>
                        <input type="text" name="role" required class="w-full px-5 py-3 rounded-xl bg-white border border-slate-200 focus:border-pink-500 outline-none text-sm font-bold shadow-sm" placeholder="Senior Data Scientist @ Google">
                    </div>
                    <div class="md:col-span-2 space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-widest ml-2 text-slate-500">Foto Profil (Maks 2MB, Rasio Kotak)</label>
                        <input type="file" name="photo" required accept="image/*" class="w-full p-2 bg-white rounded-xl border border-slate-200 text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-pink-50 file:text-pink-600 font-bold cursor-pointer">
                    </div>
                </div>
                <button type="submit" class="w-full py-4 bg-pink-500 hover:bg-pink-600 text-white font-black rounded-xl text-[10px] uppercase tracking-widest transition-all shadow-md shadow-pink-500/30">
                    Simpan Pembicara
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @forelse($event->speakers as $speaker)
            <div class="flex items-center justify-between p-4 bg-white rounded-[1.5rem] border border-slate-100 shadow-sm hover:border-pink-200 transition-colors">
                <div class="flex items-center gap-4">
                    <img src="{{ $speaker->photo_url }}" class="w-14 h-14 rounded-full object-cover shadow-sm border-2 border-white">
                    <div>
                        <h5 class="text-sm font-black text-slate-900">{{ $speaker->name }}</h5>
                        <p class="text-[9px] font-bold text-slate-500 uppercase tracking-wider">{{ $speaker->role }}</p>
                    </div>
                </div>
                <form action="{{ route('admin.speakers.destroy', $speaker->id) }}" method="POST" onsubmit="confirmDeleteSpeaker(event)">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-8 h-8 rounded-full bg-red-50 text-red-500 hover:bg-red-500 hover:text-white flex items-center justify-center transition-colors">
                        <i class="fa-solid fa-trash text-xs"></i>
                    </button>
                </form>
            </div>
            @empty
            <div class="col-span-full py-8 text-center bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                <i class="fa-solid fa-users-slash text-3xl text-slate-300 mb-2"></i>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Belum ada mentor yang ditambahkan.</p>
            </div>
            @endforelse
        </div>
    </div>


    <div class="max-w-4xl mx-auto bg-white rounded-[3rem] p-10 md:p-16 border border-slate-100 shadow-2xl" data-aos="fade-up">
        <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <h4 class="text-2xl font-black text-slate-900 uppercase tracking-tighter italic">Materi <span class="text-blue-500">Eksklusif</span></h4>
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mt-2">
                    Hanya untuk peserta dengan tiket <span class="text-indigo-500">Premium</span>
                </p>
            </div>
            <button onclick="toggleMaterialForm()" class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-blue-500/20 transition-all active:scale-95">
                <i class="fa-solid fa-plus-circle mr-2"></i> Tambah Materi
            </button>
        </div>

        <div id="materialForm" class="hidden mb-12 bg-slate-50 p-10 rounded-[2.5rem] border border-slate-200 shadow-inner">
            <form action="{{ route('admin.materials.store', $event->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-3">
                        <label class="text-[10px] font-black uppercase tracking-widest ml-2 text-slate-500">Judul Materi</label>
                        <input type="text" name="title" required class="w-full px-6 py-4 rounded-xl bg-white border-2 border-transparent focus:border-blue-500 outline-none text-slate-900 font-bold text-xs shadow-sm" placeholder="Misal: Modul PDF Day 1">
                    </div>
                    <div class="space-y-3">
                        <label class="text-[10px] font-black uppercase tracking-widest ml-2 text-slate-500">Jenis Konten</label>
                        <select name="type" onchange="toggleInputType(this.value)" class="w-full px-6 py-4 rounded-xl bg-white border-2 border-transparent focus:border-blue-500 outline-none text-slate-900 font-bold text-xs cursor-pointer shadow-sm">
                            <option value="file">File Dokumen (PDF/PPT/ZIP)</option>
                            <option value="video">Link YouTube (URL)</option>
                        </select>
                    </div>
                    
                    <div id="fileInput" class="md:col-span-2 space-y-3">
                        <label class="text-[10px] font-black uppercase tracking-widest ml-2 text-slate-500">Upload File (Maks 10MB)</label>
                        <div class="p-6 bg-white rounded-xl border-2 border-dashed border-slate-200 text-center">
                            <input type="file" name="file" class="text-[10px] font-bold text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-blue-600 file:text-white cursor-pointer">
                        </div>
                    </div>
                    
                    <div id="linkInput" class="md:col-span-2 space-y-3 hidden">
                        <label class="text-[10px] font-black uppercase tracking-widest ml-2 text-slate-500">URL YouTube</label>
                        <input type="url" name="link" class="w-full px-6 py-4 rounded-xl bg-white border-2 border-transparent focus:border-blue-500 outline-none text-slate-900 font-bold text-xs shadow-sm" placeholder="https://youtube.com/watch?v=...">
                    </div>
                </div>
                <button type="submit" class="w-full py-5 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-2xl text-[10px] uppercase tracking-[0.2em] transition-all shadow-xl">Unggah Materi Sekarang <i class="fa-solid fa-cloud-arrow-up ml-2"></i></button>
            </form>
        </div>

        <div class="grid grid-cols-1 gap-4">
            @forelse($event->materials as $materi)
            <div class="flex items-center justify-between p-6 bg-slate-50 rounded-[1.5rem] border border-slate-100 group hover:border-blue-500 transition-all">
                <div class="flex items-center gap-5">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center {{ $materi->type == 'video' ? 'bg-red-500/10 text-red-500' : 'bg-blue-500/10 text-blue-500' }} border border-slate-200">
                        <i class="fa-solid {{ $materi->type == 'video' ? 'fa-video' : 'fa-file-pdf' }} text-xl"></i>
                    </div>
                    <div>
                        <h5 class="text-sm font-black text-slate-900 uppercase tracking-tight">{{ $materi->title }}</h5>
                        <div class="flex items-center gap-3 mt-1">
                            <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">{{ $materi->type }}</span>
                            <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                            <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">{{ $materi->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
                <form action="{{ route('admin.materials.destroy', $materi->id) }}" method="POST" onsubmit="confirmDeleteMaterial(event)">
                    @csrf @method('DELETE')
                    <button class="w-10 h-10 rounded-xl bg-red-50 text-red-500 hover:bg-red-600 hover:text-white transition-all flex items-center justify-center border border-red-100">
                        <i class="fa-solid fa-trash-can text-sm"></i>
                    </button>
                </form>
            </div>
            @empty
            <div class="text-center py-16 opacity-50">
                <i class="fa-solid fa-folder-closed text-5xl mb-4 text-slate-300"></i>
                <p class="text-[11px] font-black uppercase tracking-[0.3em] italic text-slate-400">Katalog Materi Kosong</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<script>
    function confirmUpdate(event) {
        event.preventDefault(); 
        const form = event.target;
        Swal.fire({
            title: 'Simpan Perubahan?',
            text: "Pastikan data program sudah sesuai sebelum diperbarui.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#f59e0b', 
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-[2rem]',
                confirmButton: 'rounded-xl px-6 py-3 font-bold',
                cancelButton: 'rounded-xl px-6 py-3 font-bold'
            }
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    }

    function confirmDeleteSpeaker(event) {
        event.preventDefault();
        const form = event.target;
        Swal.fire({
            title: 'Hapus Mentor?',
            text: "Data pembicara akan dihapus permanen.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444', 
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-[2rem]',
                confirmButton: 'rounded-xl px-6 py-3 font-bold',
                cancelButton: 'rounded-xl px-6 py-3 font-bold'
            }
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    }

    function confirmDeleteMaterial(event) {
        event.preventDefault();
        const form = event.target;
        Swal.fire({
            title: 'Hapus Materi?',
            text: "File yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444', 
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-[2rem]',
                confirmButton: 'rounded-xl px-6 py-3 font-bold',
                cancelButton: 'rounded-xl px-6 py-3 font-bold'
            }
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    }

    function toggleSpeakerForm() { 
        document.getElementById('speakerForm').classList.toggle('hidden'); 
    }

    function toggleMaterialForm() { 
        document.getElementById('materialForm').classList.toggle('hidden'); 
    }
    
    function toggleInputType(val) {
        const fileInput = document.getElementById('fileInput');
        const linkInput = document.getElementById('linkInput');
        const inputFileField = document.querySelector('input[name="file"]');
        const inputLinkField = document.querySelector('input[name="link"]');

        if(val === 'file') {
            fileInput.classList.remove('hidden');
            linkInput.classList.add('hidden');
            if(inputLinkField) inputLinkField.value = '';
        } else {
            fileInput.classList.add('hidden');
            linkInput.classList.remove('hidden');
            if(inputFileField) inputFileField.value = '';
        }
    }

    const searchInput = document.getElementById('bankSearchInput');
    const bankItems = document.querySelectorAll('.bank-item');
    const noBankFound = document.getElementById('noBankFound');

    if(searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            const term = e.target.value.toLowerCase();
            let hasVisible = false;

            bankItems.forEach(item => {
                const searchText = item.getAttribute('data-search');
                if(searchText.includes(term)) {
                    item.classList.remove('hidden');
                    hasVisible = true;
                } else {
                    item.classList.add('hidden');
                }
            });

            if(hasVisible) noBankFound.classList.add('hidden');
            else noBankFound.classList.remove('hidden');
        });
    }
</script>
@endpush
@endsection