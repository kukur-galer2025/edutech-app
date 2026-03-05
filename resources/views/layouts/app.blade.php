<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edutech — Premium Edutech Platform</title>
    
    <link rel="icon" type="image/x-icon" href="{{ asset('img/logoku.ico') }}">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { font-family: 'Outfit', sans-serif; overflow-x: hidden; }
        .glass { backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); }
        .theme-transition { transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); }

        /* Premium Scrollbar */
        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { 
            background: #4f46e5; border-radius: 10px; border: 3px solid transparent; background-clip: content-box;
        }

        /* Latar Belakang Multi-Color Mesh (Light Only) */
        .mesh-gradient {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1;
            background-color: #f8fafc;
            background-image: 
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.1) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(245, 158, 11, 0.05) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(16, 185, 129, 0.05) 0px, transparent 50%);
        }

        /* FAQ Accordion Styles */
        details > summary { list-style: none; }
        details > summary::-webkit-details-marker { display: none; }
        details[open] summary ~ * { animation: sweep .5s ease-in-out; }
        @keyframes sweep {
            0%    { opacity: 0; margin-top: -10px; }
            100%  { opacity: 1; margin-top: 0px; }
        }
    </style>

    <script>
        tailwind.config = {
            // Dark mode dimatikan
            darkMode: 'class', 
            theme: { 
                extend: { 
                    colors: { ems: '#4f46e5' } 
                } 
            }
        }
    </script>
