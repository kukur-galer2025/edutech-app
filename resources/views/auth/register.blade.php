<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Daftar Akun — Edutech ID Platform</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #f8fafc; }
        .glass { backdrop-filter: blur(10px); }
        .theme-transition { transition: all 0.3s ease-in-out; }
        * { -webkit-tap-highlight-color: transparent; }

        /* Matikan tombol mata/password reveal bawaan browser (Edge/IE) */
        input::-ms-reveal,
        input::-ms-clear {
            display: none;
        }

        /* Animasi Kustom untuk Background Kiri */
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob { animation: blob 7s infinite; }
        .animation-delay-2000 { animation-delay: 2s; }
    </style>

    <script>
        tailwind.config = {
            theme: { 
                extend: { 
                    colors: { ems: '#4f46e5' },
                    screens: { 'xs': '375px' }
                } 
            }
        }
    </script>
</head>
<body class="text-slate-800 overflow-x-hidden theme-transition">

    <div class="min-h-screen flex items-stretch">
        
        {{-- Sisi Kiri: Visual Branding (Sama seperti Login) --}}
        <div class="hidden lg:flex lg:w-1/2 relative bg-indigo-600 flex-col justify-between p-16 overflow-hidden">
            <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=2070&auto=format&fit=crop')] bg-cover bg-center opacity-20 mix-blend-luminosity z-0"></div>
            
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/90 to-purple-800/95 z-10"></div>
            
            <div class="absolute top-0 -left-4 w-72 h-72 bg-purple-400 rounded-full mix-blend-multiply filter blur-[80px] opacity-70 animate-blob z-10"></div>
            <div class="absolute top-0 -right-4 w-72 h-72 bg-cyan-400 rounded-full mix-blend-multiply filter blur-[80px] opacity-70 animate-blob animation-delay-2000 z-10"></div>
            <div class="absolute -bottom-8 left-20 w-72 h-72 bg-indigo-400 rounded-full mix-blend-multiply filter blur-[80px] opacity-70 animate-blob z-10"></div>

            <div class="relative z-20" data-aos="fade-down">
                <a href="/" class="flex items-center gap-3 w-fit">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center border border-indigo-100 shadow-lg">
                        <img src="{{ asset('img/logo.png') }}" onerror="this.style.display='none'" alt="Logo" class="w-8 h-8 object-contain">
                    </div>
                    <span class="text-2xl font-black text-white tracking-tighter uppercase italic drop-shadow-sm">
                        Edutech<span class="text-amber-300"> ID</span>
                    </span>
                </a>
            </div>

            <div class="relative z-20 max-w-lg" data-aos="fade-up" data-aos-delay="100">
                <h1 class="text-5xl font-black text-white leading-[1.1] mb-6 drop-shadow-md">
                    Join the <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-300 to-orange-400">Future of Learning.</span>
                </h1>
                <p class="text-indigo-100 text-lg leading-relaxed font-medium mb-8">
                    Buat akun sekarang untuk mengakses ribuan materi eksklusif dan terhubung dengan mentor profesional.
                </p>
                <div class="flex items-center gap-4 p-5 bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 w-fit shadow-xl">
                    <div class="w-12 h-12 rounded-full bg-amber-400 flex items-center justify-center text-amber-900 text-xl shadow-inner">
                        <i class="fa-solid fa-rocket"></i>
                    </div>
                    <div class="text-white">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-indigo-200">Akses Langsung</p>
                        <p class="font-black text-sm">Dashboard Member Area</p>
                    </div>
                </div>
            </div>

            <div class="relative z-20 text-xs text-indigo-200 font-medium">
                &copy; {{ date('Y') }} Edutech ID Platform. All rights reserved.
            </div>
        </div>

        {{-- Sisi Kanan: Form Register (Clean Light Theme) --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center px-6 py-10 bg-white relative">
            
            <div class="absolute top-6 right-6 flex items-center gap-3 z-50">
                <a href="/" class="flex items-center gap-2 px-5 py-2.5 rounded-full bg-slate-50 border border-slate-200 text-slate-500 hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-200 transition-all shadow-sm font-bold text-xs uppercase tracking-widest" title="Kembali ke Home">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span class="hidden xs:inline">Beranda</span>
                </a>
            </div>

            <div class="w-full max-w-[420px]" data-aos="fade-left">
                
                <div class="mb-8 lg:hidden text-center">
                    <a href="/" class="inline-flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-white border border-slate-200 rounded-xl flex items-center justify-center overflow-hidden shadow-lg">
                             <img src="{{ asset('img/logo.png') }}" onerror="this.style.display='none'" alt="Logo" class="w-8 h-8 object-contain">
                        </div>
                        <span class="text-3xl font-black text-slate-900 tracking-tighter uppercase italic">Edutech <span class="text-indigo-600">ID.</span></span>
                    </a>
                </div>

                <div class="mb-8">
                    <h2 class="text-3xl md:text-4xl font-black text-slate-900 mb-2 tracking-tight">Buat Akun Baru 🚀</h2>
                    <p class="text-slate-500 text-sm font-medium">Lengkapi data diri Anda untuk mulai belajar.</p>
                </div>

                @if(session('error'))
                    <div class="mb-8 p-4 rounded-2xl bg-red-50 border border-red-100 text-red-600 text-xs md:text-sm font-bold flex items-start gap-3 shadow-sm">
                        <i class="fa-solid fa-triangle-exclamation mt-0.5 text-lg"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST" class="space-y-5">
                    @csrf
                    
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-700 uppercase tracking-widest ml-1">Nama Lengkap</label>
                        <div class="relative group">
                            <input type="text" name="name" value="{{ old('name') }}" required autofocus
                                class="w-full pl-5 pr-12 py-4 rounded-2xl bg-slate-50 border-2 border-slate-100 text-slate-900 font-bold text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all placeholder:text-slate-400 @error('name') border-red-500 focus:border-red-500 focus:ring-red-500/10 @enderror"
                                placeholder="Nama Sesuai ID">
                            <div class="absolute right-5 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-indigo-600 transition-colors pointer-events-none">
                                <i class="fa-solid fa-user"></i>
                            </div>
                        </div>
                        @error('name')
                            <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 flex items-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-700 uppercase tracking-widest ml-1">Alamat Email</label>
                        <div class="relative group">
                            <input type="email" name="email" value="{{ old('email') }}" required 
                                class="w-full pl-5 pr-12 py-4 rounded-2xl bg-slate-50 border-2 border-slate-100 text-slate-900 font-bold text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all placeholder:text-slate-400 @error('email') border-red-500 focus:border-red-500 focus:ring-red-500/10 @enderror"
                                placeholder="nama@email.com">
                            <div class="absolute right-5 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-indigo-600 transition-colors pointer-events-none">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                        </div>
                        @error('email')
                            <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 flex items-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-700 uppercase tracking-widest ml-1">Kata Sandi</label>
                            <div class="relative group">
                                <input type="password" name="password" id="reg-pass" required
                                    class="w-full pl-5 pr-12 py-4 rounded-2xl bg-slate-50 border-2 border-slate-100 text-slate-900 font-bold text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all placeholder:text-slate-400 @error('password') border-red-500 focus:border-red-500 focus:ring-red-500/10 @enderror"
                                    placeholder="Min. 8 Karakter">
                                <button type="button" onclick="togglePass('reg-pass', 'eye-reg')" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-full transition-colors p-2">
                                    <i id="eye-reg" class="fa-solid fa-eye-slash"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-slate-700 uppercase tracking-widest ml-1">Konfirmasi Sandi</label>
                            <div class="relative group">
                                <input type="password" name="password_confirmation" id="conf-pass" required
                                    class="w-full pl-5 pr-12 py-4 rounded-2xl bg-slate-50 border-2 border-slate-100 text-slate-900 font-bold text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all placeholder:text-slate-400"
                                    placeholder="Ulangi Sandi">
                                <button type="button" onclick="togglePass('conf-pass', 'eye-conf')" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-full transition-colors p-2">
                                    <i id="eye-conf" class="fa-solid fa-eye-slash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-2xl shadow-[0_8px_30px_rgb(79,70,229,0.3)] hover:shadow-[0_8px_30px_rgb(79,70,229,0.5)] transition-all transform hover:-translate-y-1 uppercase text-xs tracking-[0.2em] flex items-center justify-center gap-3 mt-8 active:scale-[0.98]">
                        Daftar Sekarang <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    </button>
                </form>

                <div class="mt-10 text-center pb-6 lg:pb-0 border-t border-slate-100 pt-8">
                    <p class="text-sm text-slate-500 font-medium">
                        Sudah memiliki akun? 
                        <a href="{{ route('login') }}" class="text-indigo-600 font-black hover:text-indigo-800 hover:underline decoration-2 underline-offset-4 ml-1 transition-colors">
                            Masuk Portal
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });

        function togglePass(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input || !icon) return;
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = "password";
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }
    </script>
</body>
</html>