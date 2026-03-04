@extends('layouts.admin')

@section('title', 'Setup Program Baru')

@section('content')
<div class="max-w-4xl mx-auto pb-20">
    
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-end gap-4" data-aos="fade-down">
        <div>
            <h2 class="text-3xl font-black text-slate-900 uppercase tracking-tighter italic leading-none">
                Konfigurasi <span class="text-blue-600">Event Baru</span>
            </h2>
            <p class="text-slate-500 text-[10px] font-black uppercase tracking-[0.2em] mt-3 italic">
                Penerbitan program edukasi dan workshop digital baru.
            </p>
        </div>
        <div class="px-4 py-2 bg-blue-50 rounded-xl border border-blue-100">
            <span class="text-[10px] font-black text-blue-600 uppercase tracking-widest">Status: New Draft</span>
        </div>
    </div>

    <form id="createEventForm" action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8" onsubmit="confirmSubmission(event)">
        @csrf
        
        <div class="bg-white rounded-[3rem] shadow-2xl overflow-hidden border border-slate-100" data-aos="fade-up">
            <div class="p-10 md:p-16">
                
                <div class="mb-16">
                    <h5 class="text-blue-600 text-[10px] font-black uppercase tracking-[0.4em] mb-10 border-b border-slate-100 pb-4 flex items-center gap-3">
                        <span class="w-6 h-6 rounded-lg bg-blue-600 text-white flex items-center justify-center text-[8px] italic shadow-lg shadow-blue-500/30">01</span>
                        Informasi Utama Program
                    </h5>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="md:col-span-2 space-y-3">
                            <label class="flex items-center gap-2 text-[10px] font-black text-slate-500 uppercase tracking-widest ml-2">
                                <i class="fa-solid fa-heading text-blue-500"></i> Judul Program Utama
                            </label>
                            <input type="text" name="title" value="{{ old('title') }}" required 
                                class="w-full px-6 py-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 focus:bg-white outline-none transition-all font-bold text-slate-900 shadow-sm" 
                                placeholder="Misal: Workshop Laravel 11 Mastery">
                            @error('title') <p class="text-red-500 text-[9px] font-black mt-2 ml-2 uppercase italic tracking-wider">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2 space-y-3">
                            <label class="flex items-center gap-2 text-[10px] font-black text-slate-500 uppercase tracking-widest ml-2">
                                <i class="fa-solid fa-location-dot text-blue-500"></i> Lokasi / Media Pelaksanaan
                            </label>
                            <input type="text" name="venue" value="{{ old('venue') }}" required 
                                class="w-full px-6 py-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 focus:bg-white outline-none transition-all font-bold text-slate-900 shadow-sm" 
                                placeholder="Zoom / Google Meet / Gedung Aula...">
                        </div>
                    </div>
                </div>

                <div class="mb-16">
                    <h5 class="text-emerald-500 text-[10px] font-black uppercase tracking-[0.4em] mb-10 border-b border-slate-100 pb-4 flex items-center gap-3">
                        <span class="w-6 h-6 rounded-lg bg-emerald-500 text-white flex items-center justify-center text-[8px] italic shadow-lg shadow-emerald-500/30">02</span>
                        Jadwal & Fasilitas
                    </h5>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-3">
                            <label class="flex items-center gap-2 text-[10px] font-black text-slate-500 uppercase tracking-widest ml-2">
                                <i class="fa-solid fa-calendar-plus text-emerald-500"></i> Waktu Mulai
                            </label>
                            <input type="datetime-local" name="start_time" value="{{ old('start_time') }}" required 
                                class="w-full px-6 py-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 outline-none transition-all font-bold text-slate-900 shadow-sm">
                        </div>

                        <div class="space-y-3">
                            <label class="flex items-center gap-2 text-[10px] font-black text-slate-500 uppercase tracking-widest ml-2">
                                <i class="fa-solid fa-calendar-check text-red-500"></i> Waktu Selesai
                            </label>
                            <input type="datetime-local" name="end_time" value="{{ old('end_time') }}" required 
                                class="w-full px-6 py-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 outline-none transition-all font-bold text-slate-900 shadow-sm">
                        </div>

                        <div class="space-y-3">
                            <label class="flex items-center gap-2 text-[10px] font-black text-slate-500 uppercase tracking-widest ml-2">
                                <i class="fa-solid fa-ticket text-amber-500"></i> Tiket General / Basic
                            </label>
                            <div class="relative">
                                <span class="absolute left-6 top-1/2 -translate-y-1/2 font-black text-slate-400 text-sm">Rp</span>
                                <input type="number" name="price" value="{{ old('price', 0) }}" required 
                                    class="w-full pl-14 pr-6 py-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-amber-500 outline-none transition-all font-black text-slate-900 shadow-sm">
                            </div>
                            <p class="text-[8px] text-slate-400 ml-2 font-black italic uppercase tracking-tighter">Isi 0 untuk tiket gratis (Workshop Only).</p>
                        </div>

                        <div class="space-y-3">
                            <label class="flex items-center gap-2 text-[10px] font-black text-slate-500 uppercase tracking-widest ml-2">
                                <i class="fa-solid fa-crown text-indigo-500"></i> Tiket Premium
                            </label>
                            <div class="relative">
                                <span class="absolute left-6 top-1/2 -translate-y-1/2 font-black text-slate-400 text-sm">Rp</span>
                                <input type="number" name="premium_price" value="{{ old('premium_price') }}" 
                                    class="w-full pl-14 pr-6 py-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-indigo-500 outline-none transition-all font-black text-slate-900 shadow-sm">
                            </div>
                            <p class="text-[8px] text-slate-400 ml-2 font-black italic uppercase tracking-tighter">Opsional. Akses Materi Premium.</p>
                        </div>

                        <div class="space-y-3">
                            <label class="flex items-center gap-2 text-[10px] font-black text-slate-500 uppercase tracking-widest ml-2">
                                <i class="fa-solid fa-user-group text-emerald-500"></i> Kuota Total Peserta
                            </label>
                            <input type="number" name="quota" value="{{ old('quota') }}" required 
                                class="w-full px-6 py-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-emerald-500 outline-none transition-all font-black text-slate-900 shadow-sm" 
                                placeholder="Contoh: 100">
                        </div>

                        <div class="space-y-3">
                            <label class="flex items-center gap-2 text-[10px] font-black text-slate-500 uppercase tracking-widest ml-2">
                                <i class="fa-brands fa-google-drive text-blue-500"></i> Link Folder Sertifikat (Opsional)
                            </label>
                            <input type="url" name="certificate_link" value="{{ old('certificate_link') }}" 
                                class="w-full px-6 py-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 outline-none transition-all font-bold text-slate-900 shadow-sm text-xs" 
                                placeholder="https://drive.google.com/drive/folders/...">
                            <p class="text-[8px] text-slate-400 ml-2 font-black italic uppercase tracking-tighter">Masukkan URL GDrive (Bisa menyusul).</p>
                        </div>

                    </div>
                </div>

                <div class="mb-16">
                    <h5 class="text-indigo-600 text-[10px] font-black uppercase tracking-[0.4em] mb-10 border-b border-slate-100 pb-4 flex items-center gap-3">
                        <span class="w-6 h-6 rounded-lg bg-indigo-600 text-white flex items-center justify-center text-[8px] italic shadow-lg shadow-indigo-500/30">03</span>
                        Rekening Pembayaran
                    </h5>
                    
                    <div class="bg-slate-50 p-8 rounded-[2rem] border border-slate-200">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-6 text-center">
                            Klik untuk Mengaktifkan Rekening (Checklist Hijau)
                        </label>

                        <div class="mb-8 relative max-w-md mx-auto">
                            <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                            <input type="text" id="bankSearchInput" 
                                class="w-full pl-10 pr-4 py-4 rounded-2xl bg-white border-2 border-slate-200 focus:border-indigo-500 outline-none text-xs font-bold transition-all shadow-sm"
                                placeholder="Cari Bank atau No. Rekening..." autocomplete="off">
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="bankListContainer">
                            @foreach($banks as $bank)
                            <label class="relative group cursor-pointer bank-item select-none" 
                                   data-search="{{ strtolower($bank->bank_name . ' ' . $bank->account_number . ' ' . $bank->account_holder) }}">
                                
                                <input type="checkbox" name="banks[]" value="{{ $bank->id }}" class="peer sr-only">
                                
                                <div class="p-5 rounded-2xl border-2 border-slate-200 bg-white peer-checked:border-emerald-500 peer-checked:bg-emerald-50 transition-all duration-300 flex items-center justify-between">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 bg-slate-50 rounded-xl flex items-center justify-center text-slate-400 border border-slate-100 transition-colors">
                                            @if($bank->logo)
                                                <img src="{{ asset('storage/' . $bank->logo) }}" class="w-7 h-7 object-contain">
                                            @else
                                                <i class="fa-solid fa-building-columns text-lg"></i>
                                            @endif
                                        </div>
                                        <div class="overflow-hidden">
                                            <p class="font-black text-slate-700 text-sm truncate">{{ $bank->bank_name }}</p>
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
                        
                        @if($banks->isEmpty())
                        <div class="text-center py-8">
                            <p class="text-xs text-slate-400 italic">Belum ada rekening bank yang ditambahkan.</p>
                            <a href="{{ route('admin.banks.index') }}" class="inline-block mt-2 text-[10px] font-bold text-indigo-600 hover:underline">
                                + Tambah Rekening Baru
                            </a>
                        </div>
                        @endif
                    </div>
                </div>

                <div>
                    <h5 class="text-purple-600 text-[10px] font-black uppercase tracking-[0.4em] mb-10 border-b border-slate-100 pb-4 flex items-center gap-3">
                        <span class="w-6 h-6 rounded-lg bg-purple-600 text-white flex items-center justify-center text-[8px] italic shadow-lg shadow-purple-500/30">04</span>
                        Asset Visual & Deskripsi
                    </h5>
                    
                    <div class="space-y-10">
                        <div class="space-y-4">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest text-center">Poster Utama Program (Maks. 5MB)</label>
                            <div class="relative group border-2 border-dashed border-slate-200 rounded-[2.5rem] p-10 flex flex-col items-center justify-center bg-slate-50/30 transition-all hover:border-blue-500">
                                
                                <div id="image-preview-wrapper" class="hidden mb-6 relative shadow-2xl rounded-2xl overflow-hidden border-4 border-white">
                                    <img id="image-preview" src="#" alt="Preview" class="max-h-64 object-contain">
                                    <button type="button" onclick="removeImage()" class="absolute top-2 right-2 w-8 h-8 bg-red-500 text-white rounded-full flex items-center justify-center shadow-lg hover:bg-red-600 transition-all">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </div>

                                <div id="upload-placeholder" class="text-center">
                                    <i class="fa-solid fa-cloud-arrow-up text-5xl text-slate-300 group-hover:text-blue-500 transition-colors mb-4"></i>
                                    <div class="flex flex-col items-center">
                                        <input type="file" name="image" id="image-input" accept="image/*"
                                            class="text-xs text-slate-500 file:mr-6 file:py-2.5 file:px-8 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer">
                                    </div>
                                    <p class="mt-6 text-[8px] font-black text-slate-400 uppercase tracking-widest italic text-center leading-relaxed">
                                        Rekomendasi: Rasio 4:5 atau 1:1 <br> format: PNG, JPG, JPEG.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <label class="flex items-center gap-2 text-[10px] font-black text-slate-500 uppercase tracking-widest ml-2">
                                <i class="fa-solid fa-file-lines text-blue-500"></i> Deskripsi & Kurikulum Detail
                            </label>
                            <textarea name="description" rows="8" required 
                                class="w-full px-8 py-6 rounded-[2rem] bg-slate-50 border-2 border-transparent focus:border-blue-500 outline-none transition-all font-medium text-slate-900 leading-relaxed text-sm shadow-sm" 
                                placeholder="Uraikan manfaat program, syarat peserta, dan agenda acara...">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="px-10 md:px-16 py-10 bg-slate-50 border-t border-slate-200 flex flex-col md:flex-row gap-6">
                <a href="{{ route('admin.events.index') }}" class="flex-1 py-5 bg-white text-slate-500 font-black rounded-2xl text-[10px] uppercase tracking-widest text-center transition-all hover:bg-slate-100 border border-slate-200 shadow-sm italic">
                    <i class="fa-solid fa-arrow-left-long mr-2"></i> Batal / Kembali
                </a>
                <button type="submit" class="flex-[2] py-5 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-2xl shadow-2xl shadow-blue-500/30 transition-all transform hover:scale-[1.02] active:scale-95 uppercase text-[10px] tracking-[0.2em]">
                    Terbitkan Program <i class="fa-solid fa-paper-plane ml-2"></i>
                </button>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function confirmSubmission(event) {
        event.preventDefault(); 
        const form = event.target;
        Swal.fire({
            title: 'Terbitkan Event Ini?',
            text: "Setelah ini Anda akan diarahkan ke halaman Edit untuk menambahkan Pembicara & Materi.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2563eb', 
            cancelButtonColor: '#64748b', 
            confirmButtonText: 'Ya, Lanjut!',
            cancelButtonText: 'Periksa Lagi',
            customClass: {
                popup: 'rounded-[2rem]',
                confirmButton: 'rounded-xl px-6 py-3 font-bold',
                cancelButton: 'rounded-xl px-6 py-3 font-bold'
            }
        }).then((result) => {
            if (result.isConfirmed) form.submit(); 
        });
    }

    const imageInput = document.getElementById('image-input');
    const imagePreview = document.getElementById('image-preview');
    const previewWrapper = document.getElementById('image-preview-wrapper');
    const placeholder = document.getElementById('upload-placeholder');

    if(imageInput) {
        imageInput.onchange = evt => {
            const [file] = imageInput.files;
            if (file) {
                imagePreview.src = URL.createObjectURL(file);
                previewWrapper.classList.remove('hidden');
                placeholder.classList.add('opacity-40');
            }
        }
    }
    function removeImage() {
        imageInput.value = "";
        previewWrapper.classList.add('hidden');
        placeholder.classList.remove('opacity-40');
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