</head>
<body class="theme-transition flex flex-col min-h-screen text-slate-800" x-data="{ mobileMenuOpen: false }">
    <div class="mesh-gradient"></div>

    <nav class="sticky top-0 z-[60] bg-white/70 glass border-b border-slate-200/50 theme-transition">
        <div class="container mx-auto px-6 h-24 flex justify-between items-center relative">
            
            <a href="{{ route('home') }}" class="flex items-center gap-3 group z-20">
                <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-lg group-hover:rotate-6 transition-all duration-500 overflow-hidden border border-slate-100">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo" class="w-full h-full object-cover">
                </div>
                <div class="flex flex-col leading-none">
                    <span class="text-2xl font-black tracking-tighter uppercase italic leading-none">Edutech<span class="text-indigo-600">.</span></span>
                    <span class="text-[8px] font-bold text-slate-400 uppercase tracking-[0.3em] mt-1">Premium Platform</span>
                </div>
            </a>

            <div class="hidden lg:flex items-center gap-3 absolute left-1/2 transform -translate-x-1/2">
                <a href="{{ route('home') }}" class="flex items-center gap-2 px-6 py-2.5 rounded-full text-xs font-bold transition-all {{ request()->routeIs('home') ? 'bg-ems text-white shadow-lg shadow-indigo-500/30' : 'text-slate-600 hover:bg-slate-100' }}">
                    <i class="fa-solid fa-house"></i> HOME
                </a>
                <a href="{{ route('user.events.index') }}" class="flex items-center gap-2 px-6 py-2.5 rounded-full text-xs font-bold transition-all {{ request()->routeIs('user.events.index', 'event.show') ? 'bg-ems text-white shadow-lg shadow-indigo-500/30' : 'text-slate-600 hover:bg-slate-100' }}">
                    <i class="fa-solid fa-calendar-days"></i> EVENT
                </a>
                <a href="{{ route('user.events.jadwal') }}" class="flex items-center gap-2 px-6 py-2.5 rounded-full text-xs font-bold transition-all {{ request()->routeIs('user.events.jadwal') ? 'bg-ems text-white shadow-lg shadow-indigo-500/30' : 'text-slate-600 hover:bg-slate-100' }}">
                    <i class="fa-solid fa-clock-rotate-left"></i> JADWAL
                </a>
                <a href="{{ route('articles.index') }}" class="flex items-center gap-2 px-6 py-2.5 rounded-full text-xs font-bold transition-all {{ request()->routeIs('articles.*') ? 'bg-ems text-white shadow-lg shadow-indigo-500/30' : 'text-slate-600 hover:bg-slate-100' }}">
                    <i class="fa-solid fa-newspaper"></i> ARTIKEL
                </a>
            </div>

            <div class="flex items-center gap-4 z-20">
                @guest
                    <a href="{{ route('login') }}" class="hidden sm:inline-block px-8 py-3.5 bg-ems hover:bg-indigo-700 text-white font-black rounded-2xl shadow-xl transition transform hover:-translate-y-1 active:scale-95 uppercase text-xs tracking-widest">
                        Login
                    </a>
                @else
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-4 sm:pl-4 sm:border-l border-slate-200 group outline-none">
                            <div class="text-right hidden sm:block leading-tight">
                                <p class="text-xs font-black text-slate-800 uppercase">{{ Auth::user()->name }}</p>
                                <p class="text-[9px] text-indigo-600 font-black uppercase tracking-widest italic">Member</p>
                            </div>
                            <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center border border-slate-200 group-hover:border-indigo-600 transition-all shadow-sm">
                                <i class="fa-solid fa-user-gear text-slate-400 group-hover:text-indigo-600 transition-colors text-lg"></i>
                            </div>
                        </button>

                        <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95 translate-y-2" x-transition:enter-end="opacity-100 scale-100 translate-y-0" class="absolute right-0 mt-4 w-60 rounded-[2rem] bg-white/95 glass border border-slate-200/50 shadow-2xl py-4 z-[100] overflow-hidden" style="display: none;">
                            <a href="{{ Auth::user()->role == 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" class="flex items-center gap-3 px-6 py-3 text-sm font-bold text-slate-600 hover:bg-ems hover:text-white transition-all">
                                <i class="fa-solid fa-gauge-high"></i> Dashboard
                            </a>
                            <div class="my-2 border-t border-slate-100"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-3 px-6 py-4 text-sm font-black text-red-500 hover:bg-red-500 hover:text-white transition-all text-left uppercase tracking-tighter">
                                    <i class="fa-solid fa-power-off"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @endguest

                <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-600 hover:bg-slate-100 transition-colors">
                    <i class="fa-solid" :class="mobileMenuOpen ? 'fa-xmark text-xl' : 'fa-bars text-lg'"></i>
                </button>
            </div>
        </div>

        <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="lg:hidden absolute top-24 left-0 w-full bg-white/95 glass border-b border-slate-200 shadow-xl" style="display: none;">
            <div class="container mx-auto px-6 py-6 flex flex-col gap-2">
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold {{ request()->routeIs('home') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600' }}">
                    <i class="fa-solid fa-house w-6 text-center"></i> Beranda
                </a>
                <a href="{{ route('user.events.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold {{ request()->routeIs('user.events.index', 'event.show') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600' }}">
                    <i class="fa-solid fa-calendar-days w-6 text-center"></i> Event Terbaru
                </a>
                <a href="{{ route('user.events.jadwal') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold {{ request()->routeIs('user.events.jadwal') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600' }}">
                    <i class="fa-solid fa-clock-rotate-left w-6 text-center"></i> Jadwal
                </a>
                <a href="{{ route('articles.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold {{ request()->routeIs('articles.*') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600' }}">
                    <i class="fa-solid fa-newspaper w-6 text-center"></i> Artikel
                </a>
                
                @guest
                <div class="my-2 border-t border-slate-100"></div>
                <a href="{{ route('login') }}" class="flex justify-center items-center gap-2 px-4 py-3.5 bg-indigo-600 text-white rounded-xl text-sm font-black uppercase tracking-widest">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i> Login
                </a>
                @endguest
            </div>
        </div>
    </nav>

    <main class="flex-grow container mx-auto px-6 py-12 relative z-10">
        @yield('content')
    </main>

    <div class="fixed bottom-10 right-10 z-[70]">
        <a href="https://wa.me/628122718132" target="_blank" class="bg-[#4f46e5] hover:bg-indigo-700 text-white pl-6 pr-8 py-5 rounded-3xl shadow-2xl flex items-center gap-3 font-black transition-all hover:scale-110 active:scale-95 group border-4 border-white">
            <i class="fa-brands fa-whatsapp text-2xl animate-bounce group-hover:animate-none"></i>
            <span class="hidden md:inline text-[10px] tracking-widest uppercase">Pusat Bantuan 24/7</span>
        </a>
    </div>

    <footer class="relative mt-32 bg-white/80 glass border-t border-slate-200">
        <div class="container mx-auto px-6 py-20">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-8">
                <div class="lg:col-span-2" data-aos="fade-right">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 mb-6 group w-fit">
                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-md border border-slate-100">
                            <img src="{{ asset('img/logo.png') }}" alt="Logo" class="w-full h-full object-cover rounded-xl">
                        </div>
                        <span class="text-2xl font-black uppercase italic leading-none">Edutech<span class="text-indigo-600">.</span></span>
                    </a>
                    <p class="text-slate-500 text-sm leading-relaxed max-w-sm font-medium">
                        Platform edukasi premium yang menghubungkan Anda dengan mentor terbaik. Tingkatkan skill, bangun karir impian Anda bersama kami.
                    </p>
                    
                    <div class="flex gap-4 mt-8">
                        <a href="#" class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-indigo-600 hover:text-white transition-all duration-300">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-indigo-600 hover:text-white transition-all duration-300">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-indigo-600 hover:text-white transition-all duration-300">
                            <i class="fa-brands fa-twitter"></i>
                        </a>
                    </div>
                </div>

                <div data-aos="fade-up" data-aos-delay="100">
                    <h4 class="font-black text-slate-900 mb-6 uppercase text-xs tracking-[0.2em]">Platform</h4>
                    <ul class="space-y-4 text-sm font-medium text-slate-500">
                        <li><a href="{{ route('home') }}" class="hover:text-indigo-600 transition-colors flex items-center gap-2 group"><span class="w-0 group-hover:w-2 h-0.5 bg-indigo-600 transition-all"></span> Beranda</a></li>
                        <li><a href="{{ route('user.events.index') }}" class="hover:text-indigo-600 transition-colors flex items-center gap-2 group"><span class="w-0 group-hover:w-2 h-0.5 bg-indigo-600 transition-all"></span> Event Terbaru</a></li>
                        <li><a href="{{ route('user.events.jadwal') }}" class="hover:text-indigo-600 transition-colors flex items-center gap-2 group"><span class="w-0 group-hover:w-2 h-0.5 bg-indigo-600 transition-all"></span> Jadwal Webinar</a></li>
                        <li><a href="{{ route('articles.index') }}" class="hover:text-indigo-600 transition-colors flex items-center gap-2 group"><span class="w-0 group-hover:w-2 h-0.5 bg-indigo-600 transition-all"></span> Artikel</a></li>
                    </ul>
                </div>

                <div data-aos="fade-up" data-aos-delay="200">
                    <h4 class="font-black text-slate-900 mb-6 uppercase text-xs tracking-[0.2em]">Bantuan</h4>
                    <ul class="space-y-4 text-sm font-medium text-slate-500">
                        <li><a href="https://wa.me/628122718132" target="_blank" class="hover:text-indigo-600 transition-colors flex items-center gap-2 group"><span class="w-0 group-hover:w-2 h-0.5 bg-indigo-600 transition-all"></span> Hubungi Kami</a></li>
                        <li><a href="#" class="hover:text-indigo-600 transition-colors flex items-center gap-2 group"><span class="w-0 group-hover:w-2 h-0.5 bg-indigo-600 transition-all"></span> Syarat & Ketentuan</a></li>
                        <li><a href="#" class="hover:text-indigo-600 transition-colors flex items-center gap-2 group"><span class="w-0 group-hover:w-2 h-0.5 bg-indigo-600 transition-all"></span> Kebijakan Privasi</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="border-t border-slate-200 bg-slate-50/50">
            <div class="container mx-auto px-6 py-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider text-center md:text-left">
                    &copy; 2025 Edutech Platform. All rights reserved.
                </p>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider flex items-center gap-2">
                    Made with <i class="fa-solid fa-heart text-red-500 animate-pulse"></i> for Education
                </p>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script> 
        AOS.init({ 
            duration: 800, 
            once: true, 
            offset: 50,
            easing: 'ease-out-cubic' 
        }); 
        
        function togglePassword(inputId, iconId) {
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
    @stack('scripts')
</body>
</html>