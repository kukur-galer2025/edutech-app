@extends('layouts.admin')

@section('title', 'Detail Verifikasi')

@section('content')
<div class="max-w-5xl mx-auto pb-20">
    <a href="{{ route('admin.registrations.index') }}" class="inline-flex items-center gap-2 text-xs font-black text-slate-400 hover:text-blue-600 mb-8 transition-colors uppercase tracking-widest group">
        <i class="fa-solid fa-arrow-left group-hover:-translate-x-1 transition-transform"></i> Kembali ke Daftar
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-1" data-aos="fade-right">
            <div class="bg-white p-6 rounded-[2.5rem] shadow-xl border border-slate-100">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 text-center">Bukti Pembayaran</h3>
                
                <div class="rounded-2xl overflow-hidden border-4 border-slate-50 bg-slate-100 relative group cursor-pointer" onclick="openModal()">
                    @if($registration->payment_proof)
                        <img id="proofImg" src="{{ asset('storage/' . $registration->payment_proof) }}" class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white font-bold text-xs uppercase tracking-widest">
                            <i class="fa-solid fa-magnifying-glass-plus mr-2"></i> Perbesar
                        </div>
                    @else
                        <div class="py-20 text-center text-slate-400">
                            <i class="fa-regular fa-image text-4xl mb-2"></i>
                            <p class="text-[10px] font-bold uppercase">Belum Upload Bukti</p>
                        </div>
                    @endif
                </div>

                <div class="mt-6 space-y-3">
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-500 font-bold">Total Tagihan:</span>
                        <span class="font-black text-lg text-slate-900">Rp {{ number_format($registration->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-500 font-bold">Status Saat Ini:</span>
                        @if($registration->status == 'waiting')
                            <span class="px-3 py-1 bg-orange-100 text-orange-600 rounded-lg font-black uppercase text-[10px]">Menunggu Verifikasi</span>
                        @elseif($registration->status == 'verified')
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-600 rounded-lg font-black uppercase text-[10px]">Verified</span>
                        @else
                            <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg font-black uppercase text-[10px]">{{ $registration->status }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6" data-aos="fade-up">
            
            <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-slate-100">
                <h3 class="text-lg font-black text-slate-900 uppercase italic tracking-tighter mb-6">Informasi Peserta</h3>
                
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Nama Lengkap</p>
                        <p class="text-sm font-bold text-slate-800">{{ $registration->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Email</p>
                        <p class="text-sm font-bold text-slate-800">{{ $registration->user->email }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Event Tujuan</p>
                        <p class="text-sm font-bold text-blue-600">{{ $registration->event->title }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Jenis Tiket</p>
                        <p class="text-sm font-black uppercase {{ $registration->tier == 'premium' ? 'text-amber-500' : 'text-slate-600' }}">
                            {{ $registration->tier }} Ticket
                        </p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Tanggal Daftar</p>
                        <p class="text-sm font-mono font-bold text-slate-600">
                            {{ $registration->created_at->format('d M Y, H:i') }} WIB
                        </p>
                    </div>
                </div>
            </div>

            @if($registration->status == 'waiting' || $registration->status == 'pending')
            <div class="bg-slate-50 p-8 rounded-[2.5rem] border-2 border-dashed border-slate-200 text-center">
                <p class="text-sm font-bold text-slate-500 mb-6">Tentukan status pendaftaran ini:</p>
                
                <div class="flex gap-4 justify-center">
                    <form action="{{ route('admin.registrations.update', $registration->id) }}" method="POST" onsubmit="return confirmAction(event, 'tolak')">
                        @csrf @method('PUT')
                        <input type="hidden" name="action" value="rejected">
                        <button type="submit" class="px-8 py-4 bg-red-100 text-red-600 hover:bg-red-600 hover:text-white rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-sm hover:shadow-red-500/30">
                            <i class="fa-solid fa-xmark mr-2"></i> Tolak
                        </button>
                    </form>

                    <form action="{{ route('admin.registrations.update', $registration->id) }}" method="POST" onsubmit="return confirmAction(event, 'terima')">
                        @csrf @method('PUT')
                        <input type="hidden" name="action" value="verified">
                        <button type="submit" class="px-8 py-4 bg-emerald-500 text-white hover:bg-emerald-600 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-lg hover:shadow-emerald-500/40 hover:-translate-y-1">
                            <i class="fa-solid fa-check mr-2"></i> Verifikasi Lunas
                        </button>
                    </form>
                </div>
            </div>
            @else
            <div class="p-6 bg-slate-100 rounded-3xl text-center">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">
                    Pendaftaran ini sudah diproses sebagai <span class="text-slate-800">{{ $registration->status }}</span>.
                </p>
            </div>
            @endif

        </div>
    </div>
</div>

@push('scripts')
<script>
    function openModal() {
        const imgSrc = document.getElementById('proofImg').src;
        Swal.fire({
            imageUrl: imgSrc,
            imageAlt: 'Bukti Pembayaran',
            width: 600,
            padding: '1em',
            background: '#fff',
            showConfirmButton: false,
            showCloseButton: true,
            customClass: {
                popup: 'rounded-3xl',
                image: 'rounded-2xl'
            }
        });
    }

    function confirmAction(event, type) {
        event.preventDefault();
        const form = event.target;
        
        let title = type === 'terima' ? 'Verifikasi Pembayaran?' : 'Tolak Pendaftaran?';
        let color = type === 'terima' ? '#10b981' : '#ef4444';
        let text = type === 'terima' 
            ? 'Peserta akan mendapatkan akses materi (jika premium).' 
            : 'Peserta akan diberitahu bahwa pendaftarannya ditolak.';

        Swal.fire({
            title: title,
            text: text,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: color,
            confirmButtonText: 'Ya, Lanjutkan',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-3xl',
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