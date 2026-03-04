@extends('layouts.admin')

@section('title', 'Edit Rekening')

@section('content')
<div class="max-w-2xl mx-auto py-10">
    
    <a href="{{ route('admin.banks.index') }}" class="inline-flex items-center gap-2 text-xs font-black text-slate-400 hover:text-blue-600 mb-8 transition-colors uppercase tracking-widest group">
        <i class="fa-solid fa-arrow-left group-hover:-translate-x-1 transition-transform"></i> Batal Edit
    </a>

    <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-100 overflow-hidden" data-aos="zoom-in">
        <div class="p-10">
            <div class="mb-10 text-center">
                <h2 class="text-2xl font-black text-slate-900 uppercase tracking-tighter italic">
                    Edit <span class="text-amber-500">Rekening</span>
                </h2>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-2">ID: #{{ $bank->id }}</p>
            </div>

            <form action="{{ route('admin.banks.update', $bank->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf @method('PUT')
                
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nama Bank</label>
                    <input type="text" name="bank_name" value="{{ old('bank_name', $bank->bank_name) }}" required 
                        class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-amber-500 outline-none font-bold text-slate-900 transition-all placeholder:text-slate-300">
                    @error('bank_name') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nomor Rekening</label>
                    <input type="number" name="account_number" value="{{ old('account_number', $bank->account_number) }}" required 
                        class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-amber-500 outline-none font-bold text-slate-900 transition-all placeholder:text-slate-300 font-mono">
                    @error('account_number') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Atas Nama</label>
                    <input type="text" name="account_holder" value="{{ old('account_holder', $bank->account_holder) }}" required 
                        class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-amber-500 outline-none font-bold text-slate-900 transition-all placeholder:text-slate-300">
                    @error('account_holder') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Update Logo (Opsional)</label>
                    <div class="relative">
                        <input type="file" name="logo" id="logoInput" accept="image/*" class="hidden" onchange="previewLogo(this)">
                        <label for="logoInput" class="flex items-center gap-4 px-6 py-4 rounded-2xl bg-slate-50 border-2 border-dashed border-slate-300 cursor-pointer hover:border-amber-500 transition-all group">
                            <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm text-slate-300">
                                @if($bank->logo)
                                    <img id="logoPreview" src="{{ asset('storage/' . $bank->logo) }}" class="w-8 h-8 object-contain">
                                    <i id="logoIcon" class="fa-solid fa-cloud-arrow-up text-xl group-hover:text-amber-500 transition-colors hidden"></i>
                                @else
                                    <img id="logoPreview" class="w-8 h-8 object-contain hidden">
                                    <i id="logoIcon" class="fa-solid fa-cloud-arrow-up text-xl group-hover:text-amber-500 transition-colors"></i>
                                @endif
                            </div>
                            <div>
                                <span class="block text-xs font-bold text-slate-500 group-hover:text-amber-500 transition-colors">Klik untuk ganti logo</span>
                                <span class="text-[10px] text-slate-400">Biarkan kosong jika tidak ingin mengubah</span>
                            </div>
                        </label>
                    </div>
                    @error('logo') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="w-full py-5 bg-amber-500 hover:bg-amber-600 text-white font-black rounded-2xl shadow-xl shadow-amber-500/30 transition-all transform hover:scale-[1.02] active:scale-95 uppercase text-xs tracking-widest mt-8">
                    Simpan Perubahan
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
                if(icon) icon.classList.add('hidden');
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush
@endsection