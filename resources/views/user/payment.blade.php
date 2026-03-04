@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-12 px-4 sm:px-6">
    
    <div class="text-center mb-12" data-aos="fade-down">
        <div class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-600 text-[10px] font-black uppercase tracking-widest mb-6 shadow-sm">
            <i class="fa-solid fa-lock text-indigo-500"></i> Secure Payment
        </div>
        <h1 class="text-3xl md:text-5xl font-black text-slate-900 mb-4 tracking-tight">Selesaikan Pembayaran</h1>
        <p class="text-slate-500 text-base font-medium">Lakukan transfer untuk mengaktifkan akses Premium Anda.</p>
    </div>

    @if(session('success'))
        <div class="mb-10 p-6 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-3xl flex items-center gap-4 shadow-[0_10px_30px_rgb(16,185,129,0.1)]" data-aos="fade-up">
            <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center shrink-0 shadow-sm border border-emerald-100">
                <i class="fa-solid fa-check text-2xl text-emerald-500"></i>
            </div>
            <div>
                <p class="font-black text-sm uppercase tracking-widest mb-1">Berhasil</p>
                <p class="font-medium text-sm">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        
        <div class="lg:col-span-1 space-y-6" data-aos="fade-up" data-aos-delay="100">
            
            <div class="bg-white p-8 rounded-[2.5rem] shadow-[0_15px_40px_rgb(0,0,0,0.04)] border border-slate-100 text-center relative overflow-hidden group hover:border-indigo-100 transition-colors">
                <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-indigo-500 to-purple-500"></div>
                <div class="absolute -right-10 -bottom-10 w-32 h-32 bg-indigo-50 rounded-full blur-[30px] z-0 opacity-50 group-hover:opacity-100 transition-opacity"></div>
                
                <div class="relative z-10">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Total Tagihan</p>
                    <h2 class="text-4xl font-black text-slate-900 mb-2 tracking-tighter">
                        Rp {{ number_format($registration->total_amount, 0, ',', '.') }}
                    </h2>
                    
                    <div class="flex flex-col items-center gap-3 mt-6">
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-orange-50 border border-orange-100 text-orange-600 text-[10px] font-black uppercase tracking-widest">
                            <span class="w-1.5 h-1.5 bg-orange-500 rounded-full animate-pulse"></span> Menunggu Bayar
                        </span>
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-500 bg-slate-50 border border-slate-200 px-4 py-2 rounded-xl">
                            TIKET: <span class="{{ $registration->tier == 'premium' ? 'text-indigo-600' : '' }}">{{ $registration->tier }}</span>
                        </span>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-[2rem] shadow-[0_10px_30px_rgb(0,0,0,0.03)] border border-slate-100 hover:border-slate-200 transition-colors">
                <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4 border-b border-slate-50 pb-4">Ringkasan Pesanan</h4>
                
                <div class="flex gap-4 items-center">
                    <div class="w-16 h-16 bg-slate-50 rounded-2xl overflow-hidden flex-shrink-0 border border-slate-100 shadow-sm">
                        @if($registration->event->image)
                            <img src="{{ asset('storage/' . $registration->event->image) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-300"><i class="fa-solid fa-image text-xl"></i></div>
                        @endif
                    </div>
                    <div>
                        <h5 class="font-bold text-slate-900 text-sm leading-snug mb-1.5 line-clamp-2">{{ $registration->event->title }}</h5>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">
                            <i class="fa-regular fa-calendar text-indigo-400 mr-1"></i> {{ \Carbon\Carbon::parse($registration->event->start_time)->format('d M Y') }}
                        </p>
                    </div>
                </div>
            </div>

            <a href="{{ route('user.dashboard') }}" class="flex items-center justify-center gap-2 w-full py-4 rounded-2xl bg-white border-2 border-slate-100 text-slate-500 font-bold text-[10px] uppercase tracking-widest hover:bg-slate-50 hover:border-slate-200 transition-all shadow-sm">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>

        <div class="lg:col-span-2 space-y-6" data-aos="fade-up" data-aos-delay="200">
            
            <div class="bg-white rounded-[2.5rem] shadow-[0_15px_40px_rgb(0,0,0,0.04)] border border-slate-100 overflow-hidden">
                <div class="p-8 md:p-10 border-b border-slate-50">
                    <h3 class="font-black text-xl text-slate-900 flex items-center gap-4">
                        <div class="w-10 h-10 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 shadow-sm">
                            1
                        </div>
                        Pilih Rekening Tujuan
                    </h3>
                    <p class="text-sm text-slate-500 mt-2 font-medium ml-14">Silakan transfer sesuai nominal tagihan ke salah satu rekening berikut:</p>
                </div>

                <div class="p-8 md:p-10 bg-slate-50/50">
                    <div class="grid gap-4">
                        @forelse($banks as $bank)
                        <div class="group relative bg-white p-6 rounded-[1.5rem] border border-slate-200 hover:border-indigo-300 transition-all duration-300 shadow-sm hover:shadow-md">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-center gap-5">
                                    <div class="w-16 h-12 bg-slate-50 rounded-xl flex items-center justify-center p-2 border border-slate-100 shadow-inner group-hover:border-indigo-100 transition-colors">
                                        @if($bank->logo)
                                            <img src="{{ asset('storage/' . $bank->logo) }}" class="w-full h-full object-contain">
                                        @else
                                            <i class="fa-solid fa-building-columns text-slate-400 text-xl"></i>
                                        @endif
                                    </div>
                                    
                                    <div>
                                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">{{ $bank->bank_name }}</p>
                                        <div class="flex items-center gap-3">
                                            <span class="text-xl font-mono font-black text-slate-900 tracking-widest" id="rek-{{ $bank->id }}">{{ $bank->account_number }}</span>
                                            <button onclick="copyToClipboard('{{ $bank->account_number }}')" class="w-8 h-8 rounded-full bg-slate-50 text-indigo-500 flex items-center justify-center hover:bg-indigo-100 hover:text-indigo-700 transition-colors shadow-sm" title="Salin Rekening">
                                                <i class="fa-regular fa-copy"></i>
                                            </button>
                                        </div>
                                        <p class="text-xs text-slate-500 font-bold mt-1.5 uppercase">A.N {{ $bank->account_holder }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-10 bg-white rounded-2xl border-2 border-dashed border-slate-200">
                            <i class="fa-solid fa-building-columns text-3xl text-slate-300 mb-3"></i>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Tidak ada rekening tersedia.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-[0_15px_40px_rgb(0,0,0,0.04)] border border-slate-100 overflow-hidden">
                <div class="p-8 md:p-10">
                    <h3 class="font-black text-xl text-slate-900 flex items-center gap-4 mb-8">
                        <div class="w-10 h-10 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 shadow-sm">
                            2
                        </div>
                        Konfirmasi Pembayaran
                    </h3>

                    <form action="{{ route('user.payment.upload', $registration->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-8">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-4 ml-1">Upload Bukti Transfer</label>
                            
                            <label class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-slate-300 rounded-[2rem] cursor-pointer bg-slate-50/50 hover:bg-indigo-50/30 hover:border-indigo-300 transition-all group relative overflow-hidden">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6 relative z-10 transition-transform group-hover:-translate-y-1">
                                    <div class="w-12 h-12 bg-white rounded-full shadow-sm border border-slate-100 flex items-center justify-center mb-3 group-hover:border-indigo-200 group-hover:text-indigo-600 transition-colors">
                                        <i class="fa-solid fa-cloud-arrow-up text-xl text-slate-400 group-hover:text-indigo-500"></i>
                                    </div>
                                    <p class="mb-1 text-sm font-medium text-slate-600"><span class="font-bold text-indigo-600">Klik untuk upload</span> gambar bukti</p>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">JPG, PNG, WEBP (MAX. 5MB)</p>
                                </div>
                                <input type="file" name="payment_proof" class="hidden" onchange="previewFile(this)" accept="image/png, image/jpeg, image/jpg, image/webp">
                                <img id="preview-img" class="absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-300 z-20 bg-white">
                            </label>

                            @error('payment_proof')
                                <p class="text-red-500 text-[10px] font-bold mt-3 ml-2 flex items-center gap-1 uppercase tracking-widest">
                                    <i class="fa-solid fa-circle-exclamation text-xs"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <button type="submit" class="w-full py-5 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-2xl shadow-[0_10px_30px_rgb(79,70,229,0.3)] hover:shadow-[0_15px_40px_rgb(79,70,229,0.4)] transition-all transform hover:-translate-y-1 active:scale-95 uppercase text-[10px] tracking-[0.2em] flex items-center justify-center gap-3">
                            <i class="fa-solid fa-paper-plane text-sm"></i> Kirim Bukti Pembayaran
                        </button>
                    </form>
                </div>
            </div>

        </div>

    </div>
</div>

@push('scripts')
<script>
    // Fungsi Salin Rekening
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            Toast.fire({
                icon: 'success',
                title: 'Nomor rekening berhasil disalin!'
            });
        });
    }

    // Fungsi Preview Gambar Upload
    function previewFile(input) {
        const file = input.files[0];
        const preview = document.getElementById('preview-img');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('opacity-0'); // Tampilkan gambar menutupi area upload
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush

@endsection