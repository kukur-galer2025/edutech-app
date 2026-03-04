@extends('layouts.admin')

@section('title', 'Manajemen Program')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-6" data-aos="fade-down">
        <div>
            <h2 class="text-3xl font-black text-slate-900 uppercase tracking-tighter italic leading-none">
                Dashboard <span class="text-blue-600">Konten</span>
            </h2>
            <p class="text-slate-500 text-[10px] font-black uppercase tracking-[0.2em] mt-3">
                Kelola publikasi dan materi eksklusif program Anda.
            </p>
        </div>
        <a href="{{ route('admin.events.create') }}" class="w-full md:w-auto px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-2xl shadow-xl shadow-blue-500/20 transition-all transform hover:scale-105 flex items-center justify-center gap-3 uppercase text-xs tracking-widest active:scale-95">
            <i class="fa-solid fa-plus-circle text-lg"></i> Buat Event Baru
        </a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12" data-aos="fade-up">
        <div class="p-6 bg-white rounded-3xl border border-slate-100 shadow-sm">
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">Total Program</p>
            <h4 class="text-2xl font-black text-blue-600 leading-none">{{ $events->total() }}</h4>
        </div>
        <div class="p-6 bg-white rounded-3xl border border-slate-100 shadow-sm">
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">Kapasitas Total</p>
            <h4 class="text-2xl font-black text-slate-900 leading-none">{{ number_format($events->sum('quota'), 0, ',', '.') }}</h4>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($events as $event)
        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl overflow-hidden group hover:border-blue-500 transition-all duration-500 hover:-translate-y-2" data-aos="fade-up">
            
            <div class="h-52 bg-slate-100 relative overflow-hidden p-3">
                <div class="w-full h-full rounded-[1.5rem] overflow-hidden relative">
                    <img src="{{ $event->image_url }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                    
                    <div class="absolute bottom-3 left-3 flex gap-2">
                        <span class="bg-blue-600 text-white px-3 py-1.5 rounded-xl text-[8px] font-black uppercase tracking-widest shadow-lg flex items-center gap-2">
                            <i class="fa-solid fa-file-invoice"></i> {{ $event->materials->count() }} Materi
                        </span>
                    </div>
                </div>

                <div class="absolute top-6 right-6 flex flex-col items-end gap-1">
                    <span class="bg-white/95 backdrop-blur px-3 py-2 rounded-xl text-[9px] font-black text-slate-600 shadow-xl border border-slate-100 uppercase tracking-widest">
                        Start: {{ $event->price == 0 ? 'Free' : 'Rp '.number_format($event->price, 0, ',', '.') }}
                    </span>
                    @if($event->premium_price)
                        <span class="bg-amber-500 text-white px-3 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest shadow-xl flex items-center gap-1">
                            <i class="fa-solid fa-crown text-[8px]"></i> Premium
                        </span>
                    @endif
                </div>
            </div>

            <div class="p-8">
                <div class="mb-6 h-14">
                    <h4 class="text-lg font-black text-slate-900 uppercase leading-tight tracking-tighter group-hover:text-blue-600 transition-colors italic line-clamp-2">
                        {{ $event->title }}
                    </h4>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-8 pb-6 border-b border-slate-50">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-blue-50 flex items-center justify-center text-blue-500">
                            <i class="fa-solid fa-calendar-day text-xs"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[8px] font-bold text-slate-400 uppercase tracking-widest">Jadwal</span>
                            <span class="text-[10px] font-black text-slate-700 uppercase leading-none">{{ $event->start_time->format('d M Y') }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-amber-50 flex items-center justify-center text-amber-500">
                            <i class="fa-solid fa-users text-xs"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[8px] font-bold text-slate-400 uppercase tracking-widest">Kuota</span>
                            <span class="text-[10px] font-black text-slate-700 uppercase leading-none">{{ $event->quota }} Peserta</span>
                        </div>
                    </div>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('admin.events.edit', $event->id) }}" class="flex-1 text-center py-4 bg-slate-50 text-slate-600 font-bold rounded-2xl hover:bg-blue-600 hover:text-white transition-all flex items-center justify-center border border-slate-100" title="Edit Event">
                        <i class="fa-solid fa-pen-nib"></i>
                    </a>

                    <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" class="flex-1" onsubmit="confirmDelete(event)">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full h-full py-4 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white border border-red-100 rounded-2xl transition-all flex items-center justify-center" title="Hapus Event">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-20 text-center bg-white rounded-[3rem] border-2 border-dashed border-slate-100">
             <i class="fa-solid fa-calendar-xmark text-5xl text-slate-200 mb-4"></i>
             <p class="text-slate-400 font-bold uppercase text-xs tracking-widest">Belum ada event yang tersedia.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-12 flex justify-center">
        {{ $events->links() }}
    </div>
</div>

@push('scripts')
<script>
    function confirmDelete(event) {
        event.preventDefault(); 
        const form = event.target; 

        Swal.fire({
            title: 'Hapus Event Ini?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444', 
            cancelButtonColor: '#64748b', 
            confirmButtonText: 'Ya, Hapus Permanen!',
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