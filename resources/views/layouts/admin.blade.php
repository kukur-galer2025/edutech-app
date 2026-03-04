<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - EduTech Control Panel</title>
    
    <link rel="icon" type="image/x-icon" href="{{ asset('img/logoku.ico') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.0/dist/trix.css">
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.0/dist/trix.umd.min.js"></script>
    
    <style> 
        body { font-family: 'Inter', sans-serif; } 
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #3b82f6; border-radius: 10px; }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        /* Sembunyikan tombol upload file bawaan Trix karena kita belum setting endpoint upload gambarnya */
        trix-toolbar [data-trix-button-group="file-tools"] { display: none; }
    </style>
    
    <script>
        tailwind.config = { 
            theme: {
                extend: {
                    colors: {
                        dark: '#0f172a',
                        darker: '#020617',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-900 transition-colors duration-300 antialiased">

    <div class="flex min-h-screen relative">
        
        <aside class="w-72 bg-white border-r border-slate-200 flex flex-col sticky top-0 h-screen z-50 transition-all duration-500">
            <div class="p-8 flex items-center gap-4 border-b border-slate-100">
                <div class="w-11 h-11 bg-blue-600 rounded-2xl flex items-center justify-center shadow-xl shadow-blue-500/30 transform rotate-3">
                    <span class="text-white font-black italic text-xl">E</span>
                </div>
                <div>
                    <span class="text-xl font-black bg-gradient-to-r from-blue-600 to-indigo-500 bg-clip-text text-transparent tracking-tighter uppercase">EduTech</span>
                    <p class="text-[8px] font-bold text-slate-400 uppercase tracking-widest leading-none">Admin Panel v2.0</p>
                </div>
            </div>
            
            <nav class="flex-1 p-6 space-y-2 overflow-y-auto">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mb-6 px-4">Main Navigation</p>
                
                <a href="{{ route('admin.dashboard') }}" 
                    class="flex items-center px-5 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-2xl shadow-blue-500/40 translate-x-2' : 'hover:bg-slate-100 text-slate-500' }}">
                    <i class="fa-solid fa-chart-pie mr-4 text-lg {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'group-hover:text-blue-500' }}"></i> 
                    <span class="font-bold uppercase text-[11px] tracking-widest italic">Dashboard</span>
                </a>
                
                <a href="{{ route('admin.registrations.index') }}" 
                    class="flex items-center px-5 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.registrations.*') ? 'bg-blue-600 text-white shadow-2xl shadow-blue-500/40 translate-x-2' : 'hover:bg-slate-100 text-slate-500' }}">
                    <i class="fa-solid fa-clipboard-user mr-4 text-lg {{ request()->routeIs('admin.registrations.*') ? 'text-white' : 'group-hover:text-blue-500' }}"></i> 
                    <span class="font-bold uppercase text-[11px] tracking-widest italic">Kelola Pendaftaran</span>
                </a>
                
                <a href="{{ route('admin.events.index') }}" 
                    class="flex items-center px-5 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.events.*') ? 'bg-blue-600 text-white shadow-2xl shadow-blue-500/40 translate-x-2' : 'hover:bg-slate-100 text-slate-500' }}">
                    <i class="fa-solid fa-calendar-check mr-4 text-lg {{ request()->routeIs('admin.events.*') ? 'text-white' : 'group-hover:text-blue-500' }}"></i> 
                    <span class="font-bold uppercase text-[11px] tracking-widest italic">Kelola Event</span>
                </a>

                <a href="{{ route('admin.articles.index') }}" 
                    class="flex items-center px-5 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.articles.*') ? 'bg-blue-600 text-white shadow-2xl shadow-blue-500/40 translate-x-2' : 'hover:bg-slate-100 text-slate-500' }}">
                    <i class="fa-solid fa-newspaper mr-4 text-lg {{ request()->routeIs('admin.articles.*') ? 'text-white' : 'group-hover:text-blue-500' }}"></i> 
                    <span class="font-bold uppercase text-[11px] tracking-widest italic">Kelola Artikel</span>
                </a>

                <a href="{{ route('admin.banks.index') }}" 
                    class="flex items-center px-5 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs('admin.banks.*') ? 'bg-blue-600 text-white shadow-2xl shadow-blue-500/40 translate-x-2' : 'hover:bg-slate-100 text-slate-500' }}">
                    <i class="fa-solid fa-building-columns mr-4 text-lg {{ request()->routeIs('admin.banks.*') ? 'text-white' : 'group-hover:text-blue-500' }}"></i> 
                    <span class="font-bold uppercase text-[11px] tracking-widest italic">Master Data Bank</span>
                </a>

                <div class="pt-6">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mb-6 px-4">Internal Tooling</p>
                    <a href="#" class="flex items-center px-5 py-4 rounded-2xl transition-all duration-300 text-slate-500 hover:bg-emerald-50 group">
                        <i class="fa-brands fa-whatsapp mr-4 text-lg group-hover:text-emerald-500"></i>
                        <span class="font-bold uppercase text-[11px] tracking-widest italic">Pusat Bantuan</span>
                    </a>
                </div>
            </nav>

            <div class="p-6 border-t border-slate-100">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center p-4 rounded-2xl bg-red-50 text-red-600 font-black text-[10px] tracking-[0.2em] uppercase hover:bg-red-600 hover:text-white transition-all duration-300 group shadow-sm border border-red-100">
                        Keluar Akses <i class="fa-solid fa-right-from-bracket ml-3 group-hover:translate-x-1 transition-transform"></i>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0 bg-slate-50 transition-colors duration-300">
            
            <header class="h-24 glass border-b border-slate-200 flex items-center justify-between px-10 sticky top-0 z-40">
                <div class="flex items-center gap-4">
                    <h2 class="text-xl font-black text-slate-800 uppercase tracking-tighter italic leading-none">
                        @yield('title')
                    </h2>
                </div>
                
                <div class="flex items-center gap-6">
                    
                    <div class="flex items-center gap-4 pl-6 border-l border-slate-200">
                        <div class="text-right hidden sm:block leading-none">
                            <p class="text-xs font-black text-slate-800 uppercase italic tracking-tighter">{{ Auth::user()->name }}</p>
                            <p class="text-[9px] font-bold text-blue-600 uppercase tracking-widest mt-1">Super Admin</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-600 rounded-2xl shadow-xl shadow-blue-500/30 flex items-center justify-center text-white font-black border-2 border-white transform hover:rotate-6 transition-transform cursor-pointer">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </header>

            <main class="p-8 lg:p-12 max-w-[1600px] mx-auto w-full">
                @yield('content')
            </main>

            <footer class="mt-auto p-10 border-t border-slate-200 text-center">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.5em] italic">
                    © 2025 EduTech System - Secured Engine
                </p>
            </footer>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
        });

        // --- SweetAlert2 Logic ---
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @endif

        @if(session('error'))
            Toast.fire({
                icon: 'error',
                title: "{{ session('error') }}"
            });
        @endif
    </script>
    @stack('scripts')
</body>
</html>