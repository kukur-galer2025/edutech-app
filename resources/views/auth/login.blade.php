<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Masuk — Edutech ID Platform</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #f8fafc; }
        .glass { backdrop-filter: blur(10px); }
        .theme-transition { transition: all 0.3s ease-in-out; }
        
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
                    colors: { ems: '#4f46e5' } 
                } 
            }
        }
    </script>
</head>
<body class="text-slate-800 overflow-x-hidden theme-transition">

    <div class="min-h-screen flex items-stretch">
        
        {{-- Sisi Kiri: Visual Branding (Fresh & Vibrant) --}}
        <div class="hidden lg:flex lg:w-1/2 relative bg-indigo-600 flex-col justify-between p-16 overflow-hidden">
            <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1519389950473-47ba0277781c?q=80&w=2070&auto=format&fit=crop')] bg-cover bg-center opacity-20 mix-blend-luminosity z-0"></div>
            
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/90 to-purple-800/95 z-10"></div>
            
            <div class="absolute top-0 -left-4 w-72 h-72 bg-purple-400 rounded-full mix-blend-multiply filter blur-[80px] opacity-70 animate-blob z-10"></div>
            <div class="absolute top-0 -right-4 w-72 h-72 bg-cyan-400 rounded-full mix-blend-multiply filter blur-[80px] opacity-70 animate-blob animation-delay-2000 z-10"></div>
            <div class="absolute -bottom-8 left-20 w-72 h-72 bg-indigo-400 rounded-full mix-blend-multiply filter blur-[80px] opacity-70 animate-blob z-10"></div>

            <div class="relative z-20" data-aos="fade-down">
                <a href="/" class="flex items-center gap-3 w-fit">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-lg border border-indigo-100">
                        <img src="{{ asset('img/logo.png') }}" onerror="this.style.display='none'" alt="Logo" class="w-8 h-8 object-contain">
                    </div>
                    <span class="text-2xl font-black text-white tracking-tighter uppercase italic drop-shadow-sm">
                        Edutech<span class="text-amber-300"> ID</span>
                    </span>
                </a>
            </div>

            <div class="relative z-20 max-w-lg" data-aos="fade-up" data-aos-delay="100">
                <h1 class="text-5xl font-black text-white leading-[1.1] mb-6 drop-shadow-md">
                    Start Your <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-300 to-orange-400">Digital Journey.</span>
                </h1>
                <p class="text-indigo-100 text-lg leading-relaxed font-medium mb-8">
                    Bergabunglah dengan ekosistem pembelajaran premium. Akses materi, mentor, dan komunitas dalam satu pintu.
                </p>
                
                <div class="flex items-center gap-4 p-5 bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 w-fit shadow-xl">
                    <div class="flex -space-x-4">
                        <img class="w-10 h-10 rounded-full border-2 border-indigo-500 bg-slate-100 object-cover" src="https://i.pravatar.cc/150?img=12" alt="User">
                        <img class="w-10 h-10 rounded-full border-2 border-indigo-500 bg-slate-100 object-cover" src="https://i.pravatar.cc/150?img=5" alt="User">
                        <img class="w-10 h-10 rounded-full border-2 border-indigo-500 bg-slate-100 object-cover" src="https://i.pravatar.cc/150?img=3" alt="User">
                    </div>
                    <div class="text-white">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-indigo-200">Bergabung dengan</p>
                        <p class="font-black text-sm">12,000+ Learners</p>
                    </div>
                </div>
            </div>

            <div class="relative z-20 text-xs text-indigo-200 font-medium">
                &copy; {{ date('Y') }} Edutech ID Platform. All rights reserved.
            </div>
        </div>

        {{-- Sisi Kanan: Form Login (Clean & Modern Light) --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 bg-white relative">
            
            <div class="absolute top-6 right-6 flex items-center gap-4 z-50">
                <a href="/" class="flex items-center gap-2 px-5 py-2.5 rounded-full bg-slate-50 border border-slate-200 text-slate-500 hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-200 transition-all shadow-sm font-bold text-xs uppercase tracking-widest" title="Kembali ke Home">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Beranda</span>
                </a>
            </div>

            <div class="w-full max-w-[420px]" data-aos="fade-left">
                
                <div class="mb-10 lg:hidden text-center">
                    <a href="/" class="inline-flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-white border border-slate-200 shadow-lg rounded-xl flex items-center justify-center overflow-hidden">
                             <img src="{{ asset('img/logo.png') }}" onerror="this.style.display='none'" alt="Logo" class="w-8 h-8 object-contain">
                        </div>
                        <span class="text-3xl font-black text-slate-900 tracking-tighter italic">Edutech <span class="text-indigo-600">ID.</span></span>
                    </a>
                </div>

                <div class="mb-10">
                    <h2 class="text-4xl font-black text-slate-900 mb-2 tracking-tight">Selamat Datang! 👋</h2>
                    <p class="text-slate-500 text-sm font-medium">Masukkan kredensial Anda untuk melanjutkan akses.</p>
                </div>

                @if(session('info'))
                    <div class="mb-8 p-4 rounded-2xl bg-indigo-50 border border-indigo-100 text-indigo-700 text-sm font-bold flex gap-3 shadow-sm">
                        <i class="fa-solid fa-bell mt-0.5"></i>
                        {{ session('info') }}
                    </div>
                @endif
                @if(session('success'))
                    <div class="mb-8 p-4 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm font-bold flex gap-3 shadow-sm">
                        <i class="fa-solid fa-circle-check mt-0.5"></i>
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="space-y-2">
                        <label class="block text-xs font-black text-slate-700 uppercase tracking-widest ml-1">Alamat Email</label>
                        <div class="relative group">
                            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                                class="w-full pl-5 pr-12 py-4 rounded-2xl bg-slate-50 border-2 border-slate-100 text-slate-900 font-bold text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all placeholder:text-slate-400 @error('email') border-red-500 focus:border-red-500 focus:ring-red-500/10 @enderror"
                                placeholder="nama@email.com">
                            <div class="absolute right-5 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-indigo-600 transition-colors pointer-events-none">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                        </div>
                        @error('email') <p class="text-red-500 text-xs font-bold mt-2 ml-1 flex items-center gap-1"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <div class="flex justify-between items-center ml-1">
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-widest">Kata Sandi</label>
                        </div>
                        <div class="relative group">
                            <input type="password" name="password" id="login-pass" required
                                class="w-full pl-5 pr-12 py-4 rounded-2xl bg-slate-50 border-2 border-slate-100 text-slate-900 font-bold text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all placeholder:text-slate-400 @error('password') border-red-500 focus:border-red-500 focus:ring-red-500/10 @enderror"
                                placeholder="••••••••">
                            <button type="button" onclick="togglePass('login-pass', 'eye-login')" 
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-indigo-600 transition-colors p-2 rounded-full hover:bg-indigo-50">
                                <i id="eye-login" class="fa-solid fa-eye-slash"></i>
                            </button>
                        </div>
                        @error('password') <p class="text-red-500 text-xs font-bold mt-2 ml-1 flex items-center gap-1"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</p> @enderror
                    </div>

                    <div onclick="window.open('https://wa.me/628122718132', '_blank')" class="group cursor-pointer p-4 rounded-2xl border-2 border-slate-100 bg-white hover:border-indigo-200 hover:bg-indigo-50/50 transition-all flex items-center justify-between shadow-sm hover:shadow-md">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-500 group-hover:bg-indigo-100 group-hover:text-indigo-600 transition-all border border-slate-200 group-hover:border-indigo-200">
                                <i class="fa-solid fa-headset text-sm"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Kendala Login?</span>
                                <span class="text-xs font-black text-slate-800 group-hover:text-indigo-700 transition-colors">Hubungi Admin Support</span>
                            </div>
                        </div>
                        <i class="fa-solid fa-chevron-right text-slate-300 group-hover:text-indigo-500 transition-colors text-xs mr-2"></i>
                    </div>

                    <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-2xl shadow-[0_8px_30px_rgb(79,70,229,0.3)] hover:shadow-[0_8px_30px_rgb(79,70,229,0.5)] transition-all transform hover:-translate-y-1 active:scale-95 uppercase text-xs tracking-[0.2em] flex items-center justify-center gap-3">
                        Masuk Portal <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    </button>
                </form>

                <div class="mt-10 text-center border-t border-slate-100 pt-8">
                    <p class="text-sm text-slate-500 font-medium">
                        Belum memiliki akun? 
                        <a href="{{ route('register') }}" class="text-indigo-600 font-black hover:text-indigo-800 hover:underline decoration-2 underline-offset-4 ml-1 transition-colors">
                            Daftar Gratis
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