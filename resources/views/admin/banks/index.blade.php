@extends('layouts.admin')

@section('title', 'Master Data Bank')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-6" data-aos="fade-down">
        <div>
            <h2 class="text-3xl font-black text-slate-900 uppercase tracking-tighter italic leading-none">
                Kelola <span class="text-blue-600">Rekening Bank</span>
            </h2>
            <p class="text-slate-500 text-[10px] font-black uppercase tracking-[0.2em] mt-3">
                Atur metode pembayaran transfer manual.
            </p>
        </div>
        
        <div class="flex flex-col md:flex-row gap-4 w-full md:w-auto">
            <form action="{{ route('admin.banks.index') }}" method="GET" class="relative w-full md:w-64">
                <input type="text" name="search" value="{{ request('search') }}" 
                    placeholder="Cari Bank / No. Rek..." 
                    class="w-full pl-10 pr-4 py-4 rounded-2xl bg-white border-2 border-slate-200 focus:border-blue-500 outline-none text-xs font-bold transition-all shadow-sm">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
            </form>

            <a href="{{ route('admin.banks.create') }}" class="px-6 py-4 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-2xl shadow-xl shadow-blue-500/20 transition-all transform hover:scale-105 flex items-center justify-center gap-3 uppercase text-xs tracking-widest active:scale-95 whitespace-nowrap">
                <i class="fa-solid fa-plus-circle text-lg"></i> Tambah
            </a>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-100 overflow-hidden" data-aos="fade-up">
        <div class="p-8">
            @if($banks->isEmpty())
                <div class="text-center py-20">
                    <div class="inline-block p-6 rounded-full bg-slate-50 mb-4">
                        @if(request('search'))
                            <i class="fa-solid fa-magnifying-glass-minus text-4xl text-slate-300"></i>
                        @else
                            <i class="fa-solid fa-building-columns text-4xl text-slate-300"></i>
                        @endif
                    </div>
                    <h3 class="text-lg font-black text-slate-700">
                        {{ request('search') ? 'Tidak Ditemukan' : 'Belum Ada Rekening' }}
                    </h3>
                    <p class="text-slate-500 text-sm mt-1">
                        {{ request('search') ? 'Coba kata kunci pencarian lain.' : 'Silakan tambahkan rekening bank baru.' }}
                    </p>
                    @if(request('search'))
                        <a href="{{ route('admin.banks.index') }}" class="inline-block mt-4 text-blue-600 font-bold text-xs hover:underline">Reset Pencarian</a>
                    @endif
                </div>
            @else
                <div class="grid grid-cols-1 gap-4">
                    @foreach($banks as $bank)
                    <div class="group flex flex-col md:flex-row items-center justify-between p-6 bg-slate-50 rounded-3xl border border-slate-200 hover:border-blue-500 transition-all duration-300">
                        
                        <div class="flex items-center gap-6 w-full md:w-auto">
                            <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center p-2 shadow-sm border border-slate-100">
                                @if($bank->logo)
                                    <img src="{{ asset('storage/' . $bank->logo) }}" class="w-full h-full object-contain" alt="{{ $bank->bank_name }}">
                                @else
                                    <i class="fa-solid fa-building-columns text-2xl text-slate-300"></i>
                                @endif
                            </div>
                            
                            <div>
                                <h4 class="text-lg font-black text-slate-900 uppercase tracking-tight">{{ $bank->bank_name }}</h4>
                                <div class="flex items-center gap-3 mt-1">
                                    <span class="text-sm font-mono font-bold text-slate-600 bg-slate-200 px-2 py-0.5 rounded">{{ $bank->account_number }}</span>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider">A.N {{ $bank->account_holder }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-3 mt-4 md:mt-0 w-full md:w-auto">
                            <a href="{{ route('admin.banks.edit', $bank->id) }}" class="flex-1 md:flex-none px-6 py-3 bg-amber-100 text-amber-600 rounded-xl font-bold text-xs uppercase tracking-wider hover:bg-amber-500 hover:text-white transition-all text-center">
                                <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                            </a>
                            
                            <form action="{{ route('admin.banks.destroy', $bank->id) }}" method="POST" class="flex-1 md:flex-none" onsubmit="confirmDeleteBank(event)">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full px-6 py-3 bg-red-100 text-red-600 rounded-xl font-bold text-xs uppercase tracking-wider hover:bg-red-500 hover:text-white transition-all text-center">
                                    <i class="fa-solid fa-trash mr-1"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $banks->appends(['search' => request('search')])->links() }} 
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    function confirmDeleteBank(event) {
        event.preventDefault();
        const form = event.target;
        Swal.fire({
            title: 'Hapus Rekening?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            background: '#fff',
            color: '#000',
            customClass: {
                popup: 'rounded-[2rem]',
                confirmButton: 'rounded-xl px-6 py-3 font-bold',
                cancelButton: 'rounded-xl px-6 py-3 font-bold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }
</script>
@endpush
@endsection