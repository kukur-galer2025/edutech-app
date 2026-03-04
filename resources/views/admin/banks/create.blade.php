@extends('layouts.admin')

@section('title', 'Tambah Rekening')

@section('content')
<div class="max-w-2xl mx-auto py-10">
    
    <a href="{{ route('admin.banks.index') }}" class="inline-flex items-center gap-2 text-xs font-black text-slate-400 hover:text-blue-600 mb-8 transition-colors uppercase tracking-widest group">
        <i class="fa-solid fa-arrow-left group-hover:-translate-x-1 transition-transform"></i> Kembali ke Daftar
    </a>

    <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-100 overflow-hidden" data-aos="fade-up">
        <div class="p-10">
            <div class="mb-10 text-center">
                <h2 class="text-2xl font-black text-slate-900 uppercase tracking-tighter italic">
                    Tambah <span class="text-blue-600">Rekening Baru</span>
                </h2>
            </div>

            <form action="{{ route('admin.banks.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nama Bank</label>
                    <input type="text" name="bank_name" value="{{ old('bank_name') }}" required 
                        class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 outline-none font-bold text-slate-900 transition-all placeholder:text-slate-300"
                        placeholder="Contoh: Bank Central Asia (BCA)">
                    @error('bank_name') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nomor Rekening</label>
                    <input type="number" name="account_number" value="{{ old('account_number') }}" required 
                        class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 outline-none font-bold text-slate-900 transition-all placeholder:text-slate-300 font-mono"
                        placeholder="Contoh: 1234567890">
                    @error('account_number') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Atas Nama</label>
                    <input type="text" name="account_holder" value="{{ old('account_holder') }}" required 
                        class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 outline-none font-bold text-slate-900 transition-all placeholder:text-slate-300"
                        placeholder="Contoh: PT EduTech Indonesia">
                    @error('account_holder') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Logo Bank (Opsional)</label>
                    <div class="relative">
                        <input type="file" name="logo" id="logoInput" accept="image/*" class="hidden" onchange="previewLogo(this)">
                        <label for="logoInput" class="flex items-center gap-4 px-6 py-4 rounded-2xl bg-slate-50 border-2 border-dashed border-slate-300 cursor-pointer hover:border-blue-500 transition-all group">
                            <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm text-slate-300">
                                <img id="logoPreview" class="w-8 h-8 object-contain hidden">
                                <i id="logoIcon" class="fa-solid fa-cloud-arrow-up text-xl group-hover:text-blue-500 transition-colors"></i>
                            </div>
                            <div>
                                <span class="block text-xs font-bold text-slate-500 group-hover:text-blue-500 transition-colors">Klik untuk upload logo</span>
                                <span class="text-[10px] text-slate-400">JPG, PNG, SVG (Max 2MB)</span>
                            </div>
                        </label>
                    </div>
                    @error('logo') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="w-full py-5 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-2xl shadow-xl shadow-blue-500/30 transition-all transform hover:scale-[1.02] active:scale-95 uppercase text-xs tracking-widest mt-8">
                    Simpan Rekening
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function previewLogo(input) {
        const file = input.files[0];
        const preview = document.getElementById('logoPreview');
        const icon = document.getElementById('logoIcon');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                icon.classList.add('hidden');
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush
@endsection